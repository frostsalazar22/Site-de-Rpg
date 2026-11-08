<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use App\Models\User;
use App\Models\Criatura;
use App\Models\Personagem;
use App\Models\Equipamento;
use App\Models\Magia;
use App\Models\Habilidade;
use App\Models\Cenario;

/**
 * Testes CRUD para todas as Fichas/Entidades
 * 
 * Cobertura completa:
 * - CREATE: Testar criação de fichas
 * - READ/VIEW: Testar visualização de fichas
 * - UPDATE/EDIT: Testar edição de fichas
 * - LIST: Testar listagem de fichas
 * - DELETE: Testar exclusão de fichas
 * 
 * Entidades testadas:
 * - Criatura
 * - Personagem
 * - Equipamento
 * - Magia
 * - Habilidade
 * - Cenário
 */
class CrudFichasTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Simula sessão de usuário autenticado
     */
    private function getUserSession(): array
    {
        return ['user' => ['id' => 1, 'name' => 'Usuário Teste', 'email' => 'teste@teste.com']];
    }

    /**
     * Cria um usuário para os testes
     */
    private function createUser(): User
    {
        return User::factory()->create([
            'id' => 1,
            'username' => 'usuario_teste',
        ]);
    }

    // ==========================================
    // TESTES DE CREATE - CRIATURA
    // ==========================================

    /**
     * Testa se página de criar criatura carrega corretamente
     */
    public function test_pagina_criar_criatura_carrega(): void
    {
        $this->createUser();
        
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.create', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('REGISTRAR NOVA CRIATURA');
    }

    /**
     * Testa se consegue criar uma criatura
     */
    public function test_criar_criatura_com_sucesso(): void
    {
        $this->createUser();
        
        $response = $this->withSession($this->getUserSession())
                         ->post(route('criaturas.store'), [
                             'nome' => 'Dragão Teste',
                             'tipo' => 'Dragão',
                             'subtipo' => 'Vermelho',
                             'alinhamento' => 'Caótico Mau',
                             'classe_desafio' => '15',
                             'categoria_perigo' => 'Lendário',
                             'tamanho' => 'Enorme',
                         ]);

        $response->assertRedirect(route('biblioteca.lista', 'criatura'));
        $this->assertDatabaseHas('criaturas', [
            'nome' => 'Dragão Teste',
            'tipo' => 'Dragão',
        ]);
    }

    /**
     * Testa se criatura requer nome
     */
    public function test_criar_criatura_requer_nome(): void
    {
        $this->createUser();
        
        $response = $this->withSession($this->getUserSession())
                         ->post(route('criaturas.store'), [
                             'tipo' => 'Dragão',
                         ]);

        $response->assertSessionHasErrors('nome');
    }

    // ==========================================
    // TESTES DE VIEW/SHOW - CRIATURA
    // ==========================================

    /**
     * Testa se consegue visualizar uma criatura
     */
    public function test_visualizar_criatura(): void
    {
        $user = $this->createUser();
        
        $criatura = Criatura::create([
            'nome' => 'Goblin Teste',
            'tipo' => 'Humanoide',
            'user_id' => $user->id,
        ]);

        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.show', ['tipo' => 'criatura', 'id' => $criatura->id]));

        $response->assertStatus(200);
        $response->assertSee('Goblin Teste');
    }

    /**
     * Testa se não consegue visualizar criatura de outro usuário
     */
    public function test_nao_visualiza_criatura_de_outro_usuario(): void
    {
        $this->createUser();
        $outroUser = User::factory()->create(['id' => 2]);
        
        $criatura = Criatura::create([
            'nome' => 'Criatura Alheia',
            'tipo' => 'Monstro',
            'user_id' => $outroUser->id,
        ]);

        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.show', ['tipo' => 'criatura', 'id' => $criatura->id]));

        $response->assertStatus(404);
    }

    // ==========================================
    // TESTES DE EDIT/UPDATE - CRIATURA
    // ==========================================

    /**
     * Testa se página de editar criatura carrega
     */
    public function test_pagina_editar_criatura_carrega(): void
    {
        $user = $this->createUser();
        
        $criatura = Criatura::create([
            'nome' => 'Orc Teste',
            'tipo' => 'Humanoide',
            'user_id' => $user->id,
        ]);

        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.edit', ['tipo' => 'criatura', 'id' => $criatura->id]));

        $response->assertStatus(200);
        $response->assertSee('EDITAR CRIATURA');
        $response->assertSee('Orc Teste');
    }

    /**
     * Testa se consegue atualizar uma criatura
     */
    public function test_atualizar_criatura_com_sucesso(): void
    {
        $user = $this->createUser();
        
        $criatura = Criatura::create([
            'nome' => 'Troll Original',
            'tipo' => 'Gigante',
            'user_id' => $user->id,
        ]);

        $response = $this->withSession($this->getUserSession())
                         ->put(route('criaturas.update', $criatura->id), [
                             'nome' => 'Troll Atualizado',
                             'tipo' => 'Gigante Modificado',
                         ]);

        // Controller redireciona para show após update
        $response->assertRedirect();
        $this->assertDatabaseHas('criaturas', [
            'id' => $criatura->id,
            'nome' => 'Troll Atualizado',
            'tipo' => 'Gigante Modificado',
        ]);
    }

    // ==========================================
    // TESTES DE LIST - CRIATURA
    // ==========================================

    /**
     * Testa se página de lista de criaturas carrega
     */
    public function test_pagina_lista_criaturas_carrega(): void
    {
        $this->createUser();
        
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.lista', 'criatura'));

        $response->assertStatus(200);
    }

    /**
     * Testa se lista mostra criaturas do usuário
     */
    public function test_lista_mostra_criaturas_do_usuario(): void
    {
        $user = $this->createUser();
        
        Criatura::create(['nome' => 'Minha Criatura 1', 'user_id' => $user->id]);
        Criatura::create(['nome' => 'Minha Criatura 2', 'user_id' => $user->id]);

        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.lista', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('Minha Criatura 1');
        $response->assertSee('Minha Criatura 2');
    }

    /**
     * Testa se lista não mostra criaturas de outros usuários
     */
    public function test_lista_nao_mostra_criaturas_de_outros(): void
    {
        $this->createUser();
        $outroUser = User::factory()->create(['id' => 2]);
        
        Criatura::create(['nome' => 'Criatura Alheia', 'user_id' => $outroUser->id]);

        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.lista', 'criatura'));

        $response->assertStatus(200);
        $response->assertDontSee('Criatura Alheia');
    }

    // ==========================================
    // TESTES DE DELETE - CRIATURA
    // ==========================================

    /**
     * Testa se consegue excluir uma criatura
     */
    public function test_excluir_criatura_com_sucesso(): void
    {
        $user = $this->createUser();
        
        $criatura = Criatura::create([
            'nome' => 'Criatura Para Excluir',
            'user_id' => $user->id,
        ]);

        $response = $this->withSession($this->getUserSession())
                         ->delete(route('criaturas.destroy', $criatura->id));

        $response->assertRedirect();
        $this->assertDatabaseMissing('criaturas', [
            'id' => $criatura->id,
        ]);
    }

    // ==========================================
    // TESTES DE CREATE - PERSONAGEM
    // ==========================================

    /**
     * Testa se página de criar personagem carrega
     */
    public function test_pagina_criar_personagem_carrega(): void
    {
        $this->createUser();
        
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.create', 'personagem'));

        $response->assertStatus(200);
        $response->assertSee('REGISTRAR PERSONAGEM');
    }

    /**
     * Testa se consegue criar um personagem
     */
    public function test_criar_personagem_com_sucesso(): void
    {
        $this->createUser();
        
        $response = $this->withSession($this->getUserSession())
                         ->post(route('personagens.store'), [
                             'nome' => 'Aragorn Teste',
                             'raca' => 'Humano',
                             'classe' => 'Guerreiro',
                             'nivel' => 10,
                         ]);

        $response->assertRedirect(route('biblioteca.lista', 'personagem'));
        $this->assertDatabaseHas('personagens', [
            'nome' => 'Aragorn Teste',
            'raca' => 'Humano',
            'classe' => 'Guerreiro',
        ]);
    }

    // ==========================================
    // TESTES DE VIEW/SHOW - PERSONAGEM
    // ==========================================

    /**
     * Testa se consegue visualizar um personagem
     */
    public function test_visualizar_personagem(): void
    {
        $user = $this->createUser();
        
        $personagem = Personagem::create([
            'nome' => 'Legolas Teste',
            'raca' => 'Elfo',
            'classe' => 'Arqueiro',
            'user_id' => $user->id,
        ]);

        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.show', ['tipo' => 'personagem', 'id' => $personagem->id]));

        $response->assertStatus(200);
        $response->assertSee('Legolas Teste');
    }

    // ==========================================
    // TESTES DE EDIT/UPDATE - PERSONAGEM
    // ==========================================

    /**
     * Testa se página de editar personagem carrega
     */
    public function test_pagina_editar_personagem_carrega(): void
    {
        $user = $this->createUser();
        
        $personagem = Personagem::create([
            'nome' => 'Gimli Teste',
            'raca' => 'Anão',
            'user_id' => $user->id,
        ]);

        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.edit', ['tipo' => 'personagem', 'id' => $personagem->id]));

        $response->assertStatus(200);
        $response->assertSee('EDITAR PERSONAGEM');
    }

    /**
     * Testa se consegue atualizar um personagem
     */
    public function test_atualizar_personagem_com_sucesso(): void
    {
        $user = $this->createUser();
        
        $personagem = Personagem::create([
            'nome' => 'Gandalf Original',
            'classe' => 'Mago',
            'user_id' => $user->id,
        ]);

        $response = $this->withSession($this->getUserSession())
                         ->put(route('personagens.update', $personagem->id), [
                             'nome' => 'Gandalf o Branco',
                             'classe' => 'Arquimago',
                         ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('personagens', [
            'id' => $personagem->id,
            'nome' => 'Gandalf o Branco',
        ]);
    }

    // ==========================================
    // TESTES DE LIST - PERSONAGEM
    // ==========================================

    /**
     * Testa se lista de personagens carrega
     */
    public function test_pagina_lista_personagens_carrega(): void
    {
        $this->createUser();
        
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.lista', 'personagem'));

        $response->assertStatus(200);
    }

    /**
     * Testa se lista mostra personagens do usuário
     */
    public function test_lista_mostra_personagens_do_usuario(): void
    {
        $user = $this->createUser();
        
        Personagem::create(['nome' => 'Personagem A', 'user_id' => $user->id]);
        Personagem::create(['nome' => 'Personagem B', 'user_id' => $user->id]);

        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.lista', 'personagem'));

        $response->assertSee('Personagem A');
        $response->assertSee('Personagem B');
    }

    // ==========================================
    // TESTES DE DELETE - PERSONAGEM
    // ==========================================

    /**
     * Testa se consegue excluir um personagem
     */
    public function test_excluir_personagem_com_sucesso(): void
    {
        $user = $this->createUser();
        
        $personagem = Personagem::create([
            'nome' => 'Para Excluir',
            'user_id' => $user->id,
        ]);

        $response = $this->withSession($this->getUserSession())
                         ->delete(route('personagens.destroy', $personagem->id));

        $response->assertRedirect();
        $this->assertDatabaseMissing('personagens', ['id' => $personagem->id]);
    }

    // ==========================================
    // TESTES DE CREATE - EQUIPAMENTO
    // ==========================================

    /**
     * Testa se página de criar equipamento carrega
     */
    public function test_pagina_criar_equipamento_carrega(): void
    {
        $this->createUser();
        
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.create', 'equipamento'));

        $response->assertStatus(200);
        $response->assertSee('REGISTRAR NOVO EQUIPAMENTO');
    }

    /**
     * Testa se consegue criar um equipamento
     */
    public function test_criar_equipamento_com_sucesso(): void
    {
        $this->createUser();
        
        $response = $this->withSession($this->getUserSession())
                         ->post(route('equipamentos.store'), [
                             'nome' => 'Espada Flamejante',
                             'categoria' => 'Arma',
                             'raridade' => 'Raro',
                         ]);

        $response->assertRedirect(route('biblioteca.lista', 'equipamento'));
        $this->assertDatabaseHas('equipamentos', [
            'nome' => 'Espada Flamejante',
        ]);
    }

    // ==========================================
    // TESTES DE VIEW/SHOW - EQUIPAMENTO
    // ==========================================

    /**
     * Testa se consegue visualizar um equipamento
     */
    public function test_visualizar_equipamento(): void
    {
        $user = $this->createUser();
        
        $equipamento = Equipamento::create([
            'nome' => 'Escudo do Herói',
            'categoria' => 'Armadura',
            'user_id' => $user->id,
        ]);

        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.show', ['tipo' => 'equipamento', 'id' => $equipamento->id]));

        $response->assertStatus(200);
        $response->assertSee('Escudo do Herói');
    }

    // ==========================================
    // TESTES DE EDIT/UPDATE - EQUIPAMENTO
    // ==========================================

    /**
     * Testa se consegue atualizar um equipamento
     */
    public function test_atualizar_equipamento_com_sucesso(): void
    {
        $user = $this->createUser();
        
        $equipamento = Equipamento::create([
            'nome' => 'Arco Original',
            'categoria' => 'Arma',
            'user_id' => $user->id,
        ]);

        $response = $this->withSession($this->getUserSession())
                         ->put(route('equipamentos.update', $equipamento->id), [
                             'nome' => 'Arco Élfico',
                             'categoria' => 'Arma Lendária',
                         ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('equipamentos', [
            'id' => $equipamento->id,
            'nome' => 'Arco Élfico',
        ]);
    }

    // ==========================================
    // TESTES DE LIST - EQUIPAMENTO
    // ==========================================

    /**
     * Testa se lista de equipamentos carrega
     */
    public function test_pagina_lista_equipamentos_carrega(): void
    {
        $this->createUser();
        
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.lista', 'equipamento'));

        $response->assertStatus(200);
    }

    // ==========================================
    // TESTES DE DELETE - EQUIPAMENTO
    // ==========================================

    /**
     * Testa se consegue excluir um equipamento
     */
    public function test_excluir_equipamento_com_sucesso(): void
    {
        $user = $this->createUser();
        
        $equipamento = Equipamento::create([
            'nome' => 'Item Excluir',
            'user_id' => $user->id,
        ]);

        $response = $this->withSession($this->getUserSession())
                         ->delete(route('equipamentos.destroy', $equipamento->id));

        $response->assertRedirect();
        $this->assertDatabaseMissing('equipamentos', ['id' => $equipamento->id]);
    }

    // ==========================================
    // TESTES DE CREATE - MAGIA
    // ==========================================

    /**
     * Testa se página de criar magia carrega
     */
    public function test_pagina_criar_magia_carrega(): void
    {
        $this->createUser();
        
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.create', 'magia'));

        $response->assertStatus(200);
        $response->assertSee('REGISTRAR MAGIA');
    }

    /**
     * Testa se consegue criar uma magia
     */
    public function test_criar_magia_com_sucesso(): void
    {
        $this->createUser();
        
        $response = $this->withSession($this->getUserSession())
                         ->post(route('magias.store'), [
                             'nome' => 'Bola de Fogo',
                             'nivel' => '3',
                             'escola' => 'Evocação',
                         ]);

        $response->assertRedirect(route('biblioteca.lista', 'magia'));
        $this->assertDatabaseHas('magias', [
            'nome' => 'Bola de Fogo',
        ]);
    }

    // ==========================================
    // TESTES DE VIEW/SHOW - MAGIA
    // ==========================================

    /**
     * Testa se consegue visualizar uma magia
     */
    public function test_visualizar_magia(): void
    {
        $user = $this->createUser();
        
        $magia = Magia::create([
            'nome' => 'Míssil Mágico',
            'nivel' => '1',
            'user_id' => $user->id,
        ]);

        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.show', ['tipo' => 'magia', 'id' => $magia->id]));

        $response->assertStatus(200);
        $response->assertSee('Míssil Mágico');
    }

    // ==========================================
    // TESTES DE EDIT/UPDATE - MAGIA
    // ==========================================

    /**
     * Testa se consegue atualizar uma magia
     */
    public function test_atualizar_magia_com_sucesso(): void
    {
        $user = $this->createUser();
        
        $magia = Magia::create([
            'nome' => 'Raio Original',
            'user_id' => $user->id,
        ]);

        $response = $this->withSession($this->getUserSession())
                         ->put(route('magias.update', $magia->id), [
                             'nome' => 'Raio Aprimorado',
                         ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('magias', [
            'id' => $magia->id,
            'nome' => 'Raio Aprimorado',
        ]);
    }

    // ==========================================
    // TESTES DE LIST - MAGIA
    // ==========================================

    /**
     * Testa se lista de magias carrega
     */
    public function test_pagina_lista_magias_carrega(): void
    {
        $this->createUser();
        
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.lista', 'magia'));

        $response->assertStatus(200);
    }

    // ==========================================
    // TESTES DE DELETE - MAGIA
    // ==========================================

    /**
     * Testa se consegue excluir uma magia
     */
    public function test_excluir_magia_com_sucesso(): void
    {
        $user = $this->createUser();
        
        $magia = Magia::create([
            'nome' => 'Magia Excluir',
            'user_id' => $user->id,
        ]);

        $response = $this->withSession($this->getUserSession())
                         ->delete(route('magias.destroy', $magia->id));

        $response->assertRedirect();
        $this->assertDatabaseMissing('magias', ['id' => $magia->id]);
    }

    // ==========================================
    // TESTES DE CREATE - HABILIDADE
    // ==========================================

    /**
     * Testa se página de criar habilidade carrega
     */
    public function test_pagina_criar_habilidade_carrega(): void
    {
        $this->createUser();
        
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.create', 'habilidade'));

        $response->assertStatus(200);
        $response->assertSee('REGISTRAR HABILIDADE');
    }

    /**
     * Testa se consegue criar uma habilidade com imagem e salvar o caminho corretamente
     */
    public function test_criar_habilidade_com_imagem_salva_caminho(): void
    {
        $this->createUser();
        Storage::fake('public');

        $response = $this->withSession($this->getUserSession())
            ->post(route('habilidades.store'), [
                'nome' => 'Fúria do Bárbaro',
                'tipo' => 'Ativa',
                'imagem_tipo' => 'arquivo',
                'imagem_upload' => UploadedFile::fake()->image('habilidade.jpg'),
            ]);

        $response->assertRedirect(route('biblioteca.lista', 'habilidade'));
        $this->assertDatabaseHas('habilidades', [
            'nome' => 'Fúria do Bárbaro',
            'imagem_tipo' => 'arquivo',
        ]);
        $this->assertDatabaseHas('habilidades', [
            'nome' => 'Fúria do Bárbaro',
        ]);
        $this->assertNotNull(Habilidade::where('nome', 'Fúria do Bárbaro')->first()->imagem_valor ?? null);
    }

    /**
     * Testa se consegue criar uma habilidade com link de imagem e salvar a URL corretamente
     */
    public function test_criar_habilidade_com_link_de_imagem_salva_url(): void
    {
        $this->createUser();

        $response = $this->withSession($this->getUserSession())
            ->post(route('habilidades.store'), [
                'nome' => 'Lâmina de Sombra',
                'tipo' => 'Ativa',
                'imagem_tipo' => 'url',
                'imagem_link' => 'https://exemplo.com/imagem-habilidade.jpg',
            ]);

        $response->assertRedirect(route('biblioteca.lista', 'habilidade'));
        $this->assertDatabaseHas('habilidades', [
            'nome' => 'Lâmina de Sombra',
            'imagem_tipo' => 'url',
            'imagem_valor' => 'https://exemplo.com/imagem-habilidade.jpg',
        ]);
    }

    /**
     * Testa se consegue criar uma habilidade
     */
    public function test_criar_habilidade_com_sucesso(): void
    {
        $this->createUser();
        
        $response = $this->withSession($this->getUserSession())
                         ->post(route('habilidades.store'), [
                             'nome' => 'Fúria do Bárbaro',
                             'tipo' => 'Ativa',
                             'classe_usuario' => 'Bárbaro',
                         ]);

        $response->assertRedirect(route('biblioteca.lista', 'habilidade'));
        $this->assertDatabaseHas('habilidades', [
            'nome' => 'Fúria do Bárbaro',
        ]);
    }

    // ==========================================
    // TESTES DE VIEW/SHOW - HABILIDADE
    // ==========================================

    /**
     * Testa se consegue visualizar uma habilidade
     */
    public function test_visualizar_habilidade(): void
    {
        $user = $this->createUser();
        
        $habilidade = Habilidade::create([
            'nome' => 'Ataque Furtivo',
            'tipo' => 'Passiva',
            'user_id' => $user->id,
        ]);

        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.show', ['tipo' => 'habilidade', 'id' => $habilidade->id]));

        $response->assertStatus(200);
        $response->assertSee('Ataque Furtivo');
    }

    // ==========================================
    // TESTES DE EDIT/UPDATE - HABILIDADE
    // ==========================================

    /**
     * Testa se consegue atualizar uma habilidade
     */
    public function test_atualizar_habilidade_com_sucesso(): void
    {
        $user = $this->createUser();
        
        $habilidade = Habilidade::create([
            'nome' => 'Habilidade Original',
            'descricao' => 'Descrição original',
            'user_id' => $user->id,
        ]);

        $response = $this->withSession($this->getUserSession())
                         ->put(route('habilidades.update', $habilidade->id), [
                             'nome' => 'Habilidade Aprimorada',
                             'descricao' => 'Descrição atualizada',
                         ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('habilidades', [
            'id' => $habilidade->id,
            'nome' => 'Habilidade Aprimorada',
        ]);
    }

    // ==========================================
    // TESTES DE LIST - HABILIDADE
    // ==========================================

    /**
     * Testa se lista de habilidades carrega
     */
    public function test_pagina_lista_habilidades_carrega(): void
    {
        $this->createUser();
        
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.lista', 'habilidade'));

        $response->assertStatus(200);
    }

    // ==========================================
    // TESTES DE DELETE - HABILIDADE
    // ==========================================

    /**
     * Testa se consegue excluir uma habilidade
     */
    public function test_excluir_habilidade_com_sucesso(): void
    {
        $user = $this->createUser();
        
        $habilidade = Habilidade::create([
            'nome' => 'Habilidade Excluir',
            'user_id' => $user->id,
        ]);

        $response = $this->withSession($this->getUserSession())
                         ->delete(route('habilidades.destroy', $habilidade->id));

        $response->assertRedirect();
        $this->assertDatabaseMissing('habilidades', ['id' => $habilidade->id]);
    }

    // ==========================================
    // TESTES DE CREATE - CENÁRIO
    // ==========================================

    /**
     * Testa se página de criar cenário carrega
     */
    public function test_pagina_criar_cenario_carrega(): void
    {
        $this->createUser();
        
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.create', 'cenario'));

        $response->assertStatus(200);
        $response->assertSee('REGISTRAR CENÁRIO');
    }

    /**
     * Testa se consegue criar um cenário
     */
    public function test_criar_cenario_com_sucesso(): void
    {
        $this->createUser();
        
        $response = $this->withSession($this->getUserSession())
                         ->post(route('cenarios.store'), [
                             'nome' => 'Floresta Sombria',
                             'tipo' => 'Floresta',
                             'ambientacao' => 'Medieval',
                         ]);

        $response->assertRedirect(route('biblioteca.lista', 'cenario'));
        $this->assertDatabaseHas('cenarios', [
            'nome' => 'Floresta Sombria',
        ]);
    }

    // ==========================================
    // TESTES DE VIEW/SHOW - CENÁRIO
    // ==========================================

    /**
     * Testa se consegue visualizar um cenário
     */
    public function test_visualizar_cenario(): void
    {
        $user = $this->createUser();
        
        $cenario = Cenario::create([
            'nome' => 'Caverna do Dragão',
            'tipo' => 'Masmorra',
            'user_id' => $user->id,
        ]);

        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.show', ['tipo' => 'cenario', 'id' => $cenario->id]));

        $response->assertStatus(200);
        $response->assertSee('Caverna do Dragão');
    }

    // ==========================================
    // TESTES DE EDIT/UPDATE - CENÁRIO
    // ==========================================

    /**
     * Testa se consegue atualizar um cenário
     */
    public function test_atualizar_cenario_com_sucesso(): void
    {
        $user = $this->createUser();
        
        $cenario = Cenario::create([
            'nome' => 'Cenário Original',
            'user_id' => $user->id,
        ]);

        $response = $this->withSession($this->getUserSession())
                         ->put(route('cenarios.update', $cenario->id), [
                             'nome' => 'Cenário Atualizado',
                         ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('cenarios', [
            'id' => $cenario->id,
            'nome' => 'Cenário Atualizado',
        ]);
    }

    // ==========================================
    // TESTES DE LIST - CENÁRIO
    // ==========================================

    /**
     * Testa se lista de cenários carrega
     */
    public function test_pagina_lista_cenarios_carrega(): void
    {
        $this->createUser();
        
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.lista', 'cenario'));

        $response->assertStatus(200);
    }

    // ==========================================
    // TESTES DE DELETE - CENÁRIO
    // ==========================================

    /**
     * Testa se consegue excluir um cenário
     */
    public function test_excluir_cenario_com_sucesso(): void
    {
        $user = $this->createUser();
        
        $cenario = Cenario::create([
            'nome' => 'Cenário Excluir',
            'user_id' => $user->id,
        ]);

        $response = $this->withSession($this->getUserSession())
                         ->delete(route('cenarios.destroy', $cenario->id));

        $response->assertRedirect();
        $this->assertDatabaseMissing('cenarios', ['id' => $cenario->id]);
    }

    // ==========================================
    // TESTES DE INTEGRAÇÃO GERAL
    // ==========================================

    /**
     * Testa fluxo completo de CRUD para criatura
     */
    public function test_fluxo_completo_crud_criatura(): void
    {
        $user = $this->createUser();

        // CREATE - Criar criatura
        $this->withSession($this->getUserSession())
             ->post(route('criaturas.store'), [
                 'nome' => 'Criatura Fluxo',
                 'tipo' => 'Teste',
             ]);

        $criatura = Criatura::where('nome', 'Criatura Fluxo')->first();
        $this->assertNotNull($criatura);

        // READ - Visualizar
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.show', ['tipo' => 'criatura', 'id' => $criatura->id]));
        $response->assertStatus(200);

        // UPDATE - Atualizar
        $this->withSession($this->getUserSession())
             ->put(route('criaturas.update', $criatura->id), [
                 'nome' => 'Criatura Atualizada',
             ]);
        $this->assertDatabaseHas('criaturas', ['nome' => 'Criatura Atualizada']);

        // DELETE - Excluir
        $this->withSession($this->getUserSession())
             ->delete(route('criaturas.destroy', $criatura->id));
        $this->assertDatabaseMissing('criaturas', ['id' => $criatura->id]);
    }

    /**
     * Testa que usuário não logado não consegue acessar CRUD
     */
    public function test_usuario_nao_logado_nao_acessa_crud(): void
    {
        // CREATE
        $response = $this->get(route('biblioteca.create', 'criatura'));
        $response->assertRedirect(route('login'));

        // LIST
        $response = $this->get(route('biblioteca.lista', 'criatura'));
        $response->assertRedirect(route('login'));
    }

    /**
     * Testa múltiplas entidades na lista
     */
    public function test_lista_multiplas_entidades(): void
    {
        $user = $this->createUser();
        
        // Criar várias criaturas
        for ($i = 1; $i <= 5; $i++) {
            Criatura::create([
                'nome' => "Criatura Teste {$i}",
                'user_id' => $user->id,
            ]);
        }

        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.lista', 'criatura'));

        $response->assertStatus(200);
        for ($i = 1; $i <= 5; $i++) {
            $response->assertSee("Criatura Teste {$i}");
        }
    }

    /**
     * Testa lista vazia mostra mensagem apropriada
     */
    public function test_lista_vazia_mostra_mensagem(): void
    {
        $this->createUser();
        
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.lista', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('Nenhuma criatura registrada');
    }

    /**
     * Testa redirecionamento após criar com mensagem de sucesso
     */
    public function test_criar_redireciona_com_mensagem_sucesso(): void
    {
        $this->createUser();
        
        $response = $this->withSession($this->getUserSession())
                         ->post(route('criaturas.store'), [
                             'nome' => 'Teste Mensagem',
                         ]);

        $response->assertRedirect(route('biblioteca.lista', 'criatura'));
        $response->assertSessionHas('success');
    }
}
