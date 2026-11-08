<?php

namespace App\Services;

use App\Models\ArenaBoard;
use App\Models\ArenaCharacterSelection;
use App\Models\ArenaPersonalSheet;
use App\Models\Personagem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** Importa a ficha sem alterar a Biblioteca. Estado de jogo isolado por mesa/conta/personagem. */
final class ArenaPersonalSheets
{
    public function select(Request $request, ArenaBoard $board, ?array $choice): ?ArenaPersonalSheet
    {
        $userId = (int) $request->session()->get('user.id');
        abort_if($board->master_user_id === $userId, 403, 'O mestre controla os inimigos no simulador e não possui ficha pessoal de jogador.');
        $key = $choice['id'] ?? null;
        return DB::transaction(function () use ($board, $userId, $key): ?ArenaPersonalSheet {
            // Serializa escolhas e usa a versão para não sobrescrever comandos do mapa.
            $locked = ArenaBoard::whereKey($board->id)->lockForUpdate()->firstOrFail();
            $roomCharacterId = null;
            if ($key && str_starts_with($key, 'token-')) {
                $id = substr($key, 6);
                $state = $locked->state;
                $record = $locked->characters()->where('entity_id', $id)->lockForUpdate()->first();
                abort_unless($record && $record->playable, 422, 'Personagem indisponível nesta sala.');
                $roomCharacterId = $record->id;
                $entity = $state['entities'][$id] ?? null;
                abort_unless($entity && ($entity['sourceType'] ?? '') === 'personagem'
                    && ($entity['enemyType'] ?? 'player') === 'player', 422, 'Personagem indisponível.');
                $owner = (int) ($record->player_user_id ?? 0);
                abort_unless($owner === 0 || $owner === $userId, 409,
                    'Outro jogador assumiu este personagem. Atualize a lista e escolha outro.');
                if ($owner === 0) {
                    $state['entities'][$id]['ownerUserId'] = $userId;
                    $saved = ArenaBoard::whereKey($locked->id)->where('version', $locked->version)->update([
                        'state' => json_encode($state, JSON_THROW_ON_ERROR),
                        'version' => $locked->version + 1, 'updated_at' => now(),
                    ]);
                    abort_unless($saved, 409, 'O mapa mudou. Atualize a lista e tente novamente.');
                    $locked->state = $state;
                    $locked->version++;
                    app(ArenaRoomRegistry::class)->sync($locked);
                }
            }
            $sheet = $key ? $this->import($locked, $userId, $key) : null;
            ArenaCharacterSelection::updateOrCreate(['arena_board_id' => $board->id, 'user_id' => $userId], ['selection_key' => $key, 'arena_room_character_id' => $roomCharacterId]);
            return $sheet;
        });
    }

    public function current(Request $request, ArenaBoard $board): ?ArenaPersonalSheet
    {
        $userId = (int) $request->session()->get('user.id');
        $selection = ArenaCharacterSelection::where('arena_board_id', $board->id)->where('user_id', $userId)->first();
        if (!$selection) {
            // Compatibilidade com personagens escolhidos antes desta atualização.
            $legacy = $request->session()->get('arena.characters.'.$board->id);
            if ($legacy && $this->authorized($board, $userId, $legacy['id'] ?? '')) return $this->select($request, $board, $legacy);
        }
        $key = $selection?->selection_key;
        if (!$key) {
            $assigned = array_values(array_filter((new ArenaAccess)->characters($board, $userId), fn ($c) => $c['entity_id'] !== null
                && $this->authorized($board, $userId, $c['id'])));
            // Quem entrou para aguardar o mestre recebe a única ficha atribuída, sem escolher ao acaso entre várias.
            if (count($assigned) === 1) return $this->select($request, $board, $assigned[0]);
            return null;
        }
        if (!$this->authorized($board, $userId, $key)) return null;
        return $this->import($board, $userId, $key);
    }

    public function authorized(ArenaBoard $board, int $userId, string $key): bool
    {
        if (preg_match('/^sheet-(\d+)$/', $key, $m)) return Personagem::whereKey($m[1])->where('user_id', $userId)->exists();
        if (!str_starts_with($key, 'token-')) return false;
        return $board->characters()->where('entity_id', substr($key, 6))->where('playable', true)
            ->where('player_user_id', $userId)->exists();
    }

    public function source(ArenaBoard $board, int $userId, string $key): array
    {
        abort_unless($this->authorized($board, $userId, $key), 403, 'Este personagem não está disponível para sua conta.');
        if (str_starts_with($key, 'sheet-')) {
            return Personagem::whereKey(substr($key, 6))->where('user_id', $userId)->firstOrFail()
                ->makeHidden(['user_id', 'created_at', 'updated_at'])->toArray();
        }
        $record = $board->characters()->where('entity_id', substr($key, 6))->firstOrFail();
        $entity = $record->entity_data;
        $privateSource = $record->source_data;
        if ($privateSource) return $privateSource;
        if (($entity['sourceOrigin'] ?? '') === 'usuario') {
            // Nunca consultar ficha privada de uma terceira conta por um sourceId fornecido pelo cliente.
            $record = Personagem::whereKey($entity['sourceId'] ?? null)->whereIn('user_id', [$userId, $board->master_user_id])->first();
            if ($record) return $record->makeHidden(['user_id', 'created_at', 'updated_at'])->toArray();
        }
        return $entity; // Fontes antigas sem ficha completa exibem somente os dados realmente disponíveis.
    }

    private function import(ArenaBoard $board, int $userId, string $key): ArenaPersonalSheet
    {
        $identity = ['arena_board_id' => $board->id, 'user_id' => $userId, 'selection_key' => $key];
        $existing = ArenaPersonalSheet::where($identity)->first();
        if ($existing) return $existing;
        $source = $this->source($board, $userId, $key);
        $hp = $source['pontos_vida_atual'] ?? $source['hp'] ?? null;
        $state = ['hp' => $hp === null ? null : (int) $hp, 'notes' => '', 'traits' => $this->text($source['traços_personalidade'] ?? ''),
            'items' => $this->items($source), 'slots' => $this->slots($source['slots_magia'] ?? []), 'itemLog' => []];
        return ArenaPersonalSheet::firstOrCreate($identity, ['source_data' => $source, 'state' => $state]);
    }

    public function presentation(ArenaPersonalSheet $sheet, ArenaBoard $board): array
    {
        $source = $sheet->source_data;
        $entity = $this->linkedEntity($sheet, $board);
        $attrs = [];
        foreach (['FOR' => 'forca', 'DES' => 'destreza', 'CON' => 'constituicao', 'INT' => 'inteligencia', 'SAB' => 'sabedoria', 'CAR' => 'carisma'] as $alias => $field) {
            $attrs[$alias] = $source[$field] ?? $source['attrs'][$alias] ?? null;
        }
        $maxHp = $entity['maxHp'] ?? $source['pontos_vida_max'] ?? $source['maxHp'] ?? null;
        $state = $sheet->state;
        if ($entity && array_key_exists('hp', $entity)) $state['hp'] = $entity['hp'];
        return ['id' => $sheet->id, 'version' => $sheet->version, 'selection' => $sheet->selection_key,
            'name' => $source['nome'] ?? $source['name'] ?? 'Personagem', 'class' => $source['classe'] ?? $source['class'] ?? '',
            'race' => $source['raca'] ?? '', 'level' => $source['nivel'] ?? $source['level'] ?? null,
            'image' => $this->image($source), 'attrs' => $attrs, 'maxHp' => $maxHp,
            'armor' => $source['classe_armadura'] ?? null, 'initiative' => $source['iniciativa'] ?? null,
            'speed' => $source['velocidade'] ?? null, 'source' => $source, 'state' => $state,
            'linkedEntityId' => $entity['id'] ?? null, 'boardVersion' => $board->version];
    }

    public function linkedEntity(ArenaPersonalSheet $sheet, ArenaBoard $board): ?array
    {
        if (str_starts_with($sheet->selection_key, 'token-')) return $board->state['entities'][substr($sheet->selection_key, 6)] ?? null;
        foreach (($board->state['entities'] ?? []) as $entity) {
            if (($entity['sourceType'] ?? '') === 'personagem' && ($entity['sourceOrigin'] ?? '') === 'usuario'
                && (string) ($entity['sourceId'] ?? '') === substr($sheet->selection_key, 6)
                && (int) ($entity['ownerUserId'] ?? 0) === (int) $sheet->user_id) return $entity;
        }
        return null;
    }

    public function text(mixed $value): string
    {
        return is_array($value) ? json_encode($value, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) : (string) ($value ?? '');
    }

    public function image(array $source): string
    {
        $value = $source['imagem_valor'] ?? $source['portraitImage'] ?? $source['image'] ?? '';
        if (!$value) return '/images/player1.jpg';
        if (($source['imagem_tipo'] ?? '') === 'arquivo') $value = '/storage/'.ltrim($value, '/');
        if (preg_match('~^(?:/(?!/)|https?://|data:image/(?:png|jpeg|webp|gif);base64,)~i', $value) && !preg_match('/[<>\r\n]/', $value)) return $value;
        return '/images/player1.jpg';
    }

    private function items(array $source): array
    {
        $items = [];
        foreach (['equipamentos_basicos', 'itens_utilizaveis', 'itens_chave', 'itens_maldicao'] as $field) {
            $raw = $source[$field] ?? null;
            if (!$raw) continue;
            $decoded = is_string($raw) ? json_decode($raw, true) : $raw;
            if (!is_array($decoded)) $decoded = preg_split('/\r?\n|;/', (string) $raw, -1, PREG_SPLIT_NO_EMPTY);
            if (isset($decoded['nome']) || isset($decoded['name'])) $decoded = [$decoded];
            foreach ($decoded as $index => $value) {
                $data = is_array($value) ? $value : ['nome' => (string) $value];
                $name = trim((string) ($data['nome'] ?? $data['name'] ?? 'Item'));
                if ($name === '') continue;
                $type = mb_strtolower((string) ($data['tipo'] ?? $data['type'] ?? $data['categoria'] ?? ''));
                $consumable = in_array($type, ['consumable', 'consumivel', 'consumível', 'poção', 'pocao'], true);
                if (!$type && preg_match('/po[çc][ãa]o|pergaminho/i', $name)) $consumable = true;
                $items[] = ['id' => substr(hash('sha256', $field.':'.$index.':'.$name), 0, 24), 'name' => mb_substr($name, 0, 500),
                    'quantity' => max(0, min(100000, (int) ($data['quantidade'] ?? $data['quantity'] ?? $data['qtd'] ?? 1))),
                    'equipped' => (bool) ($data['equipado'] ?? $data['equipped'] ?? ($field === 'equipamentos_basicos')),
                    'consumable' => $consumable, 'group' => $field, 'description' => $this->text($data['descricao'] ?? $data['description'] ?? ''),
                    'weight' => $data['peso'] ?? $data['weight'] ?? null, 'image' => $this->image($data), 'details' => $data];
            }
        }
        return $items;
    }

    private function slots(mixed $raw): array
    {
        $data = is_string($raw) ? json_decode($raw, true) : $raw;
        if (!is_array($data)) return [];
        $slots = [];
        foreach ($data as $key => $entry) {
            $level = is_array($entry) ? ($entry['nivel'] ?? $entry['level'] ?? $key) : $key;
            $total = is_array($entry) ? ($entry['total'] ?? 0) : $entry;
            if (!is_numeric($level) || !is_numeric($total) || (int) $level < 1 || (int) $level > 20) continue;
            $total = max(0, min(100, (int) $total));
            $slots[] = ['level' => (int) $level, 'total' => $total,
                'used' => max(0, min($total, (int) (is_array($entry) ? ($entry['usados'] ?? $entry['used'] ?? 0) : 0)))];
        }
        return $slots;
    }
}
