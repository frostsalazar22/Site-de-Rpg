<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

/**
 * Testes da Página de Informações (Landing Page)
 * 
 * Testa:
 * - Rotas acessíveis
 * - Views carregando corretamente
 * - Links de navegação funcionando
 * - Imagens referenciadas
 * - Elementos HTML presentes
 */
class PaginaInfoTest extends TestCase
{
    /**
     * ==========================================
     * TESTES DE ROTAS E ACESSO
     * ==========================================
     */

    /**
     * Testa se a página inicial (/) carrega com sucesso
     */
    public function test_pagina_inicial_carrega_com_sucesso(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    /**
     * Testa se a rota 'informacoes' está funcionando
     */
    public function test_rota_informacoes_funciona(): void
    {
        $response = $this->get(route('informacoes'));

        $response->assertStatus(200);
    }

    /**
     * Testa se a página de autores carrega com sucesso
     */
    public function test_pagina_autores_carrega_com_sucesso(): void
    {
        $response = $this->get('/info/autores');

        $response->assertStatus(200);
    }

    /**
     * Testa se a rota 'info.autores' está funcionando
     */
    public function test_rota_info_autores_funciona(): void
    {
        $response = $this->get(route('info.autores'));

        $response->assertStatus(200);
    }

    /**
     * ==========================================
     * TESTES DE CONTEÚDO DA PÁGINA INICIAL
     * ==========================================
     */

    /**
     * Testa se o título da página está presente
     */
    public function test_pagina_inicial_tem_titulo(): void
    {
        $response = $this->get('/');

        $response->assertSee('Circuito RPG');
    }

    /**
     * Testa se o cabeçalho principal está presente
     */
    public function test_pagina_inicial_tem_cabecalho(): void
    {
        $response = $this->get('/');

        $response->assertSee('main-header', false);
        $response->assertSee('Circuito RPG');
    }

    /**
     * Testa se a navegação principal está presente
     */
    public function test_pagina_inicial_tem_navegacao(): void
    {
        $response = $this->get('/');

        $response->assertSee('main-nav', false);
        $response->assertSee('Início');
        $response->assertSee('Sobre autores');
    }

    /**
     * Testa se o banner hero está presente
     */
    public function test_pagina_inicial_tem_banner_hero(): void
    {
        $response = $this->get('/');

        $response->assertSee('hero-banner', false);
        $response->assertSee('Propriedades Interativas');
        $response->assertSee('Explore infinitas possibilidades criativas');
    }

    /**
     * Testa se a seção "Sobre" está presente
     */
    public function test_pagina_inicial_tem_secao_sobre(): void
    {
        $response = $this->get('/');

        $response->assertSee('about-section', false);
        $response->assertSee('Sobre o Projeto');
    }

    /**
     * Testa se a seção de funcionalidades está presente
     */
    public function test_pagina_inicial_tem_funcionalidades(): void
    {
        $response = $this->get('/');

        $response->assertSee('Funcionalidades Principais');
        $response->assertSee('Criar Fichas');
        $response->assertSee('Listar Fichas');
        $response->assertSee('Editar / Excluir');
        $response->assertSee('Exportar PDF');
    }

    /**
     * Testa se a seção de tecnologias está presente
     */
    public function test_pagina_inicial_tem_tecnologias(): void
    {
        $response = $this->get('/');

        $response->assertSee('Tecnologias Utilizadas');
        $response->assertSee('Laravel');
        $response->assertSee('MySQL');
    }

    /**
     * Testa se o status do projeto está presente
     */
    public function test_pagina_inicial_tem_status_projeto(): void
    {
        $response = $this->get('/');

        $response->assertSee('Status do Projeto');
        $response->assertSee('Criaturas');
        $response->assertSee('Equipamentos');
        $response->assertSee('Personagens');
    }

    /**
     * Testa se o rodapé está presente
     */
    public function test_pagina_inicial_tem_rodape(): void
    {
        $response = $this->get('/');

        $response->assertSee('Circuito RPG');
        $response->assertSee('Todos os direitos reservados');
    }

    /**
     * ==========================================
     * TESTES DE LINKS E NAVEGAÇÃO
     * ==========================================
     */

    /**
     * Testa se o link para página de autores está presente
     */
    public function test_pagina_inicial_tem_link_autores(): void
    {
        $response = $this->get('/');

        $response->assertSee('href="' . route('info.autores') . '"', false);
    }

    /**
     * Testa se o link para login está presente
     */
    public function test_pagina_inicial_tem_link_login(): void
    {
        $response = $this->get('/');

        $response->assertSee('href="' . route('login') . '"', false);
        $response->assertSee('Login');
    }

    /**
     * Testa se o link para opções está presente
     */
    public function test_pagina_inicial_tem_link_opcoes(): void
    {
        $response = $this->get('/');

        $response->assertSee('href="' . route('opcoes') . '"', false);
        $response->assertSee('Ir para Opções');
    }

    /**
     * Testa se o link para ficha offline está presente
     */
    public function test_pagina_inicial_tem_link_ficha_offline(): void
    {
        $response = $this->get('/');

        $response->assertSee('href="' . route('fichaoffline') . '"', false);
        $response->assertSee('Serviços');
    }

    /**
     * ==========================================
     * TESTES DE IMAGENS
     * ==========================================
     */

    /**
     * Testa se a imagem da seção "Sobre" está referenciada
     */
    public function test_pagina_inicial_tem_imagem_sobre(): void
    {
        $response = $this->get('/');

        // Verifica se a tag img existe na seção about
        $response->assertSee('about-image', false);
        $response->assertSee('<img', false);
    }

    /**
     * Testa se a imagem de exportação está referenciada
     */
    public function test_pagina_inicial_tem_imagem_exportacao(): void
    {
        $response = $this->get('/');

        $response->assertSee('export-image', false);
    }

    /**
     * ==========================================
     * TESTES DE CSS E JS
     * ==========================================
     */

    /**
     * Testa se o CSS da página está sendo carregado
     */
    public function test_pagina_inicial_carrega_css(): void
    {
        $response = $this->get('/');

        $response->assertSee('pagina_informacao.css', false);
    }

    /**
     * Testa se o JS da página está sendo carregado
     */
    public function test_pagina_inicial_carrega_js(): void
    {
        $response = $this->get('/');

        $response->assertSee('pagina_informacao.js', false);
    }

    /**
     * Testa se o jQuery está sendo carregado (para o Slick Carousel)
     */
    public function test_pagina_inicial_carrega_jquery(): void
    {
        $response = $this->get('/');

        $response->assertSee('jquery', false);
    }

    /**
     * Testa se o Slick Carousel está sendo carregado
     */
    public function test_pagina_inicial_carrega_slick(): void
    {
        $response = $this->get('/');

        $response->assertSee('slick', false);
    }

    /**
     * ==========================================
     * TESTES DA PÁGINA DE AUTORES
     * ==========================================
     */

    /**
     * Testa se a página de autores tem o título correto
     */
    public function test_pagina_autores_tem_titulo(): void
    {
        $response = $this->get(route('info.autores'));

        $response->assertSee('Autores do Projeto');
    }

    /**
     * Testa se a página de autores mostra Frost Salazar
     */
    public function test_pagina_autores_mostra_frost(): void
    {
        $response = $this->get(route('info.autores'));

        $response->assertSee('Frost Salazar');
        $response->assertSee('engenheiro mecânico', false);
    }

    /**
     * Testa se a página de autores mostra Kingdreemun
     */
    public function test_pagina_autores_mostra_kingdreemun(): void
    {
        $response = $this->get(route('info.autores'));

        $response->assertSee('Kingdreemun');
        $response->assertSee('mestre de RPG', false);
    }

    /**
     * Testa se a página de autores tem botão voltar
     */
    public function test_pagina_autores_tem_botao_voltar(): void
    {
        $response = $this->get(route('info.autores'));

        $response->assertSee('btn-voltar', false);
        $response->assertSee('href="' . route('informacoes') . '"', false);
    }

    /**
     * Testa se a página de autores tem imagens dos autores
     */
    public function test_pagina_autores_tem_imagens(): void
    {
        $response = $this->get(route('info.autores'));

        // Verifica se existem tags de imagem
        $response->assertSee('<img', false);
        $response->assertSee('alt="Frost"', false);
        $response->assertSee('alt="Kingdreemun"', false);
    }

    /**
     * Testa se a página de autores carrega o CSS específico
     */
    public function test_pagina_autores_carrega_css(): void
    {
        $response = $this->get(route('info.autores'));

        $response->assertSee('pagina_autores.css', false);
    }

    /**
     * Testa se a página de autores tem informações de contato
     */
    public function test_pagina_autores_tem_contato(): void
    {
        $response = $this->get(route('info.autores'));

        $response->assertSee('autor-contato', false);
        $response->assertSee('Discord');
    }

    /**
     * Testa se a página de autores tem seções de contribuição
     */
    public function test_pagina_autores_tem_contribuicoes(): void
    {
        $response = $this->get(route('info.autores'));

        $response->assertSee('Contribuição no Projeto');
        $response->assertSee('Criador do site', false);
        $response->assertSee('Responsável pela API', false);
    }

    /**
     * ==========================================
     * TESTES DE INTEGRAÇÃO
     * ==========================================
     */

    /**
     * Testa navegação da página inicial para autores
     */
    public function test_navegacao_inicial_para_autores(): void
    {
        // Acessa página inicial
        $response1 = $this->get('/');
        $response1->assertStatus(200);

        // Acessa página de autores
        $response2 = $this->get(route('info.autores'));
        $response2->assertStatus(200);
    }

    /**
     * Testa se todas as rotas de navegação são válidas
     */
    public function test_todas_rotas_navegacao_validas(): void
    {
        // Rotas que devem existir
        $this->assertTrue(route('informacoes') !== null);
        $this->assertTrue(route('info.autores') !== null);
        $this->assertTrue(route('login') !== null);
        $this->assertTrue(route('opcoes') !== null);
        $this->assertTrue(route('fichaoffline') !== null);
    }

    /**
     * ==========================================
     * TESTES DE ELEMENTOS INTERATIVOS
     * ==========================================
     */

    /**
     * Testa se o menu toggle (hamburguer) está presente
     */
    public function test_pagina_inicial_tem_menu_toggle(): void
    {
        $response = $this->get('/');

        $response->assertSee('menu-toggle', false);
        $response->assertSee('id="menu-toggle"', false);
    }

    /**
     * Testa se o carrossel de funcionalidades está presente
     */
    public function test_pagina_inicial_tem_carrossel(): void
    {
        $response = $this->get('/');

        $response->assertSee('funcionalidadesCarousel', false);
        $response->assertSee('carousel-container', false);
        $response->assertSee('carousel-item', false);
    }
}
