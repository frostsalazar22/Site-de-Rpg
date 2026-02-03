<?php

namespace Tests\Feature;

use Tests\TestCase;

/**
 * Testes completos para a Página de Biblioteca
 * 
 * Cobertura:
 * - Rotas (home, create, edit, show, lista)
 * - Autenticação (redirecionamento para login)
 * - Layout e estrutura HTML
 * - CSS e estilos
 * - Menu lateral
 * - Cards de entidades
 * - Painel de resumo
 * - Formulários de criação
 * - Navegação entre páginas
 * - Views de todas as entidades
 * - Controllers de todas as entidades
 * - Models de todas as entidades
 * 
 * NOTA: Testes adaptados para funcionar sem dependência de banco de dados
 */
class PaginaBibliotecaTest extends TestCase
{
    /**
     * Dados de sessão do usuário simulado
     */
    private function getUserSession(): array
    {
        return ['user' => ['id' => 1, 'name' => 'Usuário Teste', 'email' => 'teste@teste.com']];
    }

    // ==========================================
    // TESTES DE ROTAS - PÁGINA INICIAL
    // ==========================================

    /**
     * Testa se biblioteca redireciona usuário não logado
     */
    public function test_biblioteca_redireciona_usuario_nao_logado(): void
    {
        $response = $this->get(route('biblioteca.home'));

        $response->assertRedirect(route('login'));
    }

    /**
     * Testa se rota nomeada biblioteca.home funciona
     */
    public function test_rota_nomeada_biblioteca_home_existe(): void
    {
        $this->assertTrue(\Route::has('biblioteca.home'));
    }

    /**
     * Testa se rota biblioteca.create existe
     */
    public function test_rota_biblioteca_create_existe(): void
    {
        $this->assertTrue(\Route::has('biblioteca.create'));
    }

    /**
     * Testa se rota biblioteca.lista existe
     */
    public function test_rota_biblioteca_lista_existe(): void
    {
        $this->assertTrue(\Route::has('biblioteca.lista'));
    }

    /**
     * Testa se rota biblioteca.show existe
     */
    public function test_rota_biblioteca_show_existe(): void
    {
        $this->assertTrue(\Route::has('biblioteca.show'));
    }

    /**
     * Testa se rota biblioteca.edit existe
     */
    public function test_rota_biblioteca_edit_existe(): void
    {
        $this->assertTrue(\Route::has('biblioteca.edit'));
    }

    // ==========================================
    // TESTES DE ROTAS DE CRIAÇÃO (CREATE) - REDIRECIONAMENTO
    // ==========================================

    /**
     * Testa se criação redireciona usuário não logado - personagem
     */
    public function test_criacao_personagem_redireciona_usuario_nao_logado(): void
    {
        $response = $this->get(route('biblioteca.create', 'personagem'));

        $response->assertRedirect(route('login'));
    }

    /**
     * Testa se criação redireciona usuário não logado - criatura
     */
    public function test_criacao_criatura_redireciona_usuario_nao_logado(): void
    {
        $response = $this->get(route('biblioteca.create', 'criatura'));

        $response->assertRedirect(route('login'));
    }

    /**
     * Testa se criação redireciona usuário não logado - equipamento
     */
    public function test_criacao_equipamento_redireciona_usuario_nao_logado(): void
    {
        $response = $this->get(route('biblioteca.create', 'equipamento'));

        $response->assertRedirect(route('login'));
    }

    /**
     * Testa se criação redireciona usuário não logado - magia
     */
    public function test_criacao_magia_redireciona_usuario_nao_logado(): void
    {
        $response = $this->get(route('biblioteca.create', 'magia'));

        $response->assertRedirect(route('login'));
    }

    /**
     * Testa se criação redireciona usuário não logado - habilidade
     */
    public function test_criacao_habilidade_redireciona_usuario_nao_logado(): void
    {
        $response = $this->get(route('biblioteca.create', 'habilidade'));

        $response->assertRedirect(route('login'));
    }

    /**
     * Testa se criação redireciona usuário não logado - cenário
     */
    public function test_criacao_cenario_redireciona_usuario_nao_logado(): void
    {
        $response = $this->get(route('biblioteca.create', 'cenario'));

        $response->assertRedirect(route('login'));
    }

    // ==========================================
    // TESTES DE ROTAS DE LISTAGEM (LISTA) - REDIRECIONAMENTO
    // ==========================================

    /**
     * Testa se lista redireciona usuário não logado - criatura
     */
    public function test_lista_criatura_redireciona_usuario_nao_logado(): void
    {
        $response = $this->get(route('biblioteca.lista', 'criatura'));

        $response->assertRedirect(route('login'));
    }

    /**
     * Testa se lista redireciona usuário não logado - personagem
     */
    public function test_lista_personagem_redireciona_usuario_nao_logado(): void
    {
        $response = $this->get(route('biblioteca.lista', 'personagem'));

        $response->assertRedirect(route('login'));
    }

    /**
     * Testa se lista redireciona usuário não logado - equipamento
     */
    public function test_lista_equipamento_redireciona_usuario_nao_logado(): void
    {
        $response = $this->get(route('biblioteca.lista', 'equipamento'));

        $response->assertRedirect(route('login'));
    }

    /**
     * Testa se lista redireciona usuário não logado - magia
     */
    public function test_lista_magia_redireciona_usuario_nao_logado(): void
    {
        $response = $this->get(route('biblioteca.lista', 'magia'));

        $response->assertRedirect(route('login'));
    }

    /**
     * Testa se lista redireciona usuário não logado - habilidade
     */
    public function test_lista_habilidade_redireciona_usuario_nao_logado(): void
    {
        $response = $this->get(route('biblioteca.lista', 'habilidade'));

        $response->assertRedirect(route('login'));
    }

    /**
     * Testa se lista redireciona usuário não logado - cenário
     */
    public function test_lista_cenario_redireciona_usuario_nao_logado(): void
    {
        $response = $this->get(route('biblioteca.lista', 'cenario'));

        $response->assertRedirect(route('login'));
    }

    // ==========================================
    // TESTES DE ROTAS DE RESOURCES (CRUD)
    // ==========================================

    /**
     * Testa se rota criaturas.store existe
     */
    public function test_rota_criaturas_store_existe(): void
    {
        $this->assertTrue(\Route::has('criaturas.store'));
    }

    /**
     * Testa se rota criaturas.update existe
     */
    public function test_rota_criaturas_update_existe(): void
    {
        $this->assertTrue(\Route::has('criaturas.update'));
    }

    /**
     * Testa se rota criaturas.destroy existe
     */
    public function test_rota_criaturas_destroy_existe(): void
    {
        $this->assertTrue(\Route::has('criaturas.destroy'));
    }

    /**
     * Testa se rota personagens.store existe
     */
    public function test_rota_personagens_store_existe(): void
    {
        $this->assertTrue(\Route::has('personagens.store'));
    }

    /**
     * Testa se rota equipamentos.store existe
     */
    public function test_rota_equipamentos_store_existe(): void
    {
        $this->assertTrue(\Route::has('equipamentos.store'));
    }

    /**
     * Testa se rota magias.store existe
     */
    public function test_rota_magias_store_existe(): void
    {
        $this->assertTrue(\Route::has('magias.store'));
    }

    /**
     * Testa se rota habilidades.store existe
     */
    public function test_rota_habilidades_store_existe(): void
    {
        $this->assertTrue(\Route::has('habilidades.store'));
    }

    /**
     * Testa se rota cenarios.store existe
     */
    public function test_rota_cenarios_store_existe(): void
    {
        $this->assertTrue(\Route::has('cenarios.store'));
    }

    // ==========================================
    // TESTES DE ROTAS UPDATE E DESTROY TODAS ENTIDADES
    // ==========================================

    /**
     * Testa se rotas update existem para todas entidades
     */
    public function test_rotas_update_existem(): void
    {
        $this->assertTrue(\Route::has('personagens.update'));
        $this->assertTrue(\Route::has('equipamentos.update'));
        $this->assertTrue(\Route::has('magias.update'));
        $this->assertTrue(\Route::has('habilidades.update'));
        $this->assertTrue(\Route::has('cenarios.update'));
    }

    /**
     * Testa se rotas destroy existem para todas entidades
     */
    public function test_rotas_destroy_existem(): void
    {
        $this->assertTrue(\Route::has('personagens.destroy'));
        $this->assertTrue(\Route::has('equipamentos.destroy'));
        $this->assertTrue(\Route::has('magias.destroy'));
        $this->assertTrue(\Route::has('habilidades.destroy'));
        $this->assertTrue(\Route::has('cenarios.destroy'));
    }

    // ==========================================
    // TESTES DE ARQUIVOS CSS
    // ==========================================

    /**
     * Testa se arquivo CSS do layout biblioteca existe
     */
    public function test_arquivo_css_layout_biblioteca_existe(): void
    {
        $this->assertFileExists(public_path('css/pagina de biblioteca/layout_biblioteca.css'));
    }

    /**
     * Testa se arquivo CSS do menu existe
     */
    public function test_arquivo_css_menu_existe(): void
    {
        $this->assertFileExists(public_path('css/pagina de biblioteca/menu.css'));
    }

    /**
     * Testa se arquivo CSS cards_base existe
     */
    public function test_arquivo_css_cards_base_existe(): void
    {
        $this->assertFileExists(public_path('css/pagina de biblioteca/cards_base.css'));
    }

    /**
     * Testa se arquivo CSS card_lista existe
     */
    public function test_arquivo_css_card_lista_existe(): void
    {
        $this->assertFileExists(public_path('css/pagina de biblioteca/card_lista.css'));
    }

    /**
     * Testa se arquivo CSS card_compacto existe
     */
    public function test_arquivo_css_card_compacto_existe(): void
    {
        $this->assertFileExists(public_path('css/pagina de biblioteca/card_compacto.css'));
    }

    /**
     * Testa se arquivo CSS painel_resumo existe
     */
    public function test_arquivo_css_painel_resumo_existe(): void
    {
        $this->assertFileExists(public_path('css/pagina de biblioteca/painel_resumo.css'));
    }

    /**
     * Testa se arquivo CSS formulário create existe
     */
    public function test_arquivo_css_formulario_create_existe(): void
    {
        $this->assertFileExists(public_path('css/formulario/painel_formulario_create.css'));
    }

    /**
     * Testa se arquivo CSS formulário edit existe
     */
    public function test_arquivo_css_formulario_edit_existe(): void
    {
        $this->assertFileExists(public_path('css/formulario/painel_formulario_edit.css'));
    }

    /**
     * Testa se arquivo CSS formulário list existe
     */
    public function test_arquivo_css_formulario_list_existe(): void
    {
        $this->assertFileExists(public_path('css/formulario/painel_formulario_list.css'));
    }

    /**
     * Testa se arquivo CSS formulário show existe
     */
    public function test_arquivo_css_formulario_show_existe(): void
    {
        $this->assertFileExists(public_path('css/formulario/painel_formulario_show.css'));
    }

    // ==========================================
    // TESTES DE ARQUIVOS JAVASCRIPT
    // ==========================================

    /**
     * Testa se arquivo JS imagem-toggle existe
     */
    public function test_arquivo_js_imagem_toggle_existe(): void
    {
        $this->assertFileExists(public_path('js/pagina de formulario/imagem-toggle.js'));
    }

    // ==========================================
    // TESTES DE VIEWS
    // ==========================================

    /**
     * Testa se view index da biblioteca existe
     */
    public function test_view_biblioteca_index_existe(): void
    {
        $this->assertFileExists(resource_path('views/pagina de biblioteca/index.blade.php'));
    }

    /**
     * Testa se view menu existe
     */
    public function test_view_menu_existe(): void
    {
        $this->assertFileExists(resource_path('views/pagina de biblioteca/partes/menu.blade.php'));
    }

    /**
     * Testa se view cards existe
     */
    public function test_view_cards_existe(): void
    {
        $this->assertFileExists(resource_path('views/pagina de biblioteca/partes/cards.blade.php'));
    }

    /**
     * Testa se view resumo existe
     */
    public function test_view_resumo_existe(): void
    {
        $this->assertFileExists(resource_path('views/pagina de biblioteca/partes/resumo.blade.php'));
    }

    // ==========================================
    // TESTES DE VIEWS DE FORMULÁRIOS CREATE
    // ==========================================

    /**
     * Testa se view form create criatura existe
     */
    public function test_view_form_create_criatura_existe(): void
    {
        $this->assertFileExists(resource_path('views/pagina de form create/criatura/painel-form-create.blade.php'));
    }

    /**
     * Testa se view form create personagem existe
     */
    public function test_view_form_create_personagem_existe(): void
    {
        $this->assertFileExists(resource_path('views/pagina de form create/personagem/painel-form-create.blade.php'));
    }

    /**
     * Testa se view form create equipamento existe
     */
    public function test_view_form_create_equipamento_existe(): void
    {
        $this->assertFileExists(resource_path('views/pagina de form create/equipamento/painel-form-create.blade.php'));
    }

    /**
     * Testa se view form create magia existe
     */
    public function test_view_form_create_magia_existe(): void
    {
        $this->assertFileExists(resource_path('views/pagina de form create/magia/painel-form-create.blade.php'));
    }

    /**
     * Testa se view form create habilidade existe
     */
    public function test_view_form_create_habilidade_existe(): void
    {
        $this->assertFileExists(resource_path('views/pagina de form create/habilidade/painel-form-create.blade.php'));
    }

    /**
     * Testa se view form create cenário existe
     */
    public function test_view_form_create_cenario_existe(): void
    {
        $this->assertFileExists(resource_path('views/pagina de form create/cenario/painel-form-create.blade.php'));
    }

    // ==========================================
    // TESTES DE VIEWS DE FORMULÁRIOS EDIT
    // ==========================================

    /**
     * Testa se view form edit criatura existe
     */
    public function test_view_form_edit_criatura_existe(): void
    {
        $this->assertFileExists(resource_path('views/pagina de form edit/criatura/painel-form-edit.blade.php'));
    }

    /**
     * Testa se view form edit personagem existe
     */
    public function test_view_form_edit_personagem_existe(): void
    {
        $this->assertFileExists(resource_path('views/pagina de form edit/personagem/painel-form-edit.blade.php'));
    }

    /**
     * Testa se view form edit equipamento existe
     */
    public function test_view_form_edit_equipamento_existe(): void
    {
        $this->assertFileExists(resource_path('views/pagina de form edit/equipamento/painel-form-edit.blade.php'));
    }

    /**
     * Testa se view form edit magia existe
     */
    public function test_view_form_edit_magia_existe(): void
    {
        $this->assertFileExists(resource_path('views/pagina de form edit/magia/painel-form-edit.blade.php'));
    }

    /**
     * Testa se view form edit habilidade existe
     */
    public function test_view_form_edit_habilidade_existe(): void
    {
        $this->assertFileExists(resource_path('views/pagina de form edit/habilidade/painel-form-edit.blade.php'));
    }

    /**
     * Testa se view form edit cenário existe
     */
    public function test_view_form_edit_cenario_existe(): void
    {
        $this->assertFileExists(resource_path('views/pagina de form edit/cenario/painel-form-edit.blade.php'));
    }

    // ==========================================
    // TESTES DE VIEWS DE FORMULÁRIOS LIST
    // ==========================================

    /**
     * Testa se view form list criatura existe
     */
    public function test_view_form_list_criatura_existe(): void
    {
        $this->assertFileExists(resource_path('views/pagina de form list/criatura/painel-form-list.blade.php'));
    }

    /**
     * Testa se view form list personagem existe
     */
    public function test_view_form_list_personagem_existe(): void
    {
        $this->assertFileExists(resource_path('views/pagina de form list/personagem/painel-form-list.blade.php'));
    }

    /**
     * Testa se view form list equipamento existe
     */
    public function test_view_form_list_equipamento_existe(): void
    {
        $this->assertFileExists(resource_path('views/pagina de form list/equipamento/painel-form-list.blade.php'));
    }

    /**
     * Testa se view form list magia existe
     */
    public function test_view_form_list_magia_existe(): void
    {
        $this->assertFileExists(resource_path('views/pagina de form list/magia/painel-form-list.blade.php'));
    }

    /**
     * Testa se view form list habilidade existe
     */
    public function test_view_form_list_habilidade_existe(): void
    {
        $this->assertFileExists(resource_path('views/pagina de form list/habilidade/painel-form-list.blade.php'));
    }

    /**
     * Testa se view form list cenário existe
     */
    public function test_view_form_list_cenario_existe(): void
    {
        $this->assertFileExists(resource_path('views/pagina de form list/cenario/painel-form-list.blade.php'));
    }

    // ==========================================
    // TESTES DE VIEWS DE FORMULÁRIOS SHOW
    // ==========================================

    /**
     * Testa se view form show criatura existe
     */
    public function test_view_form_show_criatura_existe(): void
    {
        $this->assertFileExists(resource_path('views/pagina de form show/criatura/painel-form-show.blade.php'));
    }

    /**
     * Testa se view form show personagem existe
     */
    public function test_view_form_show_personagem_existe(): void
    {
        $this->assertFileExists(resource_path('views/pagina de form show/personagem/painel-form-show.blade.php'));
    }

    /**
     * Testa se view form show equipamento existe
     */
    public function test_view_form_show_equipamento_existe(): void
    {
        $this->assertFileExists(resource_path('views/pagina de form show/equipamento/painel-form-show.blade.php'));
    }

    /**
     * Testa se view form show magia existe
     */
    public function test_view_form_show_magia_existe(): void
    {
        $this->assertFileExists(resource_path('views/pagina de form show/magia/painel-form-show.blade.php'));
    }

    /**
     * Testa se view form show habilidade existe
     */
    public function test_view_form_show_habilidade_existe(): void
    {
        $this->assertFileExists(resource_path('views/pagina de form show/habilidade/painel-form-show.blade.php'));
    }

    /**
     * Testa se view form show cenário existe
     */
    public function test_view_form_show_cenario_existe(): void
    {
        $this->assertFileExists(resource_path('views/pagina de form show/cenario/painel-form-show.blade.php'));
    }

    // ==========================================
    // TESTES DE SIDEBAR VIEWS
    // ==========================================

    /**
     * Testa se view sidebar painel-menu existe
     */
    public function test_view_sidebar_painel_menu_existe(): void
    {
        $this->assertFileExists(resource_path('views/sidebar/painel-menu.blade.php'));
    }

    /**
     * Testa se view sidebar painel-acoes existe
     */
    public function test_view_sidebar_painel_acoes_existe(): void
    {
        $this->assertFileExists(resource_path('views/sidebar/painel-acoes.blade.php'));
    }

    /**
     * Testa se view sidebar painel-contexto existe
     */
    public function test_view_sidebar_painel_contexto_existe(): void
    {
        $this->assertFileExists(resource_path('views/sidebar/painel-contexto.blade.php'));
    }

    /**
     * Testa se view sidebar painel-bestiario existe
     */
    public function test_view_sidebar_painel_bestiario_existe(): void
    {
        $this->assertFileExists(resource_path('views/sidebar/painel-bestiario.blade.php'));
    }

    /**
     * Testa se view sidebar painel-reference existe
     */
    public function test_view_sidebar_painel_reference_existe(): void
    {
        $this->assertFileExists(resource_path('views/sidebar/painel-reference.blade.php'));
    }

    // ==========================================
    // TESTES DE MODELS
    // ==========================================

    /**
     * Testa se model Criatura existe
     */
    public function test_model_criatura_existe(): void
    {
        $this->assertTrue(class_exists(\App\Models\Criatura::class));
    }

    /**
     * Testa se model Personagem existe
     */
    public function test_model_personagem_existe(): void
    {
        $this->assertTrue(class_exists(\App\Models\Personagem::class));
    }

    /**
     * Testa se model Equipamento existe
     */
    public function test_model_equipamento_existe(): void
    {
        $this->assertTrue(class_exists(\App\Models\Equipamento::class));
    }

    /**
     * Testa se model Magia existe
     */
    public function test_model_magia_existe(): void
    {
        $this->assertTrue(class_exists(\App\Models\Magia::class));
    }

    /**
     * Testa se model Habilidade existe
     */
    public function test_model_habilidade_existe(): void
    {
        $this->assertTrue(class_exists(\App\Models\Habilidade::class));
    }

    /**
     * Testa se model Cenario existe
     */
    public function test_model_cenario_existe(): void
    {
        $this->assertTrue(class_exists(\App\Models\Cenario::class));
    }

    // ==========================================
    // TESTES DE CONTROLLERS
    // ==========================================

    /**
     * Testa se controller BibliotecaController existe
     */
    public function test_controller_biblioteca_existe(): void
    {
        $this->assertTrue(class_exists(\App\Http\Controllers\BibliotecaController::class));
    }

    /**
     * Testa se controller CriaturaController existe
     */
    public function test_controller_criatura_existe(): void
    {
        $this->assertTrue(class_exists(\App\Http\Controllers\entidades\CriaturaController::class));
    }

    /**
     * Testa se controller PersonagemController existe
     */
    public function test_controller_personagem_existe(): void
    {
        $this->assertTrue(class_exists(\App\Http\Controllers\entidades\PersonagemController::class));
    }

    /**
     * Testa se controller EquipamentoController existe
     */
    public function test_controller_equipamento_existe(): void
    {
        $this->assertTrue(class_exists(\App\Http\Controllers\entidades\EquipamentoController::class));
    }

    /**
     * Testa se controller MagiaController existe
     */
    public function test_controller_magia_existe(): void
    {
        $this->assertTrue(class_exists(\App\Http\Controllers\entidades\MagiaController::class));
    }

    /**
     * Testa se controller HabilidadeController existe
     */
    public function test_controller_habilidade_existe(): void
    {
        $this->assertTrue(class_exists(\App\Http\Controllers\entidades\HabilidadeController::class));
    }

    /**
     * Testa se controller CenarioController existe
     */
    public function test_controller_cenario_existe(): void
    {
        $this->assertTrue(class_exists(\App\Http\Controllers\entidades\CenarioController::class));
    }

    // ==========================================
    // TESTES DE PERFORMANCE
    // ==========================================

    /**
     * Testa se redirecionamento é rápido
     */
    public function test_redirecionamento_e_rapido(): void
    {
        $start = microtime(true);
        $response = $this->get(route('biblioteca.home'));
        $duration = microtime(true) - $start;

        $response->assertRedirect();
        $this->assertLessThan(2, $duration);
    }

    /**
     * Testa múltiplos acessos consecutivos
     */
    public function test_multiplos_acessos_consecutivos(): void
    {
        for ($i = 0; $i < 3; $i++) {
            $response = $this->get(route('biblioteca.home'));
            $response->assertRedirect(route('login'));
        }
    }

    // ==========================================
    // TESTES DE ROTA EXPORTAR/IMPORTAR
    // ==========================================

    /**
     * Testa se rota de exportar existe
     */
    public function test_rota_exportar_existe(): void
    {
        $this->assertTrue(\Route::has('historico.exportar'));
    }

    /**
     * Testa se rota de importar existe
     */
    public function test_rota_importar_existe(): void
    {
        $this->assertTrue(\Route::has('historico.importar'));
    }

    // ==========================================
    // TESTES DE QUANTIDADE DE ENTIDADES
    // ==========================================

    /**
     * Testa se existem 6 tipos de entidades
     */
    public function test_existem_6_tipos_entidades(): void
    {
        $tipos = ['personagem', 'criatura', 'equipamento', 'magia', 'habilidade', 'cenario'];
        
        $this->assertCount(6, $tipos);
        
        foreach ($tipos as $tipo) {
            // Cada tipo tem view create
            $this->assertFileExists(resource_path("views/pagina de form create/{$tipo}/painel-form-create.blade.php"));
            // Cada tipo tem view edit
            $this->assertFileExists(resource_path("views/pagina de form edit/{$tipo}/painel-form-edit.blade.php"));
            // Cada tipo tem view list
            $this->assertFileExists(resource_path("views/pagina de form list/{$tipo}/painel-form-list.blade.php"));
            // Cada tipo tem view show
            $this->assertFileExists(resource_path("views/pagina de form show/{$tipo}/painel-form-show.blade.php"));
        }
    }

    // ==========================================
    // TESTES DE CSS SIDEBAR
    // ==========================================

    /**
     * Testa se arquivos CSS sidebar existem
     */
    public function test_arquivos_css_sidebar_existem(): void
    {
        $this->assertFileExists(public_path('css/formulario/painel_menu.css'));
        $this->assertFileExists(public_path('css/formulario/painel_acoes_simples.css'));
        $this->assertFileExists(public_path('css/formulario/painel_contexto.css'));
        $this->assertFileExists(public_path('css/formulario/painel_bestiario.css'));
        $this->assertFileExists(public_path('css/formulario/painel_reference.css'));
    }

    // ==========================================
    // TESTES DE CONTEÚDO DAS VIEWS
    // ==========================================

    /**
     * Testa se view biblioteca index tem estrutura correta
     */
    public function test_view_biblioteca_index_tem_estrutura_correta(): void
    {
        $content = file_get_contents(resource_path('views/pagina de biblioteca/index.blade.php'));
        
        $this->assertStringContainsString("@extends('layouts.app')", $content);
        $this->assertStringContainsString("@section('title'", $content);
        $this->assertStringContainsString("@section('content')", $content);
        $this->assertStringContainsString("@include('pagina de biblioteca.partes.menu')", $content);
        $this->assertStringContainsString("@include('pagina de biblioteca.partes.cards')", $content);
        $this->assertStringContainsString("@include('pagina de biblioteca.partes.resumo')", $content);
    }

    /**
     * Testa se view cards tem estrutura correta
     */
    public function test_view_cards_tem_estrutura_correta(): void
    {
        $content = file_get_contents(resource_path('views/pagina de biblioteca/partes/cards.blade.php'));
        
        $this->assertStringContainsString('criaturas', $content);
        $this->assertStringContainsString('personagens', $content);
        $this->assertStringContainsString('equipamentos', $content);
        $this->assertStringContainsString('magias', $content);
        $this->assertStringContainsString('habilidades', $content);
        $this->assertStringContainsString('cenarios', $content);
    }

    /**
     * Testa se view menu tem links para criação
     */
    public function test_view_menu_tem_links_criacao(): void
    {
        $content = file_get_contents(resource_path('views/pagina de biblioteca/partes/menu.blade.php'));
        
        $this->assertStringContainsString("biblioteca.create", $content);
        $this->assertStringContainsString("'personagem'", $content);
        $this->assertStringContainsString("'equipamento'", $content);
        $this->assertStringContainsString("'magia'", $content);
        $this->assertStringContainsString("'criatura'", $content);
        $this->assertStringContainsString("'habilidade'", $content);
        $this->assertStringContainsString("'cenario'", $content);
    }

    /**
     * Testa se view resumo tem seções corretas
     */
    public function test_view_resumo_tem_secoes_corretas(): void
    {
        $content = file_get_contents(resource_path('views/pagina de biblioteca/partes/resumo.blade.php'));
        
        $this->assertStringContainsString('Resumo', $content);
        $this->assertStringContainsString('resumoData', $content);
    }

    /**
     * Testa se formulários create têm CSRF token
     */
    public function test_formularios_create_tem_csrf(): void
    {
        $tipos = ['personagem', 'criatura', 'equipamento', 'magia', 'habilidade', 'cenario'];
        
        foreach ($tipos as $tipo) {
            $content = file_get_contents(resource_path("views/pagina de form create/{$tipo}/painel-form-create.blade.php"));
            $this->assertStringContainsString('@csrf', $content, "Formulário create de {$tipo} não tem @csrf");
        }
    }

    /**
     * Testa se formulários edit têm método PUT
     */
    public function test_formularios_edit_tem_metodo_put(): void
    {
        $tipos = ['personagem', 'criatura', 'equipamento', 'magia', 'habilidade', 'cenario'];
        
        foreach ($tipos as $tipo) {
            $content = file_get_contents(resource_path("views/pagina de form edit/{$tipo}/painel-form-edit.blade.php"));
            $this->assertStringContainsString("@method('PUT')", $content, "Formulário edit de {$tipo} não tem @method('PUT')");
        }
    }

    /**
     * Testa se formulários list têm tabela
     */
    public function test_formularios_list_tem_tabela(): void
    {
        $tipos = ['personagem', 'criatura', 'equipamento', 'magia', 'habilidade', 'cenario'];
        
        foreach ($tipos as $tipo) {
            $content = file_get_contents(resource_path("views/pagina de form list/{$tipo}/painel-form-list.blade.php"));
            $this->assertStringContainsString('<table', $content, "Lista de {$tipo} não tem tabela");
        }
    }

    /**
     * Testa se formulários show têm estrutura de exibição
     */
    public function test_formularios_show_tem_estrutura(): void
    {
        $tipos = ['personagem', 'criatura', 'equipamento', 'magia', 'habilidade', 'cenario'];
        
        foreach ($tipos as $tipo) {
            $content = file_get_contents(resource_path("views/pagina de form show/{$tipo}/painel-form-show.blade.php"));
            $this->assertStringContainsString('panel-show', $content, "Show de {$tipo} não tem panel-show");
        }
    }

    // ==========================================
    // TESTES DE INTEGRAÇÃO DE ROTAS
    // ==========================================

    /**
     * Testa se todas as rotas de biblioteca respondem
     */
    public function test_todas_rotas_biblioteca_respondem(): void
    {
        $tipos = ['personagem', 'criatura', 'equipamento', 'magia', 'habilidade', 'cenario'];
        
        foreach ($tipos as $tipo) {
            // Create - deve redirecionar para login
            $response = $this->get(route('biblioteca.create', $tipo));
            $response->assertRedirect(route('login'));
            
            // Lista - deve redirecionar para login
            $response = $this->get(route('biblioteca.lista', $tipo));
            $response->assertRedirect(route('login'));
        }
    }

    // ==========================================
    // TESTES DE LAYOUT APP
    // ==========================================

    /**
     * Testa se layout app existe
     */
    public function test_layout_app_existe(): void
    {
        $this->assertFileExists(resource_path('views/layouts/app.blade.php'));
    }

    /**
     * Testa se layout app tem estrutura correta
     */
    public function test_layout_app_tem_estrutura_correta(): void
    {
        $content = file_get_contents(resource_path('views/layouts/app.blade.php'));
        
        $this->assertStringContainsString('<!DOCTYPE html>', $content);
        $this->assertStringContainsString('<html', $content);
        $this->assertStringContainsString('<head>', $content);
        $this->assertStringContainsString('<body', $content);
        $this->assertStringContainsString("@yield('content')", $content);
    }

    // ==========================================
    // TESTES DE IMAGENS
    // ==========================================

    /**
     * Testa se diretório de imagens existe
     */
    public function test_diretorio_imagens_existe(): void
    {
        $this->assertDirectoryExists(public_path('images'));
    }

    /**
     * Testa se diretório de imagens antigo existe
     */
    public function test_diretorio_imagens_antigo_existe(): void
    {
        $this->assertDirectoryExists(public_path('imagens'));
    }

    // ==========================================
    // TESTES DE MIGRATIONS
    // ==========================================

    /**
     * Testa se migration de criaturas existe
     */
    public function test_migration_criaturas_existe(): void
    {
        $files = glob(database_path('migrations/*_create_criaturas_table.php'));
        $this->assertNotEmpty($files, 'Migration de criaturas não existe');
    }

    /**
     * Testa se migration de personagens existe
     */
    public function test_migration_personagens_existe(): void
    {
        $files = glob(database_path('migrations/*_create_personagens_table.php'));
        $this->assertNotEmpty($files, 'Migration de personagens não existe');
    }

    /**
     * Testa se migration de equipamentos existe
     */
    public function test_migration_equipamentos_existe(): void
    {
        $files = glob(database_path('migrations/*_create_equipamentos_table.php'));
        $this->assertNotEmpty($files, 'Migration de equipamentos não existe');
    }

    /**
     * Testa se migration de magias existe
     */
    public function test_migration_magias_existe(): void
    {
        $files = glob(database_path('migrations/*_create_magias_table.php'));
        $this->assertNotEmpty($files, 'Migration de magias não existe');
    }

    /**
     * Testa se migration de habilidades existe
     */
    public function test_migration_habilidades_existe(): void
    {
        $files = glob(database_path('migrations/*_create_habilidades_table.php'));
        $this->assertNotEmpty($files, 'Migration de habilidades não existe');
    }

    /**
     * Testa se migration de cenarios existe
     */
    public function test_migration_cenarios_existe(): void
    {
        $files = glob(database_path('migrations/*_create_cenarios_table.php'));
        $this->assertNotEmpty($files, 'Migration de cenarios não existe');
    }

    // ==========================================
    // TESTES DE ROTAS INDEX
    // ==========================================

    /**
     * Testa se rotas index existem para todas entidades
     */
    public function test_rotas_index_existem(): void
    {
        $this->assertTrue(\Route::has('criaturas.index'));
        $this->assertTrue(\Route::has('personagens.index'));
        $this->assertTrue(\Route::has('equipamentos.index'));
        $this->assertTrue(\Route::has('magias.index'));
        $this->assertTrue(\Route::has('habilidades.index'));
        $this->assertTrue(\Route::has('cenarios.index'));
    }

    /**
     * Testa se rotas show, edit e create são tratadas pelo BibliotecaController
     * NOTA: As rotas de resource excluem show, create e edit pois
     * são tratadas por biblioteca.show, biblioteca.create e biblioteca.edit
     */
    public function test_rotas_show_edit_create_via_biblioteca(): void
    {
        // As rotas show, edit e create são tratadas via BibliotecaController
        // e não via resource routes individuais
        $this->assertTrue(\Route::has('biblioteca.show'));
        $this->assertTrue(\Route::has('biblioteca.edit'));
        $this->assertTrue(\Route::has('biblioteca.create'));
    }

    // ==========================================
    // TESTES DE ARQUIVOS DE CONFIGURAÇÃO
    // ==========================================

    /**
     * Testa se arquivo web.php existe
     */
    public function test_arquivo_routes_web_existe(): void
    {
        $this->assertFileExists(base_path('routes/web.php'));
    }

    /**
     * Testa se arquivo web.php tem rotas de biblioteca
     */
    public function test_arquivo_routes_web_tem_biblioteca(): void
    {
        $content = file_get_contents(base_path('routes/web.php'));
        
        $this->assertStringContainsString('biblioteca', $content);
        $this->assertStringContainsString('BibliotecaController', $content);
    }

    // ==========================================
    // TESTES DE CSS ESPECÍFICOS
    // ==========================================

    /**
     * Testa se CSS layout biblioteca tem estrutura
     */
    public function test_css_layout_biblioteca_tem_estrutura(): void
    {
        $content = file_get_contents(public_path('css/pagina de biblioteca/layout_biblioteca.css'));
        
        $this->assertNotEmpty($content);
        $this->assertStringContainsString('{', $content);
        $this->assertStringContainsString('}', $content);
    }

    /**
     * Testa se CSS menu tem estrutura
     */
    public function test_css_menu_tem_estrutura(): void
    {
        $content = file_get_contents(public_path('css/pagina de biblioteca/menu.css'));
        
        $this->assertNotEmpty($content);
        $this->assertStringContainsString('{', $content);
        $this->assertStringContainsString('}', $content);
    }

    /**
     * Testa se CSS cards_base tem estrutura
     */
    public function test_css_cards_base_tem_estrutura(): void
    {
        $content = file_get_contents(public_path('css/pagina de biblioteca/cards_base.css'));
        
        $this->assertNotEmpty($content);
        $this->assertStringContainsString('{', $content);
        $this->assertStringContainsString('}', $content);
    }

    // ==========================================
    // TESTES DE VALIDAÇÃO DE ENTIDADES
    // ==========================================

    /**
     * Testa se todos os modelos têm fillable
     */
    public function test_modelos_tem_fillable(): void
    {
        $modelos = [
            \App\Models\Criatura::class,
            \App\Models\Personagem::class,
            \App\Models\Equipamento::class,
            \App\Models\Magia::class,
            \App\Models\Habilidade::class,
            \App\Models\Cenario::class,
        ];
        
        foreach ($modelos as $modelo) {
            $instance = new $modelo();
            $this->assertIsArray($instance->getFillable(), "Modelo {$modelo} não tem fillable como array");
        }
    }

    /**
     * Testa se todos os modelos têm table definida
     */
    public function test_modelos_tem_table(): void
    {
        $modelos = [
            \App\Models\Criatura::class => 'criaturas',
            \App\Models\Personagem::class => 'personagens',
            \App\Models\Equipamento::class => 'equipamentos',
            \App\Models\Magia::class => 'magias',
            \App\Models\Habilidade::class => 'habilidades',
            \App\Models\Cenario::class => 'cenarios',
        ];
        
        foreach ($modelos as $modelo => $tabela) {
            $instance = new $modelo();
            $this->assertEquals($tabela, $instance->getTable(), "Modelo {$modelo} não tem tabela {$tabela}");
        }
    }

    // ==========================================
    // TESTES FINAIS DE ESTRUTURA
    // ==========================================

    /**
     * Testa se diretório controllers/entidades existe
     */
    public function test_diretorio_controllers_entidades_existe(): void
    {
        $this->assertDirectoryExists(app_path('Http/Controllers/entidades'));
    }

    /**
     * Testa se diretório models existe
     */
    public function test_diretorio_models_existe(): void
    {
        $this->assertDirectoryExists(app_path('Models'));
    }

    /**
     * Testa contagem total de views de formulário
     */
    public function test_contagem_views_formulario(): void
    {
        $tipos = ['personagem', 'criatura', 'equipamento', 'magia', 'habilidade', 'cenario'];
        $tiposView = ['create', 'edit', 'list', 'show'];
        
        $count = 0;
        foreach ($tipos as $tipo) {
            foreach ($tiposView as $tipoView) {
                $path = resource_path("views/pagina de form {$tipoView}/{$tipo}/painel-form-{$tipoView}.blade.php");
                if (file_exists($path)) {
                    $count++;
                }
            }
        }
        
        $this->assertEquals(24, $count, 'Devem existir 24 views de formulário (6 tipos × 4 views cada)');
    }
}
