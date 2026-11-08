<?php

namespace Tests\Feature;

use App\Models\ArenaBoard;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ArenaRoomAccessTest extends TestCase
{
    use RefreshDatabase;

    private function userSession(User $user): array
    {
        return ['user' => ['id' => $user->id, 'name' => $user->name], 'arena' => []];
    }

    public function test_criacao_grid_vazio_e_codigo_secreto_nao_aparece_na_lista(): void
    {
        $master = User::factory()->create();
        $created = $this->withSession($this->userSession($master))->postJson('/arena/rooms', ['name' => 'Campanha de Frost', 'mode' => 'code'])
            ->assertCreated();
        $code = $created->json('room.code');
        $id = $created->json('room.id');
        $board = ArenaBoard::firstOrFail();
        $this->assertSame([], $board->state['entities']);
        $this->assertSame([], $board->state['order']);
        $this->assertSame('', $board->state['map']['src']);
        $this->assertTrue($board->state['initialized']);
        $this->get('/arena?sessionCode='.$code)->assertOk()->assertDontSee('data-id="personagem-1"', false)
            ->assertSee('id="map-image"', false)->assertDontSee('id="map-image" src=', false);
        $this->flushSession();
        $list = $this->getJson('/presenca/salas')->assertOk()->assertJsonPath('rooms.0.id', $id)
            ->assertJsonPath('rooms.0.name', 'Campanha de Frost')->assertJsonMissingPath('rooms.0.code');
        $this->assertStringNotContainsString($code, $list->getContent());
    }

    public function test_conhecer_id_ou_url_nao_libera_acesso_e_somente_codigo_correto_autoriza(): void
    {
        $master = User::factory()->create();
        $player = User::factory()->create();
        $created = $this->withSession($this->userSession($master))->postJson('/arena/rooms', ['name' => 'Protegida', 'mode' => 'code']);
        $code = $created->json('room.code'); $id = $created->json('room.id');
        $this->withSession($this->userSession($player))->get('/arena?role=master&sessionCode='.$code)->assertRedirect('/sessao');
        $this->getJson('/arena/board?session_code='.$code)->assertForbidden();
        $this->postJson('/arena/session-code', ['session_code' => $code])->assertForbidden();
        $this->postJson('/arena/rooms/character', ['room_id' => $id, 'character' => null])->assertForbidden();
        $this->postJson('/arena/rooms/join', ['room_id' => $id, 'code' => 'CODIGO-ERRADO'])->assertUnprocessable();
        $this->getJson('/arena/board?session_code='.$code)->assertForbidden();
        $this->postJson('/arena/rooms/join', ['room_id' => $id, 'code' => strtolower($code)])->assertOk()
            ->assertJsonPath('room.id', $id)->assertJsonCount(0, 'characters');
        $this->get('/arena?role=master&sessionCode='.$code)->assertOk()->assertViewHas('role', 'player');
        $this->getJson('/arena/board?session_code='.$code)->assertOk();
        $this->postJson('/arena/rooms/character', ['room_id' => $id, 'character' => null])->assertOk();
        $this->postJson('/arena/rooms/character', ['room_id' => $id, 'character' => 'token-inimigo'])->assertUnprocessable();
        // Trocar de conta na mesma sessão não herda a autorização da conta anterior.
        $third = User::factory()->create();
        $this->withSession(['user' => ['id' => $third->id, 'name' => $third->name]])->getJson('/arena/board?session_code='.$code)->assertForbidden();
    }

    public function test_codigo_de_outra_sala_nao_serve_e_sala_individual_nao_aceita_outro_jogador(): void
    {
        $master = User::factory()->create(); $player = User::factory()->create();
        $a = $this->withSession($this->userSession($master))->postJson('/arena/rooms', ['name' => 'A', 'mode' => 'code'])->json('room');
        $b = $this->postJson('/arena/rooms', ['name' => 'B', 'mode' => 'code'])->json('room');
        $solo = $this->postJson('/arena/rooms', ['name' => 'Solo', 'mode' => 'alone'])->json('room');
        $this->withSession($this->userSession($player))->postJson('/arena/rooms/join', ['room_id' => $a['id'], 'code' => $b['code']])->assertUnprocessable();
        $this->postJson('/arena/rooms/join', ['code' => $solo['code']])->assertForbidden();
        $this->getJson('/presenca/salas')->assertJsonCount(2, 'rooms');
    }

    public function test_inimigo_nao_pode_ser_atribuido_como_personagem_nem_movido_por_jogador(): void
    {
        $master = User::factory()->create(); $player = User::factory()->create();
        $room = $this->withSession($this->userSession($master))->postJson('/arena/rooms', ['name' => 'Combate', 'mode' => 'code'])->json('room');
        $board = ArenaBoard::firstOrFail();
        $enemy = ['id' => 'inimigo', 'name' => 'Aranha', 'sourceType' => 'criatura', 'sourceId' => '1', 'enemyType' => 'normal',
            'x' => 2, 'y' => 2, 'tokenSize' => 1, 'movable' => true, 'inUse' => true, 'inInitiative' => true];
        $this->postJson('/arena/board', ['session_code' => $room['code'], 'version' => 0, 'action' => 'upsert', 'entity' => $enemy])->assertOk();
        $this->postJson('/arena/board', ['session_code' => $room['code'], 'version' => 1, 'action' => 'assign',
            'id' => 'inimigo', 'ownerUserId' => $player->id])->assertUnprocessable();
        // Mesmo um estado legado com dono incorreto não torna criatura jogável.
        $state = $board->fresh()->state; $state['entities']['inimigo']['ownerUserId'] = $player->id;
        $board->update(['state' => $state]);
        $this->withSession($this->userSession($player))->postJson('/arena/rooms/join', ['code' => $room['code']])->assertOk()->assertJsonCount(0, 'characters');
        $this->postJson('/arena/board', ['session_code' => $room['code'], 'version' => 1, 'turnNumber' => 1,
            'action' => 'move', 'id' => 'inimigo', 'x' => 4, 'y' => 4])->assertForbidden();
    }
    public function test_somente_fichas_proprias_e_personagens_atribuidos_sao_oferecidos(): void
    {
        $master = User::factory()->create(); $player = User::factory()->create();
        $own = \App\Models\Personagem::create(['nome' => 'Personagem de Fernando', 'user_id' => $player->id, 'classe' => 'Guerreiro', 'nivel' => 2]);
        $other = \App\Models\Personagem::create(['nome' => 'Personagem privado do mestre', 'user_id' => $master->id]);
        $room = $this->withSession($this->userSession($master))->postJson('/arena/rooms', ['name' => 'Personagens', 'mode' => 'code'])->json('room');
        $this->withSession($this->userSession($player))->postJson('/arena/rooms/join', ['code' => $room['code']])
            ->assertOk()->assertJsonCount(1, 'characters')->assertJsonPath('characters.0.id', 'sheet-'.$own->id);
        $this->postJson('/arena/rooms/character', ['room_id' => $room['id'], 'character' => 'sheet-'.$own->id])->assertOk();
        $this->postJson('/arena/rooms/character', ['room_id' => $room['id'], 'character' => 'sheet-'.$other->id])->assertUnprocessable();
    }

    public function test_personagem_livre_pode_ser_escolhido_e_fica_reservado(): void
    {
        $master = User::factory()->create();
        $player = User::factory()->create();
        $other = User::factory()->create();
        $room = $this->withSession($this->userSession($master))->postJson('/arena/rooms',
            ['name' => 'Mesa', 'mode' => 'code'])->json('room');
        $board = ArenaBoard::firstOrFail();
        $state = $board->state;
        $state['entities']['heroi'] = ['id' => 'heroi', 'name' => 'Herói',
            'sourceType' => 'personagem', 'enemyType' => 'player', 'ownerUserId' => null];
        $board->update(['state' => $state]);
        $this->withSession($this->userSession($player))->postJson('/arena/rooms/join', ['code' => $room['code']])
            ->assertOk()->assertJsonPath('characters.0.id', 'token-heroi');
        // Entrar sem escolher não deve assumir automaticamente um personagem livre.
        $this->get('/arena?sessionCode='.$room['code'])->assertOk();
        $this->assertNull($board->fresh()->state['entities']['heroi']['ownerUserId']);
        $this->postJson('/arena/rooms/character', ['room_id' => $room['id'], 'character' => 'token-heroi'])->assertOk();
        $this->assertSame($player->id, $board->fresh()->state['entities']['heroi']['ownerUserId']);
        $this->get('/sessao?room='.$room['id'])->assertOk()->assertViewHas('resumeRoom',
            fn ($data) => $data['room']['id'] === $room['id']);
        $this->withSession($this->userSession($other))->postJson('/arena/rooms/join', ['code' => $room['code']])
            ->assertOk()->assertJsonCount(0, 'characters');
        $this->postJson('/arena/rooms/character', ['room_id' => $room['id'], 'character' => 'token-heroi'])
            ->assertUnprocessable();
        // Uma chamada direta ao serviço também não pode roubar o personagem.
        $request = \Illuminate\Http\Request::create('/');
        $request->setLaravelSession($this->app['session.store']);
        $this->expectException(\Symfony\Component\HttpKernel\Exception\HttpException::class);
        app(\App\Services\ArenaPersonalSheets::class)->select($request, $board->fresh(), ['id' => 'token-heroi']);
    }

}
