<?php

namespace Tests\Feature;

use App\Models\ArenaBoard;
use App\Models\ArenaPersonalSheet;
use App\Models\Personagem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class ArenaPersonalSheetTest extends TestCase
{
    use RefreshDatabase;

    private User $master;
    private User $frost;
    private User $fernando;
    private ArenaBoard $board;
    private Personagem $thor;
    private Personagem $legolas;

    protected function setUp(): void
    {
        parent::setUp();
        $this->master = User::factory()->create(['name' => 'Mestre']);
        $this->frost = User::factory()->create(['name' => 'Frost Salazar']);
        $this->fernando = User::factory()->create(['name' => 'Fernando']);
        $this->board = ArenaBoard::create(['session_code' => 'ARENA-FICHAS', 'public_id' => (string) Str::uuid(),
            'name' => 'Campanha', 'mode' => 'code', 'master_user_id' => $this->master->id, 'state' => ArenaBoard::emptyState()]);
        $this->thor = $this->character($this->frost, 'Thor', 'Guerreiro', 18, 10);
        $this->legolas = $this->character($this->fernando, 'Legolas', 'Arqueiro', 10, 19);
    }

    private function character(User $user, string $name, string $class, int $str, int $dex): Personagem
    {
        return Personagem::create(['user_id' => $user->id, 'nome' => $name, 'classe' => $class, 'raca' => 'Humano', 'nivel' => 5,
            'forca' => $str, 'destreza' => $dex, 'constituicao' => 14, 'inteligencia' => 12, 'sabedoria' => 10, 'carisma' => 11,
            'pontos_vida_atual' => 35, 'pontos_vida_max' => 50, 'classe_armadura' => 16, 'iniciativa' => 2,
            'experiencia' => '2000', 'background' => 'História privada de '.$name,
            'magias_conhecidas' => 'Luz de '.$name, 'slots_magia' => json_encode(['1' => ['total' => 2, 'used' => 0]]),
            'habilidades_ativas' => 'Técnica de '.$name, 'moedas' => '35 PO', 'recursos' => 'Recurso de '.$name,
            'equipamentos_basicos' => json_encode([['nome' => 'Arma de '.$name, 'peso' => 3, 'quantidade' => 1]]),
            'itens_utilizaveis' => json_encode([['nome' => 'Poção de Cura', 'tipo' => 'Consumable', 'quantidade' => 3]])]);
    }

    private function account(User $user, ?ArenaBoard $board = null): static
    {
        $board ??= $this->board;
        return $this->withSession(['user' => ['id' => $user->id, 'name' => $user->name],
            'arena' => ['active_board' => $board->id, 'owner' => 'pc-'.$user->id,
                'admissions' => [$board->id => $user->id], 'rooms' => [$board->session_code => $board->master_user_id === $user->id ? 'master' : 'player']]]);
    }

    private function choose(User $user, Personagem $character): array
    {
        $this->account($user)->postJson('/arena/rooms/character', ['room_id' => $this->board->public_id, 'character' => 'sheet-'.$character->id])->assertOk();
        return $this->getJson('/arena/ficha-pessoal/dados?room='.$this->board->public_id)->assertOk()->json('sheet');
    }

    private function action(array $sheet, string $action, array $data = [])
    {
        return $this->postJson('/arena/ficha-pessoal/acoes?room='.$this->board->public_id, array_merge([
            'sheet_id' => $sheet['id'], 'version' => $sheet['version'], 'action' => $action], $data));
    }

    public function test_frost_recebe_thor_e_fernando_recebe_legolas_com_todos_os_dados(): void
    {
        $a = $this->choose($this->frost, $this->thor);
        $this->assertSame('Thor', $a['name']); $this->assertSame('Guerreiro', $a['class']);
        $this->assertSame(18, $a['attrs']['FOR']);
        $this->assertSame('História privada de Thor', $a['source']['background']);
        $this->assertSame('Luz de Thor', $a['source']['magias_conhecidas']);
        $this->get('/arena/ficha-pessoal?room='.$this->board->public_id)->assertOk()->assertSee('Ficha pessoal — Thor')->assertDontSee('Bolinha Salazar');
        $b = $this->choose($this->fernando, $this->legolas);
        $this->assertSame('Legolas', $b['name']); $this->assertSame(19, $b['attrs']['DES']);
        $this->assertStringNotContainsString('História privada de Thor', json_encode($b));
        $this->account($this->frost)->getJson('/arena/ficha-pessoal/dados?room='.$this->board->public_id)->assertJsonPath('sheet.name', 'Thor');
    }

    public function test_inventario_notas_e_espacos_persistem_sem_alterar_biblioteca(): void
    {
        $sheet = $this->choose($this->frost, $this->thor);
        $weapon = $sheet['state']['items'][0]['id']; $potion = $sheet['state']['items'][1]['id'];
        $sheet = $this->action($sheet, 'store', ['item_id' => $weapon])->assertOk()->assertJsonPath('sheet.state.items.0.equipped', false)->json('sheet');
        $sheet = $this->action($sheet, 'equip', ['item_id' => $weapon])->assertOk()->assertJsonPath('sheet.state.items.0.equipped', true)->json('sheet');
        $old = $sheet;
        $sheet = $this->action($sheet, 'consume', ['item_id' => $potion])->assertOk()->assertJsonPath('sheet.state.items.1.quantity', 2)->json('sheet');
        $this->action($old, 'consume', ['item_id' => $potion])->assertConflict();
        $sheet = $this->action($sheet, 'notes', ['notes' => 'Notas de Thor', 'traits' => 'Leal'])->assertOk()->json('sheet');
        $sheet = $this->action($sheet, 'slot', ['level' => 1])->assertOk()->assertJsonPath('sheet.state.slots.0.used', 1)->json('sheet');
        $this->account($this->frost)->getJson('/arena/ficha-pessoal/dados?room='.$this->board->public_id)
            ->assertOk()->assertJsonPath('sheet.state.notes', 'Notas de Thor')->assertJsonPath('sheet.state.items.1.quantity', 2);
        $this->assertSame(3, json_decode($this->thor->fresh()->itens_utilizaveis, true)[0]['quantidade']);
        $other = $this->choose($this->fernando, $this->legolas);
        $this->assertSame('', $other['state']['notes']); $this->assertSame(3, $other['state']['items'][1]['quantity']);
        $this->action($sheet, 'consume', ['item_id' => $potion])->assertConflict();
    }

    public function test_mestre_sem_icone_ou_rota_pessoal_e_outra_sala_sem_acesso(): void
    {
        $this->account($this->master)->get('/arena?sessionCode='.$this->board->session_code)->assertOk()->assertDontSee('profile-icon-btn');
        $this->get('/arena/ficha-pessoal?room='.$this->board->public_id)->assertForbidden();
        $this->getJson('/arena/ficha-pessoal/dados?room='.$this->board->public_id)->assertForbidden();
        $this->account($this->frost)->postJson('/arena/rooms/character', ['room_id' => $this->board->public_id, 'character' => 'sheet-'.$this->legolas->id])->assertUnprocessable();
        $this->getJson('/arena/ficha-pessoal/dados?room='.$this->board->public_id)->assertOk()->assertJsonPath('sheet', null);
        $other = ArenaBoard::create(['public_id' => (string) Str::uuid(), 'session_code' => 'OUTRA', 'name' => 'Outra',
            'master_user_id' => $this->master->id, 'state' => ArenaBoard::emptyState()]);
        $this->getJson('/arena/ficha-pessoal/dados?room='.$other->public_id)->assertForbidden();
    }

    public function test_ficha_atribuida_importa_fonte_completa_sem_divulgar_notas_a_sala(): void
    {
        $entity = ['id' => 'manual-thor', 'name' => 'Thor do Mestre', 'sourceType' => 'personagem', 'sourceId' => '50', 'sourceOrigin' => 'manual',
            'x' => 2, 'y' => 2, 'tokenSize' => 1, 'inUse' => true, 'inInitiative' => true, 'movable' => true, 'enemyType' => 'player', 'hp' => 20, 'maxHp' => 40,
            'sourceSheet' => ['nome' => 'Thor do Mestre', 'classe' => 'Guerreiro', 'forca' => 17, 'background' => 'Origem particular', 'itens_chave' => 'Chave dourada']];
        $this->account($this->master)->postJson('/arena/board', ['session_code' => $this->board->session_code, 'action' => 'upsert', 'version' => 0, 'entity' => $entity])
            ->assertOk()->assertJsonMissingPath('state.personalSources');
        $this->postJson('/arena/board', ['session_code' => $this->board->session_code, 'action' => 'assign', 'version' => 1, 'id' => 'manual-thor', 'ownerUserId' => $this->frost->id])->assertOk();
        $this->account($this->frost)->postJson('/arena/rooms/character', ['room_id' => $this->board->public_id, 'character' => 'token-manual-thor'])->assertOk();
        $sheet = $this->getJson('/arena/ficha-pessoal/dados?room='.$this->board->public_id)->assertOk()
            ->assertJsonPath('sheet.source.background', 'Origem particular')->assertJsonPath('sheet.state.items.0.name', 'Chave dourada')->json('sheet');
        $this->action($sheet, 'hp', ['value' => 12])->assertOk()->assertJsonPath('sheet.state.hp', 12);
        $this->account($this->fernando)->getJson('/arena/board?session_code='.$this->board->session_code)->assertOk()
            ->assertJsonPath('state.entities.manual-thor.hp', 12)->assertJsonMissingPath('state.personalSources');
        $this->account($this->master)->postJson('/arena/board', ['session_code' => $this->board->session_code, 'action' => 'assign', 'version' => 3, 'id' => 'manual-thor', 'ownerUserId' => $this->fernando->id])->assertOk();
        $this->account($this->frost)->getJson('/arena/ficha-pessoal/dados?room='.$this->board->public_id)->assertOk()->assertJsonPath('sheet', null);
    }

    public function test_reselecionar_preserva_estado_e_outra_sala_tem_inventario_separado(): void
    {
        $sheet = $this->choose($this->frost, $this->thor);
        $sheet = $this->action($sheet, 'notes', ['notes' => 'Sala A'])->assertOk()->json('sheet');
        $otherCharacter = $this->character($this->frost, 'Outro', 'Mago', 9, 11);
        $this->choose($this->frost, $otherCharacter);
        $again = $this->choose($this->frost, $this->thor);
        $this->assertSame($sheet['id'], $again['id']); $this->assertSame('Sala A', $again['state']['notes']);
        $other = ArenaBoard::create(['public_id' => (string) Str::uuid(), 'session_code' => 'SALA-B', 'name' => 'B', 'master_user_id' => $this->master->id, 'state' => ArenaBoard::emptyState()]);
        $this->account($this->frost, $other)->postJson('/arena/rooms/character', ['room_id' => $other->public_id, 'character' => 'sheet-'.$this->thor->id])->assertOk();
        $this->getJson('/arena/ficha-pessoal/dados?room='.$other->public_id)->assertOk()->assertJsonPath('sheet.state.notes', '');
        $this->assertSame(3, ArenaPersonalSheet::count());
    }
    public function test_quem_aguarda_mestre_recebe_unico_personagem_atribuido_sem_ficha_ficticia(): void
    {
        $this->account($this->frost)->postJson('/arena/rooms/character', ['room_id' => $this->board->public_id, 'character' => null])->assertOk();
        $this->getJson('/arena/ficha-pessoal/dados?room='.$this->board->public_id)->assertOk()->assertJsonPath('sheet', null);
        $state = $this->board->state;
        $state['entities']['aliado'] = ['id' => 'aliado', 'name' => 'Thor atribuído', 'sourceType' => 'personagem',
            'enemyType' => 'player', 'ownerUserId' => $this->frost->id, 'class' => 'Guerreiro', 'attrs' => ['FOR' => 18]];
        $this->board->update(['state' => $state]);
        $this->getJson('/arena/ficha-pessoal/dados?room='.$this->board->public_id)->assertOk()
            ->assertJsonPath('sheet.name', 'Thor atribuído')->assertJsonPath('sheet.version', 0)->assertJsonPath('sheet.attrs.FOR', 18);
        $this->account($this->fernando)->getJson('/arena/ficha-pessoal/dados?room='.$this->board->public_id)->assertOk()->assertJsonPath('sheet', null);
    }

}
