<?php

namespace Tests\Feature;

use App\Models\ArenaBoard;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ArenaRoomRelationsTest extends TestCase
{
    use RefreshDatabase;

    public function test_sala_mapa_personagem_e_vinculo_do_jogador_persistem_por_id(): void
    {
        $master = User::factory()->create(['name' => 'Fernando']);
        $player = User::factory()->create(['name' => 'Frost']);
        $other = User::factory()->create();
        $room = $this->withSession(['user' => ['id' => $master->id]])->postJson('/arena/rooms',
            ['name' => 'Ravina dos Uivantes', 'mode' => 'code'])->assertCreated()->json('room');
        $board = ArenaBoard::firstOrFail();
        $this->assertDatabaseHas('arena_room_members', ['arena_board_id' => $board->id, 'user_id' => $master->id, 'role' => 'master']);
        $this->postJson('/arena/board', ['session_code' => $room['code'], 'version' => 0, 'action' => 'map',
            'map' => ['src' => '/images/mapa.jpg', 'name' => 'Masmorra', 'size' => 820, 'grid' => 50]])->assertOk();
        $settings = json_decode(DB::table('arena_room_maps')->where('arena_board_id', $board->id)->value('settings'), true);
        $this->assertSame('/images/mapa.jpg', $settings['src']);
        $entity = ['id' => 'thor', 'name' => 'Thor', 'sourceType' => 'personagem', 'sourceId' => '42', 'sourceOrigin' => 'manual',
            'enemyType' => 'player', 'x' => 2, 'y' => 2, 'tokenSize' => 1, 'movable' => true, 'inUse' => true, 'inInitiative' => true,
            'sourceSheet' => ['nome' => 'Thor', 'classe' => 'Guerreiro', 'background' => 'Origem de Thor']];
        $this->postJson('/arena/board', ['session_code' => $room['code'], 'version' => 1, 'action' => 'upsert', 'entity' => $entity])->assertOk();
        $this->assertDatabaseHas('arena_room_characters', ['arena_board_id' => $board->id, 'entity_id' => 'thor', 'player_user_id' => null]);
        $this->flushSession();
        $this->withSession(['user' => ['id' => $player->id]])->getJson('/arena/rooms/characters?room_id='.$room['id'])->assertForbidden();
        $this->postJson('/arena/rooms/join', ['code' => $room['code']])->assertOk()->assertJsonPath('characters.0.id', 'token-thor');
        $this->assertDatabaseHas('arena_room_members', ['arena_board_id' => $board->id, 'user_id' => $player->id, 'role' => 'player']);
        $this->postJson('/arena/rooms/character', ['room_id' => $room['id'], 'character' => 'token-thor'])->assertOk();
        $characterId = DB::table('arena_room_characters')->where('arena_board_id', $board->id)->where('entity_id', 'thor')->value('id');
        $this->assertDatabaseHas('arena_room_characters', ['id' => $characterId, 'player_user_id' => $player->id]);
        $this->assertDatabaseHas('arena_character_selections', ['arena_board_id' => $board->id, 'user_id' => $player->id,
            'arena_room_character_id' => $characterId]);
        // Outra sessão PHP da mesma conta recupera a participação e a ficha pelo banco.
        $this->flushSession();
        $this->withSession(['user' => ['id' => $player->id]])->get('/sessao?room='.$room['id'])->assertOk()->assertViewHas('resumeRoom');
        $this->get('/arena?sessionCode='.$room['code'])->assertOk();
        $this->getJson('/arena/ficha-pessoal/dados?room='.$room['id'])->assertOk()
            ->assertJsonPath('sheet.name', 'Thor')->assertJsonPath('sheet.source.background', 'Origem de Thor');
        $this->flushSession();
        $this->withSession(['user' => ['id' => $other->id]])->postJson('/arena/rooms/join', ['code' => $room['code']])->assertOk()
            ->assertJsonCount(0, 'characters');
        $this->postJson('/arena/rooms/character', ['room_id' => $room['id'], 'character' => 'token-thor'])->assertUnprocessable();
        // Remover do mapa remove o registro da sala e anula a referência da seleção.
        $this->withSession(['user' => ['id' => $master->id]])->postJson('/arena/board',
            ['session_code' => $room['code'], 'version' => 3, 'action' => 'remove', 'id' => 'thor'])->assertOk();
        $this->assertDatabaseMissing('arena_room_characters', ['id' => $characterId]);
        $this->assertDatabaseHas('arena_character_selections', ['user_id' => $player->id, 'arena_room_character_id' => null]);
    }
    public function test_migracao_importa_sala_mapa_e_atribuicoes_antigas(): void
    {
        $migration = require database_path('migrations/2026_10_23_150000_create_arena_room_relations.php');
        $migration->down();
        $master = User::factory()->create();
        $player = User::factory()->create();
        $state = ArenaBoard::emptyState();
        $state['map']['name'] = 'Mapa antigo';
        $state['entities']['legado'] = ['id' => 'legado', 'name' => 'Thor antigo',
            'sourceType' => 'personagem', 'enemyType' => 'player', 'ownerUserId' => $player->id];
        $board = ArenaBoard::create(['public_id' => (string) \Illuminate\Support\Str::uuid(),
            'session_code' => 'MIGRACAO', 'master_user_id' => $master->id, 'name' => 'Antiga', 'mode' => 'code', 'state' => $state]);
        DB::table('arena_character_selections')->insert(['arena_board_id' => $board->id, 'user_id' => $player->id,
            'selection_key' => 'token-legado', 'created_at' => now(), 'updated_at' => now()]);
        $migration->up();
        $this->assertDatabaseHas('arena_room_members', ['arena_board_id' => $board->id, 'user_id' => $master->id, 'role' => 'master']);
        $this->assertDatabaseHas('arena_room_members', ['arena_board_id' => $board->id, 'user_id' => $player->id, 'role' => 'player']);
        $character = DB::table('arena_room_characters')->where('arena_board_id', $board->id)->first();
        $this->assertSame($player->id, $character->player_user_id);
        $this->assertDatabaseHas('arena_character_selections', ['user_id' => $player->id, 'arena_room_character_id' => $character->id]);
        $settings = json_decode(DB::table('arena_room_maps')->where('arena_board_id', $board->id)->value('settings'), true);
        $this->assertSame('Mapa antigo', $settings['name']);
    }

}
