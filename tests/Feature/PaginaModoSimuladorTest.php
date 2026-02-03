<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

/**
 * Testes completos para a Página de Modo Simulador
 * 
 * Verifica:
 * - Carregamento da página
 * - Autenticação necessária
 * - Estrutura HTML e conteúdo
 * - Cards dos modos (Mestre, Solo, Grupo)
 * - Rotas e redirecionamentos
 * - CSS e assets
 * - JavaScript e funções
 * - Ícones/emojis
 * - Formulário de seleção de cargo
 */
class PaginaModoSimuladorTest extends TestCase
{
    use RefreshDatabase;
    /**
     * Retorna uma sessão de usuário válida para testes
     */
    protected function getUserSession(): array
    {
        return [
            'user' => [
                'id' => 1,
                'name' => 'Test User',
                'email' => 'test@example.com',
            ]
        ];
    }

    // ==========================================
    // TESTES DE ACESSO E AUTENTICAÇÃO
    // ==========================================

    /**
     * Testa se a página de modo simulador carrega com usuário logado
     */
    public function test_pagina_modosimulador_carrega_com_usuario_logado(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('modosimulador'));

        $response->assertStatus(200);
    }

    /**
     * Testa se a página redireciona para login sem autenticação
     */
    public function test_pagina_modosimulador_redireciona_sem_autenticacao(): void
    {
        $response = $this->get(route('modosimulador'));

        $response->assertRedirect(route('login'));
    }

    /**
     * Testa se a rota modosimulador existe
     */
    public function test_rota_modosimulador_existe(): void
    {
        $this->assertTrue(
            \Route::has('modosimulador'),
            'A rota "modosimulador" deveria existir'
        );
    }

    /**
     * Testa se a rota simulador existe
     */
    public function test_rota_simulador_existe(): void
    {
        $this->assertTrue(
            \Route::has('simulador'),
            'A rota "simulador" deveria existir'
        );
    }

    /**
     * Testa se a rota simulador.mestre existe
     */
    public function test_rota_simulador_mestre_existe(): void
    {
        $this->assertTrue(
            \Route::has('simulador.mestre'),
            'A rota "simulador.mestre" deveria existir'
        );
    }

    // ==========================================
    // TESTES DE ESTRUTURA HTML
    // ==========================================

    /**
     * Testa se o título da página está correto
     */
    public function test_titulo_pagina_esta_correto(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('modosimulador'));

        $response->assertStatus(200);
        $response->assertSee('<title>Escolha o Modo</title>', false);
    }

    /**
     * Testa se o cabeçalho principal está presente
     */
    public function test_cabecalho_rpg_master_presente(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('modosimulador'));

        $response->assertStatus(200);
        $response->assertSee('RPG Master');
    }

    /**
     * Testa se o subtítulo está presente
     */
    public function test_subtitulo_escolha_modo_presente(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('modosimulador'));

        $response->assertStatus(200);
        $response->assertSee('Escolha seu modo de simulação');
    }

    /**
     * Testa se a descrição está presente
     */
    public function test_descricao_pagina_presente(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('modosimulador'));

        $response->assertStatus(200);
        $response->assertSee('Você pode testar o simulador sozinho');
        $response->assertSee('modo multiplayer com amigos');
    }

    /**
     * Testa se o container principal existe
     */
    public function test_container_principal_existe(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('modosimulador'));

        $response->assertStatus(200);
        $response->assertSee('class="container"', false);
    }

    /**
     * Testa se o footer está presente
     */
    public function test_footer_presente(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('modosimulador'));

        $response->assertStatus(200);
        $response->assertSee('<footer>', false);
        $response->assertSee('Selecione o modo de simulação e comece sua aventura!');
    }

    /**
     * Testa se a estrutura HTML está completa
     */
    public function test_estrutura_html_completa(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('modosimulador'));

        $response->assertStatus(200);
        $response->assertSee('<!DOCTYPE html>', false);
        $response->assertSee('<html lang="pt-BR">', false);
        $response->assertSee('<head>', false);
        $response->assertSee('<body>', false);
        $response->assertSee('</html>', false);
    }

    /**
     * Testa se o meta charset está presente
     */
    public function test_meta_charset_presente(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('modosimulador'));

        $response->assertStatus(200);
        $response->assertSee('charset="UTF-8"', false);
    }

    /**
     * Testa se o meta viewport está presente
     */
    public function test_meta_viewport_presente(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('modosimulador'));

        $response->assertStatus(200);
        $response->assertSee('name="viewport"', false);
    }

    // ==========================================
    // TESTES DO CARD MODO MESTRE
    // ==========================================

    /**
     * Testa se o card Modo Mestre existe
     */
    public function test_card_modo_mestre_existe(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('modosimulador'));

        $response->assertStatus(200);
        $response->assertSee('Modo Mestre');
    }

    /**
     * Testa se o ícone do Modo Mestre está presente
     */
    public function test_icone_modo_mestre_presente(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('modosimulador'));

        $response->assertStatus(200);
        $response->assertSee('🎭'); // Emoji de teatro/máscara
    }

    /**
     * Testa se a descrição do Modo Mestre está presente
     */
    public function test_descricao_modo_mestre_presente(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('modosimulador'));

        $response->assertStatus(200);
        $response->assertSee('Controle total da campanha com todos os poderes do mestre');
    }

    /**
     * Testa se as características do Modo Mestre estão listadas
     */
    public function test_caracteristicas_modo_mestre_listadas(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('modosimulador'));

        $response->assertStatus(200);
        $response->assertSee('Controle total dos NPCs');
        $response->assertSee('Gerenciamento de cenário');
        $response->assertSee('Narrativa completa');
    }

    /**
     * Testa se o card Modo Mestre tem link para simulador.mestre
     */
    public function test_card_modo_mestre_tem_link_correto(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('modosimulador'));

        $response->assertStatus(200);
        $expectedUrl = route('simulador.mestre');
        $response->assertSee($expectedUrl, false);
    }

    // ==========================================
    // TESTES DO CARD MODO SOLO
    // ==========================================

    /**
     * Testa se o card Modo Solo existe
     */
    public function test_card_modo_solo_existe(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('modosimulador'));

        $response->assertStatus(200);
        $response->assertSee('Modo Solo');
    }

    /**
     * Testa se o ícone do Modo Solo está presente
     */
    public function test_icone_modo_solo_presente(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('modosimulador'));

        $response->assertStatus(200);
        $response->assertSee('👤'); // Emoji de pessoa
    }

    /**
     * Testa se a descrição do Modo Solo está presente
     */
    public function test_descricao_modo_solo_presente(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('modosimulador'));

        $response->assertStatus(200);
        $response->assertSee('Ideal para testes rápidos, criaturas e mecânicas');
    }

    /**
     * Testa se as características do Modo Solo estão listadas
     */
    public function test_caracteristicas_modo_solo_listadas(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('modosimulador'));

        $response->assertStatus(200);
        $response->assertSee('Controle total');
        $response->assertSee('Testes de balanceamento');
        $response->assertSee('Experimentação livre');
    }

    /**
     * Testa se o card Modo Solo tem link correto com parâmetro modo=solo
     */
    public function test_card_modo_solo_tem_link_correto(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('modosimulador'));

        $response->assertStatus(200);
        $expectedUrl = route('simulador', ['modo' => 'solo']);
        $response->assertSee($expectedUrl, false);
    }

    // ==========================================
    // TESTES DO CARD MODO GRUPO
    // ==========================================

    /**
     * Testa se o card Modo Grupo existe
     */
    public function test_card_modo_grupo_existe(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('modosimulador'));

        $response->assertStatus(200);
        $response->assertSee('Modo Grupo');
    }

    /**
     * Testa se o ícone do Modo Grupo está presente
     */
    public function test_icone_modo_grupo_presente(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('modosimulador'));

        $response->assertStatus(200);
        $response->assertSee('👥'); // Emoji de grupo
    }

    /**
     * Testa se a descrição do Modo Grupo está presente
     */
    public function test_descricao_modo_grupo_presente(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('modosimulador'));

        $response->assertStatus(200);
        $response->assertSee('Jogue com amigos em tempo real, com chat e sincronização');
    }

    /**
     * Testa se as características do Modo Grupo estão listadas
     */
    public function test_caracteristicas_modo_grupo_listadas(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('modosimulador'));

        $response->assertStatus(200);
        $response->assertSee('Multiplayer em tempo real');
        $response->assertSee('Chat compartilhado');
        $response->assertSee('Sincronização automática');
    }

    /**
     * Testa se o formulário de seleção de cargo existe
     */
    public function test_formulario_selecao_cargo_existe(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('modosimulador'));

        $response->assertStatus(200);
        $response->assertSee('<select id="role"', false);
        $response->assertSee('name="role"', false);
    }

    /**
     * Testa se o label do cargo existe
     */
    public function test_label_cargo_existe(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('modosimulador'));

        $response->assertStatus(200);
        $response->assertSee('Escolha seu cargo:');
        $response->assertSee('<label for="role">', false);
    }

    /**
     * Testa se as opções de cargo estão presentes
     */
    public function test_opcoes_cargo_presentes(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('modosimulador'));

        $response->assertStatus(200);
        $response->assertSee('<option value="" selected disabled>Selecione</option>', false);
        $response->assertSee('<option value="mestre">Mestre</option>', false);
        $response->assertSee('<option value="jogador">Jogador</option>', false);
    }

    /**
     * Testa se o select tem evento onchange
     */
    public function test_select_tem_evento_onchange(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('modosimulador'));

        $response->assertStatus(200);
        $response->assertSee('onchange="redirectGrupo()"', false);
    }

    // ==========================================
    // TESTES DE CARDS E ESTRUTURA
    // ==========================================

    /**
     * Testa se existem exatamente 3 cards na página
     */
    public function test_existem_tres_cards(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('modosimulador'));

        $response->assertStatus(200);
        $content = $response->getContent();
        
        // Conta quantas vezes 'class="card"' aparece
        $cardCount = substr_count($content, 'class="card"');
        $this->assertEquals(3, $cardCount, 'Deveria haver exatamente 3 cards');
    }

    /**
     * Testa se os cards têm classe correta
     */
    public function test_cards_tem_classe_card(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('modosimulador'));

        $response->assertStatus(200);
        $response->assertSee('class="card"', false);
    }

    /**
     * Testa se os ícones têm classe correta
     */
    public function test_icones_tem_classe_icon(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('modosimulador'));

        $response->assertStatus(200);
        $response->assertSee('class="icon"', false);
    }

    /**
     * Testa se existem listas de características
     */
    public function test_listas_caracteristicas_existem(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('modosimulador'));

        $response->assertStatus(200);
        $response->assertSee('<ul>', false);
        $response->assertSee('<li>', false);
    }

    // ==========================================
    // TESTES DE CSS E ASSETS
    // ==========================================

    /**
     * Testa se o CSS está linkado corretamente
     */
    public function test_css_esta_linkado(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('modosimulador'));

        $response->assertStatus(200);
        $response->assertSee('pagina de modosimulador/pagina_modosimulador.css', false);
    }

    /**
     * Testa se o arquivo CSS existe
     */
    public function test_arquivo_css_existe(): void
    {
        $cssPath = public_path('css/pagina de modosimulador/pagina_modosimulador.css');
        $this->assertFileExists($cssPath, 'O arquivo CSS deveria existir');
    }

    /**
     * Testa se o link CSS usa asset helper
     */
    public function test_link_css_usa_asset(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('modosimulador'));

        $response->assertStatus(200);
        $response->assertSee('<link rel="stylesheet" href="', false);
    }

    // ==========================================
    // TESTES DE JAVASCRIPT
    // ==========================================

    /**
     * Testa se o script está presente na página
     */
    public function test_script_presente_na_pagina(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('modosimulador'));

        $response->assertStatus(200);
        $response->assertSee('<script>', false);
        $response->assertSee('</script>', false);
    }

    /**
     * Testa se a função redirectGrupo está definida
     */
    public function test_funcao_redirect_grupo_definida(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('modosimulador'));

        $response->assertStatus(200);
        $response->assertSee('function redirectGrupo()', false);
    }

    /**
     * Testa se a função usa getElementById para role
     */
    public function test_funcao_usa_getelementbyid(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('modosimulador'));

        $response->assertStatus(200);
        $response->assertSee('document.getElementById("role")', false);
    }

    /**
     * Testa se a função redireciona com parâmetros corretos
     */
    public function test_funcao_redireciona_com_parametros(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('modosimulador'));

        $response->assertStatus(200);
        $response->assertSee('modo=grupo', false);
        $response->assertSee('role=${role}', false);
    }

    /**
     * Testa se os cards têm onclick para redirecionamento
     */
    public function test_cards_tem_onclick(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('modosimulador'));

        $response->assertStatus(200);
        $response->assertSee('onclick="window.location.href=', false);
    }

    // ==========================================
    // TESTES DE ROTAS E REDIRECIONAMENTOS
    // ==========================================

    /**
     * Testa se a rota simulador requer modo válido
     */
    public function test_simulador_requer_modo_valido(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador'));

        // Sem modo, deve redirecionar de volta
        $response->assertRedirect(route('modosimulador'));
    }

    /**
     * Testa se modo solo funciona
     */
    public function test_modo_solo_funciona(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
    }

    /**
     * Testa se modo mestre direto funciona
     */
    public function test_modo_mestre_direto_funciona(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador.mestre'));

        $response->assertStatus(200);
    }

    /**
     * Testa se modo grupo sem cargo redireciona
     */
    public function test_modo_grupo_sem_cargo_redireciona(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'grupo']));

        $response->assertRedirect(route('modosimulador'));
    }

    /**
     * Testa se modo grupo com cargo mestre funciona
     */
    public function test_modo_grupo_com_cargo_mestre_funciona(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'grupo', 'role' => 'mestre']));

        $response->assertStatus(200);
    }

    /**
     * Testa se modo grupo com cargo jogador funciona
     */
    public function test_modo_grupo_com_cargo_jogador_funciona(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'grupo', 'role' => 'jogador']));

        $response->assertStatus(200);
    }

    /**
     * Testa se modo inválido redireciona
     */
    public function test_modo_invalido_redireciona(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'invalido']));

        $response->assertRedirect(route('modosimulador'));
    }

    /**
     * Testa se simulador sem login redireciona
     */
    public function test_simulador_sem_login_redireciona(): void
    {
        $response = $this->get(route('simulador', ['modo' => 'solo']));

        $response->assertRedirect(route('login'));
    }

    /**
     * Testa se simulador.mestre sem login redireciona
     */
    public function test_simulador_mestre_sem_login_redireciona(): void
    {
        $response = $this->get(route('simulador.mestre'));

        $response->assertRedirect(route('login'));
    }

    // ==========================================
    // TESTES DE CONTEÚDO DA PÁGINA DO SIMULADOR
    // ==========================================

    /**
     * Testa se a página do simulador carrega com modo solo
     */
    public function test_pagina_simulador_carrega_modo_solo(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
    }

    /**
     * Testa se a view do simulador existe
     */
    public function test_view_simulador_existe(): void
    {
        $viewPath = resource_path('views/pagina de simulador/index.blade.php');
        $this->assertFileExists($viewPath, 'A view do simulador deveria existir');
    }

    /**
     * Testa se a view de modosimulador existe
     */
    public function test_view_modosimulador_existe(): void
    {
        $viewPath = resource_path('views/pagina de modosimulador/index.blade.php');
        $this->assertFileExists($viewPath, 'A view de modosimulador deveria existir');
    }

    // ==========================================
    // TESTES DE CONTROLLER
    // ==========================================

    /**
     * Testa se o SimuladorController existe
     */
    public function test_simulador_controller_existe(): void
    {
        $this->assertTrue(
            class_exists(\App\Http\Controllers\SimuladorController::class),
            'SimuladorController deveria existir'
        );
    }

    /**
     * Testa se o método escolherModo existe
     */
    public function test_metodo_escolher_modo_existe(): void
    {
        $this->assertTrue(
            method_exists(\App\Http\Controllers\SimuladorController::class, 'escolherModo'),
            'Método escolherModo deveria existir'
        );
    }

    /**
     * Testa se o método simulador existe
     */
    public function test_metodo_simulador_existe(): void
    {
        $this->assertTrue(
            method_exists(\App\Http\Controllers\SimuladorController::class, 'simulador'),
            'Método simulador deveria existir'
        );
    }

    /**
     * Testa se o método mestre existe
     */
    public function test_metodo_mestre_existe(): void
    {
        $this->assertTrue(
            method_exists(\App\Http\Controllers\SimuladorController::class, 'mestre'),
            'Método mestre deveria existir'
        );
    }

    // ==========================================
    // TESTES DE ACESSIBILIDADE E SEMÂNTICA
    // ==========================================

    /**
     * Testa se os títulos usam tags H corretas
     */
    public function test_titulos_usam_tags_h_corretas(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('modosimulador'));

        $response->assertStatus(200);
        $response->assertSee('<h1>', false);
        $response->assertSee('<h2>', false);
        $response->assertSee('<h3>', false);
    }

    /**
     * Testa se os cards usam H3 para títulos
     */
    public function test_cards_usam_h3_para_titulos(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('modosimulador'));

        $response->assertStatus(200);
        $response->assertSee('<h3>Modo Mestre</h3>', false);
        $response->assertSee('<h3>Modo Solo</h3>', false);
        $response->assertSee('<h3>Modo Grupo</h3>', false);
    }

    /**
     * Testa se a descrição usa classe correta
     */
    public function test_descricao_usa_classe_correta(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('modosimulador'));

        $response->assertStatus(200);
        $response->assertSee('class="descricao"', false);
    }

    /**
     * Testa se o lang do HTML está definido
     */
    public function test_lang_html_definido(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('modosimulador'));

        $response->assertStatus(200);
        $response->assertSee('lang="pt-BR"', false);
    }

    // ==========================================
    // TESTES DE EMOJIS/ÍCONES
    // ==========================================

    /**
     * Testa se todos os emojis estão presentes
     */
    public function test_todos_emojis_presentes(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('modosimulador'));

        $response->assertStatus(200);
        $response->assertSee('🎭'); // Mestre
        $response->assertSee('👤'); // Solo
        $response->assertSee('👥'); // Grupo
    }

    /**
     * Testa se os emojis estão dentro de divs com classe icon
     */
    public function test_emojis_dentro_de_divs_icon(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('modosimulador'));

        $response->assertStatus(200);
        $content = $response->getContent();
        
        // Verifica se há divs com classe icon
        $this->assertStringContainsString('<div class="icon">', $content);
    }

    // ==========================================
    // TESTES DE INTEGRAÇÃO
    // ==========================================

    /**
     * Testa fluxo completo: modosimulador -> simulador solo
     */
    public function test_fluxo_modosimulador_para_simulador_solo(): void
    {
        // 1. Acessa página de modos
        $response = $this->withSession($this->getUserSession())
                         ->get(route('modosimulador'));
        $response->assertStatus(200);

        // 2. Simula clique no modo solo
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));
        $response->assertStatus(200);
    }

    /**
     * Testa fluxo completo: modosimulador -> simulador mestre
     */
    public function test_fluxo_modosimulador_para_simulador_mestre(): void
    {
        // 1. Acessa página de modos
        $response = $this->withSession($this->getUserSession())
                         ->get(route('modosimulador'));
        $response->assertStatus(200);

        // 2. Simula clique no modo mestre
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador.mestre'));
        $response->assertStatus(200);
    }

    /**
     * Testa fluxo completo: modosimulador -> simulador grupo com cargo
     */
    public function test_fluxo_modosimulador_para_simulador_grupo(): void
    {
        // 1. Acessa página de modos
        $response = $this->withSession($this->getUserSession())
                         ->get(route('modosimulador'));
        $response->assertStatus(200);

        // 2. Simula seleção de cargo jogador no modo grupo
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'grupo', 'role' => 'jogador']));
        $response->assertStatus(200);
    }

    // ==========================================
    // TESTES DE VALIDAÇÃO DO SIMULADOR
    // ==========================================

    /**
     * Testa se simulador passa variáveis corretas para a view
     */
    public function test_simulador_passa_variaveis_para_view(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
        // O simulador deve renderizar a view com as variáveis
        $response->assertViewHas('modo');
        $response->assertViewHas('gridSize');
        $response->assertViewHas('totems');
    }

    /**
     * Testa se modo é passado corretamente
     */
    public function test_modo_passado_corretamente_solo(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
        $response->assertViewHas('modo', 'solo');
    }

    /**
     * Testa se gridSize é passado
     */
    public function test_grid_size_passado(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
        $response->assertViewHas('gridSize', 50);
    }

    /**
     * Testa se totems são passados
     */
    public function test_totems_passados(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
        $response->assertViewHas('totems');
        
        $totems = $response->viewData('totems');
        $this->assertIsArray($totems);
        $this->assertCount(3, $totems);
    }

    /**
     * Testa se totems têm estrutura correta
     */
    public function test_totems_tem_estrutura_correta(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
        
        $totems = $response->viewData('totems');
        
        foreach ($totems as $totem) {
            $this->assertArrayHasKey('id', $totem);
            $this->assertArrayHasKey('name', $totem);
            $this->assertArrayHasKey('type', $totem);
            $this->assertArrayHasKey('border', $totem);
            $this->assertArrayHasKey('image', $totem);
            $this->assertArrayHasKey('x', $totem);
            $this->assertArrayHasKey('y', $totem);
            $this->assertArrayHasKey('movable', $totem);
        }
    }

    /**
     * Testa se role é passado no modo grupo
     */
    public function test_role_passado_modo_grupo(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'grupo', 'role' => 'jogador']));

        $response->assertStatus(200);
        $response->assertViewHas('role', 'jogador');
    }
}
