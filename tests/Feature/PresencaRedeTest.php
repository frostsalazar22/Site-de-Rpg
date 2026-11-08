<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\ArenaBoard;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class PresencaRedeTest extends TestCase
{
    use RefreshDatabase;

    private function connection(User $user, string $owner, string $room, string $role): array
    {
        return ['user' => ['id' => $user->id, 'name' => $user->name],
            'arena' => ['admissions' => [ArenaBoard::where('session_code', $room)->value('id') => $user->id], 'owner' => $owner, 'rooms' => [$room => $role]]];
    }

    public function test_contas_distintas_aparecem_na_mesma_mesa_e_outras_mesas_ficam_isoladas(): void
    {
        $frost = User::factory()->create(['name' => 'Frost Salazar']);
        $fernando = User::factory()->create(['name' => 'Fernando']);
        foreach (['ARENA-1234', 'OUTRA'] as $code) {
            ArenaBoard::create(['public_id' => (string) Str::uuid(), 'name' => $code, 'mode' => 'code',
                'session_code' => $code, 'master_user_id' => $frost->id, 'state' => ArenaBoard::emptyState()]);
        }
        $first = (string) Str::uuid();
        $second = (string) Str::uuid();
        $this->withSession($this->connection($frost, 'pc-frost', 'ARENA-1234', 'master'))
            ->postJson('/presenca/heartbeat', ['client_id' => $first, 'session_code' => 'arena-1234'])
            ->assertOk()->assertJsonPath('count', 1);
        $this->withSession($this->connection($fernando, 'pc-fernando', 'ARENA-1234', 'player'))
            ->postJson('/presenca/heartbeat', ['client_id' => $second, 'session_code' => 'ARENA-1234'])
            ->assertOk()->assertJsonPath('count', 2)
            ->assertJsonFragment(['account_name' => 'Frost Salazar'])
            ->assertJsonFragment(['account_name' => 'Fernando']);
        $this->getJson('/presenca/salas')->assertOk()
            ->assertJsonFragment(['players' => 2])->assertJsonMissingPath('rooms.0.code');
        $this->withSession($this->connection($fernando, 'pc-fernando', 'OUTRA', 'player'))
            ->postJson('/presenca/heartbeat', ['client_id' => (string) Str::uuid(), 'session_code' => 'OUTRA'])
            ->assertOk()->assertJsonPath('count', 1);
        $this->withSession($this->connection($frost, 'pc-frost', 'ARENA-1234', 'master'))
            ->postJson('/presenca/leave', ['client_id' => $second, 'session_code' => 'ARENA-1234'])->assertOk();
        $this->assertDatabaseHas('online_players', ['client_id' => $second]);
        $this->travel(91)->seconds();
        $this->getJson('/presenca/salas')->assertOk()->assertJsonPath('rooms.0.players', 0)->assertJsonPath('rooms.1.players', 0);
    }
}
