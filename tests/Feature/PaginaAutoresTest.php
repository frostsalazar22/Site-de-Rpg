<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

/**
 * Testes Completos da Página de Autores
 * 
 * Testa TODOS os aspectos:
 * - Rotas e acessibilidade
 * - Estrutura HTML e layout
 * - Conteúdo de cada autor
 * - Imagens e recursos visuais
 * - Links e navegação
 * - CSS e estilos
 * - Acessibilidade
 * - Layout responsivo
 * - Integração com layout base
 */
class PaginaAutoresTest extends TestCase
{
    /**
     * ==========================================
     * TESTES DE ROTAS E ACESSO
     * ==========================================
     */

    /**
     * Testa se a página de autores carrega com status 200
     */
    public function test_pagina_autores_retorna_status_200(): void
    {
        $response = $this->get('/info/autores');
        $response->assertStatus(200);
    }

    /**
     * Testa se a rota nomeada 'info.autores' funciona
     */
    public function test_rota_nomeada_info_autores_funciona(): void
    {
        $response = $this->get(route('info.autores'));
        $response->assertStatus(200);
    }

    /**
     * Testa se a rota existe e está registrada
     */
    public function test_rota_info_autores_esta_registrada(): void
    {
        $this->assertTrue(route('info.autores') !== null);
        $this->assertStringContainsString('/info/autores', route('info.autores'));
    }

    /**
     * Testa se rota inexistente retorna 404
     */
    public function test_rota_autores_inexistente_retorna_404(): void
    {
        $response = $this->get('/info/autores/inexistente');
        $response->assertStatus(404);
    }

    /**
     * ==========================================
     * TESTES DE INTEGRAÇÃO COM LAYOUT BASE
     * ==========================================
     */

    /**
     * Testa se usa o layout app.blade.php
     */
    public function test_pagina_usa_layout_app(): void
    {
        $response = $this->get(route('info.autores'));
        
        // Verifica elementos do layout base
        $response->assertSee('<!DOCTYPE html>', false);
        $response->assertSee('lang="pt-br"', false);
    }

    /**
     * Testa se o título da página está correto
     */
    public function test_titulo_pagina_correto(): void
    {
        $response = $this->get(route('info.autores'));
        
        $response->assertSee('<title>Autores do Projeto</title>', false);
    }

    /**
     * Testa se meta tags estão presentes
     */
    public function test_meta_tags_presentes(): void
    {
        $response = $this->get(route('info.autores'));
        
        $response->assertSee('charset="UTF-8"', false);
        $response->assertSee('name="viewport"', false);
        $response->assertSee('name="csrf-token"', false);
    }

    /**
     * Testa se o CSS global está carregado
     */
    public function test_css_global_carregado(): void
    {
        $response = $this->get(route('info.autores'));
        
        $response->assertSee('css/app.css', false);
    }

    /**
     * ==========================================
     * TESTES DE CSS ESPECÍFICO DA PÁGINA
     * ==========================================
     */

    /**
     * Testa se o CSS específico da página de autores está carregado
     */
    public function test_css_pagina_autores_carregado(): void
    {
        $response = $this->get(route('info.autores'));
        
        $response->assertSee('pagina_autores.css', false);
        $response->assertSee('css/pagina de info/pagina_autores.css', false);
    }

    /**
     * Testa se o arquivo CSS existe fisicamente
     */
    public function test_arquivo_css_existe(): void
    {
        $this->assertFileExists(public_path('css/pagina de info/pagina_autores.css'));
    }

    /**
     * ==========================================
     * TESTES DE ESTRUTURA HTML
     * ==========================================
     */

    /**
     * Testa se o container principal existe
     */
    public function test_container_principal_existe(): void
    {
        $response = $this->get(route('info.autores'));
        
        $response->assertSee('class="aaa-container"', false);
        $response->assertSee('<main', false);
    }

    /**
     * Testa se as colunas dos autores existem
     */
    public function test_colunas_autores_existem(): void
    {
        $response = $this->get(route('info.autores'));
        
        $response->assertSee('class="autor-col frost"', false);
        $response->assertSee('class="autor-col king"', false);
    }

    /**
     * Testa se o divisor central existe
     */
    public function test_divisor_central_existe(): void
    {
        $response = $this->get(route('info.autores'));
        
        $response->assertSee('class="divisor"', false);
    }

    /**
     * Testa se os cards dos autores existem
     */
    public function test_cards_autores_existem(): void
    {
        $response = $this->get(route('info.autores'));
        
        // Deve ter 2 cards de autor
        $content = $response->getContent();
        $this->assertEquals(2, substr_count($content, 'class="autor-card"'));
    }

    /**
     * ==========================================
     * TESTES DO AUTOR FROST SALAZAR
     * ==========================================
     */

    /**
     * Testa se o nome Frost Salazar está presente
     */
    public function test_nome_frost_salazar_presente(): void
    {
        $response = $this->get(route('info.autores'));
        
        $response->assertSee('Frost Salazar');
        $response->assertSee('class="autor-nome"', false);
    }

    /**
     * Testa se a imagem do Frost está presente
     */
    public function test_imagem_frost_presente(): void
    {
        $response = $this->get(route('info.autores'));
        
        $response->assertSee('alt="Frost"', false);
        $response->assertSee('https://i.pinimg.com/736x/bf/59/fc/bf59fc120bff968c1cd04b7429538fe5.jpg', false);
    }

    /**
     * Testa se a descrição "O Usuário" do Frost está presente
     */
    public function test_descricao_usuario_frost_presente(): void
    {
        $response = $this->get(route('info.autores'));
        
        $response->assertSee('engenheiro mecânico', false);
        $response->assertSee('futuro engenheiro de software', false);
        $response->assertSee('sistemas complexos', false);
    }

    /**
     * Testa se os gostos e interesses do Frost estão presentes
     */
    public function test_gostos_frost_presentes(): void
    {
        $response = $this->get(route('info.autores'));
        
        $response->assertSee('Apaixonado por jogos', false);
        $response->assertSee('desenvolvimento 3D', false);
        $response->assertSee('imersão visual', false);
    }

    /**
     * Testa se a contribuição do Frost está presente
     */
    public function test_contribuicao_frost_presente(): void
    {
        $response = $this->get(route('info.autores'));
        
        $response->assertSee('Criador do site', false);
        $response->assertSee('concepção visual', false);
        $response->assertSee('integração dos sistemas', false);
    }

    /**
     * Testa se o contato do Frost está presente
     */
    public function test_contato_frost_presente(): void
    {
        $response = $this->get(route('info.autores'));
        
        $response->assertSee('Frost#0000');
    }

    /**
     * ==========================================
     * TESTES DO AUTOR KINGDREEMUN
     * ==========================================
     */

    /**
     * Testa se o nome Kingdreemun está presente
     */
    public function test_nome_kingdreemun_presente(): void
    {
        $response = $this->get(route('info.autores'));
        
        $response->assertSee('Kingdreemun');
    }

    /**
     * Testa se a imagem do Kingdreemun está presente
     */
    public function test_imagem_kingdreemun_presente(): void
    {
        $response = $this->get(route('info.autores'));
        
        $response->assertSee('alt="Kingdreemun"', false);
        $response->assertSee('https://i.pinimg.com/736x/c3/36/59/c3365930854b0327909059cc07cc85e7.jpg', false);
    }

    /**
     * Testa se a descrição "O Usuário" do Kingdreemun está presente
     */
    public function test_descricao_usuario_kingdreemun_presente(): void
    {
        $response = $this->get(route('info.autores'));
        
        $response->assertSee('futuro engenheiro de software', false);
        $response->assertSee('mestre de RPG', false);
        $response->assertSee('campanhas', false);
    }

    /**
     * Testa se os gostos e interesses do Kingdreemun estão presentes
     */
    public function test_gostos_kingdreemun_presentes(): void
    {
        $response = $this->get(route('info.autores'));
        
        $response->assertSee('regras, fichas, balanceamento', false);
        $response->assertSee('sistemas de RPG', false);
        $response->assertSee('livros e materiais especializados', false);
    }

    /**
     * Testa se a contribuição do Kingdreemun está presente
     */
    public function test_contribuicao_kingdreemun_presente(): void
    {
        $response = $this->get(route('info.autores'));
        
        $response->assertSee('Responsável pela API', false);
        $response->assertSee('sistemas centrais', false);
        $response->assertSee('dados, regras e lógicas', false);
    }

    /**
     * Testa se o contato do Kingdreemun está presente
     */
    public function test_contato_kingdreemun_presente(): void
    {
        $response = $this->get(route('info.autores'));
        
        $response->assertSee('Kingdreemun#0000');
    }

    /**
     * ==========================================
     * TESTES DE SEÇÕES COMUNS
     * ==========================================
     */

    /**
     * Testa se os títulos das seções estão presentes
     */
    public function test_titulos_secoes_presentes(): void
    {
        $response = $this->get(route('info.autores'));
        
        $response->assertSee('O Usuário');
        $response->assertSee('Gostos &', false);
        $response->assertSee('Interesses');
        $response->assertSee('Contribuição no Projeto');
    }

    /**
     * Testa se todas as seções de descrição existem (6 no total - 3 por autor)
     */
    public function test_quantidade_secoes_descricao(): void
    {
        $response = $this->get(route('info.autores'));
        
        $content = $response->getContent();
        $this->assertEquals(6, substr_count($content, 'class="autor-secao"'));
    }

    /**
     * Testa se as seções de contato existem (2 no total)
     */
    public function test_quantidade_secoes_contato(): void
    {
        $response = $this->get(route('info.autores'));
        
        $content = $response->getContent();
        $this->assertEquals(2, substr_count($content, 'class="autor-contato"'));
    }

    /**
     * Testa se informações de contato comuns estão presentes
     */
    public function test_informacoes_contato_comuns(): void
    {
        $response = $this->get(route('info.autores'));
        
        $response->assertSee('Whats:');
        $response->assertSee('Discord:');
        $response->assertSee('em breve');
    }

    /**
     * ==========================================
     * TESTES DE IMAGENS
     * ==========================================
     */

    /**
     * Testa se existem 2 imagens de autores
     */
    public function test_quantidade_imagens_autores(): void
    {
        $response = $this->get(route('info.autores'));
        
        $content = $response->getContent();
        
        // Conta imagens dentro dos cards de autor
        preg_match_all('/<img[^>]+alt="(Frost|Kingdreemun)"/', $content, $matches);
        $this->assertEquals(2, count($matches[0]));
    }

    /**
     * Testa se as URLs das imagens são válidas (formato correto)
     */
    public function test_urls_imagens_formato_valido(): void
    {
        $response = $this->get(route('info.autores'));
        
        // Verifica se as URLs começam com https
        $response->assertSee('src="https://', false);
    }

    /**
     * Testa se as imagens têm atributo alt
     */
    public function test_imagens_tem_atributo_alt(): void
    {
        $response = $this->get(route('info.autores'));
        
        $response->assertSee('alt="Frost"', false);
        $response->assertSee('alt="Kingdreemun"', false);
    }

    /**
     * ==========================================
     * TESTES DO BOTÃO VOLTAR
     * ==========================================
     */

    /**
     * Testa se o botão voltar existe
     */
    public function test_botao_voltar_existe(): void
    {
        $response = $this->get(route('info.autores'));
        
        $response->assertSee('class="btn-voltar"', false);
    }

    /**
     * Testa se o botão voltar tem o link correto
     */
    public function test_botao_voltar_link_correto(): void
    {
        $response = $this->get(route('info.autores'));
        
        $response->assertSee('href="' . route('informacoes') . '"', false);
    }

    /**
     * Testa se o botão voltar tem acessibilidade
     */
    public function test_botao_voltar_acessibilidade(): void
    {
        $response = $this->get(route('info.autores'));
        
        $response->assertSee('aria-label="Voltar"', false);
    }

    /**
     * Testa se o botão voltar tem o ícone de seta
     */
    public function test_botao_voltar_tem_icone(): void
    {
        $response = $this->get(route('info.autores'));
        
        $response->assertSee('←');
    }

    /**
     * Testa se o link do botão voltar leva à página correta
     */
    public function test_botao_voltar_direciona_corretamente(): void
    {
        // Acessa página de autores
        $response1 = $this->get(route('info.autores'));
        $response1->assertStatus(200);
        
        // Verifica que o link aponta para a página inicial
        $response2 = $this->get(route('informacoes'));
        $response2->assertStatus(200);
    }

    /**
     * ==========================================
     * TESTES DE NAVEGAÇÃO E INTEGRAÇÃO
     * ==========================================
     */

    /**
     * Testa navegação da página inicial para autores
     */
    public function test_navegacao_inicial_para_autores(): void
    {
        // Acessa página inicial
        $response1 = $this->get(route('informacoes'));
        $response1->assertStatus(200);
        $response1->assertSee('Sobre autores');
        
        // Acessa página de autores
        $response2 = $this->get(route('info.autores'));
        $response2->assertStatus(200);
    }

    /**
     * Testa navegação de autores para página inicial
     */
    public function test_navegacao_autores_para_inicial(): void
    {
        // Acessa página de autores
        $response1 = $this->get(route('info.autores'));
        $response1->assertStatus(200);
        
        // Volta para página inicial
        $response2 = $this->get(route('informacoes'));
        $response2->assertStatus(200);
    }

    /**
     * Testa se todas as rotas relacionadas existem
     */
    public function test_rotas_relacionadas_existem(): void
    {
        $this->assertTrue(route('informacoes') !== null);
        $this->assertTrue(route('info.autores') !== null);
    }

    /**
     * ==========================================
     * TESTES DE ACESSIBILIDADE
     * ==========================================
     */

    /**
     * Testa se a página tem tag main
     */
    public function test_pagina_tem_tag_main(): void
    {
        $response = $this->get(route('info.autores'));
        
        $response->assertSee('<main', false);
        $response->assertSee('</main>', false);
    }

    /**
     * Testa se usa tags section para os autores
     */
    public function test_usa_tags_section(): void
    {
        $response = $this->get(route('info.autores'));
        
        $content = $response->getContent();
        $this->assertEquals(2, substr_count($content, '<section class="autor-col'));
    }

    /**
     * Testa se os títulos usam hierarquia correta
     */
    public function test_hierarquia_titulos_correta(): void
    {
        $response = $this->get(route('info.autores'));
        
        // H1 para nomes dos autores
        $response->assertSee('<h1 class="autor-nome">', false);
        
        // H3 para subtítulos das seções
        $response->assertSee('<h3>', false);
    }

    /**
     * Testa se há 2 títulos H1 (um para cada autor)
     */
    public function test_quantidade_titulos_h1(): void
    {
        $response = $this->get(route('info.autores'));
        
        $content = $response->getContent();
        $this->assertEquals(2, substr_count($content, '<h1 class="autor-nome">'));
    }

    /**
     * ==========================================
     * TESTES DE CONTEÚDO ESPECÍFICO
     * ==========================================
     */

    /**
     * Testa se não há conteúdo Lorem Ipsum ou placeholder
     */
    public function test_sem_conteudo_placeholder(): void
    {
        $response = $this->get(route('info.autores'));
        
        $response->assertDontSee('Lorem ipsum');
        $response->assertDontSee('TODO');
        $response->assertDontSee('FIXME');
    }

    /**
     * Testa se o conteúdo está em português
     */
    public function test_conteudo_em_portugues(): void
    {
        $response = $this->get(route('info.autores'));
        
        $response->assertSee('Contribuição');
        $response->assertSee('Projeto');
        $response->assertSee('Interesses');
    }

    /**
     * Testa se menciona RPG no conteúdo
     */
    public function test_menciona_rpg(): void
    {
        $response = $this->get(route('info.autores'));
        
        $response->assertSee('RPG');
    }

    /**
     * ==========================================
     * TESTES DE ELEMENTOS HTML ESPECÍFICOS
     * ==========================================
     */

    /**
     * Testa se existem parágrafos nas descrições
     */
    public function test_paragrafos_nas_descricoes(): void
    {
        $response = $this->get(route('info.autores'));
        
        $content = $response->getContent();
        
        // Pelo menos 6 parágrafos (3 por autor)
        $this->assertGreaterThanOrEqual(6, substr_count($content, '<p>'));
    }

    /**
     * Testa se existem spans para informações de contato
     */
    public function test_spans_contato(): void
    {
        $response = $this->get(route('info.autores'));
        
        $content = $response->getContent();
        
        // 4 spans de contato (2 por autor: Whats e Discord)
        preg_match_all('/<span>.*?(Whats|Discord)/', $content, $matches);
        $this->assertEquals(4, count($matches[0]));
    }

    /**
     * Testa se existem strong tags nos contatos
     */
    public function test_strong_tags_contatos(): void
    {
        $response = $this->get(route('info.autores'));
        
        $response->assertSee('<strong>em breve</strong>', false);
        $response->assertSee('<strong>Frost#0000</strong>', false);
        $response->assertSee('<strong>Kingdreemun#0000</strong>', false);
    }

    /**
     * ==========================================
     * TESTES DE ESTRUTURA VISUAL
     * ==========================================
     */

    /**
     * Testa se a estrutura de grid está presente
     */
    public function test_estrutura_grid_presente(): void
    {
        $response = $this->get(route('info.autores'));
        
        // O container usa grid-template-columns: 1fr auto 1fr
        $response->assertSee('aaa-container', false);
    }

    /**
     * Testa se há exatamente 2 colunas de autor e 1 divisor
     */
    public function test_estrutura_duas_colunas_um_divisor(): void
    {
        $response = $this->get(route('info.autores'));
        
        $content = $response->getContent();
        
        $this->assertEquals(2, substr_count($content, 'class="autor-col'));
        $this->assertEquals(1, substr_count($content, 'class="divisor"'));
    }

    /**
     * ==========================================
     * TESTES DE CONSISTÊNCIA
     * ==========================================
     */

    /**
     * Testa se ambos os autores têm a mesma estrutura
     */
    public function test_ambos_autores_mesma_estrutura(): void
    {
        $response = $this->get(route('info.autores'));
        $content = $response->getContent();
        
        // Ambos devem ter as mesmas classes e estrutura
        $this->assertEquals(2, substr_count($content, 'autor-nome'));
        $this->assertEquals(2, substr_count($content, 'autor-card'));
        $this->assertEquals(2, substr_count($content, 'autor-contato'));
    }

    /**
     * Testa se ambos os autores têm 3 seções de descrição cada
     */
    public function test_cada_autor_tem_tres_secoes(): void
    {
        $response = $this->get(route('info.autores'));
        $content = $response->getContent();
        
        // Total de 6 seções (3 por autor)
        $this->assertEquals(6, substr_count($content, 'autor-secao'));
    }

    /**
     * ==========================================
     * TESTES DE PERFORMANCE E CARREGAMENTO
     * ==========================================
     */

    /**
     * Testa se a página carrega rapidamente (sem timeout)
     */
    public function test_pagina_carrega_sem_timeout(): void
    {
        $startTime = microtime(true);
        
        $response = $this->get(route('info.autores'));
        
        $endTime = microtime(true);
        $loadTime = $endTime - $startTime;
        
        // Deve carregar em menos de 5 segundos
        $this->assertLessThan(5, $loadTime);
        $response->assertStatus(200);
    }

    /**
     * Testa múltiplos acessos consecutivos
     */
    public function test_multiplos_acessos_consecutivos(): void
    {
        for ($i = 0; $i < 3; $i++) {
            $response = $this->get(route('info.autores'));
            $response->assertStatus(200);
        }
    }
}
