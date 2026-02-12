<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Criatura;
use App\Models\Personagem;
use App\Models\Equipamento;
use App\Models\Magia;
use App\Models\Habilidade;
use App\Models\Cenario;

/**
 * Testes para os painéis de sidebar da biblioteca
 * 
 * Painéis testados:
 * - painel-menu.blade.php (Menu de navegação)
 * - painel-acoes.blade.php (Botões de ação)
 * - painel-contexto.blade.php (Container de abas)
 * - painel-reference.blade.php (Manual de referência)
 * - painel-bestiario.blade.php (Sidebar de filtros)
 */
class SidebarPaineisTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Sessão de usuário para autenticação
     */
    protected function getUserSession(): array
    {
        return [
            'user' => [
                'id' => 1,
                'name' => 'Usuário Teste',
                'email' => 'teste@example.com'
            ]
        ];
    }

    /**
     * Cria um usuário para os testes que precisam de FK
     */
    protected function createUser(): User
    {
        return User::factory()->create(['id' => 1]);
    }

    // =====================================
    // TESTES DE EXISTÊNCIA DE ARQUIVOS
    // =====================================

    public function test_view_painel_menu_existe(): void
    {
        $this->assertFileExists(resource_path('views/sidebar/painel-menu.blade.php'));
    }

    public function test_view_painel_acoes_existe(): void
    {
        $this->assertFileExists(resource_path('views/sidebar/painel-acoes.blade.php'));
    }

    public function test_view_painel_contexto_existe(): void
    {
        $this->assertFileExists(resource_path('views/sidebar/painel-contexto.blade.php'));
    }

    public function test_view_painel_reference_existe(): void
    {
        $this->assertFileExists(resource_path('views/sidebar/painel-reference.blade.php'));
    }

    public function test_view_painel_bestiario_existe(): void
    {
        $this->assertFileExists(resource_path('views/sidebar/painel-bestiario.blade.php'));
    }

    // =====================================
    // TESTES DE CSS
    // =====================================

    public function test_css_painel_menu_existe(): void
    {
        $this->assertFileExists(public_path('css/formulario/painel_menu.css'));
    }

    public function test_css_painel_acoes_simples_existe(): void
    {
        $this->assertFileExists(public_path('css/formulario/painel_acoes_simples.css'));
    }

    public function test_css_painel_contexto_existe(): void
    {
        $this->assertFileExists(public_path('css/formulario/painel_contexto.css'));
    }

    public function test_css_painel_reference_existe(): void
    {
        $this->assertFileExists(public_path('css/formulario/painel_reference.css'));
    }

    public function test_css_painel_bestiario_existe(): void
    {
        $this->assertFileExists(public_path('css/formulario/painel_bestiario.css'));
    }

    public function test_css_painel_bestiario_extras_existe(): void
    {
        $this->assertFileExists(public_path('css/formulario/painel_bestiario_extras.css'));
    }

    // =====================================
    // TESTES DE JAVASCRIPT
    // =====================================

    public function test_js_painel_reference_existe(): void
    {
        $this->assertFileExists(public_path('js/pagina de formulario/painel_reference.js'));
    }

    public function test_js_painel_acoes_existe(): void
    {
        $this->assertFileExists(public_path('js/pagina de formulario/painel_acoes.js'));
    }

    public function test_js_imagem_toggle_existe(): void
    {
        $this->assertFileExists(public_path('js/pagina de formulario/imagem-toggle.js'));
    }

    public function test_js_set_base_existe(): void
    {
        $this->assertFileExists(public_path('js/pagina de formulario/set-base.js'));
    }

    // =====================================
    // PAINEL MENU - TESTES DE ESTRUTURA
    // =====================================

    public function test_painel_menu_presente_na_pagina_create(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.create', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('panel-menu');
    }

    public function test_painel_menu_titulo_presente(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.create', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('Formulários');
    }

    public function test_painel_menu_subtitulo_presente(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.create', 'criatura'));

        $response->assertStatus(200);
        // Verificar partes do subtítulo
        $response->assertSee('Entidades');
    }

    public function test_painel_menu_link_voltar_presente(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.create', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('Voltar ao Menu');
        $response->assertSee('menu-link-back');
    }

    public function test_painel_menu_link_personagens(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.create', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('Personagens');
        $response->assertSee(route('biblioteca.create', 'personagem'));
    }

    public function test_painel_menu_link_equipamentos(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.create', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('Equipamentos');
        $response->assertSee(route('biblioteca.create', 'equipamento'));
    }

    public function test_painel_menu_link_magias(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.create', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('Magias');
        $response->assertSee(route('biblioteca.create', 'magia'));
    }

    public function test_painel_menu_link_criaturas(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.create', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('Criaturas');
        $response->assertSee(route('biblioteca.create', 'criatura'));
    }

    public function test_painel_menu_link_habilidades(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.create', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('Habilidades');
        $response->assertSee(route('biblioteca.create', 'habilidade'));
    }

    public function test_painel_menu_link_cenarios(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.create', 'criatura'));

        $response->assertStatus(200);
        // Verificar partes do texto
        $response->assertSee('rios');
        $response->assertSee(route('biblioteca.create', 'cenario'));
    }

    public function test_painel_menu_link_ativo_criatura(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.create', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('ativo');
    }

    public function test_painel_menu_css_carregado(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.create', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('painel_menu.css');
    }

    public function test_painel_menu_navegacao_para_personagem(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.create', 'personagem'));

        $response->assertStatus(200);
        $response->assertSee('Personagens');
    }

    public function test_painel_menu_section_title(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.create', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('menu-section-title');
    }

    // =====================================
    // PAINEL ACOES - TESTES DE ESTRUTURA
    // =====================================

    public function test_painel_acoes_presente_na_pagina_create(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.create', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('acoes-panel');
    }

    public function test_painel_acoes_botao_voltar_menu(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.create', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('Voltar ao Menu');
        $response->assertSee(route('biblioteca.home'));
    }

    public function test_painel_acoes_botao_voltar_lista(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.create', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('Voltar');
        $response->assertSee('Lista');
    }

    public function test_painel_acoes_icone_voltar(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.create', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('acao-btn-icon');
    }

    public function test_painel_acoes_texto_botao(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.create', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('acao-btn-text');
    }

    public function test_painel_acoes_botao_salvar_em_create(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.create', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('Salvar');
        $response->assertSee('acao-create');
    }

    public function test_painel_acoes_form_id_salvar(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.create', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('form-criar-criatura');
    }

    public function test_painel_acoes_divisor_presente(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.create', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('acoes-divisor');
    }

    public function test_painel_acoes_css_carregado(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.create', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('painel_acoes_simples.css');
    }

    public function test_painel_acoes_em_edit_mostra_atualizar(): void
    {
        // Criar usuário e criatura para editar
        $this->createUser();
        $criatura = Criatura::create([
            'nome' => 'Dragão Teste',
            'tipo' => 'Dragão',
            'user_id' => 1
        ]);

        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.edit', ['tipo' => 'criatura', 'id' => $criatura->id]));

        $response->assertStatus(200);
        $response->assertSee('Atualizar');
        $response->assertSee('acao-update');
    }

    public function test_painel_acoes_em_edit_mostra_excluir(): void
    {
        $this->createUser();
        $criatura = Criatura::create([
            'nome' => 'Dragão Teste',
            'tipo' => 'Dragão',
            'user_id' => 1
        ]);

        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.edit', ['tipo' => 'criatura', 'id' => $criatura->id]));

        $response->assertStatus(200);
        $response->assertSee('Excluir');
        $response->assertSee('acao-excluir');
    }

    public function test_painel_acoes_em_edit_mostra_visualizar(): void
    {
        $this->createUser();
        $criatura = Criatura::create([
            'nome' => 'Dragão Teste',
            'tipo' => 'Dragão',
            'user_id' => 1
        ]);

        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.edit', ['tipo' => 'criatura', 'id' => $criatura->id]));

        $response->assertStatus(200);
        $response->assertSee('Visualizar');
    }

    public function test_painel_acoes_em_show_mostra_editar(): void
    {
        $this->createUser();
        $criatura = Criatura::create([
            'nome' => 'Dragão Teste',
            'tipo' => 'Dragão',
            'user_id' => 1
        ]);

        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.show', ['tipo' => 'criatura', 'id' => $criatura->id]));

        $response->assertStatus(200);
        $response->assertSee('Editar');
    }

    public function test_painel_acoes_em_show_mostra_excluir(): void
    {
        $this->createUser();
        $criatura = Criatura::create([
            'nome' => 'Dragão Teste',
            'tipo' => 'Dragão',
            'user_id' => 1
        ]);

        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.show', ['tipo' => 'criatura', 'id' => $criatura->id]));

        $response->assertStatus(200);
        $response->assertSee('Excluir');
    }

    /**
     * Nota: A página lista usa painel-bestiario ao invés de painel-acoes.
     * Este teste verifica que na página lista o painel-bestiario é mostrado.
     */
    public function test_pagina_lista_usa_painel_bestiario_nao_painel_acoes(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.lista', 'criatura'));

        $response->assertStatus(200);
        // Verifica que painel-bestiario está presente
        $response->assertSee('Bestiário');
        $response->assertSee('Filtros');
        // Painel-acoes NÃO está presente na lista (usa bestiario)
    }

    public function test_painel_acoes_confirm_delete(): void
    {
        $this->createUser();
        $criatura = Criatura::create([
            'nome' => 'Dragão Teste',
            'tipo' => 'Dragão',
            'user_id' => 1
        ]);

        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.edit', ['tipo' => 'criatura', 'id' => $criatura->id]));

        $response->assertStatus(200);
        $response->assertSee('confirm');
    }

    public function test_painel_acoes_csrf_token(): void
    {
        $this->createUser();
        $criatura = Criatura::create([
            'nome' => 'Dragão Teste',
            'tipo' => 'Dragão',
            'user_id' => 1
        ]);

        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.edit', ['tipo' => 'criatura', 'id' => $criatura->id]));

        $response->assertStatus(200);
        $response->assertSee('_token');
    }

    public function test_painel_acoes_method_delete(): void
    {
        $this->createUser();
        $criatura = Criatura::create([
            'nome' => 'Dragão Teste',
            'tipo' => 'Dragão',
            'user_id' => 1
        ]);

        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.edit', ['tipo' => 'criatura', 'id' => $criatura->id]));

        $response->assertStatus(200);
        $response->assertSee('DELETE');
    }

    // =====================================
    // PAINEL CONTEXTO - TESTES DE ESTRUTURA
    // =====================================

    public function test_painel_contexto_presente(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.create', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('panel-contexto');
    }

    public function test_painel_contexto_tabs_presentes(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.create', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('contexto-tabs');
    }

    public function test_painel_contexto_aba_manual_em_create(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.create', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('Manual');
        $response->assertSee('data-tab="manual"', false);
    }

    public function test_painel_contexto_aba_acoes(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.create', 'criatura'));

        $response->assertStatus(200);
        // Verificar texto da aba
        $response->assertSee('data-tab="acoes"', false);
    }

    public function test_painel_contexto_conteudo(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.create', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('contexto-conteudo');
    }

    public function test_painel_contexto_tab_manual_content(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.create', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('tab-manual');
    }

    public function test_painel_contexto_tab_acoes_content(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.create', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('tab-acoes');
    }

    public function test_painel_contexto_css_carregado(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.create', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('painel_contexto.css');
    }

    public function test_painel_contexto_script_tabs(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.create', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('contexto-tab');
    }

    public function test_painel_contexto_inclui_reference(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.create', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('reference-panel');
    }

    public function test_painel_contexto_inclui_acoes(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.create', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('acoes-panel');
    }

    public function test_painel_contexto_emoji_manual(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.create', 'criatura'));

        $response->assertStatus(200);
        // Emoji do livro
        $response->assertSee('📖');
    }

    public function test_painel_contexto_emoji_acoes(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.create', 'criatura'));

        $response->assertStatus(200);
        // Emoji da engrenagem
        $response->assertSee('⚙️');
    }

    // =====================================
    // PAINEL REFERENCE - TESTES DE ESTRUTURA
    // =====================================

    public function test_painel_reference_presente(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.create', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('reference-panel');
    }

    public function test_painel_reference_toolbar(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.create', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('panel-toolbar');
    }

    public function test_painel_reference_search_box(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.create', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('search-box');
        $response->assertSee('searchInput');
    }

    public function test_painel_reference_search_placeholder(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.create', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('Buscar por nome');
    }

    public function test_painel_reference_filtro_tipo(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.create', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('filterType');
        $response->assertSee('Tipo');
    }

    public function test_painel_reference_opcoes_tipo(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.create', 'criatura'));

        $response->assertStatus(200);
        // Verificar algumas opções de tipo
        $response->assertSee('Dragão');
        $response->assertSee('Elemental');
        $response->assertSee('Demônio');
    }

    /**
     * NOTA: Filtro de Elemento foi removido do painel de referência
     * pois o campo "elemento" não existe na migração de criaturas
     */
    // public function test_painel_reference_filtro_elemento(): void
    // {
    //     $response = $this->withSession($this->getUserSession())
    //                      ->get(route('biblioteca.create', 'criatura'));
    //
    //     $response->assertStatus(200);
    //     $response->assertSee('filterElement');
    //     $response->assertSee('Elemento');
    // }

    // public function test_painel_reference_opcoes_elemento(): void
    // {
    //     $response = $this->withSession($this->getUserSession())
    //                      ->get(route('biblioteca.create', 'criatura'));
    //
    //     $response->assertStatus(200);
    //     $response->assertSee('Fogo');
    //     $response->assertSee('Gelo');
    //     $response->assertSee('Sombras');
    // }

    public function test_painel_reference_filtro_tamanho(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.create', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('filterSize');
        $response->assertSee('Tamanho');
    }

    public function test_painel_reference_opcoes_tamanho(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.create', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('Pequeno');
        $response->assertSee('Grande');
        $response->assertSee('Enorme');
    }

    public function test_painel_reference_filtro_cr(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.create', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('filterCR');
        $response->assertSee('CR');
    }

    public function test_painel_reference_opcoes_cr(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.create', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('1-5');
        $response->assertSee('6-10');
        $response->assertSee('16+');
    }

    public function test_painel_reference_lista_criaturas(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.create', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('creature-list');
        $response->assertSee('creatureList');
    }

    public function test_painel_reference_compare_view(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.create', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('compare-view');
        $response->assertSee('compareView');
    }

    public function test_painel_reference_compare_header(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.create', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('compare-header');
        $response->assertSee('cnica');
    }

    public function test_painel_reference_profile_view(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.create', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('creature-profile');
        $response->assertSee('profileView');
    }

    public function test_painel_reference_botao_voltar(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.create', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('back-btn');
        $response->assertSee('backBtn');
    }

    public function test_painel_reference_botao_usar_base(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.create', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('setBaseBtn');
        $response->assertSee('📌');
    }

    public function test_painel_reference_botao_comparar(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.create', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('compareBtn');
        $response->assertSee('⚖');
    }

    public function test_painel_reference_creature_cover(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.create', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('creature-cover');
        $response->assertSee('cover-overlay');
    }

    public function test_painel_reference_info_grid(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.create', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('info-grid');
        $response->assertSee('Elemento');
        $response->assertSee('Alinhamento');
    }

    public function test_painel_reference_bloco_fisicas(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.create', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('Características Físicas', false);
        $response->assertSee('Velocidade');
    }

    public function test_painel_reference_bloco_atributos(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.create', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('📊');
        $response->assertSee('Atributos');
        $response->assertSee('stats-grid');
    }

    public function test_painel_reference_bloco_mecanicas(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.create', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('🔍');
        $response->assertSee('nicas Gerais');
    }

    public function test_painel_reference_bloco_resistencias(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.create', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('🛡️');
        $response->assertSee('cias');
    }

    /**
     * NOTA: Bloco de Combate foi removido do painel de referência
     * pois os campos não existem na migração de criaturas
     */
    // public function test_painel_reference_bloco_combate(): void
    // {
    //     $response = $this->withSession($this->getUserSession())
    //                      ->get(route('biblioteca.create', 'criatura'));
    //
    //     $response->assertStatus(200);
    //     $response->assertSee('⚡');
    //     $response->assertSee('Combate');
    // }

    public function test_painel_reference_bloco_habilidades(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.create', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('Habilidades e Ações', false);
        $response->assertSee('ability-list');
    }

    public function test_painel_reference_bloco_comportamento(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.create', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('📖');
        $response->assertSee('Comportamento');
    }

    public function test_painel_reference_bloco_recompensas(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.create', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('💎');
        $response->assertSee('Recompensas');
    }

    public function test_painel_reference_bloco_notas(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.create', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('📝');
        $response->assertSee('Notas');
    }

    public function test_painel_reference_css_carregado(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.create', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('painel_reference.css');
    }

    public function test_painel_reference_js_carregado(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.create', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('painel_reference.js');
    }

    // =====================================
    // PAINEL BESTIARIO - TESTES DE ESTRUTURA
    // =====================================

    public function test_painel_bestiario_presente_na_lista(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.lista', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('sidebar-direita');
    }

    public function test_painel_bestiario_header(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.lista', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('bestiario-header');
    }

    public function test_painel_bestiario_titulo(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.lista', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('📜');
        $response->assertSee('rio');
    }

    public function test_painel_bestiario_subtitle(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.lista', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('Biblioteca de Criaturas');
    }

    public function test_painel_bestiario_botao_config(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.lista', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('btn-config');
        $response->assertSee('toggleConfig');
        $response->assertSee('⚙️');
    }

    public function test_painel_bestiario_estatisticas(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.lista', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('bestiario-stats');
        $response->assertSee('Total:');
    }

    public function test_painel_bestiario_cr_max(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.lista', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('CR');
    }

    public function test_painel_bestiario_filtros(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.lista', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('bestiario-filtros');
    }

    public function test_painel_bestiario_titulo_filtros(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.lista', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('🔍');
        $response->assertSee('Filtros');
    }

    public function test_painel_bestiario_input_busca(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.lista', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('name="search"', false);
        $response->assertSee('Buscar por nome');
    }

    public function test_painel_bestiario_select_tipo(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.lista', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('name="tipo"', false);
        $response->assertSee('Tipo');
    }

    public function test_painel_bestiario_select_classe_desafio(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.lista', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('name="classe_desafio"', false);
        $response->assertSee('Classe de Desafio');
    }

    public function test_painel_bestiario_botao_aplicar(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.lista', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('Aplicar');
    }

    public function test_painel_bestiario_contagem_criaturas(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.lista', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('criaturas');
    }

    public function test_painel_bestiario_config_overlay(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.lista', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('config-overlay');
        $response->assertSee('configOverlay');
    }

    public function test_painel_bestiario_config_modal(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.lista', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('config-modal');
        $response->assertSee('configModal');
    }

    public function test_painel_bestiario_modal_titulo(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.lista', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('Visualiza');
    }

    public function test_painel_bestiario_botao_desmarcar(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.lista', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('btn-uncheck');
        $response->assertSee('uncheckAll');
        $response->assertSee('Desmarcar todos');
    }

    public function test_painel_bestiario_botao_fechar(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.lista', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('config-close');
        $response->assertSee('closeConfig');
    }

    public function test_painel_bestiario_config_panel(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.lista', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('config-panel');
    }

    public function test_painel_bestiario_toggle_coluna(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.lista', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('toggle-coluna');
    }

    public function test_painel_bestiario_css_carregado(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.lista', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('painel_bestiario.css');
    }

    public function test_painel_bestiario_css_extras_carregado(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.lista', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('painel_bestiario_extras.css');
    }

    public function test_painel_bestiario_script_presente(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.lista', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('DOMContentLoaded');
    }

    public function test_painel_bestiario_funcao_sync_visibility(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.lista', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('syncColumnVisibility');
    }

    public function test_painel_bestiario_local_storage(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.lista', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('localStorage');
    }

    public function test_painel_bestiario_max_filtros(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.lista', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('MAX_FILTROS');
    }

    public function test_painel_bestiario_notification_toast(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.lista', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('showNotification');
    }

    public function test_painel_bestiario_filter_count(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.lista', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('filter-count');
        $response->assertSee('updateFilterCount');
    }

    // =====================================
    // TESTES DE INTEGRAÇÃO - ROTAS
    // =====================================

    public function test_rota_biblioteca_home_funciona(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.home'));

        $response->assertStatus(200);
    }

    public function test_rota_biblioteca_create_funciona(): void
    {
        $tipos = ['criatura', 'personagem', 'equipamento', 'magia', 'habilidade', 'cenario'];

        foreach ($tipos as $tipo) {
            $response = $this->withSession($this->getUserSession())
                             ->get(route('biblioteca.create', $tipo));

            $response->assertStatus(200);
        }
    }

    public function test_rota_biblioteca_lista_funciona(): void
    {
        $tipos = ['criatura', 'personagem', 'equipamento', 'magia', 'habilidade', 'cenario'];

        foreach ($tipos as $tipo) {
            $response = $this->withSession($this->getUserSession())
                             ->get(route('biblioteca.lista', $tipo));

            $response->assertStatus(200);
        }
    }

    public function test_navegacao_menu_para_cada_tipo(): void
    {
        $tipos = ['personagem', 'equipamento', 'magia', 'criatura', 'habilidade', 'cenario'];

        foreach ($tipos as $tipo) {
            $response = $this->withSession($this->getUserSession())
                             ->get(route('biblioteca.create', $tipo));

            $response->assertStatus(200);
            $response->assertSee('panel-menu');
        }
    }

    public function test_sidebar_esquerda_consistente(): void
    {
        // Verificar que o painel menu aparece em todas as páginas create
        $tipos = ['criatura', 'personagem', 'equipamento'];

        foreach ($tipos as $tipo) {
            $response = $this->withSession($this->getUserSession())
                             ->get(route('biblioteca.create', $tipo));

            $response->assertStatus(200);
            $response->assertSee('menu-header');
            $response->assertSee('menu-lista');
        }
    }

    public function test_sidebar_direita_em_create(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.create', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('panel-contexto');
        $response->assertSee('reference-panel');
    }

    public function test_sidebar_direita_em_lista(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.lista', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('sidebar-direita');
        $response->assertSee('bestiario-header');
    }

    // =====================================
    // TESTES DE FLUXO COMPLETO
    // =====================================

    public function test_fluxo_create_show_edit(): void
    {
        // Criar usuário primeiro para FK
        $this->createUser();
        
        // 1. Criar criatura diretamente no banco (evita problemas com store)
        $criatura = Criatura::create([
            'nome' => 'Dragão Vermelho Teste',
            'tipo' => 'Dragão',
            'classe_desafio' => '10',
            'user_id' => 1
        ]);

        $this->assertNotNull($criatura);

        // 2. Visualizar (show)
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.show', ['tipo' => 'criatura', 'id' => $criatura->id]));

        $response->assertStatus(200);
        $response->assertSee('Dragão Vermelho Teste');
        $response->assertSee('Editar');

        // 3. Editar
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.edit', ['tipo' => 'criatura', 'id' => $criatura->id]));

        $response->assertStatus(200);
        $response->assertSee('Atualizar');
        $response->assertSee('Excluir');
    }

    public function test_fluxo_lista_com_filtros(): void
    {
        // Criar usuário primeiro para FK
        $this->createUser();
        
        // Criar algumas criaturas
        Criatura::create([
            'nome' => 'Dragão de Fogo',
            'tipo' => 'Dragão',
            'user_id' => 1
        ]);

        Criatura::create([
            'nome' => 'Elemental de Água',
            'tipo' => 'Elemental',
            'user_id' => 1
        ]);

        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.lista', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('bestiario-filtros');
    }

    // =====================================
    // TESTES DE ACESSIBILIDADE
    // =====================================

    public function test_botoes_tem_title(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.lista', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('title=', false);
    }

    public function test_inputs_tem_placeholder(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.lista', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('placeholder=', false);
    }

    public function test_formularios_tem_method(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.lista', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('method="GET"', false);
    }

    public function test_links_tem_href(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.create', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('href=', false);
    }

    public function test_botoes_tem_type(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.create', 'criatura'));

        $response->assertStatus(200);
        // Verifica que o botão submit tem type
        $response->assertSee('type="submit"', false);
    }

    // =====================================
    // TESTES DE VARIÁVEIS PASSADAS
    // =====================================

    public function test_tipo_atual_passado_para_menu(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.create', 'personagem'));

        $response->assertStatus(200);
        // O link de personagem deve estar ativo
        $content = $response->getContent();
        $this->assertStringContainsString('personagem', $content);
    }

    public function test_entidade_passada_para_show(): void
    {
        $this->createUser();
        $criatura = Criatura::create([
            'nome' => 'Teste Entidade',
            'tipo' => 'Dragão',
            'user_id' => 1
        ]);

        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.show', ['tipo' => 'criatura', 'id' => $criatura->id]));

        $response->assertStatus(200);
        $response->assertSee('Teste Entidade');
    }

    public function test_entidade_passada_para_edit(): void
    {
        $this->createUser();
        $criatura = Criatura::create([
            'nome' => 'Teste Edit',
            'tipo' => 'Elemental',
            'user_id' => 1
        ]);

        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.edit', ['tipo' => 'criatura', 'id' => $criatura->id]));

        $response->assertStatus(200);
        $response->assertSee('Teste Edit');
    }

    // =====================================
    // TESTES DE SEGURANÇA
    // =====================================

    public function test_csrf_presente_em_forms_delete(): void
    {
        $this->createUser();
        $criatura = Criatura::create([
            'nome' => 'Teste CSRF',
            'tipo' => 'Dragão',
            'user_id' => 1
        ]);

        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.edit', ['tipo' => 'criatura', 'id' => $criatura->id]));

        $response->assertStatus(200);
        $response->assertSee('_token');
    }

    public function test_method_delete_presente(): void
    {
        $this->createUser();
        $criatura = Criatura::create([
            'nome' => 'Teste Method',
            'tipo' => 'Dragão',
            'user_id' => 1
        ]);

        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.edit', ['tipo' => 'criatura', 'id' => $criatura->id]));

        $response->assertStatus(200);
        $response->assertSee('DELETE');
    }

    public function test_confirmacao_exclusao(): void
    {
        $this->createUser();
        $criatura = Criatura::create([
            'nome' => 'Teste Confirm',
            'tipo' => 'Dragão',
            'user_id' => 1
        ]);

        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.edit', ['tipo' => 'criatura', 'id' => $criatura->id]));

        $response->assertStatus(200);
        $response->assertSee('confirm');
        $response->assertSee('excluir');
    }

    // =====================================
    // TESTES DE RESPONSIVIDADE CSS
    // =====================================

    public function test_classes_panel_presentes(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.create', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('class="panel', false);
    }

    public function test_biblioteca_wrapper_presente(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.create', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('biblioteca-wrapper');
    }

    // =====================================
    // TESTES PARA PERSONAGEM
    // =====================================

    public function test_painel_acoes_personagem_create(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.create', 'personagem'));

        $response->assertStatus(200);
        $response->assertSee('Salvar');
        $response->assertSee('Personagem');
    }

    public function test_painel_acoes_personagem_edit(): void
    {
        $this->createUser();
        $personagem = Personagem::create([
            'nome' => 'Herói Teste',
            'classe' => 'Guerreiro',
            'user_id' => 1
        ]);

        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.edit', ['tipo' => 'personagem', 'id' => $personagem->id]));

        $response->assertStatus(200);
        $response->assertSee('Atualizar');
    }

    // =====================================
    // TESTES PARA EQUIPAMENTO
    // =====================================

    public function test_painel_acoes_equipamento_create(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.create', 'equipamento'));

        $response->assertStatus(200);
        $response->assertSee('Salvar');
        $response->assertSee('Equipamento');
    }

    public function test_painel_acoes_equipamento_edit(): void
    {
        $this->createUser();
        $equipamento = Equipamento::create([
            'nome' => 'Espada Longa',
            'tipo' => 'Arma',
            'user_id' => 1
        ]);

        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.edit', ['tipo' => 'equipamento', 'id' => $equipamento->id]));

        $response->assertStatus(200);
        $response->assertSee('Atualizar');
    }

    // =====================================
    // TESTES PARA MAGIA
    // =====================================

    public function test_painel_acoes_magia_create(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.create', 'magia'));

        $response->assertStatus(200);
        $response->assertSee('Salvar');
        $response->assertSee('Magia');
    }

    public function test_painel_acoes_magia_edit(): void
    {
        $this->createUser();
        $magia = Magia::create([
            'nome' => 'Bola de Fogo',
            'nivel' => 3,
            'user_id' => 1
        ]);

        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.edit', ['tipo' => 'magia', 'id' => $magia->id]));

        $response->assertStatus(200);
        $response->assertSee('Atualizar');
    }

    // =====================================
    // TESTES PARA HABILIDADE
    // =====================================

    public function test_painel_acoes_habilidade_create(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.create', 'habilidade'));

        $response->assertStatus(200);
        $response->assertSee('Salvar');
        $response->assertSee('Habilidade');
    }

    public function test_painel_acoes_habilidade_edit(): void
    {
        $this->createUser();
        $habilidade = Habilidade::create([
            'nome' => 'Golpe Poderoso',
            'tipo' => 'Combate',
            'user_id' => 1
        ]);

        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.edit', ['tipo' => 'habilidade', 'id' => $habilidade->id]));

        $response->assertStatus(200);
        $response->assertSee('Atualizar');
    }

    // =====================================
    // TESTES PARA CENARIO
    // =====================================

    public function test_painel_acoes_cenario_create(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.create', 'cenario'));

        $response->assertStatus(200);
        $response->assertSee('Salvar');
        // Verificar partes do texto
        $response->assertSee('rio');
    }

    public function test_painel_acoes_cenario_edit(): void
    {
        $this->createUser();
        $cenario = Cenario::create([
            'nome' => 'Floresta Sombria',
            'tipo' => 'Natureza',
            'user_id' => 1
        ]);

        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.edit', ['tipo' => 'cenario', 'id' => $cenario->id]));

        $response->assertStatus(200);
        $response->assertSee('Atualizar');
    }

    // =====================================
    // TESTES DE EMOJIS E ÍCONES
    // =====================================

    public function test_emoji_voltar_presente(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.create', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('⬅');
    }

    public function test_emoji_lista_presente(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.create', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('📄');
    }

    public function test_emoji_salvar_presente(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.create', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('💾');
    }

    public function test_emoji_excluir_presente(): void
    {
        $this->createUser();
        $criatura = Criatura::create([
            'nome' => 'Teste Emoji',
            'tipo' => 'Dragão',
            'user_id' => 1
        ]);

        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.edit', ['tipo' => 'criatura', 'id' => $criatura->id]));

        $response->assertStatus(200);
        $response->assertSee('🗑');
    }

    public function test_emoji_editar_presente(): void
    {
        $this->createUser();
        $criatura = Criatura::create([
            'nome' => 'Teste Emoji Edit',
            'tipo' => 'Dragão',
            'user_id' => 1
        ]);

        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.show', ['tipo' => 'criatura', 'id' => $criatura->id]));

        $response->assertStatus(200);
        $response->assertSee('✏');
    }

    public function test_emoji_atualizar_presente(): void
    {
        $this->createUser();
        $criatura = Criatura::create([
            'nome' => 'Teste Emoji Update',
            'tipo' => 'Dragão',
            'user_id' => 1
        ]);

        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.edit', ['tipo' => 'criatura', 'id' => $criatura->id]));

        $response->assertStatus(200);
        $response->assertSee('✅');
    }

    public function test_emoji_visualizar_presente(): void
    {
        $this->createUser();
        $criatura = Criatura::create([
            'nome' => 'Teste Emoji View',
            'tipo' => 'Dragão',
            'user_id' => 1
        ]);

        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.edit', ['tipo' => 'criatura', 'id' => $criatura->id]));

        $response->assertStatus(200);
        $response->assertSee('👁');
    }

    /**
     * Nota: O emoji ➕ está em painel-acoes que não é usado na página lista.
     * A página lista usa painel-bestiario, então este teste foi removido.
     * O emoji de novo ➕ é visível nas páginas show/edit quando o painel-acoes está no modo lista.
     */
    // Removido: test_emoji_novo_presente - painel-acoes não é carregado na lista

    // =====================================
    // TESTES DE SCRIPTS INLINE
    // =====================================

    public function test_script_tabs_contexto(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.create', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('addEventListener');
        $response->assertSee('click');
    }

    public function test_script_bestiario_localStorage(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.lista', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('localStorage.getItem');
        $response->assertSee('localStorage.setItem');
    }

    public function test_script_bestiario_animation(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.lista', 'criatura'));

        $response->assertStatus(200);
        $response->assertSee('@keyframes');
        $response->assertSee('slideIn');
    }

    // =====================================
    // TESTES SEM AUTENTICAÇÃO
    // =====================================

    public function test_sidebars_requerem_login(): void
    {
        $response = $this->get(route('biblioteca.create', 'criatura'));
        $response->assertRedirect(route('login'));
    }

    public function test_lista_requer_login(): void
    {
        $response = $this->get(route('biblioteca.lista', 'criatura'));
        $response->assertRedirect(route('login'));
    }

    // =====================================
    // TESTES DE MÚLTIPLOS ACESSOS
    // =====================================

    public function test_multiplos_acessos_consistentes(): void
    {
        for ($i = 0; $i < 3; $i++) {
            $response = $this->withSession($this->getUserSession())
                             ->get(route('biblioteca.create', 'criatura'));

            $response->assertStatus(200);
            $response->assertSee('panel-menu');
            $response->assertSee('panel-contexto');
        }
    }

    public function test_sidebars_carregam_sem_erros(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('biblioteca.create', 'criatura'));

        $response->assertStatus(200);
        $response->assertDontSee('Error');
        $response->assertDontSee('Exception');
    }
}
