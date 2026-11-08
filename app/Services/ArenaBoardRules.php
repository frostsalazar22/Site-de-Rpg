<?php

namespace App\Services;

use App\Models\Personagem;
use Illuminate\Support\Facades\Validator;

/** Regras executadas no servidor para toda alteração do tabuleiro. */
final class ArenaBoardRules
{
    public function apply(array $state, array $command, int $userId, bool $master): array
    {
        $action = $command['action'];
        if ($action === 'initialize') {
            abort_unless($master, 403, 'Somente o mestre pode preparar o mapa.');
            if ($state['initialized']) return $state;
            // Mesas novas começam somente com o grid; nunca importar exemplos do navegador.
            $state = \App\Models\ArenaBoard::emptyState();
            return $state;
        }
        abort_unless($state['initialized'], 409, 'Aguarde o mestre preparar o mapa.');

        if ($action === 'map') {
            abort_unless($master, 403, 'Somente o mestre altera o mapa.');
            $map = Validator::make($command['map'] ?? [], [
                'src' => 'present|nullable|string|max:2800000', 'name' => 'required|string|max:120',
                'size' => 'required|integer|min:50|max:2200', 'grid' => 'required|integer|min:10|max:200',
            ])->validate();
            $map['src'] = empty($map['src']) ? '' : $this->image($map['src']);
            $map['name'] = strip_tags($map['name']);
            $state['map'] = $map;
            foreach ($state['entities'] as $id => $entity) $state['entities'][$id] = $this->position($entity, $state);
            return $state;
        }

        if ($action === 'order') {
            abort_unless($master, 403, 'Somente o mestre organiza a iniciativa.');
            $order = Validator::make($command, ['order' => 'present|array|max:150', 'order.*' => 'required|string|max:100|distinct'])->validate()['order'];
            foreach ($order as $id) abort_unless(isset($state['entities'][$id]), 422, 'Totem inexistente.');
            $state['order'] = array_values($order);
            if (!in_array($state['activeId'], $order, true)) $state['activeId'] = $order[0] ?? null;
            return $state;
        }

        if ($action === 'turn') {
            $direction = Validator::make($command, ['direction' => 'nullable|integer|in:-1,1', 'id' => 'nullable|string|max:100'])->validate();
            $active = $state['entities'][$state['activeId'] ?? ''] ?? null;
            $next = $direction['direction'] ?? 1;
            // Jogador somente encerra seu próprio turno; mestre pode escolher/retroceder.
            abort_unless($master || ($active && $active['sourceType'] === 'personagem' && ($active['enemyType'] ?? 'player') === 'player' && (int) ($active['ownerUserId'] ?? 0) === $userId
                && !isset($direction['id']) && $next === 1), 403, 'Aguarde a sua vez.');
            $order = $state['order'];
            abort_unless(count($order), 422, 'Adicione um totem à iniciativa.');
            if (isset($direction['id'])) {
                abort_unless(in_array($direction['id'], $order, true), 422, 'Totem fora da iniciativa.');
                $state['activeId'] = $direction['id'];
            } else {
                $index = array_search($state['activeId'], $order, true);
                $state['activeId'] = $order[(($index === false ? 0 : $index) + $next + count($order)) % count($order)];
            }
            $state['turnNumber']++;
            return $state;
        }

        if ($action === 'upsert') {
            $entity = $this->entity($command['entity'] ?? []);
            $id = $entity['id'];
            $existing = $state['entities'][$id] ?? null;
            if (!$master) {
                // Origem conferida no banco: não aceitar user_id ou papel enviados pelo navegador.
                abort_unless(!$existing && $entity['sourceType'] === 'personagem' && ($entity['enemyType'] ?? 'player') === 'player'
                    && Personagem::whereKey($entity['sourceId'])->where('user_id', $userId)->exists(),
                    403, 'Adicione uma ficha de personagem da sua própria conta. Alterações posteriores cabem ao mestre.');
                $entity['ownerUserId'] = $userId;
            } else {
                $entity['ownerUserId'] = $entity['sourceType'] === 'personagem' && ($entity['enemyType'] ?? 'player') === 'player' ? ($existing['ownerUserId'] ?? null) : null;
            }
            abort_unless($existing || count($state['entities']) < 150, 422, 'Limite de 150 totens por mesa.');
            $state['entities'][$id] = $this->position($entity, $state);
            if (!$entity['inInitiative']) {
                $state['order'] = array_values(array_filter($state['order'], fn ($entry) => $entry !== $id));
            } elseif (!in_array($id, $state['order'], true)) {
                $state['order'][] = $id;
            }
            if (!$state['activeId'] || !in_array($state['activeId'], $state['order'], true)) {
                $state['activeId'] = $state['order'][0] ?? null;
            }
            return $state;
        }

        $id = Validator::make($command, ['id' => 'required|string|max:100'])->validate()['id'];
        abort_unless(isset($state['entities'][$id]), 404, 'Totem não encontrado.');
        $entity = $state['entities'][$id];
        if ($action === 'move') {
            abort_unless($entity['movable'] && ($master || ($entity['sourceType'] === 'personagem' && ($entity['enemyType'] ?? 'player') === 'player' && (int) ($entity['ownerUserId'] ?? 0) === $userId
                && $state['activeId'] === $id)), 403, 'Você só pode mover seu próprio totem durante o turno dele.');
            $xy = Validator::make($command, ['x' => 'required|integer|min:1|max:220', 'y' => 'required|integer|min:1|max:220'])->validate();
            $state['entities'][$id] = $this->position(array_replace($entity, $xy), $state);
        } elseif ($action === 'assign') {
            abort_unless($master, 403, 'Somente o mestre atribui o controle dos totens.');
            $owner = Validator::make($command, ['ownerUserId' => 'present|nullable|integer|exists:users,id'])->validate()['ownerUserId'];
            abort_unless($owner === null || ($entity['sourceType'] === 'personagem' && ($entity['enemyType'] ?? 'player') === 'player'), 422, 'Inimigos não são personagens jogáveis.');
            $state['entities'][$id]['ownerUserId'] = $owner === null ? null : (int) $owner;
        } elseif ($action === 'remove') {
            abort_unless($master, 403, 'Somente o mestre remove totens.');
            unset($state['entities'][$id]);
            $index = array_search($id, $state['order'], true);
            $state['order'] = array_values(array_filter($state['order'], fn ($entry) => $entry !== $id));
            if ($state['activeId'] === $id) $state['activeId'] = $state['order'][($index ?: 0) % max(1, count($state['order']))] ?? null;
        }
        return $state;
    }

    private function position(array $entity, array $state): array
    {
        $max = max(1, (int) floor($state['map']['size'] / $state['map']['grid']) - $entity['tokenSize'] + 1);
        $entity['x'] = max(1, min($max, (int) $entity['x']));
        $entity['y'] = max(1, min($max, (int) $entity['y']));
        return $entity;
    }

    private function image(string $src): string
    {
        // Caminho relativo ou imagem compartilhável. blob: só existe no PC de origem.
        abort_unless(!preg_match('/[\'"<>\r\n]/', $src) && (
            preg_match('~^(?:/(?!/)|https?://)~i', $src)
            || preg_match('~^data:image/(?:png|jpeg|webp|gif);base64,[A-Za-z0-9+/=]+$~', $src)),
            422, 'Use uma imagem salva no servidor, URL HTTP/HTTPS ou imagem PNG/JPEG/WebP/GIF incorporada.');
        return $src;
    }

    private function entity(array $input): array
    {
        $entity = Validator::make($input, [
            'id' => ['required', 'string', 'max:100', 'regex:/^[A-Za-z0-9_-]+$/'],
            'name' => 'required|string|max:100', 'sourceType' => 'required|string|in:personagem,criatura',
            'sourceId' => 'nullable|string|max:100', 'sourceOrigin' => 'nullable|string|max:40',
            'x' => 'required|numeric|min:1|max:220', 'y' => 'required|numeric|min:1|max:220',
            'tokenSize' => 'required|integer|min:1|max:4', 'movable' => 'required|boolean',
            'inUse' => 'required|boolean', 'inInitiative' => 'required|boolean',
            'enemyType' => 'nullable|string|in:player,normal,boss',
            'portraitImage' => 'nullable|string|max:2800000', 'tokenIconImage' => 'nullable|string|max:2800000',
            'hp' => 'nullable|numeric|min:0|max:1000000', 'maxHp' => 'nullable|numeric|min:0|max:1000000',
            'stamina' => 'nullable|numeric|min:0|max:1000000', 'maxStamina' => 'nullable|numeric|min:0|max:1000000',
            'mana' => 'nullable|numeric|min:0|max:1000000', 'maxMana' => 'nullable|numeric|min:0|max:1000000',
            'level' => 'nullable|integer|min:1|max:1000', 'class' => 'nullable|string|max:100',
            'attrs' => 'nullable|array|max:12', 'attrs.*' => 'numeric|min:-10000|max:10000',
        ])->validate();
        foreach (['name', 'class'] as $key) if (isset($entity[$key])) $entity[$key] = strip_tags($entity[$key]);
        foreach (['portraitImage', 'tokenIconImage'] as $key) {
            if (!empty($entity[$key])) $entity[$key] = $this->image($entity[$key]);
        }
        // Não transportar informações privadas da ficha inteira para a mesa.
        return $entity;
    }
}
