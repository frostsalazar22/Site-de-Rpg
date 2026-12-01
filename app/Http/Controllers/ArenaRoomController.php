<?php

namespace App\Http\Controllers;

use App\Models\ArenaBoard;
use App\Models\User;
use App\Services\ArenaAccess;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

final class ArenaRoomController extends Controller
{
    public function create(Request $request, ArenaAccess $access): JsonResponse
    {
        $userId = (int) $request->session()->get('user.id');
        abort_unless($userId, 401, 'Entre na sua conta para criar uma sessão.');
        $data = $request->validate(['name' => 'required|string|min:1|max:100', 'mode' => 'required|in:alone,code']);
        $code = ($data['mode'] === 'alone' ? 'SOLO-' : 'ARENA-').strtoupper(bin2hex(random_bytes(8)));
        $board = \Illuminate\Support\Facades\DB::transaction(fn () => ArenaBoard::create(['public_id' => (string) Str::uuid(), 'name' => $data['name'], 'mode' => $data['mode'],
            'session_code' => $code, 'master_user_id' => $userId, 'state' => ArenaBoard::emptyState()]));
        $access->admit($request, $board);
        return response()->json(['room' => ['id' => $board->public_id, 'name' => $board->name,
            'number' => '#'.$board->id, 'code' => $board->session_code, 'mode' => $board->mode]], 201)->header('Cache-Control', 'no-store');
    }

    public function join(Request $request, ArenaAccess $access): JsonResponse
    {
        $userId = (int) $request->session()->get('user.id');
        abort_unless($userId, 401, 'Entre na sua conta para acessar uma sessão.');
        $data = $request->validate(['room_id' => 'nullable|uuid',
            'code' => ['required', 'string', 'min:2', 'max:50', 'regex:/^[A-Za-z0-9_-]+$/']]);
        $query = ArenaBoard::query();
        if (!empty($data['room_id'])) $query->where('public_id', $data['room_id']);
        else $query->where('session_code', strtoupper($data['code']));
        $board = $query->first();
        if (!$board || !hash_equals($board->session_code, strtoupper($data['code']))) {
            throw ValidationException::withMessages(['code' => 'Código da sessão incorreto. Peça o código ao mestre.']);
        }
        abort_if($board->mode === 'alone' && $board->master_user_id !== $userId, 403, 'Esta sessão é individual.');
        $access->admit($request, $board);
        User::whereKey($userId)->update(['current_session_code' => $board->session_code]);
        $role = $board->master_user_id === $userId ? 'master' : 'player';
        $characters = $role === 'master' ? [] : $access->characters($board, $userId);
        return response()->json(['room' => ['id' => $board->public_id, 'name' => $board->name,
            'number' => '#'.$board->id, 'code' => $board->session_code, 'mode' => $board->mode],
            'role' => $role, 'characters' => $characters])->header('Cache-Control', 'no-store');
    }

    public function characters(Request $request, ArenaAccess $access): JsonResponse
    {
        $data = $request->validate(['room_id' => 'required|uuid']);
        $board = ArenaBoard::where('public_id', $data['room_id'])->firstOrFail();
        abort_unless($access->allowed($request, $board), 403, 'Entre nesta sala usando o código de acesso.');
        $userId = (int) $request->session()->get('user.id');
        $characters = $board->master_user_id === $userId ? [] : $access->characters($board, $userId);
        return response()->json(['characters' => $characters])->header('Cache-Control', 'no-store');
    }

    public function selectCharacter(Request $request, ArenaAccess $access): JsonResponse
    {
        $data = $request->validate(['room_id' => 'required|uuid', 'character' => 'nullable|string|max:110']);
        $board = ArenaBoard::where('public_id', $data['room_id'])->firstOrFail();
        abort_unless($access->allowed($request, $board), 403, 'Informe o código da sessão antes de escolher um personagem.');
        $userId = (int) $request->session()->get('user.id');
        if ($board->master_user_id === $userId) {
            return response()->json(['ok' => true, 'role' => 'master']);
        }
        $selected = null;
        if (!empty($data['character'])) {
            $selected = collect($access->characters($board, $userId))->firstWhere('id', $data['character']);
            abort_unless($selected, 422, 'Escolha um personagem da sua conta ou atribuído a você. Inimigos não são jogáveis.');
        }
        app(\App\Services\ArenaPersonalSheets::class)->select($request, $board, $selected);
        $request->session()->put('arena.characters.'.$board->id, $selected);
        return response()->json(['ok' => true, 'role' => 'player']);
    }
}
