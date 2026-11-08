(function () {
    const THEME_STORAGE_KEY = 'circuito-rpg-theme';

    const THEME_LINK_PATTERN =
        /_(claro|escuro)(\.css)(?=([?#].*)?$)/i;

    const THEME_FILE_PAIRS = Object.freeze({
        // Compatibilidade genérica
        '_claro.css': '_escuro.css',

        // Biblioteca — criação de fichas
        'painel_acoes_simples_claro.css':
            'painel_acoes_simples_escuro.css',

        'painel_bestiario_claro.css':
            'painel_bestiario_escuro.css',

        'painel_bestiario_extras_claro.css':
            'painel_bestiario_extras_escuro.css',

        'painel_contexto_claro.css':
            'painel_contexto_escuro.css',

        'painel_menu_claro.css':
            'painel_menu_escuro.css',

        'painel_reference_claro.css':
            'painel_reference_escuro.css',

        // Páginas gerais
        'ficha-offline_claro.css':
            'ficha-offline_escuro.css',

        'pagina_autores_claro.css':
            'pagina_autores_escuro.css',

        'pagina_informacao_claro.css':
            'pagina_informacao_escuro.css',

        'pagina_opcoes_claro.css':
            'pagina_opcoes_escuro.css',

        // Biblioteca
        'painel_resumo_claro.css':
            'painel_resumo_escuro.css',

        'menu_claro.css':
            'menu_escuro.css',

        'cards_base_claro.css':
            'cards_base_escuro.css',

        'card_lista_claro.css':
            'card_lista_escuro.css',

        'card_compacto_claro.css':
            'card_compacto_escuro.css',

        // Simulador — menu de seleção
        'menu de seleçao_claro.css':
            'menu de seleçao_escuro.css',

        // Simulador — ficha pessoal
        'ficha_pessoal_claro.css':
            'ficha_pessoal_escuro.css',

        // Simulador — painel esquerdo
        'painel_esquerdo_aba_iniciativa_claro.css':
            'painel_esquerdo_aba_iniciativa_escuro.css',

        'painel_esquerdo_aba_inimigos_claro.css':
            'painel_esquerdo_aba_inimigos_escuro.css',

        'painel_esquerdo_aba_personagens_claro.css':
            'painel_esquerdo_aba_personagens_escuro.css',

        'painel-esquerdo_abas_claro.css':
            'painel-esquerdo_abas_escuro.css',

        // Simulador — painel direito
        'base_claro.css':
            'base_escuro.css',

        'modal_selecao_mapa_claro.css':
            'modal_selecao_mapa_escuro.css',

        'painel_direito_aba_chat_claro.css':
            'painel_direito_aba_chat_escuro.css',

        'painel_direito_aba_config_claro.css':
            'painel_direito_aba_config_escuro.css',

        'painel_direito_aba_fichas_claro.css':
            'painel_direito_aba_fichas_escuro.css',

        'painel_direito_aba_manual_claro.css':
            'painel_direito_aba_manual_escuro.css',

        'painel_direito_aba_mapas_claro.css':
            'painel_direito_aba_mapas_escuro.css',

        'painel_direito_aba_musica_claro.css':
            'painel_direito_aba_musica_escuro.css',

        'painel-direito_abas_claro.css':
            'painel-direito_abas_escuro.css',

        // Simulador — mapa
        'Card informativo basico_claro.css':
            'Card informativo basico_escuro.css',

        'LInha do tempo_claro.css':
            'LInha do tempo_escuro.css',

        'mapa_claro.css':
            'mapa_escuro.css',
    });

    /**
     * Retorna o endereço do arquivo CSS correspondente ao tema solicitado.
     *
     * @param {string} href
     * @param {boolean} darkMode
     * @returns {string}
     */
    function getThemeHref(href, darkMode) {
        const hrefWithoutQuery = href.split(/[?#]/, 1)[0];
        const encodedFileName = hrefWithoutQuery.split('/').pop() || '';

        let fileName;

        try {
            fileName = decodeURIComponent(encodedFileName);
        } catch (error) {
            fileName = encodedFileName;
        }

        const lightFileName = fileName.replace(
            /_escuro\.css$/i,
            '_claro.css'
        );

        const darkFileName = THEME_FILE_PAIRS[lightFileName];

        if (darkFileName) {
            const targetFileName = darkMode
                ? darkFileName
                : lightFileName;

            /*
             * Mantém o mesmo padrão de codificação usado originalmente
             * pelo endereço do CSS.
             */
            const targetHrefName = encodedFileName.includes('%')
                ? encodeURIComponent(targetFileName)
                : targetFileName;

            return href.replace(encodedFileName, targetHrefName);
        }

        return href.replace(
            THEME_LINK_PATTERN,
            `_${darkMode ? 'escuro' : 'claro'}$2`
        );
    }

    /**
     * Localiza todos os CSS que possuem as terminações
     * "_claro.css" ou "_escuro.css".
     *
     * @returns {HTMLLinkElement[]}
     */
    function getThemeLinks() {
        return Array.from(
            document.querySelectorAll(
                'link[rel="stylesheet"][href]'
            )
        ).filter((link) => {
            const href = link.getAttribute('href');

            return href && THEME_LINK_PATTERN.test(href);
        });
    }

    /**
     * Atualiza os arquivos CSS e a aparência do botão de tema.
     *
     * @param {boolean} darkMode
     */
    function applyTheme(darkMode) {
        getThemeLinks().forEach((link) => {
            const href = link.getAttribute('href');

            if (!href) {
                return;
            }

            link.setAttribute(
                'data-previous-theme-href',
                href
            );

            link.setAttribute(
                'href',
                getThemeHref(href, darkMode)
            );
        });

        document.documentElement.dataset.darkMode =
            darkMode ? 'true' : 'false';

        document.documentElement.dataset.theme =
            darkMode ? 'dark' : 'light';

        localStorage.setItem(
            THEME_STORAGE_KEY,
            darkMode ? 'dark' : 'light'
        );

        document
            .querySelectorAll(
                '.theme-toggle, .theme-toggle-btn'
            )
            .forEach((button) => {
                const icon = button.querySelector(
                    '.theme-toggle-icon, .theme-icon'
                );

                const copy = button.querySelector(
                    '.theme-toggle-copy'
                );

                button.setAttribute(
                    'aria-pressed',
                    darkMode ? 'true' : 'false'
                );

                button.setAttribute(
                    'aria-label',
                    darkMode
                        ? 'Ativar tema claro'
                        : 'Ativar tema escuro'
                );

                if (icon) {
                    icon.textContent =
                        darkMode ? '☀' : '☾';
                }

                if (copy) {
                    copy.textContent =
                        darkMode
                            ? 'Tema claro'
                            : 'Tema escuro';
                }
            });
    }

    /**
    * Inicializa o sistema de troca de tema.
     */
    function initializeThemeToggle() {
        if (window.__themeToggleInitialized) {
            return;
        }

        window.__themeToggleInitialized = true;

        const buttons = document.querySelectorAll(
            '.theme-toggle, .theme-toggle-btn'
        );

        const csrfToken = document.querySelector(
            'meta[name="csrf-token"]'
        )?.content;

        const hasServerTheme =
            document.documentElement.dataset.authenticated ===
                'true' &&
            document.documentElement.hasAttribute(
                'data-dark-mode'
            );

        const storedTheme = localStorage.getItem(
            THEME_STORAGE_KEY
        );

        const initialDarkMode = hasServerTheme
            ? document.documentElement.dataset.darkMode ===
              'true'
            : storedTheme === 'dark';

        applyTheme(initialDarkMode);

        if (!buttons.length) {
            return;
        }

        document.addEventListener(
            'click',
            async (event) => {
                const button = event.target.closest(
                    '.theme-toggle, .theme-toggle-btn'
                );

                if (!button || button.disabled) {
                    return;
                }

                event.preventDefault();
                event.stopPropagation();

                const currentDarkMode =
                    document.documentElement.dataset
                        .darkMode === 'true';

                const darkMode = !currentDarkMode;

                applyTheme(darkMode);

                buttons.forEach((item) => {
                    item.disabled = true;
                });

                try {
                    const response = await fetch(
                        '/preferencias/tema',
                        {
                            method: 'POST',
                            credentials: 'same-origin',
                            headers: {
                                'Content-Type':
                                    'application/json',

                                'X-CSRF-TOKEN':
                                    csrfToken || '',

                                Accept:
                                    'application/json',
                            },
                            body: JSON.stringify({
                                dark_mode: darkMode,
                            }),
                        }
                    );

                    if (!response.ok) {
                        throw new Error(
                            'Tema aplicado localmente, mas não foi salvo na conta.'
                        );
                    }
                } catch (error) {
                    console.warn(
                        error instanceof Error
                            ? error.message
                            : 'Não foi possível salvar o tema.'
                    );
                } finally {
                    buttons.forEach((item) => {
                        item.disabled = false;
                    });
                }
            },
            true
        );
    }

    if (document.readyState === 'loading') {
        document.addEventListener(
            'DOMContentLoaded',
            initializeThemeToggle
        );
    } else {
        initializeThemeToggle();
    }
})();