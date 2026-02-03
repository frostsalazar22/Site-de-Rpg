<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

/**
 * Testes completos para a Página de Opções
 * 
 * Cobertura:
 * - Rotas (GET, nomeadas, redirecionamentos)
 * - Layout e estrutura HTML
 * - CSS e estilos
 * - Navbar e header
 * - Cards de navegação (Biblioteca, Simulador, Perfil)
 * - Imagens e alt text
 * - Links e navegação
 * - Sessão de usuário (logado/não logado)
 * - Mensagens de sucesso
 * - Logout
 * - Acessibilidade
 */
class PaginaOpcoesTest extends TestCase
{
    // ==========================================
    // TESTES DE ROTAS
    // ==========================================

    /**
     * Testa se a página de opções retorna status 200
     */
    public function test_pagina_opcoes_retorna_status_200(): void
    {
        $response = $this->get('/opcoes');

        $response->assertStatus(200);
    }

    /**
     * Testa se a rota nomeada 'opcoes' funciona
     */
    public function test_rota_nomeada_opcoes_funciona(): void
    {
        $response = $this->get(route('opcoes'));

        $response->assertStatus(200);
    }

    /**
     * Testa se a rota está registrada corretamente
     */
    public function test_rota_opcoes_esta_registrada(): void
    {
        $this->assertTrue(\Route::has('opcoes'));
    }

    /**
     * Testa se rota inexistente retorna 404
     */
    public function test_rota_inexistente_retorna_404(): void
    {
        $response = $this->get('/opcoes/pagina-inexistente');

        $response->assertStatus(404);
    }

    // ==========================================
    // TESTES DE ESTRUTURA HTML BÁSICA
    // ==========================================

    /**
     * Testa se DOCTYPE está presente
     */
    public function test_doctype_presente(): void
    {
        $response = $this->get(route('opcoes'));

        $this->assertStringContainsString('<!DOCTYPE html>', $response->getContent());
    }

    /**
     * Testa se lang está definido como pt-BR
     */
    public function test_lang_pt_br(): void
    {
        $response = $this->get(route('opcoes'));

        $response->assertSee('lang="pt-BR"', false);
    }

    /**
     * Testa se charset UTF-8 está presente
     */
    public function test_charset_utf8(): void
    {
        $response = $this->get(route('opcoes'));

        $response->assertSee('charset="UTF-8"', false);
    }

    /**
     * Testa se meta viewport está presente
     */
    public function test_meta_viewport(): void
    {
        $response = $this->get(route('opcoes'));

        $response->assertSee('name="viewport"', false);
        $response->assertSee('width=device-width', false);
    }

    /**
     * Testa se o título da página está correto
     */
    public function test_titulo_pagina_correto(): void
    {
        $response = $this->get(route('opcoes'));

        $response->assertSee('<title>Opções - Circuito RPG</title>', false);
    }

    // ==========================================
    // TESTES DE CSS
    // ==========================================

    /**
     * Testa se CSS da página de opções está carregado
     */
    public function test_css_pagina_opcoes_carregado(): void
    {
        $response = $this->get(route('opcoes'));

        $response->assertSee('pagina_opcoes.css', false);
    }

    /**
     * Testa se o arquivo CSS existe
     */
    public function test_arquivo_css_existe(): void
    {
        $this->assertFileExists(public_path('css/pagina de opçoes/pagina_opcoes.css'));
    }

    /**
     * Testa se estilos inline do logout existem
     */
    public function test_estilos_logout_link(): void
    {
        $response = $this->get(route('opcoes'));

        $response->assertSee('.logout-link', false);
        $response->assertSee('cursor: pointer', false);
    }

    /**
     * Testa se estilos do alert-success existem
     */
    public function test_estilos_alert_success(): void
    {
        $response = $this->get(route('opcoes'));

        $response->assertSee('.alert-success', false);
        $response->assertSee('animation: slideDown', false);
    }

    /**
     * Testa se keyframes slideDown existe
     */
    public function test_keyframes_slidedown(): void
    {
        $response = $this->get(route('opcoes'));

        $response->assertSee('@keyframes slideDown', false);
    }

    // ==========================================
    // TESTES DO HEADER/NAVBAR
    // ==========================================

    /**
     * Testa se navbar existe
     */
    public function test_navbar_existe(): void
    {
        $response = $this->get(route('opcoes'));

        $response->assertSee('class="navbar"', false);
    }

    /**
     * Testa se header está presente
     */
    public function test_header_presente(): void
    {
        $response = $this->get(route('opcoes'));

        $response->assertSee('<header', false);
    }

    /**
     * Testa se logo está presente
     */
    public function test_logo_presente(): void
    {
        $response = $this->get(route('opcoes'));

        $response->assertSee('class="logo"', false);
        $response->assertSee('Circuito RPG', false);
    }

    /**
     * Testa se user-info está presente
     */
    public function test_user_info_presente(): void
    {
        $response = $this->get(route('opcoes'));

        $response->assertSee('class="user-info"', false);
    }

    /**
     * Testa se ícone de usuário existe
     */
    public function test_icone_usuario_existe(): void
    {
        $response = $this->get(route('opcoes'));

        $response->assertSee('class="icon-user"', false);
    }

    // ==========================================
    // TESTES DE CONTEÚDO PRINCIPAL
    // ==========================================

    /**
     * Testa se container principal existe
     */
    public function test_container_principal_existe(): void
    {
        $response = $this->get(route('opcoes'));

        $response->assertSee('class="container"', false);
    }

    /**
     * Testa se main está presente
     */
    public function test_main_presente(): void
    {
        $response = $this->get(route('opcoes'));

        $response->assertSee('<main', false);
    }

    /**
     * Testa se título principal está presente
     */
    public function test_titulo_principal_presente(): void
    {
        $response = $this->get(route('opcoes'));

        $response->assertSee('Escolha Sua Jornada', false);
        $response->assertSee('<h1>', false);
    }

    /**
     * Testa se subtítulo está presente
     */
    public function test_subtitulo_presente(): void
    {
        $response = $this->get(route('opcoes'));

        $response->assertSee('class="subtitle"', false);
        $response->assertSee('Explore mundos infinitos', false);
    }

    /**
     * Testa se seção de cards existe
     */
    public function test_secao_cards_existe(): void
    {
        $response = $this->get(route('opcoes'));

        $response->assertSee('class="cards"', false);
        $response->assertSee('<section', false);
    }

    // ==========================================
    // TESTES DO CARD BIBLIOTECA
    // ==========================================

    /**
     * Testa se card biblioteca existe
     */
    public function test_card_biblioteca_existe(): void
    {
        $response = $this->get(route('opcoes'));

        $response->assertSee('class="card biblioteca"', false);
    }

    /**
     * Testa se card biblioteca tem link correto
     */
    public function test_card_biblioteca_link_correto(): void
    {
        $response = $this->get(route('opcoes'));

        $response->assertSee('href="' . route('biblioteca.home') . '"', false);
    }

    /**
     * Testa se card biblioteca tem título
     */
    public function test_card_biblioteca_titulo(): void
    {
        $response = $this->get(route('opcoes'));

        $response->assertSee('<h2>Biblioteca</h2>', false);
    }

    /**
     * Testa se card biblioteca tem descrição
     */
    public function test_card_biblioteca_descricao(): void
    {
        $response = $this->get(route('opcoes'));

        $response->assertSee('Crie, visualize, edite e organize todas as suas fichas', false);
    }

    /**
     * Testa se card biblioteca tem imagem
     */
    public function test_card_biblioteca_imagem(): void
    {
        $response = $this->get(route('opcoes'));

        $response->assertSee('alt="Biblioteca"', false);
    }

    /**
     * Testa se card biblioteca tem ícone
     */
    public function test_card_biblioteca_icone(): void
    {
        $response = $this->get(route('opcoes'));

        $content = $response->getContent();
        
        // Verifica que há um card-icon associado à biblioteca
        $this->assertStringContainsString('class="card-icon"', $content);
    }

    // ==========================================
    // TESTES DO CARD SIMULADOR
    // ==========================================

    /**
     * Testa se card simulador existe
     */
    public function test_card_simulador_existe(): void
    {
        $response = $this->get(route('opcoes'));

        $response->assertSee('class="card simulacao"', false);
    }

    /**
     * Testa se card simulador tem link correto
     */
    public function test_card_simulador_link_correto(): void
    {
        $response = $this->get(route('opcoes'));

        $response->assertSee('href="' . route('modosimulador') . '"', false);
    }

    /**
     * Testa se card simulador tem título
     */
    public function test_card_simulador_titulo(): void
    {
        $response = $this->get(route('opcoes'));

        $response->assertSee('<h2>Simulador</h2>', false);
    }

    /**
     * Testa se card simulador tem descrição
     */
    public function test_card_simulador_descricao(): void
    {
        $response = $this->get(route('opcoes'));

        $response->assertSee('Entre em ação!', false);
        $response->assertSee('Modo solo ou em grupo', false);
    }

    /**
     * Testa se card simulador tem imagem
     */
    public function test_card_simulador_imagem(): void
    {
        $response = $this->get(route('opcoes'));

        $response->assertSee('alt="Simulação"', false);
    }

    // ==========================================
    // TESTES DO CARD PERFIL
    // ==========================================

    /**
     * Testa se card perfil existe
     */
    public function test_card_perfil_existe(): void
    {
        $response = $this->get(route('opcoes'));

        $response->assertSee('class="card perfil"', false);
    }

    /**
     * Testa se card perfil tem link correto
     */
    public function test_card_perfil_link_correto(): void
    {
        $response = $this->get(route('opcoes'));

        $response->assertSee('href="' . route('perfil') . '"', false);
    }

    /**
     * Testa se card perfil tem título
     */
    public function test_card_perfil_titulo(): void
    {
        $response = $this->get(route('opcoes'));

        $response->assertSee('<h2>Perfil</h2>', false);
    }

    /**
     * Testa se card perfil tem descrição
     */
    public function test_card_perfil_descricao(): void
    {
        $response = $this->get(route('opcoes'));

        $response->assertSee('Gerencie sua conta', false);
        $response->assertSee('visualize suas estatísticas', false);
    }

    /**
     * Testa se card perfil tem imagem
     */
    public function test_card_perfil_imagem(): void
    {
        $response = $this->get(route('opcoes'));

        $response->assertSee('alt="Perfil"', false);
    }

    // ==========================================
    // TESTES DE IMAGENS
    // ==========================================

    /**
     * Testa se todas as imagens têm atributo src
     */
    public function test_imagens_tem_src(): void
    {
        $response = $this->get(route('opcoes'));
        $content = $response->getContent();

        // Conta imagens com src
        preg_match_all('/<img[^>]+src=/', $content, $matches);
        $this->assertGreaterThanOrEqual(3, count($matches[0]));
    }

    /**
     * Testa se todas as imagens têm alt text
     */
    public function test_imagens_tem_alt(): void
    {
        $response = $this->get(route('opcoes'));
        $content = $response->getContent();

        // Verifica que todas as 3 imagens têm alt
        $response->assertSee('alt="Biblioteca"', false);
        $response->assertSee('alt="Simulação"', false);
        $response->assertSee('alt="Perfil"', false);
    }

    /**
     * Testa se URLs das imagens são válidas
     */
    public function test_urls_imagens_validas(): void
    {
        $response = $this->get(route('opcoes'));
        $content = $response->getContent();

        // Verifica se URLs do Pinterest estão presentes
        $this->assertStringContainsString('pinimg.com', $content);
    }

    /**
     * Testa quantidade de imagens na página
     */
    public function test_quantidade_imagens(): void
    {
        $response = $this->get(route('opcoes'));
        $content = $response->getContent();

        preg_match_all('/<img[^>]+>/', $content, $matches);
        $this->assertEquals(3, count($matches[0]));
    }

    // ==========================================
    // TESTES DE CARDS (ESTRUTURA GERAL)
    // ==========================================

    /**
     * Testa se existem 3 cards
     */
    public function test_quantidade_cards(): void
    {
        $response = $this->get(route('opcoes'));
        $content = $response->getContent();

        // Conta cards
        preg_match_all('/class="card\s/', $content, $matches);
        $this->assertEquals(3, count($matches[0]));
    }

    /**
     * Testa se todos os cards são links
     */
    public function test_cards_sao_links(): void
    {
        $response = $this->get(route('opcoes'));
        $content = $response->getContent();

        // Verifica que cards são elementos <a>
        preg_match_all('/<a[^>]+class="card/', $content, $matches);
        $this->assertEquals(3, count($matches[0]));
    }

    /**
     * Testa se todos os cards têm card-icon
     */
    public function test_cards_tem_icones(): void
    {
        $response = $this->get(route('opcoes'));
        $content = $response->getContent();

        preg_match_all('/class="card-icon"/', $content, $matches);
        $this->assertEquals(3, count($matches[0]));
    }

    /**
     * Testa se todos os cards têm títulos h2
     */
    public function test_cards_tem_titulos_h2(): void
    {
        $response = $this->get(route('opcoes'));
        $content = $response->getContent();

        // Conta h2 dentro dos cards (deve ser 3)
        preg_match_all('/<h2>[^<]+<\/h2>/', $content, $matches);
        $this->assertGreaterThanOrEqual(3, count($matches[0]));
    }

    /**
     * Testa se todos os cards têm parágrafos de descrição
     */
    public function test_cards_tem_descricoes(): void
    {
        $response = $this->get(route('opcoes'));
        $content = $response->getContent();

        // Verifica descrições dos cards
        $this->assertStringContainsString('suas fichas', $content);
        $this->assertStringContainsString('suas sessões de RPG', $content);
        $this->assertStringContainsString('sua experiência', $content);
    }

    // ==========================================
    // TESTES DE SESSÃO - USUÁRIO NÃO LOGADO
    // ==========================================

    /**
     * Testa mensagem para usuário não logado
     */
    public function test_mensagem_usuario_nao_logado(): void
    {
        $response = $this->get(route('opcoes'));

        $response->assertSee('Bem-vindo, Aventureiro!', false);
    }

    /**
     * Testa que logout não aparece para usuário não logado
     */
    public function test_logout_nao_aparece_para_usuario_nao_logado(): void
    {
        $response = $this->get(route('opcoes'));

        // Verifica que o formulário de logout não está presente
        $response->assertDontSee('class="logout-link">Logout</button>', false);
    }

    // ==========================================
    // TESTES DE SESSÃO - USUÁRIO LOGADO
    // ==========================================

    /**
     * Testa mensagem para usuário logado
     */
    public function test_mensagem_usuario_logado(): void
    {
        $response = $this->withSession(['user' => ['name' => 'João Teste']])
                         ->get(route('opcoes'));

        $response->assertSee('Bem-vindo, João Teste!', false);
    }

    /**
     * Testa que logout aparece para usuário logado
     */
    public function test_logout_aparece_para_usuario_logado(): void
    {
        $response = $this->withSession(['user' => ['name' => 'Maria']])
                         ->get(route('opcoes'));

        $response->assertSee('Logout', false);
        $response->assertSee('class="logout-link"', false);
    }

    /**
     * Testa formulário de logout para usuário logado
     */
    public function test_formulario_logout_para_usuario_logado(): void
    {
        $response = $this->withSession(['user' => ['name' => 'Carlos']])
                         ->get(route('opcoes'));

        $response->assertSee('action="' . route('logout') . '"', false);
        $response->assertSee('method="POST"', false);
    }

    /**
     * Testa CSRF no formulário de logout
     */
    public function test_csrf_no_formulario_logout(): void
    {
        $response = $this->withSession(['user' => ['name' => 'Ana']])
                         ->get(route('opcoes'));

        // Verifica que @csrf está renderizado
        $response->assertSee('name="_token"', false);
    }

    /**
     * Testa que nome do usuário é exibido corretamente
     */
    public function test_nome_usuario_exibido(): void
    {
        $response = $this->withSession(['user' => ['name' => 'Aventureiro Épico']])
                         ->get(route('opcoes'));

        $response->assertSee('Aventureiro Épico', false);
    }

    /**
     * Testa usuário com nome especial
     */
    public function test_usuario_com_nome_especial(): void
    {
        $response = $this->withSession(['user' => ['name' => "O'Connor José"]])
                         ->get(route('opcoes'));

        // Blade escapa apóstrofo para HTML entity
        $response->assertSee('O&#039;Connor José', false);
    }

    // ==========================================
    // TESTES DE MENSAGENS DE SUCESSO
    // ==========================================

    /**
     * Testa exibição de mensagem de sucesso
     */
    public function test_mensagem_sucesso_exibida(): void
    {
        $response = $this->withSession(['success' => 'Operação realizada com sucesso!'])
                         ->get(route('opcoes'));

        $response->assertSee('Operação realizada com sucesso!', false);
    }

    /**
     * Testa classe alert-success na mensagem
     */
    public function test_classe_alert_success(): void
    {
        $response = $this->withSession(['success' => 'Teste de alerta'])
                         ->get(route('opcoes'));

        $response->assertSee('class="alert alert-success"', false);
    }

    /**
     * Testa ícone de check na mensagem de sucesso
     */
    public function test_icone_check_mensagem_sucesso(): void
    {
        $response = $this->withSession(['success' => 'Login realizado'])
                         ->get(route('opcoes'));

        $response->assertSee('✓', false);
    }

    /**
     * Testa que sem success na sessão não exibe alert
     */
    public function test_sem_success_nao_exibe_alert(): void
    {
        $response = $this->get(route('opcoes'));

        $response->assertDontSee('class="alert alert-success"', false);
    }

    // ==========================================
    // TESTES DE NAVEGAÇÃO
    // ==========================================

    /**
     * Testa navegação para biblioteca
     */
    public function test_navegacao_para_biblioteca(): void
    {
        $response = $this->get(route('opcoes'));
        $response->assertStatus(200);

        // Verifica que o link para biblioteca está presente
        $response->assertSee('href="' . route('biblioteca.home') . '"', false);
        
        // Rota pode redirecionar se requer autenticação
        $bibliotecaResponse = $this->get(route('biblioteca.home'));
        $this->assertTrue(in_array($bibliotecaResponse->getStatusCode(), [200, 302]));
    }

    /**
     * Testa navegação para simulador
     */
    public function test_navegacao_para_simulador(): void
    {
        $response = $this->get(route('opcoes'));
        $response->assertStatus(200);

        // Verifica que o link para simulador está presente
        $response->assertSee('href="' . route('modosimulador') . '"', false);
        
        // Rota pode redirecionar se requer autenticação
        $simuladorResponse = $this->get(route('modosimulador'));
        $this->assertTrue(in_array($simuladorResponse->getStatusCode(), [200, 302]));
    }

    /**
     * Testa navegação para perfil
     */
    public function test_navegacao_para_perfil(): void
    {
        $response = $this->get(route('opcoes'));
        $response->assertStatus(200);

        // Verifica que o link para perfil está presente
        $response->assertSee('href="' . route('perfil') . '"', false);
        
        // Rota pode redirecionar se requer autenticação
        $perfilResponse = $this->get(route('perfil'));
        $this->assertTrue(in_array($perfilResponse->getStatusCode(), [200, 302]));
    }

    /**
     * Testa que rota de logout existe
     */
    public function test_rota_logout_existe(): void
    {
        $this->assertTrue(\Route::has('logout'));
    }

    /**
     * Testa que logout requer POST
     */
    public function test_logout_requer_post(): void
    {
        $response = $this->get('/logout');

        // GET em logout deve retornar 405 (Method Not Allowed) ou redirecionar
        $this->assertTrue(in_array($response->getStatusCode(), [302, 405]));
    }

    // ==========================================
    // TESTES DE ROTAS DESTINO
    // ==========================================

    /**
     * Testa que rota biblioteca.home existe
     */
    public function test_rota_biblioteca_home_existe(): void
    {
        $this->assertTrue(\Route::has('biblioteca.home'));
    }

    /**
     * Testa que rota modosimulador existe
     */
    public function test_rota_modosimulador_existe(): void
    {
        $this->assertTrue(\Route::has('modosimulador'));
    }

    /**
     * Testa que rota perfil existe
     */
    public function test_rota_perfil_existe(): void
    {
        $this->assertTrue(\Route::has('perfil'));
    }

    // ==========================================
    // TESTES DE ELEMENTOS SEMÂNTICOS
    // ==========================================

    /**
     * Testa estrutura semântica HTML
     */
    public function test_estrutura_semantica(): void
    {
        $response = $this->get(route('opcoes'));

        $response->assertSee('<header', false);
        $response->assertSee('<main', false);
        $response->assertSee('<section', false);
    }

    /**
     * Testa hierarquia de títulos
     */
    public function test_hierarquia_titulos(): void
    {
        $response = $this->get(route('opcoes'));

        // Deve ter h1 para título principal
        $response->assertSee('<h1>', false);
        // Deve ter h2 para subtítulos dos cards
        $response->assertSee('<h2>', false);
    }

    // ==========================================
    // TESTES DE ACESSIBILIDADE
    // ==========================================

    /**
     * Testa que imagens têm alt text descritivo
     */
    public function test_imagens_alt_descritivo(): void
    {
        $response = $this->get(route('opcoes'));

        // Verifica que alt não está vazio
        $response->assertDontSee('alt=""', false);
    }

    /**
     * Testa que cards são navegáveis (são links)
     */
    public function test_cards_navegaveis(): void
    {
        $response = $this->get(route('opcoes'));
        $content = $response->getContent();

        // Todos os cards devem ser <a> tags com href
        preg_match_all('/<a[^>]+href="[^"]+"\s+class="card/', $content, $matches);
        $this->assertEquals(3, count($matches[0]));
    }

    /**
     * Testa que botão logout é um button
     */
    public function test_logout_e_button(): void
    {
        $response = $this->withSession(['user' => ['name' => 'Teste']])
                         ->get(route('opcoes'));

        $response->assertSee('<button type="submit" class="logout-link">', false);
    }

    // ==========================================
    // TESTES DE CONTEÚDO EM PORTUGUÊS
    // ==========================================

    /**
     * Testa que conteúdo está em português
     */
    public function test_conteudo_em_portugues(): void
    {
        $response = $this->get(route('opcoes'));

        // Verifica palavras em português
        $response->assertSee('Escolha', false);
        $response->assertSee('Jornada', false);
        $response->assertSee('Biblioteca', false);
        $response->assertSee('Simulador', false);
        $response->assertSee('Perfil', false);
    }

    /**
     * Testa mensagens de boas-vindas em português
     */
    public function test_boas_vindas_portugues(): void
    {
        $response = $this->get(route('opcoes'));

        $response->assertSee('Bem-vindo', false);
    }

    // ==========================================
    // TESTES DE PERFORMANCE
    // ==========================================

    /**
     * Testa se página carrega em tempo aceitável
     */
    public function test_pagina_carrega_sem_timeout(): void
    {
        $start = microtime(true);
        $response = $this->get(route('opcoes'));
        $duration = microtime(true) - $start;

        $response->assertStatus(200);
        $this->assertLessThan(5, $duration);
    }

    /**
     * Testa múltiplos acessos consecutivos
     */
    public function test_multiplos_acessos_consecutivos(): void
    {
        for ($i = 0; $i < 3; $i++) {
            $response = $this->get(route('opcoes'));
            $response->assertStatus(200);
        }
    }

    // ==========================================
    // TESTES DE ESTILOS INLINE
    // ==========================================

    /**
     * Testa estilos inline do formulário logout
     */
    public function test_estilos_inline_logout(): void
    {
        $response = $this->withSession(['user' => ['name' => 'User']])
                         ->get(route('opcoes'));

        $response->assertSee('style="display: inline;"', false);
    }

    /**
     * Testa estilos inline do alert
     */
    public function test_estilos_inline_alert(): void
    {
        $response = $this->withSession(['success' => 'Teste'])
                         ->get(route('opcoes'));

        $response->assertSee('max-width: 1200px', false);
        $response->assertSee('border-radius: 8px', false);
    }

    // ==========================================
    // TESTES COMBINADOS
    // ==========================================

    /**
     * Testa usuário logado com mensagem de sucesso
     */
    public function test_usuario_logado_com_mensagem_sucesso(): void
    {
        $response = $this->withSession([
            'user' => ['name' => 'Pedro'],
            'success' => 'Bem-vindo de volta!'
        ])->get(route('opcoes'));

        $response->assertSee('Bem-vindo, Pedro!', false);
        $response->assertSee('Bem-vindo de volta!', false);
        $response->assertSee('Logout', false);
    }

    /**
     * Testa página completa renderizada
     */
    public function test_pagina_completa_renderizada(): void
    {
        $response = $this->get(route('opcoes'));
        $content = $response->getContent();

        // Verifica elementos essenciais
        $this->assertStringContainsString('<html', $content);
        $this->assertStringContainsString('</html>', $content);
        $this->assertStringContainsString('<head>', $content);
        $this->assertStringContainsString('</head>', $content);
        $this->assertStringContainsString('<body>', $content);
        $this->assertStringContainsString('</body>', $content);
    }

    /**
     * Testa que não há erros de sintaxe visíveis
     */
    public function test_sem_erros_visiveis(): void
    {
        $response = $this->get(route('opcoes'));

        // Não deve conter mensagens de erro PHP/Laravel
        $response->assertDontSee('Error', false);
        $response->assertDontSee('Exception', false);
        $response->assertDontSee('Whoops', false);
    }

    /**
     * Testa transição do logout button
     */
    public function test_transicao_logout_hover(): void
    {
        $response = $this->get(route('opcoes'));

        $response->assertSee('transition: color 0.3s', false);
    }

    /**
     * Testa cor do logout no hover
     */
    public function test_cor_logout_hover(): void
    {
        $response = $this->get(route('opcoes'));

        $response->assertSee('.logout-link:hover', false);
        $response->assertSee('color: #fff', false);
    }
}
