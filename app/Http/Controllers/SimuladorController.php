<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\ArenaBoard;

final class SimuladorController extends Controller
{
    public function session(Request $request): View
    {
        $resumeRoom = null;
        $room = $request->query('room');
        if (is_string($room) && Str::isUuid($room)) {
            $board = ArenaBoard::where('public_id', $room)->first();
            $access = app(\App\Services\ArenaAccess::class);
            if ($board && $access->allowed($request, $board)
                && $board->master_user_id !== (int) $request->session()->get('user.id')) {
                $resumeRoom = ['room' => ['id' => $board->public_id, 'name' => $board->name,
                    'number' => '#'.$board->id, 'code' => $board->session_code],
                    'characters' => $access->characters($board, (int) $request->session()->get('user.id'))];
            }
        }
        // O seletor existente está nesta view; o caminho antigo não existe.
        return view('pagina de modosimulador.index', compact('resumeRoom'));
    }

    public function index(Request $request)
    {
        $data = $request->validate([
            'sessionCode' => ['nullable', 'string', 'min:2', 'max:50', 'regex:/^[A-Za-z0-9_-]+$/'],
            'session' => ['nullable', 'string', 'min:2', 'max:50', 'regex:/^[A-Za-z0-9_-]+$/'],
            'role' => ['nullable', 'in:master,player,mestre,jogador'],
        ]);
        $sessionCode = strtoupper($data['sessionCode'] ?? $data['session'] ?? '');
        $userId = (int) $request->session()->get('user.id');
        if (!$userId) return redirect()->route('login');
        $board = ArenaBoard::where('session_code', $sessionCode)->first();
        $access = app(\App\Services\ArenaAccess::class);
        if (!$board || !$access->allowed($request, $board)) {
            return redirect()->route('session.select')->with('arena_error', 'Informe o código da sessão para entrar.');
        }
        $access->admit($request, $board);
        $role = $board->master_user_id === $userId ? 'master' : 'player';
        $rooms = $request->session()->get('arena.rooms', []);
        $this->rememberCurrentSession($request, $sessionCode);
        $rooms[$sessionCode] = $role;
        $request->session()->put('arena.rooms', $rooms);
        if (!$request->session()->has('arena.owner')) {
            $request->session()->put('arena.owner', (string) Str::uuid());
        }
        $request->session()->put('arena.active_board', $board->id);
        $personalSheet = $role === 'player' ? app(\App\Services\ArenaPersonalSheets::class)->current($request, $board) : null;
        $personalSummary = $personalSheet ? app(\App\Services\ArenaPersonalSheets::class)->presentation($personalSheet, $board) : null;
        $arenaContext = [
            'sessionCode' => $sessionCode,
            'publicRoomId' => $board->public_id,
            'role' => $role,
            'userId' => $request->session()->get('user.id'),
            'name' => $request->session()->get('user.name', 'Visitante'),
            'characterName' => $personalSummary['name'] ?? null,
            'characterImage' => $personalSummary['image'] ?? '/images/player1.jpg',
        ];

        return view('pagina de simulador.index', compact('role', 'sessionCode', 'arenaContext'));
    }

    public function rememberSessionCode(Request $request)
    {
        $data = $request->validate([
            'session_code' => ['required', 'string', 'min:2', 'max:50', 'regex:/^[A-Za-z0-9_-]+$/'],
        ]);

        $board = ArenaBoard::where('session_code', strtoupper($data['session_code']))->firstOrFail();
        abort_unless(app(\App\Services\ArenaAccess::class)->allowed($request, $board), 403, 'Informe o código pelo formulário de entrada.');
        $this->rememberCurrentSession($request, $board->session_code);
        return response()->json(['ok' => true]);
    }

    private function rememberCurrentSession(Request $request, string $sessionCode): void
    {
        $userId = $request->session()->get('user.id');
        if ($userId) {
            User::whereKey($userId)->update(['current_session_code' => $sessionCode]);
        }
    }
}
