<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

/**
 * Testes Completos da Página de Ficha Offline
 * 
 * Testa TODOS os aspectos:
 * - Rotas e acessibilidade (GET e POST)
 * - Estrutura HTML e layout
 * - Formulários e campos
 * - Abas e seletor de entidade
 * - Exportação de fichas
 * - Validação de dados
 * - CSS e JavaScript
 * - Navegação e links
 * - Acessibilidade
 */
class FichaOfflineTest extends TestCase
{
    /**
     * ==========================================
     * TESTES DE ROTAS E ACESSO
     * ==========================================
     */

    /**
     * Testa se a página de ficha offline carrega com status 200
     */
    public function test_pagina_ficha_offline_retorna_status_200(): void
    {
        $response = $this->get('/ficha-offline');
        $response->assertStatus(200);
    }

    /**
     * Testa se a rota nomeada 'fichaoffline' funciona
     */
    public function test_rota_nomeada_fichaoffline_funciona(): void
    {
        $response = $this->get(route('fichaoffline'));
        $response->assertStatus(200);
    }

    /**
     * Testa se a rota está registrada corretamente
     */
    public function test_rota_fichaoffline_esta_registrada(): void
    {
        $this->assertTrue(route('fichaoffline') !== null);
        $this->assertStringContainsString('/ficha-offline', route('fichaoffline'));
    }

    /**
     * Testa se a rota de exportação existe
     */
    public function test_rota_export_existe(): void
    {
        $this->assertTrue(route('fichaoffline.export') !== null);
        $this->assertStringContainsString('/ficha-offline/export', route('fichaoffline.export'));
    }

    /**
     * Testa se rota inexistente retorna 404
     */
    public function test_rota_inexistente_retorna_404(): void
    {
        $response = $this->get('/ficha-offline/pagina-inexistente');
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
        $response = $this->get(route('fichaoffline'));
        
        $response->assertSee('<!DOCTYPE html>', false);
        $response->assertSee('lang="pt-br"', false);
    }

    /**
     * Testa se o título da página está correto
     */
    public function test_titulo_pagina_correto(): void
    {
        $response = $this->get(route('fichaoffline'));
        
        $response->assertSee('<title>Ficha Offline - Circuito RPG</title>', false);
    }

    /**
     * Testa se meta tags estão presentes
     */
    public function test_meta_tags_presentes(): void
    {
        $response = $this->get(route('fichaoffline'));
        
        $response->assertSee('charset="UTF-8"', false);
        $response->assertSee('name="viewport"', false);
        $response->assertSee('name="csrf-token"', false);
    }

    /**
     * ==========================================
     * TESTES DE CSS
     * ==========================================
     */

    /**
     * Testa se o CSS específico da página está carregado
     */
    public function test_css_ficha_offline_carregado(): void
    {
        $response = $this->get(route('fichaoffline'));
        
        $response->assertSee('ficha-offline.css', false);
        $response->assertSee('css/ficha-offline/ficha-offline.css', false);
    }

    /**
     * Testa se o CSS global está carregado
     */
    public function test_css_global_carregado(): void
    {
        $response = $this->get(route('fichaoffline'));
        
        $response->assertSee('css/app.css', false);
    }

    /**
     * Testa se o arquivo CSS existe fisicamente
     */
    public function test_arquivo_css_existe(): void
    {
        $this->assertFileExists(public_path('css/ficha-offline/ficha-offline.css'));
    }

    /**
     * ==========================================
     * TESTES DO BOTÃO PRINCIPAL
     * ==========================================
     */

    /**
     * Testa se o botão principal existe
     */
    public function test_botao_principal_existe(): void
    {
        $response = $this->get(route('fichaoffline'));
        
        $response->assertSee('class="open-panel"', false);
        $response->assertSee('Criar ficha offline (sem login)');
    }

    /**
     * Testa se o container center existe
     */
    public function test_container_center_existe(): void
    {
        $response = $this->get(route('fichaoffline'));
        
        $response->assertSee('class="center"', false);
    }

    /**
     * ==========================================
     * TESTES DO PAINEL PRINCIPAL
     * ==========================================
     */

    /**
     * Testa se o painel principal existe
     */
    public function test_painel_principal_existe(): void
    {
        $response = $this->get(route('fichaoffline'));
        
        $response->assertSee('class="panel"', false);
    }

    /**
     * Testa se o título do painel está presente
     */
    public function test_titulo_painel_presente(): void
    {
        $response = $this->get(route('fichaoffline'));
        
        $response->assertSee('Criação de Ficha Offline');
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
        $response = $this->get(route('fichaoffline'));
        
        $response->assertSee('class="btn-voltar"', false);
    }

    /**
     * Testa se o botão voltar tem o link correto
     */
    public function test_botao_voltar_link_correto(): void
    {
        $response = $this->get(route('fichaoffline'));
        
        $response->assertSee('href="' . route('informacoes') . '"', false);
    }

    /**
     * Testa se o botão voltar tem acessibilidade
     */
    public function test_botao_voltar_acessibilidade(): void
    {
        $response = $this->get(route('fichaoffline'));
        
        $response->assertSee('aria-label="Voltar"', false);
    }

    /**
     * Testa se o botão voltar tem o ícone de seta
     */
    public function test_botao_voltar_tem_icone(): void
    {
        $response = $this->get(route('fichaoffline'));
        
        $response->assertSee('←');
    }

    /**
     * ==========================================
     * TESTES DO SELETOR DE ENTIDADE
     * ==========================================
     */

    /**
     * Testa se o seletor de tipo de ficha existe
     */
    public function test_seletor_tipo_ficha_existe(): void
    {
        $response = $this->get(route('fichaoffline'));
        
        $response->assertSee('id="entityType"', false);
        $response->assertSee('Tipo de Ficha');
    }

    /**
     * Testa se todas as opções de entidade estão presentes
     */
    public function test_opcoes_entidade_presentes(): void
    {
        $response = $this->get(route('fichaoffline'));
        
        $response->assertSee('value="criatura"', false);
        $response->assertSee('value="equipamento"', false);
        $response->assertSee('value="personagem"', false);
        $response->assertSee('value="habilidade"', false);
        $response->assertSee('value="magia"', false);
        $response->assertSee('value="cenario"', false);
    }

    /**
     * Testa se os textos das opções estão corretos
     */
    public function test_textos_opcoes_corretos(): void
    {
        $response = $this->get(route('fichaoffline'));
        
        $response->assertSee('>Criatura</option>', false);
        $response->assertSee('>Equipamento</option>', false);
        $response->assertSee('>Personagem</option>', false);
        $response->assertSee('>Habilidade</option>', false);
        $response->assertSee('>Magia</option>', false);
        $response->assertSee('>Cenário</option>', false);
    }

    /**
     * ==========================================
     * TESTES DAS ABAS
     * ==========================================
     */

    /**
     * Testa se as abas existem
     */
    public function test_abas_existem(): void
    {
        $response = $this->get(route('fichaoffline'));
        
        $response->assertSee('class="tabs"', false);
    }

    /**
     * Testa se a aba de texto rápido existe
     */
    public function test_aba_texto_rapido_existe(): void
    {
        $response = $this->get(route('fichaoffline'));
        
        $response->assertSee('data-tab="texto"', false);
        $response->assertSee('Criação Rápida (Texto)');
    }

    /**
     * Testa se a aba de formulário existe
     */
    public function test_aba_formulario_existe(): void
    {
        $response = $this->get(route('fichaoffline'));
        
        $response->assertSee('data-tab="formulario"', false);
        $response->assertSee('Criação Manual (Formulário)');
    }

    /**
     * Testa se existem 2 abas
     */
    public function test_quantidade_abas(): void
    {
        $response = $this->get(route('fichaoffline'));
        $content = $response->getContent();
        
        // Conta apenas botões de aba (class="tab " ou class="tab active")
        preg_match_all('/class="tab[\s"]/', $content, $matches);
        $this->assertEquals(2, count($matches[0]));
    }

    /**
     * Testa se os conteúdos das abas existem
     */
    public function test_conteudos_abas_existem(): void
    {
        $response = $this->get(route('fichaoffline'));
        
        $response->assertSee('id="texto"', false);
        $response->assertSee('id="formulario"', false);
    }

    /**
     * ==========================================
     * TESTES DA ABA TEXTO RÁPIDO
     * ==========================================
     */

    /**
     * Testa se o textarea de descrição rápida existe
     */
    public function test_textarea_descricao_rapida_existe(): void
    {
        $response = $this->get(route('fichaoffline'));
        
        $response->assertSee('id="descricaoRapida"', false);
        $response->assertSee('Descreva a entidade');
    }

    /**
     * Testa se o placeholder do textarea está correto
     */
    public function test_placeholder_descricao_rapida(): void
    {
        $response = $this->get(route('fichaoffline'));
        
        $response->assertSee('placeholder="Ex: Lobo de raio com pelagem de sombras..."', false);
    }

    /**
     * Testa se o botão gerar ficha existe
     */
    public function test_botao_gerar_ficha_existe(): void
    {
        $response = $this->get(route('fichaoffline'));
        
        $response->assertSee('id="btnGerarFicha"', false);
        $response->assertSee('Gerar ficha básica');
    }

    /**
     * Testa se o botão exportar básica existe
     */
    public function test_botao_exportar_basica_existe(): void
    {
        $response = $this->get(route('fichaoffline'));
        
        $response->assertSee('id="btnExportarBasica"', false);
        $response->assertSee('Exportar ficha básica (.json)');
    }

    /**
     * Testa se a prévia da ficha existe
     */
    public function test_previa_ficha_existe(): void
    {
        $response = $this->get(route('fichaoffline'));
        
        $response->assertSee('class="preview"', false);
        $response->assertSee('Prévia da Ficha');
    }

    /**
     * Testa se os campos da prévia existem
     */
    public function test_campos_previa_existem(): void
    {
        $response = $this->get(route('fichaoffline'));
        
        $response->assertSee('id="previewNome"', false);
        $response->assertSee('id="previewTipo"', false);
        $response->assertSee('id="previewCategoria"', false);
        $response->assertSee('id="previewDescricao"', false);
        $response->assertSee('id="previewObservacoes"', false);
    }

    /**
     * ==========================================
     * TESTES DA ABA FORMULÁRIO MANUAL
     * ==========================================
     */

    /**
     * Testa se o formulário existe
     */
    public function test_formulario_existe(): void
    {
        $response = $this->get(route('fichaoffline'));
        
        $response->assertSee('id="formFicha"', false);
        $response->assertSee('class="form"', false);
    }

    /**
     * Testa se o CSRF token está presente no formulário
     */
    public function test_csrf_token_no_formulario(): void
    {
        $response = $this->get(route('fichaoffline'));
        
        // Verifica input hidden com token CSRF (Blade renderiza @csrf para um valor real)
        $response->assertSee('name="_token"', false);
        $response->assertSee('type="hidden"', false);
        
        // Verifica que há um valor de token gerado
        $content = $response->getContent();
        $this->assertMatchesRegularExpression('/name="_token"\s+value="[a-zA-Z0-9]{20,}"/', $content);
    }

    /**
     * Testa se campos básicos existem
     */
    public function test_campos_basicos_existem(): void
    {
        $response = $this->get(route('fichaoffline'));
        
        $response->assertSee('id="nome"', false);
        $response->assertSee('name="nome"', false);
        $response->assertSee('placeholder="Nome *"', false);
        $response->assertSee('id="descricao"', false);
    }

    /**
     * Testa se o fieldset de informações básicas existe
     */
    public function test_fieldset_informacoes_basicas_existe(): void
    {
        $response = $this->get(route('fichaoffline'));
        
        $response->assertSee('Informações Básicas');
    }

    /**
     * ==========================================
     * TESTES DOS FIELDSETS POR ENTIDADE
     * ==========================================
     */

    /**
     * Testa se o fieldset de criatura existe
     */
    public function test_fieldset_criatura_existe(): void
    {
        $response = $this->get(route('fichaoffline'));
        
        $response->assertSee('data-entity="criatura"', false);
        $response->assertSee('🐉 Criatura');
    }

    /**
     * Testa se campos de criatura existem
     */
    public function test_campos_criatura_existem(): void
    {
        $response = $this->get(route('fichaoffline'));
        
        $response->assertSee('placeholder="Tipo"', false);
        $response->assertSee('placeholder="Subtipo"', false);
        $response->assertSee('placeholder="Alinhamento"', false);
        $response->assertSee('placeholder="Classe de Desafio"', false);
        $response->assertSee('placeholder="Categoria de Perigo"', false);
    }

    /**
     * Testa se o fieldset de equipamento existe
     */
    public function test_fieldset_equipamento_existe(): void
    {
        $response = $this->get(route('fichaoffline'));
        
        $response->assertSee('data-entity="equipamento"', false);
        $response->assertSee('⚔️ Equipamento');
    }

    /**
     * Testa se campos de equipamento existem
     */
    public function test_campos_equipamento_existem(): void
    {
        $response = $this->get(route('fichaoffline'));
        
        $response->assertSee('placeholder="Categoria"', false);
        $response->assertSee('placeholder="Tipo de Uso"', false);
        $response->assertSee('placeholder="Raridade"', false);
        $response->assertSee('placeholder="Bônus"', false);
        $response->assertSee('placeholder="Preço"', false);
    }

    /**
     * Testa se o fieldset de personagem existe
     */
    public function test_fieldset_personagem_existe(): void
    {
        $response = $this->get(route('fichaoffline'));
        
        $response->assertSee('data-entity="personagem"', false);
        $response->assertSee('👤 Personagem');
    }

    /**
     * Testa se campos de personagem existem
     */
    public function test_campos_personagem_existem(): void
    {
        $response = $this->get(route('fichaoffline'));
        
        $response->assertSee('placeholder="Raça"', false);
        $response->assertSee('placeholder="Classe"', false);
        $response->assertSee('placeholder="Subclasse"', false);
        $response->assertSee('placeholder="Nível"', false);
    }

    /**
     * Testa se o fieldset de habilidade existe
     */
    public function test_fieldset_habilidade_existe(): void
    {
        $response = $this->get(route('fichaoffline'));
        
        $response->assertSee('data-entity="habilidade"', false);
        $response->assertSee('✨ Habilidade');
    }

    /**
     * Testa se campos de habilidade existem
     */
    public function test_campos_habilidade_existem(): void
    {
        $response = $this->get(route('fichaoffline'));
        
        $response->assertSee('placeholder="Tipo de Habilidade"', false);
        $response->assertSee('placeholder="Custo de Ativação"', false);
        $response->assertSee('placeholder="Duração"', false);
    }

    /**
     * Testa se o fieldset de magia existe
     */
    public function test_fieldset_magia_existe(): void
    {
        $response = $this->get(route('fichaoffline'));
        
        $response->assertSee('data-entity="magia"', false);
        $response->assertSee('🔮 Magia');
    }

    /**
     * Testa se campos de magia existem
     */
    public function test_campos_magia_existem(): void
    {
        $response = $this->get(route('fichaoffline'));
        
        $response->assertSee('placeholder="Escola de Magia"', false);
        $response->assertSee('placeholder="Ação de Conjuração"', false);
        $response->assertSee('placeholder="Custo de Conjuração"', false);
        $response->assertSee('placeholder="Efeito Principal"', false);
    }

    /**
     * Testa se o fieldset de cenário existe
     */
    public function test_fieldset_cenario_existe(): void
    {
        $response = $this->get(route('fichaoffline'));
        
        $response->assertSee('data-entity="cenario"', false);
        $response->assertSee('🗺️ Cenário');
    }

    /**
     * Testa se campos de cenário existem
     */
    public function test_campos_cenario_existem(): void
    {
        $response = $this->get(route('fichaoffline'));
        
        $response->assertSee('placeholder="Tipo de Cenário"', false);
        $response->assertSee('placeholder="Ambientação"', false);
        $response->assertSee('placeholder="Clima"', false);
        $response->assertSee('placeholder="Descrição Física"', false);
    }

    /**
     * Testa se existem 6 fieldsets de entidade
     */
    public function test_quantidade_fieldsets_entidade(): void
    {
        $response = $this->get(route('fichaoffline'));
        $content = $response->getContent();
        
        // Conta fieldsets com data-entity
        preg_match_all('/<fieldset data-entity=/', $content, $matches);
        $this->assertEquals(6, count($matches[0]));
    }

    /**
     * ==========================================
     * TESTES DO BOTÃO EXPORTAR
     * ==========================================
     */

    /**
     * Testa se o botão exportar principal existe
     */
    public function test_botao_exportar_existe(): void
    {
        $response = $this->get(route('fichaoffline'));
        
        $response->assertSee('id="btnExportar"', false);
        $response->assertSee('Exportar ficha (.json)');
    }

    /**
     * ==========================================
     * TESTES DE ATRIBUTOS (CRIATURA E PERSONAGEM)
     * ==========================================
     */

    /**
     * Testa se campos de atributos de criatura existem
     */
    public function test_atributos_criatura_existem(): void
    {
        $response = $this->get(route('fichaoffline'));
        
        $response->assertSee('placeholder="Força"', false);
        $response->assertSee('placeholder="Destreza"', false);
        $response->assertSee('placeholder="Constituição"', false);
        $response->assertSee('placeholder="Inteligência"', false);
        $response->assertSee('placeholder="Sabedoria"', false);
        $response->assertSee('placeholder="Carisma"', false);
    }

    /**
     * Testa se campos numéricos têm min e max
     */
    public function test_campos_numericos_tem_limites(): void
    {
        $response = $this->get(route('fichaoffline'));
        
        $response->assertSee('min="1"', false);
        $response->assertSee('max="20"', false);
    }

    /**
     * ==========================================
     * TESTES DE JAVASCRIPT
     * ==========================================
     */

    /**
     * Testa se o script de controle de abas existe
     */
    public function test_script_controle_abas_existe(): void
    {
        $response = $this->get(route('fichaoffline'));
        
        $response->assertSee('CONTROLE DAS ABAS', false);
        $response->assertSee("querySelectorAll('.tab')", false);
    }

    /**
     * Testa se o script de controle de entidades existe
     */
    public function test_script_controle_entidades_existe(): void
    {
        $response = $this->get(route('fichaoffline'));
        
        $response->assertSee('CONTROLE DE ENTIDADES', false);
        $response->assertSee('updateEntityFields', false);
    }

    /**
     * Testa se o script de gerar ficha rápida existe
     */
    public function test_script_gerar_ficha_rapida_existe(): void
    {
        $response = $this->get(route('fichaoffline'));
        
        $response->assertSee('GERAR FICHA RÁPIDA', false);
        $response->assertSee('parseDescription', false);
    }

    /**
     * Testa se o script de exportar ficha manual existe
     */
    public function test_script_exportar_ficha_manual_existe(): void
    {
        $response = $this->get(route('fichaoffline'));
        
        $response->assertSee('EXPORTAR FICHA MANUAL', false);
        $response->assertSee('btnExportar', false);
    }

    /**
     * Testa se a URL de exportação está no script
     */
    public function test_url_exportacao_no_script(): void
    {
        $response = $this->get(route('fichaoffline'));
        
        $response->assertSee('ficha-offline/export', false);
    }

    /**
     * ==========================================
     * TESTES DE EXPORTAÇÃO (POST)
     * ==========================================
     */

    /**
     * Testa exportação de criatura com dados válidos
     */
    public function test_exportar_criatura_dados_validos(): void
    {
        $response = $this->post(route('fichaoffline.export'), [
            '_token' => csrf_token(),
            'nome' => 'Lobo de Raio',
            'entityType' => 'criatura',
            'tipo' => 'Besta',
            'subtipo' => 'Elemental'
        ]);

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/json; charset=utf-8');
    }

    /**
     * Testa exportação de equipamento com dados válidos
     */
    public function test_exportar_equipamento_dados_validos(): void
    {
        $response = $this->post(route('fichaoffline.export'), [
            '_token' => csrf_token(),
            'nome' => 'Espada Flamejante',
            'entityType' => 'equipamento',
            'categoria' => 'Arma',
            'raridade' => 'Raro'
        ]);

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/json; charset=utf-8');
    }

    /**
     * Testa exportação de personagem com dados válidos
     */
    public function test_exportar_personagem_dados_validos(): void
    {
        $response = $this->post(route('fichaoffline.export'), [
            '_token' => csrf_token(),
            'nome' => 'Guerreiro Anão',
            'entityType' => 'personagem',
            'raca' => 'Anão',
            'classe' => 'Guerreiro',
            'nivel' => 5
        ]);

        $response->assertStatus(200);
    }

    /**
     * Testa exportação de magia com dados válidos
     */
    public function test_exportar_magia_dados_validos(): void
    {
        $response = $this->post(route('fichaoffline.export'), [
            '_token' => csrf_token(),
            'nome' => 'Bola de Fogo',
            'entityType' => 'magia',
            'escola' => 'Evocação',
            'nivel' => 3
        ]);

        $response->assertStatus(200);
    }

    /**
     * Testa exportação de habilidade com dados válidos
     */
    public function test_exportar_habilidade_dados_validos(): void
    {
        $response = $this->post(route('fichaoffline.export'), [
            '_token' => csrf_token(),
            'nome' => 'Golpe Devastador',
            'entityType' => 'habilidade',
            'tipo' => 'Ativo'
        ]);

        $response->assertStatus(200);
    }

    /**
     * Testa exportação de cenário com dados válidos
     */
    public function test_exportar_cenario_dados_validos(): void
    {
        $response = $this->post(route('fichaoffline.export'), [
            '_token' => csrf_token(),
            'nome' => 'Floresta Encantada',
            'entityType' => 'cenario',
            'tipo' => 'Floresta',
            'clima' => 'Temperado'
        ]);

        $response->assertStatus(200);
    }

    /**
     * Testa exportação sem nome (deve falhar)
     */
    public function test_exportar_sem_nome_falha(): void
    {
        $response = $this->post(route('fichaoffline.export'), [
            '_token' => csrf_token(),
            'entityType' => 'criatura'
        ]);

        $response->assertStatus(422);
    }

    /**
     * Testa exportação sem tipo de entidade (deve falhar)
     */
    public function test_exportar_sem_tipo_entidade_falha(): void
    {
        $response = $this->post(route('fichaoffline.export'), [
            '_token' => csrf_token(),
            'nome' => 'Teste'
        ]);

        $response->assertStatus(422);
    }

    /**
     * Testa exportação com tipo de entidade inválido (deve falhar)
     */
    public function test_exportar_tipo_entidade_invalido_falha(): void
    {
        $response = $this->post(route('fichaoffline.export'), [
            '_token' => csrf_token(),
            'nome' => 'Teste',
            'entityType' => 'tipo_invalido'
        ]);

        $response->assertStatus(422);
    }

    /**
     * Testa se o JSON exportado tem a estrutura correta
     */
    public function test_json_exportado_tem_estrutura_correta(): void
    {
        $response = $this->post(route('fichaoffline.export'), [
            '_token' => csrf_token(),
            'nome' => 'Teste Estrutura',
            'entityType' => 'criatura'
        ]);

        $response->assertStatus(200);
        
        $json = json_decode($response->getContent(), true);
        
        $this->assertArrayHasKey('criaturas', $json);
        $this->assertArrayHasKey('equipamentos', $json);
        $this->assertArrayHasKey('personagens', $json);
        $this->assertArrayHasKey('cenarios', $json);
        $this->assertArrayHasKey('habilidades', $json);
        $this->assertArrayHasKey('magias', $json);
        $this->assertArrayHasKey('_meta', $json);
    }

    /**
     * Testa se o arquivo é retornado com Content-Disposition
     */
    public function test_arquivo_tem_content_disposition(): void
    {
        $response = $this->post(route('fichaoffline.export'), [
            '_token' => csrf_token(),
            'nome' => 'Teste Download',
            'entityType' => 'criatura'
        ]);

        $response->assertStatus(200);
        
        $contentDisposition = $response->headers->get('Content-Disposition');
        $this->assertStringContainsString('attachment', $contentDisposition);
        $this->assertStringContainsString('.json', $contentDisposition);
    }

    /**
     * ==========================================
     * TESTES DE ESTILOS INLINE
     * ==========================================
     */

    /**
     * Testa se há estilos do botão voltar
     */
    public function test_estilos_botao_voltar_presentes(): void
    {
        $response = $this->get(route('fichaoffline'));
        
        $response->assertSee('.btn-voltar {', false);
        $response->assertSee('position: fixed', false);
    }

    /**
     * Testa se há estilos de fieldset
     */
    public function test_estilos_fieldset_presentes(): void
    {
        $response = $this->get(route('fichaoffline'));
        
        $response->assertSee('fieldset {', false);
    }

    /**
     * ==========================================
     * TESTES DE NAVEGAÇÃO E INTEGRAÇÃO
     * ==========================================
     */

    /**
     * Testa navegação da página inicial para ficha offline
     */
    public function test_navegacao_inicial_para_ficha_offline(): void
    {
        // Acessa página inicial
        $response1 = $this->get(route('informacoes'));
        $response1->assertStatus(200);
        
        // Acessa ficha offline
        $response2 = $this->get(route('fichaoffline'));
        $response2->assertStatus(200);
    }

    /**
     * Testa navegação de ficha offline para página inicial
     */
    public function test_navegacao_ficha_offline_para_inicial(): void
    {
        // Acessa ficha offline
        $response1 = $this->get(route('fichaoffline'));
        $response1->assertStatus(200);
        
        // Volta para página inicial
        $response2 = $this->get(route('informacoes'));
        $response2->assertStatus(200);
    }

    /**
     * ==========================================
     * TESTES DE CONTEÚDO E QUALIDADE
     * ==========================================
     */

    /**
     * Testa se não há conteúdo Lorem Ipsum ou placeholder
     */
    public function test_sem_conteudo_placeholder(): void
    {
        $response = $this->get(route('fichaoffline'));
        
        $response->assertDontSee('Lorem ipsum');
        $response->assertDontSee('TODO:');
        $response->assertDontSee('FIXME:');
    }

    /**
     * Testa se o conteúdo está em português
     */
    public function test_conteudo_em_portugues(): void
    {
        $response = $this->get(route('fichaoffline'));
        
        $response->assertSee('Criação');
        $response->assertSee('Ficha');
        $response->assertSee('Exportar');
    }

    /**
     * ==========================================
     * TESTES DE PERFORMANCE
     * ==========================================
     */

    /**
     * Testa se a página carrega rapidamente
     */
    public function test_pagina_carrega_sem_timeout(): void
    {
        $startTime = microtime(true);
        
        $response = $this->get(route('fichaoffline'));
        
        $endTime = microtime(true);
        $loadTime = $endTime - $startTime;
        
        $this->assertLessThan(5, $loadTime);
        $response->assertStatus(200);
    }

    /**
     * Testa múltiplos acessos consecutivos
     */
    public function test_multiplos_acessos_consecutivos(): void
    {
        for ($i = 0; $i < 3; $i++) {
            $response = $this->get(route('fichaoffline'));
            $response->assertStatus(200);
        }
    }

    /**
     * Testa múltiplas exportações consecutivas
     */
    public function test_multiplas_exportacoes_consecutivas(): void
    {
        for ($i = 0; $i < 3; $i++) {
            $response = $this->post(route('fichaoffline.export'), [
                '_token' => csrf_token(),
                'nome' => 'Teste ' . $i,
                'entityType' => 'criatura'
            ]);
            $response->assertStatus(200);
        }
    }
}
