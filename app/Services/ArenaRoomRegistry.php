<?php

namespace App\Services;

use App\Models\ArenaBoard;
use Illuminate\Support\Facades\DB;

/** Índice relacional persistido na mesma transação dos comandos do mapa. */
final class ArenaRoomRegistry
{
    public function sync(ArenaBoard $board): void
    {
        $now = now();
        DB::table('arena_room_members')->updateOrInsert(
            ['arena_board_id' => $board->id, 'user_id' => $board->master_user_id],
            ['role' => 'master', 'created_at' => $board->created_at ?? $now, 'updated_at' => $now]);
        DB::table('arena_room_maps')->updateOrInsert(['arena_board_id' => $board->id],
            ['settings' => json_encode($board->state['map'] ?? [], JSON_THROW_ON_ERROR),
                'created_at' => $board->created_at ?? $now, 'updated_at' => $now]);
        $records = DB::table('arena_room_characters')->where('arena_board_id', $board->id)->get()->keyBy('entity_id');
        $ids = [];
        foreach (($board->state['entities'] ?? []) as $key => $entity) {
            $id = (string) ($entity['id'] ?? $key);
            $ids[] = $id;
            $playable = ($entity['sourceType'] ?? '') === 'personagem'
                && ($entity['enemyType'] ?? 'player') === 'player';
            $owner = $playable ? ($entity['ownerUserId'] ?? null) : null;
            if ($owner && !DB::table('users')->where('id', $owner)->exists()) $owner = null;
            $identity = ['arena_board_id' => $board->id, 'entity_id' => $id];
            $existing = $records->get($id);
            $source = $board->state['personalSources'][$id] ?? null;
            // Movimentos não regravam os outros personagens nem suas fichas completas.
            if ($existing && json_decode($existing->entity_data, true) === $entity
                && json_decode($existing->source_data ?? 'null', true) === $source
                && (int) ($existing->player_user_id ?? 0) === (int) ($owner ?? 0)) continue;
            DB::table('arena_room_characters')->updateOrInsert($identity, [
                'source_type' => $entity['sourceType'] ?? '', 'source_id' => $entity['sourceId'] ?? null,
                'source_origin' => $entity['sourceOrigin'] ?? null, 'name' => $entity['name'] ?? 'Personagem',
                'playable' => $playable, 'player_user_id' => $owner ?: null,
                'entity_data' => json_encode($entity, JSON_THROW_ON_ERROR),
                'source_data' => isset($board->state['personalSources'][$id])
                    ? json_encode($board->state['personalSources'][$id], JSON_THROW_ON_ERROR) : null,
                'created_at' => $existing->created_at ?? $now, 'updated_at' => $now,
            ]);
        }
        DB::table('arena_room_characters')->where('arena_board_id', $board->id)->whereNotIn('entity_id', $ids)->delete();
    }
}
