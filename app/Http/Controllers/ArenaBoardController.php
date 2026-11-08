<?php

namespace App\Http\Controllers;

use App\Models\ArenaBoard;
use App\Services\ArenaBoardRules;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

final class ArenaBoardController extends Controller
{
    private function board(Request $request): ArenaBoard
    {
        $data = $request->validate(['session_code' => ['required', 'string', 'min:2', 'max:50', 'regex:/^[A-Za-z0-9_-]+$/']]);
        $code = strtoupper($data['session_code']);
        abort_unless($request->session()->get('user.id'), 401, 'Entre na sua conta para usar a mesa.');
        $board = ArenaBoard::where('session_code', $code)->firstOrFail();
        abort_unless(app(\App\Services\ArenaAccess::class)->allowed($request, $board), 403, 'Informe o código da sessão para acessar o mapa.');
        return $board;
    }

    public function show(Request $request): JsonResponse
    {
        $board = $this->board($request);
        if ((string) $request->query('since') === (string) $board->version) {
            return response()->json(['unchanged' => true, 'version' => $board->version])->header('Cache-Control', 'no-store');
        }
        return $this->snapshot($board, (int) $request->session()->get('user.id'));
    }

    public function command(Request $request, ArenaBoardRules $rules): JsonResponse
    {
        $command = $request->validate([
            'action' => ['required', Rule::in(['initialize', 'upsert', 'move', 'remove', 'turn', 'assign', 'map', 'order'])],
            'version' => 'required|integer|min:0',
            'turnNumber' => 'required_if:action,move,turn|integer|min:1',
        ]);
        $board = $this->board($request);
        $userId = (int) $request->session()->get('user.id');
        if ($board->version !== (int) $command['version']) {
            return $this->snapshot($board, $userId, 409, 'O mapa mudou. A ação foi cancelada; tente novamente.');
        }
        if (isset($command['turnNumber']) && $board->state['turnNumber'] !== (int) $command['turnNumber']) {
            return $this->snapshot($board, $userId, 409, 'O turno mudou. A ação anterior foi cancelada.');
        }
        return \Illuminate\Support\Facades\DB::transaction(function () use ($board, $request, $rules, $userId, $command) {
            $state = $rules->apply($board->state, $request->all(), $userId, $board->master_user_id === $userId);
            if ($command['action'] === 'upsert') {
                $entity = $state['entities'][$request->input('entity.id')];
                if ($entity['sourceType'] === 'personagem') {
                    $source = null;
                    if (($entity['sourceOrigin'] ?? '') === 'usuario') {
                        $record = \App\Models\Personagem::whereKey($entity['sourceId'] ?? null)->where('user_id', $userId)->first();
                        if ($record) $source = $record->makeHidden(['user_id', 'created_at', 'updated_at'])->toArray();
                    } elseif ($board->master_user_id === $userId && is_array($request->input('entity.sourceSheet'))) {
                        $allowed = array_merge((new \App\Models\Personagem)->getFillable(), [
                            'name', 'class', 'level', 'hp', 'maxHp', 'stamina', 'maxStamina', 'mana', 'maxMana',
                            'attrs', 'actions', 'status', 'portraitImage', 'tokenIconImage', 'descricao']);
                        $source = array_intersect_key($request->input('entity.sourceSheet'), array_flip($allowed));
                        unset($source['user_id']);
                        abort_if(strlen(json_encode($source, JSON_THROW_ON_ERROR)) > 1000000, 422, 'A ficha excede o limite de importação.');
                    }
                    if ($source) $state['personalSources'][$entity['id']] = $source;
                }
            }
            // Compare-and-swap: duas requisições não podem sobrescrever o mesmo estado.
            $updated = ArenaBoard::whereKey($board->id)->where('version', $board->version)->update([
                'state' => json_encode($state, JSON_THROW_ON_ERROR), 'version' => $board->version + 1, 'updated_at' => now(),
            ]);
            if (!$updated) return $this->snapshot($board->fresh(), $userId, 409, 'Outra ação foi confirmada. Tente novamente.');
            $board->state = $state;
            $board->version++;
            app(\App\Services\ArenaRoomRegistry::class)->sync($board);
            return $this->snapshot($board, $userId);
        });
    }

    private function snapshot(ArenaBoard $board, int $userId, int $status = 200, ?string $message = null): JsonResponse
    {
        $publicState = $board->state;
        unset($publicState['personalSources']);
        return response()->json(['version' => $board->version, 'state' => $publicState,
            'isMaster' => $board->master_user_id === $userId, 'masterUserId' => $board->master_user_id,
            'message' => $message], $status)->header('Cache-Control', 'no-store');
    }
}
