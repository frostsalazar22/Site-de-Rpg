<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

/**
 * Testes completos para a Página do Simulador de RPG
 * 
 * Verifica:
 * - Layout e estrutura HTML
 * - Painéis: Iniciativa, Mapa, Interações
 * - Abas: Chat, Fichas, Músicas, Mapas, Config
 * - Totens e Timeline
 * - CSS e JavaScript
 * - Rotas e autenticação
 * - Variáveis passadas para views
 * - Componentes e includes
 */
class PaginaSimuladorTest extends TestCase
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
                'nickname' => 'TestNick',
                'avatar' => 'https://example.com/avatar.jpg',
            ]
        ];
    }

    // ==========================================
    // TESTES DE ACESSO E AUTENTICAÇÃO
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
     * Testa se a página do simulador carrega com modo mestre
     */
    public function test_pagina_simulador_carrega_modo_mestre(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador.mestre'));

        $response->assertStatus(200);
    }

    /**
     * Testa se a página do simulador carrega com modo grupo
     */
    public function test_pagina_simulador_carrega_modo_grupo(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'grupo', 'role' => 'mestre']));

        $response->assertStatus(200);
    }

    /**
     * Testa se simulador redireciona sem login
     */
    public function test_simulador_redireciona_sem_login(): void
    {
        $response = $this->get(route('simulador', ['modo' => 'solo']));

        $response->assertRedirect(route('login'));
    }

    /**
     * Testa se simulador requer modo válido
     */
    public function test_simulador_requer_modo_valido(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador'));

        $response->assertRedirect(route('modosimulador'));
    }

    // ==========================================
    // TESTES DO LAYOUT PRINCIPAL
    // ==========================================

    /**
     * Testa se o layout simulador existe
     */
    public function test_layout_simulador_existe(): void
    {
        $layoutPath = resource_path('views/layouts/simulador.blade.php');
        $this->assertFileExists($layoutPath, 'O layout do simulador deveria existir');
    }

    /**
     * Testa se a estrutura HTML está correta
     */
    public function test_estrutura_html_correta(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
        $response->assertSee('<!DOCTYPE html>', false);
        $response->assertSee('<html lang="pt-BR">', false);
        $response->assertSee('<head>', false);
        $response->assertSee('<body', false);
    }

    /**
     * Testa se o título da página está presente
     */
    public function test_titulo_pagina_presente(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
        $response->assertSee('<title>', false);
    }

    /**
     * Testa se o meta charset está presente
     */
    public function test_meta_charset_presente(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
        $response->assertSee('charset="UTF-8"', false);
    }

    /**
     * Testa se o meta viewport está presente
     */
    public function test_meta_viewport_presente(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
        $response->assertSee('name="viewport"', false);
    }

    /**
     * Testa se a body class rpg-container está presente
     */
    public function test_body_class_rpg_container(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
        $response->assertSee('class="rpg-container"', false);
    }

    /**
     * Testa se Google Fonts está linkado
     */
    public function test_google_fonts_linkado(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
        $response->assertSee('fonts.googleapis.com', false);
        $response->assertSee('Poppins', false);
    }

    /**
     * Testa se Font Awesome está linkado
     */
    public function test_font_awesome_linkado(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
        $response->assertSee('font-awesome', false);
    }

    // ==========================================
    // TESTES DOS PAINÉIS PRINCIPAIS
    // ==========================================

    /**
     * Testa se o painel de iniciativa está presente
     */
    public function test_painel_iniciativa_presente(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
        $response->assertSee('painel-Iniciativa', false);
        $response->assertSee('initiative-panel', false);
    }

    /**
     * Testa se o painel do mapa está presente
     */
    public function test_painel_mapa_presente(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
        $response->assertSee('painel-mapa', false);
        $response->assertSee('map-area', false);
    }

    /**
     * Testa se o painel de interações está presente
     */
    public function test_painel_interacoes_presente(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
        $response->assertSee('painel-Interacoes', false);
        $response->assertSee('interaction-panel', false);
    }

    // ==========================================
    // TESTES DO PAINEL DE INICIATIVA
    // ==========================================

    /**
     * Testa se o título "Ordem de Iniciativa" está presente
     */
    public function test_titulo_ordem_iniciativa_presente(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
        $response->assertSee('Ordem de Iniciativa');
    }

    /**
     * Testa se o cronômetro está presente
     */
    public function test_cronometro_presente(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
        $response->assertSee('chronometer', false);
        $response->assertSee('id="playPause"', false);
        $response->assertSee('id="time"', false);
    }

    /**
     * Testa se os botões de navegação estão presentes
     */
    public function test_botoes_navegacao_iniciativa_presentes(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
        $response->assertSee('aria-label="Voltar"', false);
        $response->assertSee('aria-label="Avançar"', false);
    }

    /**
     * Testa se a seção de entidade ativa está presente
     */
    public function test_secao_entidade_ativa_presente(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
        $response->assertSee('active-entity', false);
        $response->assertSee('entity-card', false);
    }

    /**
     * Testa se a track de iniciativa está presente
     */
    public function test_initiative_track_presente(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
        $response->assertSee('initiative-track', false);
        $response->assertSee('init-icon', false);
    }

    /**
     * Testa se os botões de categorias de ação estão presentes
     */
    public function test_botoes_categorias_acao_presentes(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
        $response->assertSee('data-category="attack"', false);
        $response->assertSee('data-category="magic"', false);
        $response->assertSee('data-category="defense"', false);
        $response->assertSee('data-category="item"', false);
    }

    /**
     * Testa se os emojis das categorias estão presentes
     */
    public function test_emojis_categorias_presentes(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
        $response->assertSee('Ataque 🔥');
        $response->assertSee('Magia ✨');
        $response->assertSee('Defesa 🛡');
        $response->assertSee('Item 🧪');
    }

    /**
     * Testa se o alternador de tema está presente
     */
    public function test_alternador_tema_presente(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
        $response->assertSee('theme-toggle', false);
        $response->assertSee('id="themeSwitch"', false);
        $response->assertSee('🌙');
        $response->assertSee('☀️');
    }

    /**
     * Testa se o avatar do jogador está presente
     */
    public function test_avatar_jogador_presente(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
        $response->assertSee('player-avatar', false);
        $response->assertSee('id="playerAvatar"', false);
    }

    // ==========================================
    // TESTES DO CARD AVATAR
    // ==========================================

    /**
     * Testa se o popup do avatar está presente
     */
    public function test_popup_avatar_presente(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
        $response->assertSee('player-info', false);
        $response->assertSee('id="playerInfo"', false);
    }

    /**
     * Testa se o nome do usuário aparece no card
     */
    public function test_nome_usuario_no_card(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
        $response->assertSee('Test User');
    }

    /**
     * Testa se as estatísticas do personagem estão presentes
     */
    public function test_estatisticas_personagem_presentes(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
        $response->assertSee('stats-summary', false);
        $response->assertSee('<strong>HP</strong>', false);
        $response->assertSee('<strong>CA</strong>', false);
        $response->assertSee('<strong>Nível</strong>', false);
    }

    /**
     * Testa se os atributos estão presentes
     */
    public function test_atributos_presentes(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
        $response->assertSee('class="attributes"', false);
        $response->assertSee('<strong>STR</strong>', false);
        $response->assertSee('<strong>DEX</strong>', false);
        $response->assertSee('<strong>CON</strong>', false);
        $response->assertSee('<strong>INT</strong>', false);
        $response->assertSee('<strong>WIS</strong>', false);
        $response->assertSee('<strong>CHA</strong>', false);
    }

    /**
     * Testa se os botões de ação do card estão presentes
     */
    public function test_botoes_acao_card_presentes(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
        $response->assertSee('info-actions', false);
        $response->assertSee('👤 Ficha');
        $response->assertSee('🚪 Sair');
    }

    /**
     * Testa se o link para perfil está correto
     */
    public function test_link_perfil_correto(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
        $expectedUrl = route('perfil');
        $response->assertSee($expectedUrl, false);
    }

    /**
     * Testa se o drag handle está presente
     */
    public function test_drag_handle_presente(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
        $response->assertSee('id="dragHandle"', false);
    }

    // ==========================================
    // TESTES DO MAPA
    // ==========================================

    /**
     * Testa se o VTT container está presente
     */
    public function test_vtt_container_presente(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
        $response->assertSee('class="vtt"', false);
        $response->assertSee('class="map"', false);
    }

    /**
     * Testa se a imagem do mapa está presente
     */
    public function test_imagem_mapa_presente(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
        $response->assertSee('class="map-image"', false);
        $response->assertSee('alt="Mapa"', false);
        $response->assertSee('images/map.jpg', false);
    }

    /**
     * Testa se o grid está presente
     */
    public function test_grid_mapa_presente(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
        $response->assertSee('class="grid"', false);
    }

    /**
     * Testa se o cell highlight está presente
     */
    public function test_cell_highlight_presente(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
        $response->assertSee('class="cell-highlight"', false);
    }

    /**
     * Testa se o gridSize é passado corretamente
     */
    public function test_grid_size_aplicado(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
        $response->assertSee('--cell-size: 50px', false);
    }

    // ==========================================
    // TESTES DOS TOTENS
    // ==========================================

    /**
     * Testa se os totens são renderizados
     */
    public function test_totens_renderizados(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
        $response->assertSee('class="token', false);
    }

    /**
     * Testa se os totens têm atributos corretos
     */
    public function test_totens_tem_atributos(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
        $response->assertSee('data-id=', false);
        $response->assertSee('data-name=', false);
        $response->assertSee('data-draggable=', false);
        $response->assertSee('data-x=', false);
        $response->assertSee('data-y=', false);
    }

    /**
     * Testa se os totens têm tipos corretos
     */
    public function test_totens_tem_tipos(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
        // Controller define players e enemy
        $response->assertSee('token player', false);
        $response->assertSee('token enemy', false);
    }

    /**
     * Testa se os nomes dos totens estão presentes
     */
    public function test_nomes_totens_presentes(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
        $response->assertSee('Player 1');
        $response->assertSee('Player 2');
        $response->assertSee('Inimigo');
    }

    /**
     * Testa se as imagens dos totens estão linkadas
     */
    public function test_imagens_totens_linkadas(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
        $response->assertSee('images/player1.jpg', false);
        $response->assertSee('images/player2.jpg', false);
        $response->assertSee('images/enemy.jpg', false);
    }

    // ==========================================
    // TESTES DA TIMELINE
    // ==========================================

    /**
     * Testa se o toggle da timeline está presente
     */
    public function test_timeline_toggle_presente(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
        $response->assertSee('timeline-toggle', false);
        $response->assertSee('id="timelineToggle"', false);
        $response->assertSee('🕰️');
    }

    /**
     * Testa se o painel da timeline está presente
     */
    public function test_timeline_panel_presente(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
        $response->assertSee('timeline-panel', false);
        $response->assertSee('id="timelinePanel"', false);
    }

    /**
     * Testa se o header da timeline está presente
     */
    public function test_timeline_header_presente(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
        $response->assertSee('timeline-header', false);
        $response->assertSee('⏳ Registro Temporal');
    }

    /**
     * Testa se o botão de fechar timeline está presente
     */
    public function test_timeline_close_button_presente(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
        $response->assertSee('id="timelineClose"', false);
    }

    // ==========================================
    // TESTES DAS ABAS DE INTERAÇÃO
    // ==========================================

    /**
     * Testa se as abas estão presentes
     */
    public function test_abas_interacao_presentes(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
        $response->assertSee('class="tabs"', false);
        $response->assertSee('class="tab', false);
    }

    /**
     * Testa se a aba Chat existe
     */
    public function test_aba_chat_existe(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
        $response->assertSee('data-target="aba-chat"', false);
        $response->assertSee('💬');
        $response->assertSee('>Chat</span>', false);
    }

    /**
     * Testa se a aba Fichas existe
     */
    public function test_aba_fichas_existe(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
        $response->assertSee('data-target="aba-fichas"', false);
        $response->assertSee('📜');
        $response->assertSee('>Fichas</span>', false);
    }

    /**
     * Testa se a aba Música existe
     */
    public function test_aba_musica_existe(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
        $response->assertSee('data-target="aba-musicas"', false);
        $response->assertSee('🎵');
        $response->assertSee('>Música</span>', false);
    }

    /**
     * Testa se a aba Mapas existe
     */
    public function test_aba_mapas_existe(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
        $response->assertSee('data-target="aba-mapas"', false);
        $response->assertSee('🗺️');
        $response->assertSee('>Mapas</span>', false);
    }

    /**
     * Testa se a aba Config existe
     */
    public function test_aba_config_existe(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
        $response->assertSee('data-target="aba-config"', false);
        $response->assertSee('⚙️');
        $response->assertSee('>Config</span>', false);
    }

    /**
     * Testa se os containers das abas existem
     */
    public function test_containers_abas_existem(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
        $response->assertSee('id="aba-chat"', false);
        $response->assertSee('id="aba-fichas"', false);
        $response->assertSee('id="aba-musicas"', false);
        $response->assertSee('id="aba-mapas"', false);
        $response->assertSee('id="aba-config"', false);
    }

    // ==========================================
    // TESTES DA ABA DE CHAT
    // ==========================================

    /**
     * Testa se a área de mensagens do chat existe
     */
    public function test_chat_messages_area_existe(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
        $response->assertSee('chat-messages', false);
        $response->assertSee('id="chatMessages"', false);
    }

    /**
     * Testa se o input do chat existe
     */
    public function test_chat_input_existe(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
        $response->assertSee('chat-input', false);
        $response->assertSee('id="chatInput"', false);
        $response->assertSee('placeholder="Digite sua mensagem..."', false);
    }

    /**
     * Testa se o botão de enviar existe
     */
    public function test_chat_send_button_existe(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
        $response->assertSee('send-btn', false);
        $response->assertSee('id="sendBtn"', false);
    }

    /**
     * Testa se os ícones de ação do chat existem
     */
    public function test_chat_action_icons_existem(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
        $response->assertSee('title="Rolagem de Dados"', false);
        $response->assertSee('🎲');
        $response->assertSee('title="Enviar Ficha"', false);
        $response->assertSee('📄');
        $response->assertSee('title="Enviar Imagem"', false);
        $response->assertSee('🖼️');
    }

    /**
     * Testa se o formulário do chat existe
     */
    public function test_chat_form_existe(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
        $response->assertSee('id="chatForm"', false);
    }

    // ==========================================
    // TESTES DA ABA DE FICHAS
    // ==========================================

    /**
     * Testa se o header de fichas existe
     */
    public function test_fichas_header_existe(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
        $response->assertSee('fichas-header', false);
        $response->assertSee('Fichas de Personagem');
    }

    /**
     * Testa se os filtros de fichas existem
     */
    public function test_fichas_filtros_existem(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
        $response->assertSee('fichas-filtros', false);
        $response->assertSee('data-filter="em-uso"', false);
        $response->assertSee('data-filter="usuario"', false);
        $response->assertSee('data-filter="manual"', false);
    }

    /**
     * Testa se a barra de busca de fichas existe
     */
    public function test_fichas_search_bar_existe(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
        $response->assertSee('fichas-search-bar', false);
        $response->assertSee('id="fichas-search"', false);
        $response->assertSee('placeholder="Buscar por nome..."', false);
    }

    /**
     * Testa se a lista de fichas existe
     */
    public function test_lista_fichas_existe(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
        $response->assertSee('lista-fichas', false);
        $response->assertSee('fichas-group', false);
    }

    /**
     * Testa se os grupos de fichas existem
     */
    public function test_grupos_fichas_existem(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
        $response->assertSee('data-group="jogadores"', false);
        $response->assertSee('data-group="npcs"', false);
        $response->assertSee('data-group="monstros"', false);
        $response->assertSee('data-group="aliados"', false);
    }

    /**
     * Testa se o rodapé de fichas existe
     */
    public function test_fichas_footer_existe(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
        $response->assertSee('fichas-footer', false);
        $response->assertSee('Jogadores');
        $response->assertSee('Monstros');
        $response->assertSee('Fichas no Total');
    }

    // ==========================================
    // TESTES DA ABA DE MÚSICAS
    // ==========================================

    /**
     * Testa se a área de música atual existe
     */
    public function test_musica_atual_existe(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
        $response->assertSee('current-music', false);
        $response->assertSee('cover-frame', false);
    }

    /**
     * Testa se os controles de música existem
     */
    public function test_controles_musica_existem(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
        $response->assertSee('class="controls"', false);
        $response->assertSee('title="Anterior"', false);
        $response->assertSee('title="Play/Pause"', false);
        $response->assertSee('title="Próxima"', false);
        $response->assertSee('⏮');
        $response->assertSee('⏭');
    }

    /**
     * Testa se o botão de importar música existe
     */
    public function test_importar_musica_existe(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
        $response->assertSee('import-btn', false);
        $response->assertSee('📤 Importar Música');
    }

    /**
     * Testa se a lista de músicas existe
     */
    public function test_lista_musicas_existe(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
        $response->assertSee('music-list', false);
        $response->assertSee('Biblioteca');
    }

    /**
     * Testa se as músicas de exemplo estão listadas
     */
    public function test_musicas_exemplo_listadas(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
        $response->assertSee('Dragons Rising');
        $response->assertSee('Frozen Flames');
        $response->assertSee('Golden Breath');
        // Apóstrofo é escapado para HTML entity
        $response->assertSee('Storm');
        $response->assertSee('Requiem');
        $response->assertSee('Shadow Dance');
    }

    // ==========================================
    // TESTES DA ABA DE MAPAS
    // ==========================================

    /**
     * Testa se o header de mapas existe
     */
    public function test_mapas_header_existe(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
        $response->assertSee('mapas-header', false);
        $response->assertSee('Controles do Mapa');
    }

    /**
     * Testa se as tabs de mapas existem
     */
    public function test_mapas_tabs_existem(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
        $response->assertSee('mapas-tabs', false);
        $response->assertSee('data-target="controles"', false);
        $response->assertSee('data-target="configuracoes"', false);
        $response->assertSee('data-target="totems"', false);
    }

    /**
     * Testa se a seção de controles existe
     */
    public function test_secao_controles_mapas_existe(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
        $response->assertSee('id="mapas-controles"', false);
        $response->assertSee('Mapa Atual');
        $response->assertSee('Camadas');
        $response->assertSee('Iluminação');
        $response->assertSee('Ferramentas');
    }

    /**
     * Testa se o botão de importar mapa existe
     */
    public function test_importar_mapa_existe(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
        $response->assertSee('import-map-btn', false);
    }

    /**
     * Testa se o rodapé de mapas existe
     */
    public function test_mapas_footer_existe(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
        $response->assertSee('mapas-footer', false);
        $response->assertSee('Mapa Carregado');
    }

    // ==========================================
    // TESTES DA ABA DE CONFIGURAÇÕES
    // ==========================================

    /**
     * Testa se o header de config existe
     */
    public function test_config_header_existe(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
        $response->assertSee('config-header', false);
        $response->assertSee('Configurações');
    }

    /**
     * Testa se as tabs de config existem
     */
    public function test_config_tabs_existem(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
        $response->assertSee('config-tabs', false);
        $response->assertSee('data-target="conta"', false);
        $response->assertSee('data-target="servidor"', false);
    }

    /**
     * Testa se a seção de conta existe
     */
    public function test_secao_conta_existe(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
        $response->assertSee('id="config-conta"', false);
        $response->assertSee('Perfil');
        $response->assertSee('Segurança');
        $response->assertSee('Preferências');
        $response->assertSee('Assinatura');
    }

    /**
     * Testa se a seção de servidor existe
     */
    public function test_secao_servidor_existe(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
        $response->assertSee('id="config-servidor"', false);
    }

    /**
     * Testa se o footer de config existe
     */
    public function test_config_footer_existe(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
        $response->assertSee('config-footer', false);
        $response->assertSee('Sistema Sincronizado');
    }

    // ==========================================
    // TESTES DE ARQUIVOS CSS
    // ==========================================

    /**
     * Testa se o CSS do layout mestre existe
     */
    public function test_css_layout_mestre_existe(): void
    {
        $cssPath = public_path('css/pagina de simulador/layout_mestre_simulador.css');
        $this->assertFileExists($cssPath, 'O CSS do layout mestre deveria existir');
    }

    /**
     * Testa se o CSS do painel de iniciativa existe
     */
    public function test_css_painel_iniciativa_existe(): void
    {
        $cssPath = public_path('css/pagina de simulador/panels/Painel-Iniciativa.css');
        $this->assertFileExists($cssPath, 'O CSS do painel de iniciativa deveria existir');
    }

    /**
     * Testa se o CSS do painel de mapa existe
     */
    public function test_css_painel_mapa_existe(): void
    {
        $cssPath = public_path('css/pagina de simulador/panels/Painel-Mapa.css');
        $this->assertFileExists($cssPath, 'O CSS do painel de mapa deveria existir');
    }

    /**
     * Testa se o CSS do painel de interação existe
     */
    public function test_css_painel_interacao_existe(): void
    {
        $cssPath = public_path('css/pagina de simulador/panels/Painel-Interação.css');
        $this->assertFileExists($cssPath, 'O CSS do painel de interação deveria existir');
    }

    /**
     * Testa se o CSS da aba de chat existe
     */
    public function test_css_aba_chat_existe(): void
    {
        $cssPath = public_path('css/pagina de simulador/modules/aba-chat.css');
        $this->assertFileExists($cssPath, 'O CSS da aba de chat deveria existir');
    }

    /**
     * Testa se o CSS da aba de fichas existe
     */
    public function test_css_aba_fichas_existe(): void
    {
        $cssPath = public_path('css/pagina de simulador/modules/aba-ficha.css');
        $this->assertFileExists($cssPath, 'O CSS da aba de fichas deveria existir');
    }

    /**
     * Testa se o CSS da aba de músicas existe
     */
    public function test_css_aba_musicas_existe(): void
    {
        $cssPath = public_path('css/pagina de simulador/modules/aba-music.css');
        $this->assertFileExists($cssPath, 'O CSS da aba de músicas deveria existir');
    }

    /**
     * Testa se o CSS da aba de mapas existe
     */
    public function test_css_aba_mapas_existe(): void
    {
        $cssPath = public_path('css/pagina de simulador/modules/aba-mapa.css');
        $this->assertFileExists($cssPath, 'O CSS da aba de mapas deveria existir');
    }

    /**
     * Testa se o CSS da aba de config existe
     */
    public function test_css_aba_config_existe(): void
    {
        $cssPath = public_path('css/pagina de simulador/modules/aba-config.css');
        $this->assertFileExists($cssPath, 'O CSS da aba de config deveria existir');
    }

    /**
     * Testa se o CSS do user avatar card existe
     */
    public function test_css_user_avatar_card_existe(): void
    {
        $cssPath = public_path('css/pagina de simulador/components/user-avatar-card.css');
        $this->assertFileExists($cssPath, 'O CSS do user avatar card deveria existir');
    }

    /**
     * Testa se o CSS do chat message card existe
     */
    public function test_css_chat_message_card_existe(): void
    {
        $cssPath = public_path('css/pagina de simulador/components/chat-message-card.css');
        $this->assertFileExists($cssPath, 'O CSS do chat message card deveria existir');
    }

    // ==========================================
    // TESTES DE ARQUIVOS JAVASCRIPT
    // ==========================================

    /**
     * Testa se o JS do mapa existe
     */
    public function test_js_mapa_existe(): void
    {
        $jsPath = public_path('js/pagina de simulador/mapa/mapa.js');
        $this->assertFileExists($jsPath, 'O JS do mapa deveria existir');
    }

    /**
     * Testa se o JS de interações existe
     */
    public function test_js_interacoes_existe(): void
    {
        $jsPath = public_path('js/pagina de simulador/interacoes.js');
        $this->assertFileExists($jsPath, 'O JS de interações deveria existir');
    }

    /**
     * Testa se o JS de iniciativa existe
     */
    public function test_js_iniciativa_existe(): void
    {
        $jsPath = public_path('js/pagina de simulador/iniciativa.js');
        $this->assertFileExists($jsPath, 'O JS de iniciativa deveria existir');
    }

    /**
     * Testa se o JS do scale-fix existe
     */
    public function test_js_scale_fix_existe(): void
    {
        $jsPath = public_path('js/pagina de simulador/scale-fix.js');
        $this->assertFileExists($jsPath, 'O JS de scale-fix deveria existir');
    }

    /**
     * Testa se o JS do css-loader existe
     */
    public function test_js_css_loader_existe(): void
    {
        $jsPath = public_path('js/pagina de simulador/css-loader.js');
        $this->assertFileExists($jsPath, 'O JS de css-loader deveria existir');
    }

    /**
     * Testa se o JS da aba de chat existe
     */
    public function test_js_aba_chat_existe(): void
    {
        $jsPath = public_path('js/pagina de simulador/modules/aba_chat.js');
        $this->assertFileExists($jsPath, 'O JS da aba de chat deveria existir');
    }

    /**
     * Testa se o JS da aba de fichas existe
     */
    public function test_js_aba_fichas_existe(): void
    {
        $jsPath = public_path('js/pagina de simulador/modules/aba_fichas.js');
        $this->assertFileExists($jsPath, 'O JS da aba de fichas deveria existir');
    }

    /**
     * Testa se o JS da aba de músicas existe
     */
    public function test_js_aba_musicas_existe(): void
    {
        $jsPath = public_path('js/pagina de simulador/modules/aba_musicas.js');
        $this->assertFileExists($jsPath, 'O JS da aba de músicas deveria existir');
    }

    /**
     * Testa se o JS da aba de mapas existe
     */
    public function test_js_aba_mapas_existe(): void
    {
        $jsPath = public_path('js/pagina de simulador/modules/aba_mapas.js');
        $this->assertFileExists($jsPath, 'O JS da aba de mapas deveria existir');
    }

    /**
     * Testa se o JS da aba de config existe
     */
    public function test_js_aba_config_existe(): void
    {
        $jsPath = public_path('js/pagina de simulador/modules/aba_config.js');
        $this->assertFileExists($jsPath, 'O JS da aba de config deveria existir');
    }

    // ==========================================
    // TESTES DE ARQUIVOS VIEW
    // ==========================================

    /**
     * Testa se a view principal do simulador existe
     */
    public function test_view_simulador_index_existe(): void
    {
        $viewPath = resource_path('views/pagina de simulador/index.blade.php');
        $this->assertFileExists($viewPath, 'A view index do simulador deveria existir');
    }

    /**
     * Testa se a view do mapa existe
     */
    public function test_view_mapa_existe(): void
    {
        $viewPath = resource_path('views/pagina de simulador/mapa/Map.blade.php');
        $this->assertFileExists($viewPath, 'A view do mapa deveria existir');
    }

    /**
     * Testa se a view de iniciativa existe
     */
    public function test_view_iniciativa_existe(): void
    {
        $viewPath = resource_path('views/pagina de simulador/includes/Iniciativa.blade.php');
        $this->assertFileExists($viewPath, 'A view de iniciativa deveria existir');
    }

    /**
     * Testa se a view de interações existe
     */
    public function test_view_interacoes_existe(): void
    {
        $viewPath = resource_path('views/pagina de simulador/includes/Interacoes.blade.php');
        $this->assertFileExists($viewPath, 'A view de interações deveria existir');
    }

    /**
     * Testa se a view de totens existe
     */
    public function test_view_totens_existe(): void
    {
        $viewPath = resource_path('views/pagina de simulador/includes/Totens/Totens.blade.php');
        $this->assertFileExists($viewPath, 'A view de totens deveria existir');
    }

    /**
     * Testa se a view da timeline existe
     */
    public function test_view_timeline_existe(): void
    {
        $viewPath = resource_path('views/pagina de simulador/includes/mapa/_timeline.blade.php');
        $this->assertFileExists($viewPath, 'A view da timeline deveria existir');
    }

    /**
     * Testa se a view do card avatar existe
     */
    public function test_view_card_avatar_existe(): void
    {
        $viewPath = resource_path('views/pagina de simulador/includes/CardAvatar.blade.php');
        $this->assertFileExists($viewPath, 'A view do card avatar deveria existir');
    }

    /**
     * Testa se a view das abas existe
     */
    public function test_view_abas_existe(): void
    {
        $viewPath = resource_path('views/pagina de simulador/includes/Interacoes/_abas.blade.php');
        $this->assertFileExists($viewPath, 'A view das abas deveria existir');
    }

    /**
     * Testa se a view do chat existe
     */
    public function test_view_chat_existe(): void
    {
        $viewPath = resource_path('views/pagina de simulador/includes/Interacoes/_chat.blade.php');
        $this->assertFileExists($viewPath, 'A view do chat deveria existir');
    }

    /**
     * Testa se a view de fichas existe
     */
    public function test_view_fichas_existe(): void
    {
        $viewPath = resource_path('views/pagina de simulador/includes/Interacoes/_fichas.blade.php');
        $this->assertFileExists($viewPath, 'A view de fichas deveria existir');
    }

    /**
     * Testa se a view de músicas existe
     */
    public function test_view_musicas_existe(): void
    {
        $viewPath = resource_path('views/pagina de simulador/includes/Interacoes/_musicas.blade.php');
        $this->assertFileExists($viewPath, 'A view de músicas deveria existir');
    }

    /**
     * Testa se a view de mapas existe
     */
    public function test_view_mapas_existe(): void
    {
        $viewPath = resource_path('views/pagina de simulador/includes/Interacoes/_mapas.blade.php');
        $this->assertFileExists($viewPath, 'A view de mapas deveria existir');
    }

    /**
     * Testa se a view de config existe
     */
    public function test_view_config_existe(): void
    {
        $viewPath = resource_path('views/pagina de simulador/includes/Interacoes/_config.blade.php');
        $this->assertFileExists($viewPath, 'A view de config deveria existir');
    }

    /**
     * Testa se a view do card-ficha do chat existe
     */
    public function test_view_card_ficha_chat_existe(): void
    {
        $viewPath = resource_path('views/pagina de simulador/chat/card-ficha.blade.php');
        $this->assertFileExists($viewPath, 'A view do card-ficha do chat deveria existir');
    }

    // ==========================================
    // TESTES DE CONTROLLERS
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
     * Testa se o AbaChatController existe
     */
    public function test_aba_chat_controller_existe(): void
    {
        $this->assertTrue(
            class_exists(\App\Http\Controllers\AbaChatController::class),
            'AbaChatController deveria existir'
        );
    }

    // ==========================================
    // TESTES DE VARIÁVEIS PASSADAS
    // ==========================================

    /**
     * Testa se as variáveis são passadas para a view
     */
    public function test_variaveis_passadas_para_view(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
        $response->assertViewHas('modo');
        $response->assertViewHas('gridSize');
        $response->assertViewHas('totems');
    }

    /**
     * Testa se modo é passado corretamente
     */
    public function test_modo_passado_corretamente(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertViewHas('modo', 'solo');
    }

    /**
     * Testa se gridSize tem valor padrão
     */
    public function test_grid_size_tem_valor_padrao(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertViewHas('gridSize', 50);
    }

    /**
     * Testa se totems são passados como array
     */
    public function test_totems_passados_como_array(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $totems = $response->viewData('totems');
        $this->assertIsArray($totems);
        $this->assertCount(3, $totems);
    }

    /**
     * Testa estrutura dos totems
     */
    public function test_estrutura_totems(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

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

        $response->assertViewHas('role', 'jogador');
    }

    // ==========================================
    // TESTES DE LINKS E REFERÊNCIAS
    // ==========================================

    /**
     * Testa se os CSS estão linkados na página
     */
    public function test_css_linkados_na_pagina(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
        $response->assertSee('layout_mestre_simulador.css', false);
        $response->assertSee('Painel-Iniciativa.css', false);
        $response->assertSee('Painel-Mapa.css', false);
        $response->assertSee('Painel-Interação.css', false);
    }

    /**
     * Testa se os CSS das abas estão linkados
     */
    public function test_css_abas_linkados(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
        $response->assertSee('aba-chat.css', false);
        $response->assertSee('aba-ficha.css', false);
        $response->assertSee('aba-music.css', false);
        $response->assertSee('aba-mapa.css', false);
        $response->assertSee('aba-config.css', false);
    }

    /**
     * Testa se os JS estão linkados na página
     */
    public function test_js_linkados_na_pagina(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
        $response->assertSee('mapa.js', false);
        $response->assertSee('interacoes.js', false);
        $response->assertSee('iniciativa.js', false);
        $response->assertSee('scale-fix.js', false);
        $response->assertSee('css-loader.js', false);
    }

    /**
     * Testa se os JS das abas estão linkados
     */
    public function test_js_abas_linkados(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
        $response->assertSee('aba_chat.js', false);
        $response->assertSee('aba_fichas.js', false);
        $response->assertSee('aba_musicas.js', false);
        $response->assertSee('aba_mapas.js', false);
        $response->assertSee('aba_config.js', false);
    }

    // ==========================================
    // TESTES DE INTEGRAÇÃO
    // ==========================================

    /**
     * Testa fluxo completo solo
     */
    public function test_fluxo_completo_modo_solo(): void
    {
        // Acessa modosimulador
        $response = $this->withSession($this->getUserSession())
                         ->get(route('modosimulador'));
        $response->assertStatus(200);

        // Entra no simulador modo solo
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));
        $response->assertStatus(200);

        // Verifica elementos principais
        $response->assertSee('painel-Iniciativa', false);
        $response->assertSee('painel-mapa', false);
        $response->assertSee('painel-Interacoes', false);
    }

    /**
     * Testa fluxo completo mestre
     */
    public function test_fluxo_completo_modo_mestre(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador.mestre'));

        $response->assertStatus(200);
        $response->assertViewHas('modo', 'mestre');
    }

    /**
     * Testa fluxo completo grupo
     */
    public function test_fluxo_completo_modo_grupo(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'grupo', 'role' => 'mestre']));

        $response->assertStatus(200);
        $response->assertViewHas('modo', 'grupo');
        $response->assertViewHas('role', 'mestre');
    }

    // ==========================================
    // TESTES DE ACESSIBILIDADE
    // ==========================================

    /**
     * Testa se os elementos têm aria-labels apropriados
     */
    public function test_aria_labels_presentes(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
        $response->assertSee('aria-label=', false);
        $response->assertSee('aria-hidden=', false);
    }

    /**
     * Testa se os botões têm títulos
     */
    public function test_botoes_tem_titulos(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
        $response->assertSee('title=', false);
    }

    /**
     * Testa se as imagens têm alt
     */
    public function test_imagens_tem_alt(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
        $response->assertSee('alt="Mapa"', false);
        $response->assertSee('alt="Player 1"', false);
        $response->assertSee('alt="Player 2"', false);
        $response->assertSee('alt="Inimigo"', false);
    }

    /**
     * Testa se role="button" está presente em elementos interativos
     */
    public function test_role_button_presente(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
        $response->assertSee('role="button"', false);
    }

    /**
     * Testa se role="dialog" está presente no popup
     */
    public function test_role_dialog_presente(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
        $response->assertSee('role="dialog"', false);
    }

    // ==========================================
    // TESTES DE ANTI-FOUC (Flash of Unstyled Content)
    // ==========================================

    /**
     * Testa se o mecanismo anti-FOUC está presente
     */
    public function test_anti_fouc_presente(): void
    {
        $response = $this->withSession($this->getUserSession())
                         ->get(route('simulador', ['modo' => 'solo']));

        $response->assertStatus(200);
        $response->assertSee('data-loading', false);
    }
}
