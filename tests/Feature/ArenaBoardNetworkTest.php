<?php

namespace Tests\Feature;

use App\Models\ArenaBoard;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ArenaBoardNetworkTest extends TestCase
{
    use RefreshDatabase;

    private User $frost;
    private User $fernando;
    private ArenaBoard $board;

    protected function setUp(): void
    {
        parent::setUp();
        $this->frost = User::factory()->create(['name' => 'Frost Salazar']);
        $this->fernando = User::factory()->create(['name' => 'Fernando']);
        $this->board = ArenaBoard::create(['session_code' => 'ARENA-REDE',
            'public_id' => (string) \Illuminate\Support\Str::uuid(), 'name' => 'Mesa teste', 'mode' => 'code',
            'master_user_id' => $this->frost->id, 'state' => ArenaBoard::emptyState()]);
    }

    private function account(User $user, string $room = 'ARENA-REDE'): static
    {
        return $this->withSession(['user' => ['id' => $user->id, 'name' => $user->name],
            'arena' => ['admissions' => $room === 'ARENA-REDE' ? [$this->board->id => $user->id] : [], 'owner' => 'pc-'.$user->id, 'rooms' => [$room => 'master']]]);
    }

    private function token(string $id): array
    {
        return ['id' => $id, 'name' => $id, 'sourceType' => 'personagem', 'sourceId' => '1',
            'x' => 4, 'y' => 4, 'tokenSize' => 1, 'movable' => true, 'inUse' => true, 'inInitiative' => true];
    }

    private function act(User $user, array $command)
    {
        $board = $this->board->fresh();
        return $this->account($user)->postJson('/arena/board', array_replace([
            'session_code' => 'ARENA-REDE', 'version' => $board->version,
            'turnNumber' => $board->state['turnNumber'],
        ], $command));
    }

    private function prepare(): void
    {
        $this->act($this->frost, ['action' => 'upsert', 'entity' => $this->token('frost')])->assertOk();
        $this->act($this->frost, ['action' => 'upsert', 'entity' => $this->token('fernando')])->assertOk();
        $this->act($this->frost, ['action' => 'assign', 'id' => 'frost', 'ownerUserId' => $this->frost->id])->assertOk();
        $this->act($this->frost, ['action' => 'assign', 'id' => 'fernando', 'ownerUserId' => $this->fernando->id])->assertOk();
    }

    public function test_movimento_e_turno_compartilhados_com_bloqueio_no_servidor(): void
    {
        $this->prepare();
        $this->act($this->frost, ['action' => 'move', 'id' => 'frost', 'x' => 8, 'y' => 6])->assertOk();
        $this->account($this->fernando)->getJson('/arena/board?session_code=ARENA-REDE')
            ->assertOk()->assertJsonPath('state.entities.frost.x', 8)->assertJsonPath('state.activeId', 'frost');
        // Nem mesmo o parâmetro de papel na sessão transforma outro usuário em mestre.
        $this->act($this->fernando, ['action' => 'move', 'id' => 'frost', 'x' => 9, 'y' => 6])->assertForbidden();
        $this->act($this->fernando, ['action' => 'move', 'id' => 'fernando', 'x' => 9, 'y' => 6])->assertForbidden();
        $this->act($this->fernando, ['action' => 'turn', 'direction' => 1])->assertForbidden();
        $this->act($this->frost, ['action' => 'turn', 'direction' => 1])->assertOk()->assertJsonPath('state.activeId', 'fernando');
        $this->act($this->fernando, ['action' => 'move', 'id' => 'fernando', 'x' => 9, 'y' => 6])->assertOk();
        $this->act($this->fernando, ['action' => 'turn', 'id' => 'frost'])->assertForbidden();
        $this->act($this->fernando, ['action' => 'turn', 'direction' => 1])->assertOk()->assertJsonPath('state.activeId', 'frost');
        $this->act($this->fernando, ['action' => 'move', 'id' => 'fernando', 'x' => 10, 'y' => 6])->assertForbidden();
    }

    public function test_versoes_e_turnos_antigos_nao_sobrescrevem_estado_e_reentrada_nao_reseta(): void
    {
        $this->prepare();
        $old = $this->board->fresh();
        $this->act($this->frost, ['action' => 'move', 'id' => 'frost', 'x' => 7, 'y' => 6])->assertOk();
        $this->act($this->frost, ['action' => 'move', 'id' => 'frost', 'x' => 10, 'y' => 6, 'version' => $old->version])->assertConflict()
            ->assertJsonPath('state.entities.frost.x', 7);
        $this->act($this->frost, ['action' => 'turn', 'direction' => 1])->assertOk();
        $this->act($this->frost, ['action' => 'move', 'id' => 'frost', 'x' => 10, 'y' => 6, 'turnNumber' => 1])->assertConflict();
        $this->act($this->frost, ['action' => 'initialize', 'entities' => []])->assertOk()->assertJsonCount(2, 'state.entities');
        $version = $this->board->fresh()->version;
        $this->account($this->fernando)->getJson('/arena/board?session_code=ARENA-REDE&since='.$version)
            ->assertOk()->assertJsonPath('unchanged', true);
    }

    public function test_permissoes_mapa_atribuicao_remocao_e_isolamento(): void
    {
        $this->prepare();
        $this->act($this->fernando, ['action' => 'assign', 'id' => 'frost', 'ownerUserId' => $this->fernando->id])->assertForbidden();
        $this->act($this->fernando, ['action' => 'remove', 'id' => 'frost'])->assertForbidden();
        $this->act($this->fernando, ['action' => 'upsert', 'entity' => $this->token('frost')])->assertForbidden();
        $map = ['src' => '/images/map.jpg', 'name' => 'Novo mapa', 'size' => 1000, 'grid' => 50];
        $this->act($this->fernando, ['action' => 'map', 'map' => $map])->assertForbidden();
        $this->act($this->frost, ['action' => 'map', 'map' => $map])->assertOk()->assertJsonPath('state.map.size', 1000);
        $map['src'] = 'blob:http://192.168.0.197/imagem-local';
        $this->act($this->frost, ['action' => 'map', 'map' => $map])->assertUnprocessable();
        $this->act($this->frost, ['action' => 'move', 'id' => 'frost', 'x' => 220, 'y' => 220])->assertOk()
            ->assertJsonPath('state.entities.frost.x', 20);
        $this->account($this->fernando, 'OUTRA-SALA')->getJson('/arena/board?session_code=ARENA-REDE')->assertForbidden();
        $this->act($this->frost, ['action' => 'remove', 'id' => 'frost'])->assertOk()->assertJsonPath('state.activeId', 'fernando');
        $this->flushSession();
        $this->getJson('/arena/board?session_code=ARENA-REDE')->assertUnauthorized();
    }
    public function test_reabrir_com_role_master_na_url_nao_toma_controle_da_mesa(): void
    {
        $this->account($this->fernando)->get('/arena?role=master&sessionCode=ARENA-REDE')
            ->assertOk()->assertViewHas('role', 'player');
        $this->assertSame($this->frost->id, $this->board->fresh()->master_user_id);
    }

}
