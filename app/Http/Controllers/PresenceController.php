<?php

namespace App\Http\Controllers;

use App\Models\OnlinePlayer;
use App\Models\ArenaBoard;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\User;

class PresenceController extends Controller
{
    // Margem para latência e redução de frequência de abas em segundo plano.
    private const ONLINE_WINDOW_SECONDS = 90;

    private function context(Request $request, string $code): array
    {
        $board = ArenaBoard::where('session_code', $code)->firstOrFail();
        abort_unless(app(\App\Services\ArenaAccess::class)->allowed($request, $board), 403, 'Informe o código da sessão para entrar.');
        $rooms = $request->session()->get('arena.rooms', []);
        $owner = $request->session()->get('arena.owner');
        abort_unless($owner && isset($rooms[$code]), 409, 'Abra novamente a arena para recuperar a sessão.');

        return [hash('sha256', $owner), $board->master_user_id === (int) $request->session()->get('user.id') ? 'master' : 'player'];
    }

    /** Salas reais: a presença é compartilhada pelo banco do servidor. */
    public function rooms(): JsonResponse
    {
        $rooms = ArenaBoard::query()->where('mode', 'code')->whereNotNull('public_id')->orderByDesc('id')->get()
            ->map(function (ArenaBoard $board): array {
                $members = OnlinePlayer::where('session_code', $board->session_code)
                    ->where('last_seen_at', '>=', now()->subSeconds(self::ONLINE_WINDOW_SECONDS))->get();
                return ['id' => $board->public_id, 'name' => $board->name, 'number' => '#'.$board->id,
                    'requires_code' => true, 'players' => $members->unique(fn ($p) => $p->user_id
                        ? 'user:'.$p->user_id : 'guest:'.$p->client_id)->count()];
            })->values();

        return response()->json(['rooms' => $rooms])->header('Cache-Control', 'no-store');
    }

    public function heartbeat(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'client_id' => ['required', 'uuid'],
            'session_code' => ['required', 'string', 'min:2', 'max:50', 'regex:/^[A-Za-z0-9_-]+$/'],
            'name' => ['nullable', 'string', 'min:2', 'max:50'],
        ]);
        $code = strtoupper($validated['session_code']);
        [$owner, $role] = $this->context($request, $code);
        $now = now();
        // A conta vem da sessão PHP. O nome enviado é apenas um apelido de exibição.
        $name = trim($validated['name'] ?? '') ?: $request->session()->get('user.name', 'Visitante');
        $values = [
            'session_code' => $code,
            'name' => Str::limit($name, 50, ''),
            'role' => $role === 'master' ? 'mestre' : 'jogador',
            'user_id' => $request->session()->get('user.id'),
            'owner_key' => $owner,
            'last_seen_at' => $now,
        ];
        // createOrFirst trata duas primeiras requisições concorrentes pelo índice único.
        $player = OnlinePlayer::query()->firstOrCreate(['client_id' => $validated['client_id']], $values);
        abort_unless($player->owner_key === $owner && $player->session_code === $code, 403, 'Identificador de presença pertence a outra conexão.');
        $player->update($values);
        OnlinePlayer::query()->where('last_seen_at', '<', $now->copy()->subMinutes(10))->delete();

        $players = OnlinePlayer::query()
            ->where('session_code', $code)
            ->where('last_seen_at', '>=', $now->copy()->subSeconds(self::ONLINE_WINDOW_SECONDS))
            ->whereNotNull('owner_key')
            ->with('user:id,name')
            ->orderByDesc('last_seen_at')->orderByDesc('id')->get()
            // Uma conta com várias abas/dispositivos aparece uma vez nesta mesa.
            ->unique(fn (OnlinePlayer $p) => $p->user_id ? 'user:'.$p->user_id : 'guest:'.$p->client_id)
            ->sortBy(fn (OnlinePlayer $p) => ($p->role === 'mestre' ? '0' : '1').$p->name)
            ->map(fn (OnlinePlayer $p): array => [
                'client_id' => $p->client_id,
                'user_id' => $p->user_id,
                'name' => $p->name,
                'account_name' => $p->user?->name,
                'role' => $p->role,
                'status' => 'online',
                'last_seen_at' => $p->last_seen_at?->toIso8601String(),
            ])->values();

        return response()->json(['ok' => true, 'count' => $players->count(), 'players' => $players])
            ->header('Cache-Control', 'no-store');
    }

    public function leave(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'client_id' => ['required', 'uuid'],
            'session_code' => ['required', 'string', 'min:2', 'max:50', 'regex:/^[A-Za-z0-9_-]+$/'],
        ]);
        $code = strtoupper($validated['session_code']);
        [$owner] = $this->context($request, $code);
        OnlinePlayer::query()->where('client_id', $validated['client_id'])
            ->where('session_code', $code)->where('owner_key', $owner)->delete();

        $userId = $request->session()->get('user.id');
        if ($userId && User::whereKey($userId)->where('current_session_code', $code)->exists()) {
            $hasAnotherPresence = OnlinePlayer::query()
                ->where('user_id', $userId)
                ->where('session_code', $code)
                ->where('last_seen_at', '>=', now()->subSeconds(self::ONLINE_WINDOW_SECONDS))
                ->exists();

            if (!$hasAnotherPresence) {
                User::whereKey($userId)->update(['current_session_code' => null]);
            }
        }

        return response()->json(['ok' => true]);
    }
}
