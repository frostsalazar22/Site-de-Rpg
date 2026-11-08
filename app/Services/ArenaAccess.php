<?php

namespace App\Services;

use App\Models\ArenaBoard;
use App\Models\Personagem;
use Illuminate\Http\Request;

final class ArenaAccess
{
    public function allowed(Request $request, ArenaBoard $board): bool
    {
        $userId = (int) $request->session()->get('user.id');
        if (!$userId) return false;
        if ($board->master_user_id === $userId) return true;
        return \App\Models\ArenaRoomMember::where('arena_board_id', $board->id)->where('user_id', $userId)->exists()
            || (int) $request->session()->get('arena.admissions.'.$board->id, 0) === $userId;
    }

    public function admit(Request $request, ArenaBoard $board): void
    {
        $userId = (int) $request->session()->get('user.id');
        \App\Models\ArenaRoomMember::updateOrCreate(
            ['arena_board_id' => $board->id, 'user_id' => $userId],
            ['role' => $board->master_user_id === $userId ? 'master' : 'player']);
        $request->session()->put('arena.admissions.'.$board->id, $userId);
        $rooms = $request->session()->get('arena.rooms', []);
        $rooms[$board->session_code] = $board->master_user_id === $userId ? 'master' : 'player';
        $request->session()->put('arena.rooms', $rooms);
    }

    public function characters(ArenaBoard $board, int $userId): array
    {
        $choices = Personagem::where('user_id', $userId)->orderBy('nome')->get()->map(fn ($p) => [
            'id' => 'sheet-'.$p->id, 'character_id' => $p->id, 'entity_id' => null,
            'name' => $p->nome, 'class' => $p->classe ?: 'Personagem', 'level' => $p->nivel ?: 1,
            'str' => $p->forca ?? 10, 'dex' => $p->destreza ?? 10, 'int' => $p->inteligencia ?? 10,
        ])->all();
        $records = $board->characters()->where('playable', true)
            ->where(fn ($query) => $query->whereNull('player_user_id')->orWhere('player_user_id', $userId))
            ->orderBy('id')->get();
        foreach ($records as $record) {
            $entity = $record->entity_data;
            $choices[] = ['id' => 'token-'.$record->entity_id, 'room_character_id' => $record->id,
                'character_id' => $record->source_id, 'entity_id' => $record->entity_id,
                'name' => $record->name, 'class' => $entity['class'] ?? 'Personagem', 'level' => $entity['level'] ?? 1,
                'str' => $entity['attrs']['FOR'] ?? 10, 'dex' => $entity['attrs']['DES'] ?? 10, 'int' => $entity['attrs']['INT'] ?? 10];
        }
        return $choices;
    }
}
