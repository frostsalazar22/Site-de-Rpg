Projeto Novo/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── AbaChatController.php
│   │       ├── BibliotecaController.php
│   │       ├── CenarioController.php
│   │       ├── Controller.php
│   │       ├── CriaturaController.php
│   │       ├── EquipamentoController.php
│   │       ├── ExportSeederController.php
│   │       ├── HabilidadeController.php
│   │       ├── MagiaController.php
│   │       ├── MapController.php
│   │       ├── PaginasController.php
│   │       ├── PerfilController.php
│   │       ├── PersonagemController.php
│   │       ├── SeederExecController.php
│   │       └── SimuladorController.php
│   ├── Models/
│   │   ├── Cenario.php
│   │   ├── ChatMessage.php
│   │   ├── Criatura.php
│   │   ├── Equipamento.php
│   │   ├── Habilidade.php
│   │   ├── Magia.php
│   │   ├── Personagem.php
│   │   └── User.php
│   └── Providers/
│       └── AppServiceProvider.php
├── database/
│   ├── factories/
│   │   └── UserFactory.php
│   ├── migrations/
│   │   ├── 2025_07_01_215017_create_equipamentos_table.php
│   │   ├── 2025_07_01_215035_create_criaturas_table.php
│   │   ├── 2025_07_01_215111_create_personagens_table.php
│   │   ├── 2025_07_01_221812_create_cenarios_table.php
│   │   ├── 2025_07_01_221838_create_magias_table.php
│   │   ├── 2025_07_01_221915_create_habilidades_table.php
│   │   └── 2026_01_31_000000_create_chat_messages_table.php
│   └── seeders/
├── public/
│   ├── css/
│   │   ├── formulario/
│   │   │   ├── layout_mestre_formulario_create.css
│   │   │   ├── layout_mestre_formulario_edit.css
│   │   │   ├── layout_mestre_formulario_list.css
│   │   │   ├── layout_mestre_formulario_show.css
│   │   │   ├── painel_acoes_simples.css
│   │   │   ├── painel_acoes.css
│   │   │   ├── painel_bestiario_extras.css
│   │   │   ├── painel_bestiario.css
│   │   │   ├── painel_contexto.css
│   │   │   ├── painel_formulario_create.css
│   │   │   ├── painel_formulario_edit.css
│   │   │   ├── painel_formulario_list.css
│   │   │   ├── painel_formulario_pdf.css
│   │   │   ├── painel_formulario_show.css
│   │   │   ├── painel_menu.css
│   │   │   └── painel_reference.css
│   │   ├── pagina de biblioteca/
│   │   │   ├── card_compacto.css
│   │   │   ├── card_lista.css
│   │   │   ├── cards_base.css
│   │   │   ├── layout_biblioteca.css
│   │   │   ├── menu.css
│   │   │   ├── painel_resumo.css
│   │   ├── pagina de info/
│   │   │   └── pagina_informacao.css
│   │   ├── pagina de login/
│   │   │   └── pagina_login.css
│   │   ├── pagina de modosimulador/
│   │   │   └── pagina_modosimulador.css
│   │   ├── pagina de opçoes/
│   │   │   └── pagina_opcoes.css
│   │   ├── pagina de perfil/
│   │   │   └── pagina_perfil.css
│   │   └── pagina de simulador/
│   │       ├── components/
│   │       │   ├── chat-message-card.css
│   │       │   └── user-avatar-card.css
│   │       ├── modules/
│   │       │   ├── aba-chat.css
│   │       │   ├── aba-config.css
│   │       │   ├── aba-ficha.css
│   │       │   ├── aba-mapa.css
│   │       │   └── aba-music.css
│   │       ├── pages/
│   │       │   ├── character-sheet.css
│   │       ├── panels/
│   │       │   ├── Painel-Iniciativa.css
│   │       │   ├── Painel-Interação.css
│   │       │   ├── Painel-Mapa.css
│   │       ├── responsive/
│   │       │   ├── scale-large.css
│   │       │   ├── scale-medium.css
│   │       │   ├── scale-small.css
│   │       │   ├── scale-xlarge.css
│   │       └── layout_mestre_simulador.css
│   ├── js/
│   │   ├── pagina de biblioteca/
│   │   │   ├── menu.js
│   │   │   ├── painel_resumo.js
│   │   │   ├── view-mode.js
│   │   ├── pagina de formulario/
│   │   │   ├── imagem-toggle.js
│   │   │   ├── modal_acoes.js
│   │   │   ├── painel_acoes.js
│   │   │   ├── painel_reference.js
│   │   │   ├── set-base.js
│   │   ├── pagina de info/
│   │   │   ├── pagina_informacao.js
│       └── pagina de simulador/
│           ├── mapa/
│           │   ├── input-core.js
│           │   ├── map-core.js
│           │   ├── mapa.js
│           │   ├── timeline.js
│           │   └── token-core.js
│           └── modules/
│               ├── aba_chat.js
│               ├── aba_config.js
│               ├── aba_fichas.js
│               ├── aba_mapas.js
│               ├── aba_musicas.js
│   │   │   ├── css-loader.js
│   │   │   ├── ficha.js
│   │   │   ├── iniciativa.js
│   │   │   ├── interacoes.js
│   │   │   ├── scale-by-screen.js
│   │   │   ├── scale-fix.js
├── resources/
│   ├── css/
│   │   └── app.css
│   ├── js/
│   │   ├── app.js
│   │   └── bootstrap.js
│   └── views/
│       ├── layouts/
│       │   ├── app.blade.php
│       │   └── simulador.blade.php
│       ├── pagina de biblioteca/
│       │   ├── index.blade.php
│       │   └── partes/
│       │       ├── cards.blade.php
│       │       ├── menu.blade.php
│       │       └── resumo.blade.php
│       ├── pagina de form create/
│       │   ├── cenario/
│       │       ├── painel-form-create.blade.php
│       │   ├── criatura/
│       │       ├── painel-form-create.blade.php
│       │   ├── equipamento/
│       │       ├── painel-form-create.blade.php
│       │   ├── habilidade/
│       │       ├── painel-form-create.blade.php
│       │   ├── magia/
│       │       ├── painel-form-create.blade.php
│       │   └── personagem/
│       │       ├── painel-form-create.blade.php
│       │   ├── index.blade.php
│       ├── pagina de form edit/
│       │   ├── cenario/
│       │       ├── painel-form-edit.blade.php
│       │   ├── criatura/
│       │       ├── painel-form-edit.blade.php
│       │   ├── equipamento/
│       │       ├── painel-form-edit.blade.php
│       │   ├── habilidade/
│       │       ├── painel-form-edit.blade.php
│       │   ├── magia/
│       │       ├── painel-form-edit.blade.php
│       │   └── personagem/
│       │       ├── painel-form-edit.blade.php
│       │   ├── index.blade.php
│       ├── pagina de form list/
│       │   ├── cenario/
│       │       ├── painel-form-list.blade.php
│       │   ├── criatura/
│       │       ├── painel-form-list.blade.php
│       │   ├── equipamento/
│       │       ├── painel-form-list.blade.php
│       │   ├── habilidade/
│       │       ├── painel-form-list.blade.php
│       │   ├── magia/
│       │       ├── painel-form-list.blade.php
│       │   └── personagem/
│       │       ├── painel-form-list.blade.php
│       │   ├── index.blade.php
│       ├── pagina de form pdf/
│       │   ├── cenario/
│       │       ├── painel-form-pdf.blade.php
│       │   ├── criatura/
│       │       ├── painel-form-pdf.blade.php
│       │   ├── equipamento/
│       │       ├── painel-form-pdf.blade.php
│       │   ├── habilidade/
│       │       ├── painel-form-pdf.blade.php
│       │   ├── magia/
│       │       ├── painel-form-pdf.blade.php
│       │   └── personagem/
│       │       ├── painel-form-pdf.blade.php
│       │   ├── index.blade.php
│       ├── pagina de form show/
│       │   ├── cenario/
│       │       ├── painel-form-show.blade.php
│       │   ├── criatura/
│       │       ├── painel-form-show.blade.php
│       │   ├── equipamento/
│       │       ├── painel-form-show.blade.php
│       │   ├── habilidade/
│       │       ├── painel-form-show.blade.php
│       │   ├── magia/
│       │       ├── painel-form-show.blade.php
│       │   └── personagem/
│       │       ├── painel-form-show.blade.php
│       │   ├── index.blade.php
│       ├── pagina de info/
│       │   └── index.blade.php
│       ├── pagina de modosimulador/
│       │   └── index.blade.php
│       ├── pagina de opcoes/
│       │   └── index.blade.php
│       ├── pagina de perfil/
│       │   └── index.blade.php
│       └── pagina de simulador/
│           ├── chat/
│           │   └── card-ficha.blade.php
│           ├── includes/
│           │   └── Interacoes/
│           │       ├── _abas.blade.php
│           │       ├── _chat.blade.php
│           │       ├── _config.blade.php
│           │       ├── _fichas.blade.php
│           │       ├── _mapas.blade.php
│           │       └── _musicas.blade.php
│           │   └── mapa/
│           │       ├── _timeline.blade.php
│           │   └── Totens/
│           │       ├── Totens.blade.php
│           │   └── CardAvatar.blade.php
│           │   └── Ficha.blade.php
│           │   └── Iniciativa.blade.php
│           │   └── Interacoes.blade.php
│           ├── Map.blade.php
│           │   └── Map.blade.php
│           ├── index.blade.php
│       └── sidebar/
│           └── painel-acoes.blade.php
│           └── painel-bestiario.blade.php
│           └── painel-contexto.blade.php
│           └── painel-menu.blade.php
│           └── painel-reference.blade.php
└── routes/
    └── console.php
    ├── web.php


















Codigos:
AbaChatController.php
(
    <?php

namespace App\Http\Controllers;

use App\Models\ChatMessage;

class AbaChatController extends Controller
{
    /**
     * Retorna as mensagens do chat
     * (usado em include Blade)
     */
    public function carregar()
    {
        return ChatMessage::orderBy('created_at')->get();
    }
}

)
BibliotecaController.php
(
    <?php

namespace App\Http\Controllers;

use App\Models\Criatura;
use App\Models\Equipamento;
use App\Models\Personagem;
use App\Models\Magia;
use App\Models\Habilidade;
use App\Models\Cenario;
use Illuminate\Http\Request;

class BibliotecaController extends Controller
{
    /**
     * Página inicial da biblioteca
     * Mostra os cards com todas as entidades
     */
    public function index()
    {
        $criaturas = Criatura::all();
        $equipamentos = Equipamento::all();
        $personagens = Personagem::all();
        $magias = Magia::all();
        $habilidades = Habilidade::all();
        $cenarios = Cenario::all();

        return view('pagina de biblioteca.index', compact(
            'criaturas',
            'equipamentos',
            'personagens',
            'magias',
            'habilidades',
            'cenarios'
        ));
    }

    /**
     * Página de visualização de uma entidade específica
     * Acessada pelo clique nos cards da biblioteca
     */
    public function show(string $tipo, int $id)
    {
        $entidade = $this->getEntidade($tipo, $id);

        if (!$entidade) {
            abort(404, "Entidade não encontrada");
        }

        return view('pagina de form show/index', [
            'painelCentral' => "pagina de form show/$tipo/painel-form-show",
            'tipoAtual' => $tipo,
            $tipo => $entidade
        ]);
    }

    /**
     * Página de listagem de entidades por tipo
     * Acessada pelo sidebar_açoes (Voltar à Lista)
     */
    public function lista(string $tipo)
    {
        $entidades = $this->getTodasEntidades($tipo);

        return view('pagina de form list/index', [
            'painelCentral' => "pagina de form list/$tipo/painel-form-list",
            'entidades' => $entidades,
            'tipo' => $tipo,
            'tipoAtual' => $tipo
        ]);
    }

    /**
     * Página de criação de nova entidade
     * Acessada pelo menu lateral (Formulários > Tipo)
     */
    public function create(string $tipo)
    {
        $paineisPermitidos = [
            'personagem',
            'criatura',
            'equipamento',
            'magia',
            'habilidade',
            'cenario'
        ];

        if (!in_array($tipo, $paineisPermitidos)) {
            $tipo = 'personagem';
        }

        return view('pagina de form create/index', [
            'painelCentral' => "pagina de form create/$tipo/painel-form-create",
            'tipoAtual' => $tipo
        ]);
    }

    /**
     * Página de edição de uma entidade
     * Acessada pelo sidebar_açoes (Editar)
     */
    public function edit(string $tipo, int $id)
    {
        $entidade = $this->getEntidade($tipo, $id);

        if (!$entidade) {
            abort(404, "Entidade não encontrada");
        }

        return view('pagina de form edit/index', [
            'painelCentral' => "pagina de form edit/$tipo/painel-form-edit",
            'tipoAtual' => $tipo,
            $tipo => $entidade
        ]);
    }

    /**
     * Obtém a entidade baseado no tipo
     */
    private function getEntidade(string $tipo, int $id)
    {
        return match ($tipo) {
            'criatura' => Criatura::find($id),
            'equipamento' => Equipamento::find($id),
            'personagem' => Personagem::find($id),
            'magia' => Magia::find($id),
            'habilidade' => Habilidade::find($id),
            'cenario' => Cenario::find($id),
            default => null
        };
    }

    /**
     * Obtém todas as entidades de um tipo
     */
    private function getTodasEntidades(string $tipo)
    {
        return match ($tipo) {
            'criatura' => Criatura::all(),
            'equipamento' => Equipamento::all(),
            'personagem' => Personagem::all(),
            'magia' => Magia::all(),
            'habilidade' => Habilidade::all(),
            'cenario' => Cenario::all(),
            default => collect()
        };
    }
}

)
CenarioController.php
(
    <?php

namespace App\Http\Controllers;

use App\Models\Cenario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CenarioController extends Controller
{
    // Lista todas as cenarios
    public function index()
    {
        $cenarios = Cenario::all();
        return view('pagina de form list/cenario/painel-form-list', compact('cenarios'));
    }

    // Formulário de criação
    public function create()
    {
        return view('pagina de form create/cenario/painel-form-create');
    }

    // Salva uma nova Cenario
    public function store(Request $request)
    {
        $data = $request->validate([
    /* =========================
     * IDENTIFICAÇÃO
     * ========================= */
    'nome' => 'nullable|string|max:255',
    'tipo' => 'nullable|string|max:255',
    'ambientacao' => 'nullable|string|max:255',
    'periodo_temporal' => 'nullable|string|max:255',

    /* =========================
     * GEOGRAFIA E AMBIENTE
     * ========================= */
    'descricao_fisica' => 'nullable|string',
    'clima' => 'nullable|string|max:255',
    'recursos_naturais' => 'nullable|string',
    'locais_importantes' => 'nullable|string',

    /* =========================
     * POPULAÇÃO E CULTURA
     * ========================= */
    'racas_especies' => 'nullable|string',
    'sociedade' => 'nullable|string',
    'crencas_religiao' => 'nullable|string',
    'linguas_costumes' => 'nullable|string',

    /* =========================
     * HISTÓRIA E POLÍTICA
     * ========================= */
    'eventos_importantes' => 'nullable|string',
    'conflitos_atuais' => 'nullable|string',
    'lideres_personagens' => 'nullable|string',
    'aliancas_inimizades' => 'nullable|string',

    /* =========================
     * MAGIA E TECNOLOGIA
     * ========================= */
    'nivel_tecnologico' => 'nullable|string|max:255',
    'presenca_magia' => 'nullable|string|max:255',
    'instituicoes_magicas_cientificas' => 'nullable|string',

    /* =========================
     * AMEAÇAS E DESAFIOS
     * ========================= */
    'inimigos_comuns' => 'nullable|string',
    'perigos_naturais' => 'nullable|string',
    'conflitos_internos' => 'nullable|string',
    'misterios_segredos' => 'nullable|string',

    /* =========================
     * EXPLORAÇÃO E INTERAÇÃO
     * ========================= */
    'locais_aventuras' => 'nullable|string',
    'npcs_importantes' => 'nullable|string',
    'recursos_jogadores' => 'nullable|string',
    'recompensas_tesouros' => 'nullable|string',

            // IMAGEM
            'tipo_imagem' => 'nullable|in:upload,link',
            'imagem_upload' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'imagem_link' => 'nullable|url',
        ]);

        // Processar imagem
        if ($request->filled('tipo_imagem')) {
            if ($request->tipo_imagem === 'upload' && $request->hasFile('imagem_upload')) {
                $data['imagem_valor'] = $request->file('imagem_upload')->store('cenarios', 'public');
                $data['tipo_imagem'] = 'upload';
            } elseif ($request->tipo_imagem === 'link' && $request->filled('imagem_link')) {
                $data['imagem_valor'] = $request->imagem_link;
                $data['tipo_imagem'] = 'link';
            }
        }

        Cenario::create($data);

        return redirect()->route('cenarios.index')->with('success', 'Cenario criada com sucesso!');
    }

    // Exibe os detalhes de uma Cenario
    public function show(Cenario $Cenario)
    {
        return view('pagina de form show/cenario/painel-form-show', compact('Cenario'));
    }

    // Formulário para editar uma Cenario
    public function edit(Cenario $Cenario)
    {
        return view('pagina de form edit/cenario/painel-form-edit', compact('Cenario'));
    }

    // Atualiza a Cenario
    public function update(Request $request, Cenario $Cenario)
    {
        $data = $request->validate([
    /* =========================
     * IDENTIFICAÇÃO
     * ========================= */
    'nome' => 'nullable|string|max:255',
    'tipo' => 'nullable|string|max:255',
    'ambientacao' => 'nullable|string|max:255',
    'periodo_temporal' => 'nullable|string|max:255',

    /* =========================
     * GEOGRAFIA E AMBIENTE
     * ========================= */
    'descricao_fisica' => 'nullable|string',
    'clima' => 'nullable|string|max:255',
    'recursos_naturais' => 'nullable|string',
    'locais_importantes' => 'nullable|string',

    /* =========================
     * POPULAÇÃO E CULTURA
     * ========================= */
    'racas_especies' => 'nullable|string',
    'sociedade' => 'nullable|string',
    'crencas_religiao' => 'nullable|string',
    'linguas_costumes' => 'nullable|string',

    /* =========================
     * HISTÓRIA E POLÍTICA
     * ========================= */
    'eventos_importantes' => 'nullable|string',
    'conflitos_atuais' => 'nullable|string',
    'lideres_personagens' => 'nullable|string',
    'aliancas_inimizades' => 'nullable|string',

    /* =========================
     * MAGIA E TECNOLOGIA
     * ========================= */
    'nivel_tecnologico' => 'nullable|string|max:255',
    'presenca_magia' => 'nullable|string|max:255',
    'instituicoes_magicas_cientificas' => 'nullable|string',

    /* =========================
     * AMEAÇAS E DESAFIOS
     * ========================= */
    'inimigos_comuns' => 'nullable|string',
    'perigos_naturais' => 'nullable|string',
    'conflitos_internos' => 'nullable|string',
    'misterios_segredos' => 'nullable|string',

    /* =========================
     * EXPLORAÇÃO E INTERAÇÃO
     * ========================= */
    'locais_aventuras' => 'nullable|string',
    'npcs_importantes' => 'nullable|string',
    'recursos_jogadores' => 'nullable|string',
    'recompensas_tesouros' => 'nullable|string',

    /* =========================
     * IMAGEM (opcional)
     * ========================= */
    'imagem_tipo' => 'nullable|in:arquivo,url',
    'imagem_arquivo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    'imagem_url' => 'nullable|url',
        ]);

        
        // Processar imagem
        if ($request->filled('imagem_tipo')) {
            if ($request->imagem_tipo === 'arquivo' && $request->hasFile('imagem_arquivo')) {
                // Remove imagem anterior se era arquivo
                if ($Cenario->imagem_valor && $Cenario->imagem_tipo === 'arquivo') {
                    Storage::disk('public')->delete($Cenario->imagem_valor);
                }

                $data['imagem_valor'] = $request->file('imagem_arquivo')->store('cenarios', 'public');
                $data['imagem_tipo'] = 'arquivo';
            } elseif ($request->imagem_tipo === 'url' && $request->filled('imagem_url')) {
                // Remove imagem anterior se era arquivo
                if ($Cenario->imagem_valor && $Cenario->imagem_tipo === 'arquivo') {
                    Storage::disk('public')->delete($Cenario->imagem_valor);
                }

                $data['imagem_valor'] = $request->imagem_url;
                $data['imagem_tipo'] = 'url';
            }
        }

        $Cenario->update($data);

        return redirect()->route('cenarios.show', $Cenario)->with('success', 'Cenario atualizada com sucesso!');
    }

    // Remove a Cenario
    public function destroy(Cenario $Cenario)
    {
        // Remove imagem do storage se existir (apenas se for arquivo)
        if ($Cenario->imagem_valor && $Cenario->imagem_tipo === 'arquivo') {
            Storage::disk('public')->delete($Cenario->imagem_valor);
        }

        $Cenario->delete();

        return redirect()->route('cenarios.index')->with('success', 'Cenario excluída!');
    }

    // exportarPDF comentado - requer dependência Barryvdh/DomPDF
    // public function exportarPDF(Cenario $Cenario)
    // {
    //     $pdf = Pdf::loadView('cenarios.show-pdf', compact('Cenario'));
    //     return $pdf->download('ficha_' . $Cenario->nome . '.pdf');
    // }

}

)
Controller.php
(
    <?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;
}

)
CriaturaController.php
(
    <?php

namespace App\Http\Controllers;

use App\Models\Criatura;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CriaturaController extends Controller
{
    // Lista todas as criaturas
    public function index()
    {
        $criaturas = Criatura::all();
        return view('pagina de form list/criatura/painel-form-list', compact('criaturas'));

    }

    // Formulário de criação
    public function create()
    {
        return view('pagina de form create/criatura/painel-form-create');

    }

    // Salva uma nova criatura
    public function store(Request $request)
    {
        $data = $request->validate([
            // IMAGEM
            'imagem_tipo' => 'nullable|in:arquivo,url',
            'imagem_arquivo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'imagem_url' => 'nullable|url',

            // IDENTIFICAÇÃO
            'nome' => 'required|string|max:255',
            'tipo' => 'nullable|string|max:255',
            'subtipo' => 'nullable|string|max:255',
            'alinhamento' => 'nullable|string|max:255',
            'classe_desafio' => 'nullable|string|max:255',
            'categoria_perigo' => 'nullable|string|max:255',

            // FÍSICO
            'tamanho' => 'nullable|string|max:255',
            'velocidade' => 'nullable|string|max:255',
            'peso_altura' => 'nullable|string|max:255',
            'aparencia' => 'nullable|string',
            'presenca_ambiental' => 'nullable|string',
            'localizacao_preferida' => 'nullable|string|max:255',

            // ATRIBUTOS
            'for' => 'nullable|integer',
            'des' => 'nullable|integer',
            'con' => 'nullable|integer',
            'int' => 'nullable|integer',
            'sab' => 'nullable|integer',
            'car' => 'nullable|integer',

            // MECÂNICAS
            'iniciativa' => 'nullable|string|max:255',
            'sentidos' => 'nullable|string',
            'percepcao_passiva' => 'nullable|string|max:255',
            'idiomas' => 'nullable|string|max:255',
            'forma_comunicacao' => 'nullable|string',

            // RESISTÊNCIAS
            'resistencias' => 'nullable|string',
            'imunidades' => 'nullable|string',
            'vulnerabilidades' => 'nullable|string',
            'testes_resistencia' => 'nullable|string|max:255',
            'pericias' => 'nullable|string',

            // COMPORTAMENTO
            'origem' => 'nullable|string',
            'motivacoes' => 'nullable|string',
            'habito_social' => 'nullable|string',
            'impacto_mundo' => 'nullable|string',

            // AÇÕES
            'ataques_comuns' => 'nullable|string',
            'acoes_especiais' => 'nullable|string',
            'acoes_lendarias' => 'nullable|string',

            // RECOMPENSAS
            'tesouro' => 'nullable|string',
            'conhecimento_obtido' => 'nullable|string',
            'beneficios_temporarios' => 'nullable|string',

            // NOTAS
            'notas_opcionais' => 'nullable|string',
            'evolucao' => 'nullable|string',
            'impacto_ambiente' => 'nullable|string',
        ]);

        // Processar imagem
        if ($request->filled('imagem_tipo')) {
            if ($request->imagem_tipo === 'arquivo' && $request->hasFile('imagem_arquivo')) {
                $data['imagem_valor'] = $request->file('imagem_arquivo')->store('criaturas', 'public');
                $data['imagem_tipo'] = 'arquivo';
            } elseif ($request->imagem_tipo === 'url' && $request->filled('imagem_url')) {
                $data['imagem_valor'] = $request->imagem_url;
                $data['imagem_tipo'] = 'url';
            }
        }

        Criatura::create($data);

        return redirect()->route('criaturas.index')->with('success', 'Criatura criada com sucesso!');
    }

    // Exibe os detalhes de uma criatura
    public function show(Criatura $criatura)
    {
        return view('pagina de form show/criatura/painel-form-show', compact('criatura'));

    }

    // Formulário para editar uma criatura
    public function edit(Criatura $criatura)
    {
        return view('pagina de form edit/criatura/painel-form-edit', compact('criatura'));

    }

    // Atualiza a criatura
    public function update(Request $request, Criatura $criatura)
    {
        $data = $request->validate([
            // IMAGEM
            'imagem_tipo' => 'nullable|in:arquivo,url',
            'imagem_arquivo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'imagem_url' => 'nullable|url',

            // IDENTIFICAÇÃO
            'nome' => 'required|string|max:255',
            'tipo' => 'nullable|string|max:255',
            'subtipo' => 'nullable|string|max:255',
            'alinhamento' => 'nullable|string|max:255',
            'classe_desafio' => 'nullable|string|max:255',
            'categoria_perigo' => 'nullable|string|max:255',

            // FÍSICO
            'tamanho' => 'nullable|string|max:255',
            'velocidade' => 'nullable|string|max:255',
            'peso_altura' => 'nullable|string|max:255',
            'aparencia' => 'nullable|string',
            'presenca_ambiental' => 'nullable|string',
            'localizacao_preferida' => 'nullable|string|max:255',

            // ATRIBUTOS
            'for' => 'nullable|integer',
            'des' => 'nullable|integer',
            'con' => 'nullable|integer',
            'int' => 'nullable|integer',
            'sab' => 'nullable|integer',
            'car' => 'nullable|integer',

            // MECÂNICAS
            'iniciativa' => 'nullable|string|max:255',
            'sentidos' => 'nullable|string',
            'percepcao_passiva' => 'nullable|string|max:255',
            'idiomas' => 'nullable|string|max:255',
            'forma_comunicacao' => 'nullable|string',

            // RESISTÊNCIAS
            'resistencias' => 'nullable|string',
            'imunidades' => 'nullable|string',
            'vulnerabilidades' => 'nullable|string',
            'testes_resistencia' => 'nullable|string|max:255',
            'pericias' => 'nullable|string',

            // COMPORTAMENTO
            'origem' => 'nullable|string',
            'motivacoes' => 'nullable|string',
            'habito_social' => 'nullable|string',
            'impacto_mundo' => 'nullable|string',

            // AÇÕES
            'ataques_comuns' => 'nullable|string',
            'acoes_especiais' => 'nullable|string',
            'acoes_lendarias' => 'nullable|string',

            // RECOMPENSAS
            'tesouro' => 'nullable|string',
            'conhecimento_obtido' => 'nullable|string',
            'beneficios_temporarios' => 'nullable|string',

            // NOTAS
            'notas_opcionais' => 'nullable|string',
            'evolucao' => 'nullable|string',
            'impacto_ambiente' => 'nullable|string',
        ]);
        
        // Processar imagem
        if ($request->filled('imagem_tipo')) {
            if ($request->imagem_tipo === 'arquivo' && $request->hasFile('imagem_arquivo')) {
                // Remove imagem anterior se era arquivo
                if ($criatura->imagem_valor && $criatura->imagem_tipo === 'arquivo') {
                    Storage::disk('public')->delete($criatura->imagem_valor);
                }

                $data['imagem_valor'] = $request->file('imagem_arquivo')->store('criaturas', 'public');
                $data['imagem_tipo'] = 'arquivo';
            } elseif ($request->imagem_tipo === 'url' && $request->filled('imagem_url')) {
                // Remove imagem anterior se era arquivo
                if ($criatura->imagem_valor && $criatura->imagem_tipo === 'arquivo') {
                    Storage::disk('public')->delete($criatura->imagem_valor);
                }

                $data['imagem_valor'] = $request->imagem_url;
                $data['imagem_tipo'] = 'url';
            }
        }

        $criatura->update($data);

        return redirect()->route('criaturas.show', $criatura)->with('success', 'Criatura atualizada com sucesso!');
    }


    // Remove a criatura
    public function destroy(Criatura $criatura)
    {
        // Remove imagem do storage se existir (apenas se for arquivo)
        if ($criatura->imagem_valor && $criatura->imagem_tipo === 'arquivo') {
            Storage::disk('public')->delete($criatura->imagem_valor);
        }

        $criatura->delete();

        return redirect()->route('criaturas.index')->with('success', 'Criatura excluída!');
    }

    // Método de exportação PDF comentado até que a dependência seja instalada
    // public function exportarPDF(Criatura $criatura)
    // {
    //     $pdf = Pdf::loadView('criaturas.show-pdf', compact('criatura'));
    //     return $pdf->download('ficha_' . $criatura->nome . '.pdf');
    // }

}
)
EquipamentoController.php
(
    <?php

namespace App\Http\Controllers;

use App\Models\Equipamento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EquipamentoController extends Controller
{
    // Lista todas as equipamentos
    public function index()
    {
        $equipamentos = Equipamento::all();
        return view('pagina de form list/equipamento/painel-form-list', compact('equipamentos'));
    }

    // Formulário de criação
    public function create()
    {
        return view('pagina de form create/equipamento/painel-form-create');
    }

    // Salva uma nova Equipamento
    public function store(Request $request)
    {
        $data = $request->validate([
            // IDENTIFICAÇÃO
            'nome' => 'required|string|max:255',
            'categoria' => 'nullable|string|max:255',
            'tipo_uso' => 'nullable|string|max:255',
            'classe_necessaria' => 'nullable|string|max:255',
            'raridade' => 'nullable|string|max:255',
            'nivel_recomendado' => 'nullable|integer',
            'tier_campanha' => 'nullable|string|max:255',

            // REQUISITOS E ATRIBUTOS
            'requisitos' => 'nullable|string',
            'bonus' => 'nullable|string',
            'condicao_bonus' => 'nullable|string',
            'limite_bonus' => 'nullable|string',
            'peso' => 'nullable|numeric',

            // ESTADO DO ITEM
            'estado_item' => 'nullable|string|max:255',
            'durabilidade_max' => 'nullable|integer',
            'durabilidade_atual' => 'nullable|integer',
            'consequencia_quebra' => 'nullable|string',

            // HABILIDADES
            'habilidades_passivas' => 'nullable|string',
            'habilidades_ativas' => 'nullable|string',
            'custo_ativacao' => 'nullable|string',
            'recarga' => 'nullable|string',
            'acao_combate' => 'nullable|string',
            'afinidade_elemental' => 'nullable|string|max:255',
            'encantamentos' => 'nullable|string',

            // RISCOS
            'efeitos_colaterais' => 'nullable|string',
            'atencao_indesejada' => 'nullable|string',
            'preco_narrativo' => 'nullable|string',

            // VÍNCULO
            'escolha_portador' => 'nullable|string|max:255',
            'reacao_emocional' => 'nullable|string',
            'progressao' => 'nullable|string',

            // HISTÓRIA
            'historia' => 'nullable|string',
            'local_origem' => 'nullable|string|max:255',
            'curiosidades' => 'nullable|string',
            'conexoes' => 'nullable|string',

            // ECONOMIA
            'preco' => 'nullable|numeric',
            'restricao_uso' => 'nullable|string',
            'evolucoes' => 'nullable|string',

            // IMAGEM
            'tipo_imagem' => 'nullable|in:upload,link',
            'imagem_upload' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'imagem_link' => 'nullable|url',
        ]);

        // Processar imagem
        if ($request->filled('tipo_imagem')) {
            if ($request->tipo_imagem === 'upload' && $request->hasFile('imagem_upload')) {
                $data['imagem_valor'] = $request->file('imagem_upload')->store('equipamentos', 'public');
                $data['tipo_imagem'] = 'upload';
            } elseif ($request->tipo_imagem === 'link' && $request->filled('imagem_link')) {
                $data['imagem_valor'] = $request->imagem_link;
                $data['tipo_imagem'] = 'link';
            }
        }


        Equipamento::create($data);

        return redirect()->route('equipamentos.index')->with('success', 'Equipamento criada com sucesso!');
    }

    // Exibe os detalhes de uma Equipamento
    public function show(Equipamento $Equipamento)
    {
        return view('pagina de form show/equipamento/painel-form-show', compact('Equipamento'));
    }

    // Formulário para editar uma Equipamento
    public function edit(Equipamento $Equipamento)
    {
        return view('pagina de form edit/equipamento/painel-form-edit', compact('Equipamento'));
    }

    // Atualiza a Equipamento
    public function update(Request $request, Equipamento $Equipamento)
    {
        $data = $request->validate([
            // IDENTIFICAÇÃO
            'nome' => 'required|string|max:255',
            'categoria' => 'nullable|string|max:255',
            'tipo_uso' => 'nullable|string|max:255',
            'classe_necessaria' => 'nullable|string|max:255',
            'raridade' => 'nullable|string|max:255',
            'nivel_recomendado' => 'nullable|integer',
            'tier_campanha' => 'nullable|string|max:255',

            // REQUISITOS E ATRIBUTOS
            'requisitos' => 'nullable|string',
            'bonus' => 'nullable|string',
            'condicao_bonus' => 'nullable|string',
            'limite_bonus' => 'nullable|string',
            'peso' => 'nullable|numeric',

            // ESTADO DO ITEM
            'estado_item' => 'nullable|string|max:255',
            'durabilidade_max' => 'nullable|integer',
            'durabilidade_atual' => 'nullable|integer',
            'consequencia_quebra' => 'nullable|string',

            // HABILIDADES
            'habilidades_passivas' => 'nullable|string',
            'habilidades_ativas' => 'nullable|string',
            'custo_ativacao' => 'nullable|string',
            'recarga' => 'nullable|string',
            'acao_combate' => 'nullable|string',
            'afinidade_elemental' => 'nullable|string|max:255',
            'encantamentos' => 'nullable|string',

            // RISCOS
            'efeitos_colaterais' => 'nullable|string',
            'atencao_indesejada' => 'nullable|string',
            'preco_narrativo' => 'nullable|string',

            // VÍNCULO
            'escolha_portador' => 'nullable|string|max:255',
            'reacao_emocional' => 'nullable|string',
            'progressao' => 'nullable|string',

            // HISTÓRIA
            'historia' => 'nullable|string',
            'local_origem' => 'nullable|string|max:255',
            'curiosidades' => 'nullable|string',
            'conexoes' => 'nullable|string',

            // ECONOMIA
            'preco' => 'nullable|numeric',
            'restricao_uso' => 'nullable|string',
            'evolucoes' => 'nullable|string',

            // IMAGEM
            'imagem_tipo' => 'nullable|in:arquivo,url',
            'imagem_arquivo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'imagem_url' => 'nullable|url',
        ]);
        
        // Processar imagem
        if ($request->filled('imagem_tipo')) {
            if ($request->imagem_tipo === 'arquivo' && $request->hasFile('imagem_arquivo')) {
                // Remove imagem anterior se era arquivo
                if ($Equipamento->imagem_valor && $Equipamento->imagem_tipo === 'arquivo') {
                    Storage::disk('public')->delete($Equipamento->imagem_valor);
                }

                $data['imagem_valor'] = $request->file('imagem_arquivo')->store('equipamentos', 'public');
                $data['imagem_tipo'] = 'arquivo';
            } elseif ($request->imagem_tipo === 'url' && $request->filled('imagem_url')) {
                // Remove imagem anterior se era arquivo
                if ($Equipamento->imagem_valor && $Equipamento->imagem_tipo === 'arquivo') {
                    Storage::disk('public')->delete($Equipamento->imagem_valor);
                }

                $data['imagem_valor'] = $request->imagem_url;
                $data['imagem_tipo'] = 'url';
            }
        }

        $Equipamento->update($data);

        return redirect()->route('equipamentos.show', $Equipamento)->with('success', 'Equipamento atualizada com sucesso!');
    }

    // Remove a Equipamento
    public function destroy(Equipamento $Equipamento)
    {
        // Remove imagem do storage se existir (apenas se for arquivo)
        if ($Equipamento->imagem_valor && $Equipamento->imagem_tipo === 'arquivo') {
            Storage::disk('public')->delete($Equipamento->imagem_valor);
        }

        $Equipamento->delete();

        return redirect()->route('equipamentos.index')->with('success', 'Equipamento excluída!');
    }

    // exportarPDF comentado - requer dependência Barryvdh/DomPDF
    // public function exportarPDF(Equipamento $Equipamento)
    // {
    //     $pdf = Pdf::loadView('equipamentos.show-pdf', compact('Equipamento'));
    //     return $pdf->download('ficha_' . $Equipamento->nome . '.pdf');
    // }

}

)
ExportSeederController.php
(
    <?php

namespace App\Http\Controllers;

use App\Models\Criatura;
use App\Models\Equipamento;
use App\Models\Personagem;
use App\Models\Cenario;
use App\Models\Habilidade;
use App\Models\Magia;
use Illuminate\Support\Facades\Response;

class ExportSeederController extends Controller
{
    public function exportar()
    {
        $dados = [
            'criaturas' => Criatura::all(),
            'equipamentos' => Equipamento::all(),
            'personagens' => Personagem::all(),
            'cenarios' => Cenario::all(),
            'habilidades' => Habilidade::all(),
            'magias' => Magia::all(),
            'exportado_em' => now()->format('Y-m-d H:i:s'),
            'versao' => '1.0'
        ];

        $nomeArquivo = 'rpg-biblioteca-backup-' . date('Y-m-d-His') . '.json';

        return Response::json($dados)
            ->header('Content-Disposition', "attachment; filename=\"$nomeArquivo\"");
    }
}

)
HabilidadeController.php
(
    <?php

namespace App\Http\Controllers;

use App\Models\Habilidade;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HabilidadeController extends Controller
{
    // Lista todas as habilidades
    public function index()
    {
        $habilidades = Habilidade::all();
        return view('pagina de form list/habilidade/painel-form-list', compact('habilidades'));
    }

    // Formulário de criação
    public function create()
    {
        return view('pagina de form create/habilidade/painel-form-create');
    }

    // Salva uma nova Habilidade
    public function store(Request $request)
    {
        $data = $request->validate([
            // IDENTIFICAÇÃO
            'nome' => 'required|string|max:255',
            'tipo' => 'nullable|string|max:255',
            'subtipo' => 'nullable|string|max:255',
            'alinhamento' => 'nullable|string|max:255',
            'classe_desafio' => 'nullable|string|max:255',
            'categoria_perigo' => 'nullable|string|max:255',

            // FÍSICO
            'tamanho' => 'nullable|string|max:255',
            'velocidade' => 'nullable|string|max:255',
            'peso_altura' => 'nullable|string|max:255',
            'aparencia' => 'nullable|string',
            'presenca_ambiental' => 'nullable|string',
            'localizacao_preferida' => 'nullable|string|max:255',

            // ATRIBUTOS
            'for' => 'nullable|integer',
            'des' => 'nullable|integer',
            'con' => 'nullable|integer',
            'int' => 'nullable|integer',
            'sab' => 'nullable|integer',
            'car' => 'nullable|integer',

            // MECÂNICAS
            'iniciativa' => 'nullable|string|max:255',
            'sentidos' => 'nullable|string',
            'percepcao_passiva' => 'nullable|string|max:255',
            'idiomas' => 'nullable|string|max:255',
            'forma_comunicacao' => 'nullable|string',

            // RESISTÊNCIAS
            'resistencias' => 'nullable|string',
            'imunidades' => 'nullable|string',
            'vulnerabilidades' => 'nullable|string',
            'testes_resistencia' => 'nullable|string|max:255',
            'pericias' => 'nullable|string',

            // COMPORTAMENTO
            'origem' => 'nullable|string',
            'motivacoes' => 'nullable|string',
            'habito_social' => 'nullable|string',
            'impacto_mundo' => 'nullable|string',

            // AÇÕES
            'ataques_comuns' => 'nullable|string',
            'acoes_especiais' => 'nullable|string',
            'acoes_lendarias' => 'nullable|string',

            // RECOMPENSAS
            'tesouro' => 'nullable|string',
            'conhecimento_obtido' => 'nullable|string',
            'beneficios_temporarios' => 'nullable|string',

            // NOTAS
            'notas_opcionais' => 'nullable|string',
            'evolucao' => 'nullable|string',
            'impacto_ambiente' => 'nullable|string',

            // IMAGEM
            'tipo_imagem' => 'nullable|in:upload,link',
            'imagem_upload' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'imagem_link' => 'nullable|url',
        ]);

        // Processar imagem
        if ($request->filled('tipo_imagem')) {
            if ($request->tipo_imagem === 'upload' && $request->hasFile('imagem_upload')) {
                $data['imagem_valor'] = $request->file('imagem_upload')->store('habilidades', 'public');
                $data['tipo_imagem'] = 'upload';
            } elseif ($request->tipo_imagem === 'link' && $request->filled('imagem_link')) {
                $data['imagem_valor'] = $request->imagem_link;
                $data['tipo_imagem'] = 'link';
            }
        }

        Habilidade::create($data);

        return redirect()->route('habilidades.index')->with('success', 'Habilidade criada com sucesso!');
    }

    // Exibe os detalhes de uma Habilidade
    public function show(Habilidade $Habilidade)
    {
        return view('pagina de form show/habilidade/painel-form-show', compact('Habilidade'));
    }

    // Formulário para editar uma Habilidade
    public function edit(Habilidade $Habilidade)
    {
        return view('pagina de form edit/habilidade/painel-form-edit', compact('Habilidade'));
    }

    // Atualiza a Habilidade
    public function update(Request $request, Habilidade $Habilidade)
    {
        $data = $request->validate([

    /* =========================
     * IDENTIFICAÇÃO
     * ========================= */
    'nome' => 'required|string|max:255',
    'tipo' => 'nullable|string|max:255',
    'classe_usuario' => 'nullable|string|max:255',
    'nivel_necessario' => 'nullable|integer|min:0',

    /* =========================
     * EFEITOS
     * ========================= */
    'descricao' => 'required|string',
    'dano_beneficio' => 'nullable|string|max:255',
    'area_acao' => 'nullable|string|max:255',
    'duracao' => 'nullable|string|max:255',

    /* =========================
     * DETALHES AVANÇADOS
     * ========================= */
    'condicoes_ativacao' => 'nullable|string',
    'interacoes' => 'nullable|string',
    'aprimoramentos' => 'nullable|string',
    'restricoes' => 'nullable|string',

    /* =========================
     * RISCOS E CONSEQUÊNCIAS
     * ========================= */
    'custo_adicional' => 'nullable|string|max:255',
    'falha' => 'nullable|string',
    'contraindicacoes' => 'nullable|string',

    /* =========================
     * IMAGEM (opcional)
     * ========================= */
    'imagem_tipo' => 'nullable|in:arquivo,url',
    'imagem_arquivo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    'imagem_url' => 'nullable|url',
        ]);
        
        // Processar imagem
        if ($request->filled('imagem_tipo')) {
            if ($request->imagem_tipo === 'arquivo' && $request->hasFile('imagem_arquivo')) {
                // Remove imagem anterior se era arquivo
                if ($Habilidade->imagem_valor && $Habilidade->imagem_tipo === 'arquivo') {
                    Storage::disk('public')->delete($Habilidade->imagem_valor);
                }

                $data['imagem_valor'] = $request->file('imagem_arquivo')->store('habilidades', 'public');
                $data['imagem_tipo'] = 'arquivo';
            } elseif ($request->imagem_tipo === 'url' && $request->filled('imagem_url')) {
                // Remove imagem anterior se era arquivo
                if ($Habilidade->imagem_valor && $Habilidade->imagem_tipo === 'arquivo') {
                    Storage::disk('public')->delete($Habilidade->imagem_valor);
                }

                $data['imagem_valor'] = $request->imagem_url;
                $data['imagem_tipo'] = 'url';
            }
        }

        $Habilidade->update($data);

        return redirect()->route('habilidades.show', $Habilidade)->with('success', 'Habilidade atualizada com sucesso!');
    }

    // Remove a Habilidade
    public function destroy(Habilidade $Habilidade)
    {
        // Remove imagem do storage se existir (apenas se for arquivo)
        if ($Habilidade->imagem_valor && $Habilidade->imagem_tipo === 'arquivo') {
            Storage::disk('public')->delete($Habilidade->imagem_valor);
        }

        $Habilidade->delete();

        return redirect()->route('habilidades.index')->with('success', 'Habilidade excluída!');
    }

    // exportarPDF comentado - requer dependência Barryvdh/DomPDF
    // public function exportarPDF(Habilidade $Habilidade)
    // {
    //     $pdf = Pdf::loadView('habilidades.show-pdf', compact('Habilidade'));
    //     return $pdf->download('ficha_' . $Habilidade->nome . '.pdf');
    // }

}

)
MagiaController.php
(
    <?php

namespace App\Http\Controllers;

use App\Models\Magia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MagiaController extends Controller
{
    // Lista todas as magias
    public function index()
    {
        $magias = Magia::all();
        return view('pagina de form list/magia/painel-form-list', compact('magias'));
    }

    // Formulário de criação
    public function create()
    {
        return view('pagina de form create/magia/painel-form-create');
    }

    // Salva uma nova Magia
    public function store(Request $request)
    {
        $data = $request->validate([
    /* =========================
     * IDENTIFICAÇÃO
     * ========================= */
    'nome' => 'required|string|max:255',
    'escola' => 'nullable|string|max:255',
    'nivel' => 'nullable|integer|min:0|max:9',
    'classe_usuario' => 'nullable|string|max:255',
    'origem_magia' => 'nullable|string|max:255',
    'escala_magia' => 'nullable|string|max:255',

    /* =========================
     * CONJURAÇÃO
     * ========================= */
    'acao_conjuracao' => 'nullable|string|max:255',
    'custo_conjuracao' => 'nullable|string|max:255',
    'ritual' => 'nullable|boolean',

    /* =========================
     * COMPONENTES
     * ========================= */
    'verbal' => 'nullable|string|max:3',     // "Sim" ou "Não"
    'somatico' => 'nullable|string|max:3',   // "Sim" ou "Não"
    'material' => 'nullable|string',

    /* =========================
     * EFEITOS
     * ========================= */
    'alvo' => 'nullable|string|max:255',
    'area_efeito' => 'nullable|string|max:255',
    'duracao' => 'nullable|string|max:255',
    'tipo_efeito' => 'nullable|string|max:255',
    'efeito_principal' => 'nullable|string',

    /* =========================
     * RESISTÊNCIAS E LIMITES
     * ========================= */
    'resistencia' => 'nullable|string',
    'limites_uso' => 'nullable|string',
    'interrupcoes' => 'nullable|string',

    /* =========================
     * RISCOS E CONSEQUÊNCIAS
     * ========================= */
    'falha_critica' => 'nullable|string',
    'custo_narrativo' => 'nullable|string',
    'rastro_magico' => 'nullable|string',

    /* =========================
     * EVOLUÇÃO E VÍNCULO
     * ========================= */
    'aprimoramento' => 'nullable|string',
    'vinculo' => 'nullable|string',
    'variacoes_regionais' => 'nullable|string',

            // IMAGEM
            'tipo_imagem' => 'nullable|in:upload,link',
            'imagem_upload' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'imagem_link' => 'nullable|url',
        ]);

        // Processar imagem
        if ($request->filled('tipo_imagem')) {
            if ($request->tipo_imagem === 'upload' && $request->hasFile('imagem_upload')) {
                $data['imagem_valor'] = $request->file('imagem_upload')->store('magias', 'public');
                $data['tipo_imagem'] = 'upload';
            } elseif ($request->tipo_imagem === 'link' && $request->filled('imagem_link')) {
                $data['imagem_valor'] = $request->imagem_link;
                $data['tipo_imagem'] = 'link';
            }
        }


        Magia::create($data);

        return redirect()->route('magias.index')->with('success', 'Magia criada com sucesso!');
    }

    // Exibe os detalhes de uma Magia
    public function show(Magia $Magia)
    {
        return view('pagina de form show/magia/painel-form-show', compact('Magia'));
    }

    // Formulário para editar uma Magia
    public function edit(Magia $Magia)
    {
        return view('pagina de form edit/magia/painel-form-edit', compact('Magia'));
    }

    // Atualiza a Magia
    public function update(Request $request, Magia $Magia)
    {
        $data = $request->validate([
    /* =========================
     * IDENTIFICAÇÃO
     * ========================= */
    'nome' => 'required|string|max:255',
    'escola' => 'nullable|string|max:255',
    'nivel' => 'nullable|integer|min:0|max:9',
    'classe_usuario' => 'nullable|string|max:255',
    'origem_magia' => 'nullable|string|max:255',
    'escala_magia' => 'nullable|string|max:255',

    /* =========================
     * CONJURAÇÃO
     * ========================= */
    'acao_conjuracao' => 'nullable|string|max:255',
    'custo_conjuracao' => 'nullable|string|max:255',
    'ritual' => 'nullable|boolean',

    /* =========================
     * COMPONENTES
     * ========================= */
    'verbal' => 'nullable|string|max:3',     // "Sim" ou "Não"
    'somatico' => 'nullable|string|max:3',   // "Sim" ou "Não"
    'material' => 'nullable|string',

    /* =========================
     * EFEITOS
     * ========================= */
    'alvo' => 'nullable|string|max:255',
    'area_efeito' => 'nullable|string|max:255',
    'duracao' => 'nullable|string|max:255',
    'tipo_efeito' => 'nullable|string|max:255',
    'efeito_principal' => 'nullable|string',

    /* =========================
     * RESISTÊNCIAS E LIMITES
     * ========================= */
    'resistencia' => 'nullable|string',
    'limites_uso' => 'nullable|string',
    'interrupcoes' => 'nullable|string',

    /* =========================
     * RISCOS E CONSEQUÊNCIAS
     * ========================= */
    'falha_critica' => 'nullable|string',
    'custo_narrativo' => 'nullable|string',
    'rastro_magico' => 'nullable|string',

    /* =========================
     * EVOLUÇÃO E VÍNCULO
     * ========================= */
    'aprimoramento' => 'nullable|string',
    'vinculo' => 'nullable|string',
    'variacoes_regionais' => 'nullable|string',

    /* =========================
     * IMAGEM (opcional)
     * ========================= */
    'imagem_tipo' => 'nullable|in:arquivo,url',
    'imagem_arquivo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    'imagem_url' => 'nullable|url',
        ]);

        
        // Processar imagem
        if ($request->filled('imagem_tipo')) {
            if ($request->imagem_tipo === 'arquivo' && $request->hasFile('imagem_arquivo')) {
                // Remove imagem anterior se era arquivo
                if ($Magia->imagem_valor && $Magia->imagem_tipo === 'arquivo') {
                    Storage::disk('public')->delete($Magia->imagem_valor);
                }

                $data['imagem_valor'] = $request->file('imagem_arquivo')->store('magias', 'public');
                $data['imagem_tipo'] = 'arquivo';
            } elseif ($request->imagem_tipo === 'url' && $request->filled('imagem_url')) {
                // Remove imagem anterior se era arquivo
                if ($Magia->imagem_valor && $Magia->imagem_tipo === 'arquivo') {
                    Storage::disk('public')->delete($Magia->imagem_valor);
                }

                $data['imagem_valor'] = $request->imagem_url;
                $data['imagem_tipo'] = 'url';
            }
        }

        $Magia->update($data);

        return redirect()->route('magias.show', $Magia)->with('success', 'Magia atualizada com sucesso!');
    }

    // Remove a Magia
    public function destroy(Magia $Magia)
    {
        // Remove imagem do storage se existir (apenas se for arquivo)
        if ($Magia->imagem_valor && $Magia->imagem_tipo === 'arquivo') {
            Storage::disk('public')->delete($Magia->imagem_valor);
        }

        $Magia->delete();

        return redirect()->route('magias.index')->with('success', 'Magia excluída!');
    }

    // exportarPDF comentado - requer dependência Barryvdh/DomPDF
    // public function exportarPDF(Magia $Magia)
    // {
    //     $pdf = Pdf::loadView('magias.show-pdf', compact('Magia'));
    //     return $pdf->download('ficha_' . $Magia->nome . '.pdf');
    // }

}

)
MapController.php
(
    <?php

namespace App\Http\Controllers;

    use Illuminate\View\View;

    class MapController extends Controller
    {
        /**
         * Exibe o mapa RPG
         */
        public function index(): View
        {
            /**
             * Tamanho da célula do grid (px)
             * Usado diretamente no CSS via Blade
             */
            $gridSize = 50;

            /**
             * Totens do mapa
             * x e y começam em 1 (grid-based, não pixel)
             */
            $totems = [
                [
                    'id' => 1,
                    'name' => 'Player 1',
                    'type' => 'player',
                    'border' => '#00ffff',
                    'image' => 'player1.jpg',
                    'x' => 5,
                    'y' => 15,
                    'movable' => true, // explícito
                ],
                [
                    'id' => 2,
                    'name' => 'Player 2',
                    'type' => 'player',
                    'border' => '#00ff00',
                    'image' => 'player2.jpg',
                    'x' => 8,
                    'y' => 15,
                    'movable' => true,
                ],
                [
                    'id' => 3,
                    'name' => 'Inimigo',
                    'type' => 'enemy',
                    'border' => '#ff0000',
                    'image' => 'enemy.jpg',
                    'x' => 10,
                    'y' => 3,
                    'movable' => true, // pode travar depois se quiser
                ],
            ];

            return view('rpg', [
                'gridSize' => $gridSize,
                'totems'   => $totems,
            ]);
        }
    }

)
PaginasController.php
(
    <?php

namespace App\Http\Controllers;

class PaginasController extends Controller
{
    public function informacoes()
    {
        return view('pagina de info/index');
    }

    public function opcoes()
    {
        return view('pagina de opcoes/index');
    }
}

)
PerfilController.php
(
    <?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PerfilController extends Controller
{
    public function index()
    {
        // Aqui carregamos a view do perfil
        return view('pagina de perfil.index');
    }
}

)
PersonagemController.php
(
    <?php

namespace App\Http\Controllers;

use App\Models\Personagem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PersonagemController extends Controller
{
    // Lista todas as personagens
    public function index()
    {
        $personagens = Personagem::all();
        return view('pagina de form list/personagem/painel-form-list', compact('personagens'));
    }

    // Formulário de criação
    public function create()
    {
        return view('pagina de form create/personagem/painel-form-create');
    }

    // Salva uma nova Personagem
    public function store(Request $request)
    {
        $data = $request->validate([

            /* =========================
             * IDENTIFICAÇÃO
             * ========================= */
            'nome' => 'required|string|max:255',
            'raca' => 'nullable|string|max:255',
            'classe' => 'nullable|string|max:255',
            'subclasse' => 'nullable|string|max:255',
            'nivel' => 'nullable|integer',
            'experiencia' => 'nullable|string',
            'atributo_principal' => 'nullable|string|max:255',
            'bonus_proficiencia' => 'nullable|integer',
            'alinhamento' => 'nullable|string|max:255',
            'origem_cultural' => 'nullable|string|max:255',
            'titulo_reputacao' => 'nullable|string|max:255',
            'idade' => 'nullable|integer',
            'genero' => 'nullable|string|max:50',
            'altura' => 'nullable|string|max:50',
            'peso' => 'nullable|string|max:50',
            'aparencia' => 'nullable|string',

            /* =========================
             * ATRIBUTOS
             * ========================= */
            'forca' => 'nullable|integer',
            'destreza' => 'nullable|integer',
            'constituicao' => 'nullable|integer',
            'inteligencia' => 'nullable|integer',
            'sabedoria' => 'nullable|integer',
            'carisma' => 'nullable|integer',
            'pontos_vida_max' => 'nullable|integer',
            'pontos_vida_atual' => 'nullable|integer',
            'classe_armadura' => 'nullable|integer',
            'iniciativa' => 'nullable|integer',
            'velocidade' => 'nullable|string',
            'condicoes_atuais' => 'nullable|string',

            /* =========================
             * HABILIDADES E MAGIAS
             * ========================= */
            'habilidades_passivas' => 'nullable|string',
            'habilidades_ativas' => 'nullable|string',
            'magias_conhecidas' => 'nullable|string',
            'magias_preparadas' => 'nullable|string',
            'slots_magia' => 'nullable|string',
            'atributo_conjurador' => 'nullable|string|max:255',
            'cd_magia' => 'nullable|integer',
            'recursos_descanso' => 'nullable|string',
            'habilidade_assinatura' => 'nullable|string',
            'talentos_proficiências' => 'nullable|string',

            /* =========================
             * INVENTÁRIO
             * ========================= */
            'equipamentos_basicos' => 'nullable|string',
            'itens_utilizaveis' => 'nullable|string',
            'itens_chave' => 'nullable|string',
            'itens_maldicao' => 'nullable|string',
            'moedas' => 'nullable|string',
            'peso_carga' => 'nullable|string',
            'recursos' => 'nullable|string',

            /* =========================
             * COMBATE
             * ========================= */
            'acao_principal' => 'nullable|string',
            'acao_bonus' => 'nullable|string',
            'reacao' => 'nullable|string',
            'ataques_magias' => 'nullable|string',
            'tipos_dano' => 'nullable|string',
            'resistencias' => 'nullable|string',
            'fraquezas' => 'nullable|string',
            'testes_resistencia' => 'nullable|string',

            /* =========================
             * PERSONALIDADE
             * ========================= */
            'motivacoes' => 'nullable|string',
            'objetivo_curto' => 'nullable|string',
            'objetivo_longo' => 'nullable|string',
            'crenca_limitante' => 'nullable|string',
            'linha_moral' => 'nullable|string',
            'medos_fraquezas' => 'nullable|string',
            'traços_personalidade' => 'nullable|string',
            'ideais' => 'nullable|string',
            'vinculos' => 'nullable|string',
            'defeitos' => 'nullable|string',

            /* =========================
             * HISTÓRIA
             * ========================= */
            'background' => 'nullable|string',
            'eventos_marcantes' => 'nullable|string',
            'conexoes' => 'nullable|string',
            'segredos' => 'nullable|string',

            /* =========================
             * NOTAS FINAIS
             * ========================= */
            'frases_efeito' => 'nullable|string',
            
            /* =========================
             * IMAGEM
             * ========================= */
            'tipo_imagem' => 'nullable|in:upload,link',
            'imagem_upload' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'imagem_link' => 'nullable|url',
        ]);

        // Processar imagem
        if ($request->filled('tipo_imagem')) {
            if ($request->tipo_imagem === 'upload' && $request->hasFile('imagem_upload')) {
                $data['imagem_valor'] = $request->file('imagem_upload')->store('personagens', 'public');
                $data['tipo_imagem'] = 'upload';
            } elseif ($request->tipo_imagem === 'link' && $request->filled('imagem_link')) {
                $data['imagem_valor'] = $request->imagem_link;
                $data['tipo_imagem'] = 'link';
            }
        }


        Personagem::create($data);

        return redirect()->route('personagens.index')->with('success', 'Personagem criada com sucesso!');
    }

    // Exibe os detalhes de uma Personagem
    public function show(Personagem $Personagem)
    {
        return view('pagina de form show/personagem/painel-form-show', compact('Personagem'));
    }

    // Formulário para editar uma Personagem
    public function edit(Personagem $Personagem)
    {
        return view('pagina de form edit/personagem/painel-form-edit', compact('Personagem'));
    }

    // Atualiza a Personagem
    public function update(Request $request, Personagem $Personagem)
    {
        $data = $request->validate([

            /* =========================
             * IDENTIFICAÇÃO
             * ========================= */
            'nome' => 'required|string|max:255',
            'raca' => 'nullable|string|max:255',
            'classe' => 'nullable|string|max:255',
            'subclasse' => 'nullable|string|max:255',
            'nivel' => 'nullable|integer',
            'experiencia' => 'nullable|string',
            'atributo_principal' => 'nullable|string|max:255',
            'bonus_proficiencia' => 'nullable|integer',
            'alinhamento' => 'nullable|string|max:255',
            'origem_cultural' => 'nullable|string|max:255',
            'titulo_reputacao' => 'nullable|string|max:255',
            'idade' => 'nullable|integer',
            'genero' => 'nullable|string|max:50',
            'altura' => 'nullable|string|max:50',
            'peso' => 'nullable|string|max:50',
            'aparencia' => 'nullable|string',

            /* =========================
             * ATRIBUTOS
             * ========================= */
            'forca' => 'nullable|integer',
            'destreza' => 'nullable|integer',
            'constituicao' => 'nullable|integer',
            'inteligencia' => 'nullable|integer',
            'sabedoria' => 'nullable|integer',
            'carisma' => 'nullable|integer',
            'pontos_vida_max' => 'nullable|integer',
            'pontos_vida_atual' => 'nullable|integer',
            'classe_armadura' => 'nullable|integer',
            'iniciativa' => 'nullable|integer',
            'velocidade' => 'nullable|string',
            'condicoes_atuais' => 'nullable|string',

            /* =========================
             * HABILIDADES E MAGIAS
             * ========================= */
            'habilidades_passivas' => 'nullable|string',
            'habilidades_ativas' => 'nullable|string',
            'magias_conhecidas' => 'nullable|string',
            'magias_preparadas' => 'nullable|string',
            'slots_magia' => 'nullable|string',
            'atributo_conjurador' => 'nullable|string|max:255',
            'cd_magia' => 'nullable|integer',
            'recursos_descanso' => 'nullable|string',
            'habilidade_assinatura' => 'nullable|string',
            'talentos_proficiências' => 'nullable|string',

            /* =========================
             * INVENTÁRIO
             * ========================= */
            'equipamentos_basicos' => 'nullable|string',
            'itens_utilizaveis' => 'nullable|string',
            'itens_chave' => 'nullable|string',
            'itens_maldicao' => 'nullable|string',
            'moedas' => 'nullable|string',
            'peso_carga' => 'nullable|string',
            'recursos' => 'nullable|string',

            /* =========================
             * COMBATE
             * ========================= */
            'acao_principal' => 'nullable|string',
            'acao_bonus' => 'nullable|string',
            'reacao' => 'nullable|string',
            'ataques_magias' => 'nullable|string',
            'tipos_dano' => 'nullable|string',
            'resistencias' => 'nullable|string',
            'fraquezas' => 'nullable|string',
            'testes_resistencia' => 'nullable|string',

            /* =========================
             * PERSONALIDADE
             * ========================= */
            'motivacoes' => 'nullable|string',
            'objetivo_curto' => 'nullable|string',
            'objetivo_longo' => 'nullable|string',
            'crenca_limitante' => 'nullable|string',
            'linha_moral' => 'nullable|string',
            'medos_fraquezas' => 'nullable|string',
            'traços_personalidade' => 'nullable|string',
            'ideais' => 'nullable|string',
            'vinculos' => 'nullable|string',
            'defeitos' => 'nullable|string',

            /* =========================
             * HISTÓRIA
             * ========================= */
            'background' => 'nullable|string',
            'eventos_marcantes' => 'nullable|string',
            'conexoes' => 'nullable|string',
            'segredos' => 'nullable|string',

            /* =========================
             * NOTAS FINAIS
             * ========================= */
            'frases_efeito' => 'nullable|string',
        ]);
        
        // Processar imagem
        if ($request->filled('imagem_tipo')) {
            if ($request->imagem_tipo === 'arquivo' && $request->hasFile('imagem_arquivo')) {
                // Remove imagem anterior se era arquivo
                if ($Personagem->imagem_valor && $Personagem->imagem_tipo === 'arquivo') {
                    Storage::disk('public')->delete($Personagem->imagem_valor);
                }

                $data['imagem_valor'] = $request->file('imagem_arquivo')->store('personagens', 'public');
                $data['imagem_tipo'] = 'arquivo';
            } elseif ($request->imagem_tipo === 'url' && $request->filled('imagem_url')) {
                // Remove imagem anterior se era arquivo
                if ($Personagem->imagem_valor && $Personagem->imagem_tipo === 'arquivo') {
                    Storage::disk('public')->delete($Personagem->imagem_valor);
                }

                $data['imagem_valor'] = $request->imagem_url;
                $data['imagem_tipo'] = 'url';
            }
        }

        $Personagem->update($data);

        return redirect()->route('personagens.show', $Personagem)->with('success', 'Personagem atualizada com sucesso!');
    }

    // Remove a Personagem
    public function destroy(Personagem $Personagem)
    {
        // Remove imagem do storage se existir (apenas se for arquivo)
        if ($Personagem->imagem_valor && $Personagem->imagem_tipo === 'arquivo') {
            Storage::disk('public')->delete($Personagem->imagem_valor);
        }

        $Personagem->delete();

        return redirect()->route('personagens.index')->with('success', 'Personagem excluída!');
    }

    // exportarPDF comentado - requer dependência Barryvdh/DomPDF
    // public function exportarPDF(Personagem $Personagem)
    // {
    //     $pdf = Pdf::loadView('personagens.show-pdf', compact('Personagem'));
    //     return $pdf->download('ficha_' . $Personagem->nome . '.pdf');
    // }

}

)
SeederExecController.php
(
    <?php

namespace App\Http\Controllers;

use App\Models\Criatura;
use App\Models\Equipamento;
use App\Models\Personagem;
use App\Models\Cenario;
use App\Models\Habilidade;
use App\Models\Magia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SeederExecController extends Controller
{
    /**
     * Importar arquivo JSON com dados
     */
    public function importarSeeder(Request $request)
    {
        try {
            // Validar arquivo
            $request->validate([
                'arquivo' => 'required|file|mimes:json|max:50000' // máximo 50MB
            ]);

            // Ler arquivo
            $arquivo = $request->file('arquivo');
            $conteudo = file_get_contents($arquivo->getRealPath());
            $dados = json_decode($conteudo, true);

            if (!$dados) {
                return response()->json([
                    'sucesso' => false,
                    'mensagem' => 'Arquivo JSON inválido ou mal formatado'
                ], 400);
            }

            // Validar estrutura
            $camposObrigatorios = ['criaturas', 'equipamentos', 'personagens', 'cenarios', 'habilidades', 'magias'];
            foreach ($camposObrigatorios as $campo) {
                if (!isset($dados[$campo])) {
                    return response()->json([
                        'sucesso' => false,
                        'mensagem' => "Arquivo não contém dados de '$campo'"
                    ], 400);
                }
            }

            // Importar dados
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');

            Criatura::truncate();
            Equipamento::truncate();
            Personagem::truncate();
            Cenario::truncate();
            Habilidade::truncate();
            Magia::truncate();

            // Inserir dados
            foreach ($dados['criaturas'] as $item) {
                Criatura::create($item);
            }

            foreach ($dados['equipamentos'] as $item) {
                Equipamento::create($item);
            }

            foreach ($dados['personagens'] as $item) {
                Personagem::create($item);
            }

            foreach ($dados['cenarios'] as $item) {
                Cenario::create($item);
            }

            foreach ($dados['habilidades'] as $item) {
                Habilidade::create($item);
            }

            foreach ($dados['magias'] as $item) {
                Magia::create($item);
            }

            DB::statement('SET FOREIGN_KEY_CHECKS=1;');

            return response()->json([
                'sucesso' => true,
                'mensagem' => 'Histórico importado com sucesso!'
            ]);

        } catch (\Exception $e) {
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');

            return response()->json([
                'sucesso' => false,
                'mensagem' => 'Erro ao importar: ' . $e->getMessage()
            ], 500);
        }
    }
}

)
SimuladorController.php
(
    <?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SimuladorController extends Controller
{
    // Página inicial para escolher o modo
    public function escolherModo()
    {
        return view('pagina de modosimulador.index');
    }

    // Página do simulador com validação
    public function simulador(Request $request)
    {
        $modo = strtolower($request->query('modo', ''));
        $role = strtolower($request->query('role', ''));

        // Validação do modo
        if (!$modo || !in_array($modo, ['solo', 'grupo', 'mestre'])) {
            return redirect()->route('modosimulador')->with('erro', 'Escolha um modo válido.');
        }

        // Se for grupo, exige cargo
        if ($modo === 'grupo' && !$role) {
            return redirect()->route('modosimulador')->with('erro', 'Escolha um cargo.');
        }

        // Configurar dados do mapa
        $gridSize = 50;
        $totems = [
            [
                'id' => 1,
                'name' => 'Player 1',
                'type' => 'player',
                'border' => '#00ffff',
                'image' => 'player1.jpg',
                'x' => 5,
                'y' => 15,
                'movable' => true,
            ],
            [
                'id' => 2,
                'name' => 'Player 2',
                'type' => 'player',
                'border' => '#00ff00',
                'image' => 'player2.jpg',
                'x' => 8,
                'y' => 15,
                'movable' => true,
            ],
            [
                'id' => 3,
                'name' => 'Inimigo',
                'type' => 'enemy',
                'border' => '#ff0000',
                'image' => 'enemy.jpg',
                'x' => 10,
                'y' => 3,
                'movable' => true,
            ],
        ];

        // Passa os dados para a view do simulador
        return view('pagina de simulador.index', compact('modo', 'role', 'gridSize', 'totems'));
    }

    // Rota direta para modo mestre
    public function mestre()
    {
        return $this->simulador(new Request(['modo' => 'mestre']));
    }
}

)
Cenario.php
(
    <?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cenario extends Model
{
    use HasFactory;

    protected $table = 'cenarios';

    /**
     * Campos permitidos para mass assignment
     * Totalmente alinhados com o CenarioController
     */
    protected $fillable = [
        /* =========================
         * IMAGEM
         * ========================= */
        'tipo_imagem',     // upload | link
        'imagem_tipo',     // arquivo | url (usado no update)
        'imagem_valor',    // caminho do arquivo ou URL

        /* =========================
         * IDENTIFICAÇÃO
         * ========================= */
        'nome',
        'tipo',
        'ambientacao',
        'periodo_temporal',

        /* =========================
         * GEOGRAFIA E AMBIENTE
         * ========================= */
        'descricao_fisica',
        'clima',
        'recursos_naturais',
        'locais_importantes',

        /* =========================
         * POPULAÇÃO E CULTURA
         * ========================= */
        'racas_especies',
        'sociedade',
        'crencas_religiao',
        'linguas_costumes',

        /* =========================
         * HISTÓRIA E POLÍTICA
         * ========================= */
        'eventos_importantes',
        'conflitos_atuais',
        'lideres_personagens',
        'aliancas_inimizades',

        /* =========================
         * MAGIA E TECNOLOGIA
         * ========================= */
        'nivel_tecnologico',
        'presenca_magia',
        'instituicoes_magicas_cientificas',

        /* =========================
         * AMEAÇAS E DESAFIOS
         * ========================= */
        'inimigos_comuns',
        'perigos_naturais',
        'conflitos_internos',
        'misterios_segredos',

        /* =========================
         * EXPLORAÇÃO E INTERAÇÃO
         * ========================= */
        'locais_aventuras',
        'npcs_importantes',
        'recursos_jogadores',
        'recompensas_tesouros',
    ];
}

)
ChatMessage.php
(
    <?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChatMessage extends Model
{
    protected $fillable = [
        'author_name',
        'author_id',
        'role',
        'type',
        'content',
        'image_path',
        'session_id',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}

)
Criatura.php
(
    <?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Criatura extends Model
{
    use HasFactory;

    protected $table = 'criaturas';

    protected $fillable = [
        /* =========================
         * IMAGEM
         * ========================= */
        'imagem_tipo',     // arquivo | url
        'imagem_valor',    // caminho do arquivo ou URL

        /* =========================
         * IDENTIFICAÇÃO
         * ========================= */ 
        'nome',
        'tipo',
        'subtipo',
        'alinhamento',
        'classe_desafio',
        'categoria_perigo',

        /* =========================
         * CARACTERÍSTICAS FÍSICAS
         * ========================= */
        'tamanho',
        'velocidade',
        'peso_altura',
        'aparencia',
        'presenca_ambiental',
        'localizacao_preferida',

        /* =========================
         * ATRIBUTOS
         * ========================= */
        'for',
        'des',
        'con',
        'int',
        'sab',
        'car',

        /* =========================
         * MECÂNICAS GERAIS
         * ========================= */
        'iniciativa',
        'sentidos',
        'percepcao_passiva',
        'idiomas',
        'forma_comunicacao',

        /* =========================
         * RESISTÊNCIAS E PERÍCIAS
         * ========================= */
        'resistencias',
        'imunidades',
        'vulnerabilidades',
        'testes_resistencia',
        'pericias',

        /* =========================
         * COMPORTAMENTO E LORE
         * ========================= */
        'origem',
        'motivacoes',
        'habito_social',
        'impacto_mundo',

        /* =========================
         * AÇÕES
         * ========================= */
        'ataques_comuns',
        'acoes_especiais',
        'acoes_lendarias',

        /* =========================
         * RECOMPENSAS
         * ========================= */
        'tesouro',
        'conhecimento_obtido',
        'beneficios_temporarios',

        /* =========================
         * NOTAS FINAIS
         * ========================= */
        'notas_opcionais',
        'evolucao',
        'impacto_ambiente',
    ];
}
)
Equipamento.php
(
    <?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Equipamento extends Model
{
    use HasFactory;

    protected $table = 'equipamentos';

    protected $fillable = [
        /* =========================
         * IMAGEM
         * ========================= */
        'tipo_imagem',     // upload | link
        'imagem_tipo',     // arquivo | url (usado no update)
        'imagem_valor',    // caminho do arquivo ou URL

        /* =========================
         * IDENTIFICAÇÃO
         * ========================= */
        'nome',
        'categoria',
        'tipo_uso',
        'classe_necessaria',
        'raridade',
        'nivel_recomendado',
        'tier_campanha',

        /* =========================
         * REQUISITOS E ATRIBUTOS
         * ========================= */
        'requisitos',
        'bonus',
        'condicao_bonus',
        'limite_bonus',
        'peso',

        /* =========================
         * ESTADO DO ITEM
         * ========================= */
        'estado_item',
        'durabilidade_max',
        'durabilidade_atual',
        'consequencia_quebra',

        /* =========================
         * HABILIDADES
         * ========================= */
        'habilidades_passivas',
        'habilidades_ativas',
        'custo_ativacao',
        'recarga',
        'acao_combate',
        'afinidade_elemental',
        'encantamentos',

        /* =========================
         * RISCOS
         * ========================= */
        'efeitos_colaterais',
        'atencao_indesejada',
        'preco_narrativo',

        /* =========================
         * VÍNCULO
         * ========================= */
        'escolha_portador',
        'reacao_emocional',
        'progressao',

        /* =========================
         * HISTÓRIA
         * ========================= */
        'historia',
        'local_origem',
        'curiosidades',
        'conexoes',

        /* =========================
         * ECONOMIA
         * ========================= */
        'preco',
        'restricao_uso',
        'evolucoes',
    ];
}

)
Habilidade.php
(
    <?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Habilidade extends Model
{
    use HasFactory;

    protected $table = 'habilidades';

    protected $fillable = [
        /* =========================
         * IMAGEM
         * ========================= */
        'tipo_imagem',     // upload | link
        'imagem_tipo',     // arquivo | url (usado no update)
        'imagem_valor',    // caminho do arquivo ou URL

        /* =========================
         * IDENTIFICAÇÃO
         * ========================= */
        'nome',
        'tipo',
        'subtipo',
        'alinhamento',
        'classe_desafio',
        'categoria_perigo',

        /* =========================
         * FÍSICO
         * ========================= */
        'tamanho',
        'velocidade',
        'peso_altura',
        'aparencia',
        'presenca_ambiental',
        'localizacao_preferida',

        /* =========================
         * ATRIBUTOS
         * ========================= */
        'for',
        'des',
        'con',
        'int',
        'sab',
        'car',

        /* =========================
         * MECÂNICAS
         * ========================= */
        'iniciativa',
        'sentidos',
        'percepcao_passiva',
        'idiomas',
        'forma_comunicacao',

        /* =========================
         * RESISTÊNCIAS
         * ========================= */
        'resistencias',
        'imunidades',
        'vulnerabilidades',
        'testes_resistencia',
        'pericias',

        /* =========================
         * COMPORTAMENTO
         * ========================= */
        'origem',
        'motivacoes',
        'habito_social',
        'impacto_mundo',

        /* =========================
         * AÇÕES
         * ========================= */
        'ataques_comuns',
        'acoes_especiais',
        'acoes_lendarias',

        /* =========================
         * RECOMPENSAS
         * ========================= */
        'tesouro',
        'conhecimento_obtido',
        'beneficios_temporarios',

        /* =========================
         * NOTAS
         * ========================= */
        'notas_opcionais',
        'evolucao',
        'impacto_ambiente',
    ];
}

)
Magia.php
(
    <?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Magia extends Model
{
    use HasFactory;

    protected $table = 'magias';
    
    protected $fillable = [
        /* =========================
         * IMAGEM
         * ========================= */
        'tipo_imagem',     // upload | link
        'imagem_tipo',     // arquivo | url (usado no update)
        'imagem_valor',    // caminho do arquivo ou URL
        
        /* =========================
        * IDENTIFICAÇÃO
         * ========================= */
        'nome',
        'escola',
        'nivel',
        'classe_usuario',
        'origem_magia',
        'escala_magia',

        /* =========================
         * CONJURAÇÃO
         * ========================= */
        'acao_conjuracao',
        'custo_conjuracao',
        'ritual',

        /* =========================
         * COMPONENTES
         * ========================= */
        'verbal',
        'somatico',
        'material',

        /* =========================
         * EFEITOS
         * ========================= */
        'alvo',
        'area_efeito',
        'duracao',
        'tipo_efeito',
        'efeito_principal',

        /* =========================
         * RESISTÊNCIAS E LIMITES
         * ========================= */
        'resistencia',
        'limites_uso',
        'interrupcoes',

        /* =========================
         * RISCOS E CONSEQUÊNCIAS
         * ========================= */
        'falha_critica',
        'custo_narrativo',
        'rastro_magico',

        /* =========================
         * EVOLUÇÃO E VÍNCULO
         * ========================= */
        'aprimoramento',
        'vinculo',
        'variacoes_regionais',

    ];
}

)
Personagem.php
(
    <?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Personagem extends Model
{
    use HasFactory;

    protected $table = 'personagens';

    protected $fillable = [
        /* =========================
         * IMAGEM
         * ========================= */
        'tipo_imagem',     // upload | link
        'imagem_tipo',     // arquivo | url (usado no update)
        'imagem_valor',    // caminho do arquivo ou URL

        /* =========================
         * IDENTIFICAÇÃO
         * ========================= */ 
        'nome',
        'raca',
        'classe',
        'subclasse',
        'nivel',
        'experiencia',
        'atributo_principal',
        'bonus_proficiencia',
        'alinhamento',
        'origem_cultural',
        'titulo_reputacao',
        'idade',
        'genero',
        'altura',
        'peso',
        'aparencia',

        /* =========================
         * ATRIBUTOS
         * ========================= */
        'forca',
        'destreza',
        'constituicao',
        'inteligencia',
        'sabedoria',
        'carisma',
        'pontos_vida_max',
        'pontos_vida_atual',
        'classe_armadura',
        'iniciativa',
        'velocidade',
        'condicoes_atuais',

        /* =========================
         * HABILIDADES E MAGIAS
         * ========================= */
        'habilidades_passivas',
        'habilidades_ativas',
        'magias_conhecidas',
        'magias_preparadas',
        'slots_magia',
        'atributo_conjurador',
        'cd_magia',
        'recursos_descanso',
        'habilidade_assinatura',
        'talentos_proficiências',

        /* =========================
         * INVENTÁRIO
         * ========================= */
        'equipamentos_basicos',
        'itens_utilizaveis',
        'itens_chave',
        'itens_maldicao',
        'moedas',
        'peso_carga',
        'recursos',

        /* =========================
         * COMBATE
         * ========================= */
        'acao_principal',
        'acao_bonus',
        'reacao',
        'ataques_magias',
        'tipos_dano',
        'resistencias',
        'fraquezas',
        'testes_resistencia',

        /* =========================
         * PERSONALIDADE
         * ========================= */
        'motivacoes',
        'objetivo_curto',
        'objetivo_longo',
        'crenca_limitante',
        'linha_moral',
        'medos_fraquezas',
        'traços_personalidade',
        'ideais',
        'vinculos',
        'defeitos',

        /* =========================
         * HISTÓRIA
         * ========================= */
        'background',
        'eventos_marcantes',
        'conexoes',
        'segredos',

        /* =========================
         * NOTAS FINAIS
         * ========================= */
        'frases_efeito',
    ];
}

)
User.php
(
    <?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];
}

)
AppServiceProvider.php
(
    <?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\DB;
use App\Models\Criatura;
use App\Models\Equipamento;
use App\Models\Personagem;
use App\Models\Magia;
use App\Models\Habilidade;
use App\Models\Cenario;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Compartilha dados do painel de resumo com a view específica
        View::composer('pagina de biblioteca/partes/resumo', function ($view) {
            // Contagens por entidade
            $counts = [
                'personagens' => Personagem::count(),
                'equipamentos' => Equipamento::count(),
                'magias' => Magia::count(),
                'criaturas' => Criatura::count(),
                'habilidades' => Habilidade::count(),
                'cenarios' => Cenario::count(),
            ];

            $totalItems = array_sum($counts);

            // Percentual simples: proporção de itens com imagem
            $withImage = Personagem::whereNotNull('imagem_valor')->count()
                + Equipamento::whereNotNull('imagem_valor')->count()
                + Magia::whereNotNull('imagem_valor')->count()
                + Criatura::whereNotNull('imagem_valor')->count()
                + Habilidade::whereNotNull('imagem_valor')->count()
                + Cenario::whereNotNull('imagem_valor')->count();

            $completion = $totalItems ? (int) round(($withImage / $totalItems) * 100) : 0;

            // Alertas (exemplos práticos)
            $alerts = [];
            $alerts[] = [
                'title' => 'Criaturas sem imagem',
                'count' => Criatura::whereNull('imagem_valor')->orWhere('imagem_valor', '')->count(),
                'type' => 'yellow'
            ];

            $alerts[] = [
                'title' => 'Itens sem CR definido',
                'count' => Criatura::whereNull('classe_desafio')->orWhere('classe_desafio', '')->count()
                    + Habilidade::whereNull('classe_desafio')->orWhere('classe_desafio', '')->count(),
                'type' => 'red'
            ];

            $alerts[] = [
                'title' => 'Magias sem descrição',
                'count' => Magia::whereNull('efeito_principal')->orWhere('efeito_principal', '')->count(),
                'type' => 'purple'
            ];

            // Atividades recentes: unir últimos eventos de criação/edição
            $events = collect();
            $models = [
                ['model' => Personagem::class, 'label' => 'Personagem'],
                ['model' => Equipamento::class, 'label' => 'Equipamento'],
                ['model' => Magia::class, 'label' => 'Magia'],
                ['model' => Criatura::class, 'label' => 'Criatura'],
                ['model' => Habilidade::class, 'label' => 'Habilidade'],
                ['model' => Cenario::class, 'label' => 'Cenario'],
            ];

            foreach ($models as $m) {
                $rows = $m['model']::select('id', 'nome', 'created_at', 'updated_at')
                    ->orderBy('updated_at', 'desc')
                    ->limit(5)
                    ->get();

                foreach ($rows as $r) {
                    $time = $r->updated_at && $r->updated_at->gt($r->created_at) ? $r->updated_at : $r->created_at;
                    $action = $r->updated_at && $r->updated_at->gt($r->created_at) ? 'editado' : 'criado';
                    $events->push([
                        'type' => $m['label'],
                        'name' => $r->nome ?? ($m['label'] . ' #' . $r->id),
                        'action' => $action,
                        'time' => $time,
                    ]);
                }
            }

            $sorted = $events->sortByDesc('time')->values()->take(5);

            $view->with('resumoData', [
                'counts' => $counts,
                'total_items' => $totalItems,
                'completion' => $completion,
                'alerts' => $alerts,
                'activities' => $sorted,
            ]);
        });
    }
}

)
2025_07_01_215017_create_equipamentos_table.php
(
    <?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('equipamentos', function (Blueprint $table) {
            $table->id();

            /* =========================
             * IMAGEM
             * ========================= */
            // upload | link (controle de formulário)
            $table->enum('tipo_imagem', ['upload', 'link'])->nullable();

            // arquivo = upload | url = link externo
            $table->enum('imagem_tipo', ['arquivo', 'url'])->nullable();
            $table->text('imagem_valor')->nullable();


            /* =========================
             * IDENTIFICAÇÃO
             * ========================= */ 
            $table->string('nome');
            $table->string('categoria')->nullable();
            $table->string('tipo_uso')->nullable();
            $table->string('classe_necessaria')->nullable();
            $table->string('raridade')->nullable();
            $table->integer('nivel_recomendado')->nullable();
            $table->string('tier_campanha')->nullable();

            /* =========================
             * REQUISITOS E ATRIBUTOS
             * ========================= */
            $table->text('requisitos')->nullable();
            $table->text('bonus')->nullable();
            $table->text('condicao_bonus')->nullable();
            $table->string('limite_bonus')->nullable();
            $table->decimal('peso', 8, 2)->nullable();

            /* =========================
             * ESTADO DO ITEM
             * ========================= */
            $table->string('estado_item')->nullable();
            $table->integer('durabilidade_max')->nullable();
            $table->integer('durabilidade_atual')->nullable();
            $table->text('consequencia_quebra')->nullable();

            /* =========================
             * HABILIDADES
             * ========================= */
            $table->text('habilidades_passivas')->nullable();
            $table->text('habilidades_ativas')->nullable();
            $table->text('custo_ativacao')->nullable();
            $table->string('recarga')->nullable();
            $table->string('acao_combate')->nullable();
            $table->string('afinidade_elemental')->nullable();
            $table->text('encantamentos')->nullable();

            /* =========================
             * RISCOS E CUSTOS
             * ========================= */
            $table->text('efeitos_colaterais')->nullable();
            $table->text('atencao_indesejada')->nullable();
            $table->text('preco_narrativo')->nullable();

            /* =========================
             * VÍNCULO COM O PORTADOR
             * ========================= */
            $table->string('escolha_portador')->nullable();
            $table->text('reacao_emocional')->nullable();
            $table->text('progressao')->nullable();

            /* =========================
             * HISTÓRIA E ORIGEM
             * ========================= */
            $table->text('historia')->nullable();
            $table->string('local_origem')->nullable();
            $table->text('curiosidades')->nullable();
            $table->text('conexoes')->nullable();

            /* =========================
             * ECONOMIA E EVOLUÇÃO
             * ========================= */
            $table->decimal('preco', 10, 2)->nullable();
            $table->text('restricao_uso')->nullable();
            $table->text('evolucoes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('equipamentos');
    }
};

)
2025_07_01_215035_create_criaturas_table.php
(
    <?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('criaturas', function (Blueprint $table) {
            $table->id();

            /* =========================
             * IMAGEM
             * ========================= */
            $table->enum('imagem_tipo', ['arquivo', 'url'])->nullable();
            $table->text('imagem_valor')->nullable();

            /* =========================
             * IDENTIFICAÇÃO
             * ========================= */
            $table->string('nome');
            $table->string('tipo')->nullable();
            $table->string('subtipo')->nullable();
            $table->string('alinhamento')->nullable();
            $table->string('classe_desafio')->nullable();
            $table->string('categoria_perigo')->nullable();

            /* =========================
             * CARACTERÍSTICAS FÍSICAS
             * ========================= */
            $table->string('tamanho')->nullable();
            $table->string('velocidade')->nullable();
            $table->string('peso_altura')->nullable();
            $table->text('aparencia')->nullable();
            $table->text('presenca_ambiental')->nullable();
            $table->string('localizacao_preferida')->nullable();

            /* =========================
             * ATRIBUTOS
             * ========================= */
            $table->integer('for')->nullable();
            $table->integer('des')->nullable();
            $table->integer('con')->nullable();
            $table->integer('int')->nullable();
            $table->integer('sab')->nullable();
            $table->integer('car')->nullable();

            /* =========================
             * MECÂNICAS GERAIS
             * ========================= */
            $table->string('iniciativa')->nullable();
            $table->text('sentidos')->nullable();
            $table->string('percepcao_passiva')->nullable();
            $table->string('idiomas')->nullable();
            $table->text('forma_comunicacao')->nullable();

            /* =========================
             * RESISTÊNCIAS E PERÍCIAS
             * ========================= */
            $table->text('resistencias')->nullable();
            $table->text('imunidades')->nullable();
            $table->text('vulnerabilidades')->nullable();
            $table->string('testes_resistencia')->nullable();
            $table->text('pericias')->nullable();

            /* =========================
             * COMPORTAMENTO E LORE
             * ========================= */
            $table->text('origem')->nullable();
            $table->text('motivacoes')->nullable();
            $table->text('habito_social')->nullable();
            $table->text('impacto_mundo')->nullable();

            /* =========================
             * AÇÕES
             * ========================= */
            $table->text('ataques_comuns')->nullable();
            $table->text('acoes_especiais')->nullable();
            $table->text('acoes_lendarias')->nullable();

            /* =========================
             * RECOMPENSAS
             * ========================= */
            $table->text('tesouro')->nullable();
            $table->text('conhecimento_obtido')->nullable();
            $table->text('beneficios_temporarios')->nullable();

            /* =========================
             * NOTAS FINAIS
             * ========================= */
            $table->text('notas_opcionais')->nullable();
            $table->text('evolucao')->nullable();
            $table->text('impacto_ambiente')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('criaturas');
    }
};

)
2025_07_01_215111_create_personagens_table.php
(
    <?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('personagens', function (Blueprint $table) {
            $table->id();

            /* =========================
             * IMAGEM
             * ========================= */
            // upload | link (controle de formulário)
            $table->enum('tipo_imagem', ['upload', 'link'])->nullable();

            // arquivo = upload | url = link externo
            $table->enum('imagem_tipo', ['arquivo', 'url'])->nullable();
            $table->text('imagem_valor')->nullable();


            /* =========================
             * IDENTIFICAÇÃO
             * ========================= */
            $table->string('nome');
            $table->string('raca')->nullable();
            $table->string('classe')->nullable();
            $table->string('subclasse')->nullable();
            $table->integer('nivel')->nullable();
            $table->integer('experiencia')->nullable();
            $table->string('atributo_principal')->nullable();
            $table->integer('bonus_proficiencia')->nullable();
            $table->string('alinhamento')->nullable();
            $table->string('origem_cultural')->nullable();
            $table->string('titulo_reputacao')->nullable();
            $table->integer('idade')->nullable();
            $table->string('genero')->nullable();
            $table->string('altura')->nullable();
            $table->string('peso')->nullable();
            $table->text('aparencia')->nullable();

            /* =========================
             * ATRIBUTOS
             * ========================= */
            $table->integer('forca')->nullable();
            $table->integer('destreza')->nullable();
            $table->integer('constituicao')->nullable();
            $table->integer('inteligencia')->nullable();
            $table->integer('sabedoria')->nullable();
            $table->integer('carisma')->nullable();
            $table->integer('pontos_vida_max')->nullable();
            $table->integer('pontos_vida_atual')->nullable();
            $table->integer('classe_armadura')->nullable();
            $table->integer('iniciativa')->nullable();
            $table->string('velocidade')->nullable();
            $table->text('condicoes_atuais')->nullable();

            /* =========================
             * HABILIDADES E MAGIAS
             * ========================= */
            $table->text('habilidades_passivas')->nullable();
            $table->text('habilidades_ativas')->nullable();
            $table->text('magias_conhecidas')->nullable();
            $table->text('magias_preparadas')->nullable();
            $table->text('slots_magia')->nullable();
            $table->string('atributo_conjurador')->nullable();
            $table->integer('cd_magia')->nullable();
            $table->text('recursos_descanso')->nullable();
            $table->string('habilidade_assinatura')->nullable();
            $table->text('talentos_proficiências')->nullable();

            /* =========================
             * INVENTÁRIO
             * ========================= */
            $table->text('equipamentos_basicos')->nullable();
            $table->text('itens_utilizaveis')->nullable();
            $table->text('itens_chave')->nullable();
            $table->text('itens_maldicao')->nullable();
            $table->text('moedas')->nullable();
            $table->decimal('peso_carga', 8, 2)->nullable();
            $table->text('recursos')->nullable();

            /* =========================
             * COMBATE
             * ========================= */
            $table->text('acao_principal')->nullable();
            $table->text('acao_bonus')->nullable();
            $table->text('reacao')->nullable();
            $table->text('ataques_magias')->nullable();
            $table->text('tipos_dano')->nullable();
            $table->text('resistencias')->nullable();
            $table->text('fraquezas')->nullable();
            $table->text('testes_resistencia')->nullable();

            /* =========================
             * PERSONALIDADE
             * ========================= */
            $table->text('motivacoes')->nullable();
            $table->text('objetivo_curto')->nullable();
            $table->text('objetivo_longo')->nullable();
            $table->text('crenca_limitante')->nullable();
            $table->string('linha_moral')->nullable();
            $table->text('medos_fraquezas')->nullable();
            $table->text('traços_personalidade')->nullable();
            $table->text('ideais')->nullable();
            $table->text('vinculos')->nullable();
            $table->text('defeitos')->nullable();

            /* =========================
             * HISTÓRIA
             * ========================= */
            $table->text('background')->nullable();
            $table->text('eventos_marcantes')->nullable();
            $table->text('conexoes')->nullable();
            $table->text('segredos')->nullable();

            /* =========================
             * NOTAS FINAIS
             * ========================= */
            $table->text('frases_efeito')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('personagens');
    }
};

)
2025_07_01_221812_create_cenarios_table.php
(
    <?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cenarios', function (Blueprint $table) {
            $table->id();

            /* =========================
             * IMAGEM
             * ========================= */
            // upload | link (controle do formulário)
            $table->enum('tipo_imagem', ['upload', 'link'])->nullable();

            // arquivo = upload | url = link externo
            $table->enum('imagem_tipo', ['arquivo', 'url'])->nullable();
            $table->text('imagem_valor')->nullable();

            /* =========================
             * IDENTIFICAÇÃO
             * ========================= */
            $table->string('nome');
            $table->string('tipo')->nullable();
            $table->string('ambientacao')->nullable();
            $table->string('periodo_temporal')->nullable();

            /* =========================
             * GEOGRAFIA E AMBIENTE
             * ========================= */
            $table->text('descricao_fisica')->nullable();
            $table->string('clima')->nullable();
            $table->text('recursos_naturais')->nullable();
            $table->text('locais_importantes')->nullable();

            /* =========================
             * POPULAÇÃO E CULTURA
             * ========================= */
            $table->text('racas_especies')->nullable();
            $table->text('sociedade')->nullable();
            $table->text('crencas_religiao')->nullable();
            $table->text('linguas_costumes')->nullable();

            /* =========================
             * HISTÓRIA E POLÍTICA
             * ========================= */
            $table->text('eventos_importantes')->nullable();
            $table->text('conflitos_atuais')->nullable();
            $table->text('lideres_personagens')->nullable();
            $table->text('aliancas_inimizades')->nullable();

            /* =========================
             * MAGIA E TECNOLOGIA
             * ========================= */
            $table->string('nivel_tecnologico')->nullable();
            $table->string('presenca_magia')->nullable();
            $table->text('instituicoes_magicas_cientificas')->nullable();

            /* =========================
             * AMEAÇAS E DESAFIOS
             * ========================= */
            $table->text('inimigos_comuns')->nullable();
            $table->text('perigos_naturais')->nullable();
            $table->text('conflitos_internos')->nullable();
            $table->text('misterios_segredos')->nullable();

            /* =========================
             * EXPLORAÇÃO E INTERAÇÃO
             * ========================= */
            $table->text('locais_aventuras')->nullable();
            $table->text('npcs_importantes')->nullable();
            $table->text('recursos_jogadores')->nullable();
            $table->text('recompensas_tesouros')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cenarios');
    }
};

)
2025_07_01_221838_create_magias_table.php
(
    <?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('magias', function (Blueprint $table) {
            $table->id();

            /* =========================
             * IMAGEM
             * ========================= */
            // upload | link (controle de formulário)
            $table->enum('tipo_imagem', ['upload', 'link'])->nullable();

            // arquivo = upload | url = link externo
            $table->enum('imagem_tipo', ['arquivo', 'url'])->nullable();
            $table->text('imagem_valor')->nullable();


            /* =========================
             * IDENTIFICAÇÃO
             * ========================= */
            $table->string('nome');
            $table->string('escola')->nullable();
            $table->integer('nivel')->nullable();
            $table->string('classe_usuario')->nullable();
            $table->string('origem_magia')->nullable();
            $table->string('escala_magia')->nullable();

            /* =========================
             * CONJURAÇÃO
             * ========================= */
            $table->string('acao_conjuracao')->nullable();
            $table->string('custo_conjuracao')->nullable();
            $table->boolean('ritual')->default(false);

            /* =========================
             * COMPONENTES
             * ========================= */
            $table->boolean('verbal')->default(false);
            $table->boolean('somatico')->default(false);
            $table->text('material')->nullable();

            /* =========================
             * EFEITOS
             * ========================= */
            $table->string('alvo')->nullable();
            $table->string('area_efeito')->nullable();
            $table->string('duracao')->nullable();
            $table->string('tipo_efeito')->nullable();
            $table->text('efeito_principal')->nullable();

            /* =========================
             * RESISTÊNCIAS E LIMITES
             * ========================= */
            $table->text('resistencia')->nullable();
            $table->string('limites_uso')->nullable();
            $table->string('interrupcoes')->nullable();

            /* =========================
             * RISCOS E CONSEQUÊNCIAS
             * ========================= */
            $table->text('falha_critica')->nullable();
            $table->text('custo_narrativo')->nullable();
            $table->text('rastro_magico')->nullable();

            /* =========================
             * EVOLUÇÃO E VÍNCULO
             * ========================= */
            $table->text('aprimoramento')->nullable();
            $table->text('vinculo')->nullable();
            $table->text('variacoes_regionais')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('magias');
    }
};

)
2025_07_01_221915_create_habilidades_table.php
(
    <?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('habilidades', function (Blueprint $table) {
            $table->id();

            /* =========================
             * IMAGEM
             * ========================= */
            // upload | link (controle de formulário)
            $table->enum('tipo_imagem', ['upload', 'link'])->nullable();

            // arquivo = upload | url = link externo
            $table->enum('imagem_tipo', ['arquivo', 'url'])->nullable();
            $table->text('imagem_valor')->nullable();


            /* =========================
             * IDENTIFICAÇÃO
             * ========================= */
            $table->string('nome');
            $table->string('tipo')->nullable();
            $table->string('subtipo')->nullable();
            $table->string('alinhamento')->nullable();
            $table->string('classe_desafio')->nullable();
            $table->string('categoria_perigo')->nullable();

            /* =========================
             * FÍSICO
             * ========================= */
            $table->string('tamanho')->nullable();
            $table->string('velocidade')->nullable();
            $table->string('peso_altura')->nullable();
            $table->text('aparencia')->nullable();
            $table->text('presenca_ambiental')->nullable();
            $table->string('localizacao_preferida')->nullable();

            /* =========================
             * ATRIBUTOS
             * ========================= */
            $table->integer('for')->nullable();
            $table->integer('des')->nullable();
            $table->integer('con')->nullable();
            $table->integer('int')->nullable();
            $table->integer('sab')->nullable();
            $table->integer('car')->nullable();

            /* =========================
             * MECÂNICAS
             * ========================= */
            $table->integer('iniciativa')->nullable();
            $table->text('sentidos')->nullable();
            $table->integer('percepcao_passiva')->nullable();
            $table->string('idiomas')->nullable();
            $table->string('forma_comunicacao')->nullable();

            /* =========================
             * RESISTÊNCIAS
             * ========================= */
            $table->text('resistencias')->nullable();
            $table->text('imunidades')->nullable();
            $table->text('vulnerabilidades')->nullable();
            $table->text('testes_resistencia')->nullable();
            $table->text('pericias')->nullable();

            /* =========================
             * COMPORTAMENTO
             * ========================= */
            $table->string('origem')->nullable();
            $table->text('motivacoes')->nullable();
            $table->string('habito_social')->nullable();
            $table->text('impacto_mundo')->nullable();

            /* =========================
             * AÇÕES
             * ========================= */
            $table->text('ataques_comuns')->nullable();
            $table->text('acoes_especiais')->nullable();
            $table->text('acoes_lendarias')->nullable();

            /* =========================
             * RECOMPENSAS
             * ========================= */
            $table->text('tesouro')->nullable();
            $table->text('conhecimento_obtido')->nullable();
            $table->text('beneficios_temporarios')->nullable();

            /* =========================
             * NOTAS
             * ========================= */
            $table->text('notas_opcionais')->nullable();
            $table->text('evolucao')->nullable();
            $table->text('impacto_ambiente')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('habilidades');
    }
};

)
2026_01_31_000000_create_chat_messages_table.php
(
    <?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {
        Schema::create('chat_messages', function (Blueprint $table) {
            $table->id();

            $table->string('author_name');
            $table->unsignedBigInteger('author_id')->nullable();

            $table->enum('role', ['player', 'gm', 'system'])->default('player');
            $table->enum('type', ['text', 'dice', 'ficha', 'image'])->default('text');

            $table->text('content')->nullable();
            $table->string('image_path')->nullable();
            $table->string('session_id')->nullable();

            $table->timestamps();

            $table->foreign('author_id')->references('id')->on('users')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chat_messages');
    }
};

)
layout_mestre_formulario_create.css
(
    /* Reset básico */
* { margin: 0; padding: 0; box-sizing: border-box; }

/* Wrapper principal */
.biblioteca-wrapper { display: block; width: 100vw; min-height: 100vh; overflow: hidden; /* Impede scroll geral da página; cada painel terá seu próprio scroll */ }

/* Painéis base */
.painel { height: 100vh; }

/* Painel esquerdo */
.panel-menu { width: 20%; position: fixed; left: 0; top: 0; bottom: 0; background: linear-gradient(180deg, #0b0f14 0%, #0e131a 100%); color: #e5e7eb; overflow-y: auto; padding: 24px 20px; border-right: 1px solid rgba(255, 255, 255, 0.06); }

/* Centro - 60% */
.panel-form { /* painel central fixo entre os painéis esquerdo e direito */ position: fixed; left: 20%; right: 20%; top: 0; bottom: 0; width: auto; /* calculado pelos offsets left/right */ overflow-y: auto; /* rolagem interna do formulário */ padding: 20px 28px; background-color: #f5f5f5; z-index: 500; /* abaixo dos painéis laterais que ficam acima quando necessário */ }

/* Direita - 20% */
.panel-contexto { position: fixed; right: 0; top: 0; bottom: 0; width: 20%; background: var(--bg-panel, #141f33); border-left: 1px solid rgba(255, 255, 255, 0.08); display: flex; flex-direction: column; overflow: hidden; z-index: 1100; font-family: "Segoe UI", system-ui, sans-serif; color: var(--text); }

)
layout_mestre_formulario_edit.css
(
    /* Reset básico */
* { margin: 0; padding: 0; box-sizing: border-box; }

/* Wrapper principal */
.biblioteca-wrapper { display: block; width: 100vw; min-height: 100vh; overflow: hidden; /* Impede scroll geral da página; cada painel terá seu próprio scroll */ }

/* Painéis base */
.painel { height: 100vh; }

/* Painel esquerdo */
.panel-menu { width: 20%; position: fixed; left: 0; top: 0; bottom: 0; background: linear-gradient(180deg, #0b0f14 0%, #0e131a 100%); color: #e5e7eb; overflow-y: auto; padding: 24px 20px; border-right: 1px solid rgba(255, 255, 255, 0.06); }

/* Centro - 60% */
.panel-form { /* painel central fixo entre os painéis esquerdo e direito */ position: fixed; left: 20%; right: 20%; top: 0; bottom: 0; width: auto; /* calculado pelos offsets left/right */ overflow-y: auto; /* rolagem interna do formulário */ padding: 20px 28px; background-color: #f5f5f5; z-index: 500; /* abaixo dos painéis laterais que ficam acima quando necessário */ }

/* Direita - 20% */
.panel-contexto { position: fixed; right: 0; top: 0; bottom: 0; width: 20%; background: var(--bg-panel, #141f33); border-left: 1px solid rgba(255, 255, 255, 0.08); display: flex; flex-direction: column; overflow: hidden; z-index: 1100; font-family: "Segoe UI", system-ui, sans-serif; color: var(--text); }

.panel-show { width: 100%; height: 100%; background: linear-gradient(180deg, #fbf9f4 0%, #f5f3f0 100%); padding: 30px 40px; overflow-y: auto; overflow-x: hidden; font-family: Arial, sans-serif; display: flex; flex-direction: column; box-sizing: border-box; }

)
layout_mestre_formulario_list.css
(
    /* Reset básico */
* { margin: 0; padding: 0; box-sizing: border-box; }

/* Wrapper principal */
.biblioteca-wrapper { display: block; width: 100vw; min-height: 100vh; overflow: hidden; /* Impede scroll geral da página; cada painel terá seu próprio scroll */ }

/* Painéis base */
.painel { height: 100vh; }

/* Painel esquerdo */
.panel-menu { width: 20%; position: fixed; left: 0; top: 0; bottom: 0; background: linear-gradient(180deg, #0b0f14 0%, #0e131a 100%); color: #e5e7eb; overflow-y: auto; padding: 24px 20px; border-right: 1px solid rgba(255, 255, 255, 0.06); }

/* Centro - 60% */
.panel-form { /* painel central fixo entre os painéis esquerdo e direito */ position: fixed; left: 20%; right: 20%; top: 0; bottom: 0; width: auto; /* calculado pelos offsets left/right */ overflow-y: auto; /* rolagem interna do formulário */ padding: 20px 28px; background-color: #f5f5f5; z-index: 500; /* abaixo dos painéis laterais que ficam acima quando necessário */ }

/* Painel direito - Bestiário */
.sidebar-direita { width: 20%; position: fixed; right: 0; top: 0; bottom: 0; overflow-y: auto; padding: 24px 20px; border-left: 1px solid rgba(255, 255, 255, 0.06); z-index: 500; }

)
layout_mestre_formulario_show.css
(
    /* Reset básico */
* { margin: 0; padding: 0; box-sizing: border-box; }

/* Wrapper principal */
.biblioteca-wrapper { display: block; width: 100vw; min-height: 100vh; overflow: hidden; /* Impede scroll geral da página; cada painel terá seu próprio scroll */ }

/* Painéis base */
.painel { height: 100vh; }

/* Painel esquerdo */
.panel-menu { width: 20%; position: fixed; left: 0; top: 0; bottom: 0; background: linear-gradient(180deg, #0b0f14 0%, #0e131a 100%); color: #e5e7eb; overflow-y: auto; padding: 24px 20px; border-right: 1px solid rgba(255, 255, 255, 0.06); }

.panel-show { /* painel central fixo entre os painéis esquerdo e direito */ position: fixed; left: 20%; right: 20%; top: 0; bottom: 0; width: auto; /* calculado pelos offsets left/right */ background: linear-gradient(180deg, #fbf9f4 0%, #f5f3f0 100%); padding: 30px 40px; overflow-y: auto; overflow-x: hidden; font-family: Arial, sans-serif; display: flex; flex-direction: column; box-sizing: border-box; z-index: 500; /* fica abaixo dos painéis laterais */ }

)
painel_acoes_simples.css
(
    /* ==================== PAINEL DE AÇÕES SIMPLIFICADO ==================== */
.acoes-panel { display: flex; flex-direction: column; list-style: none; padding: 8px 0; margin: 0; height: 100%; overflow-y: auto; overflow-x: hidden; gap: 0; }

/* ==================== BOTÃO/ITEM ==================== */
.acao-btn { display: flex; align-items: center; gap: 10px; padding: 11px 12px; background: transparent; color: #e5ecf5; text-decoration: none; border: none; border-left: 3px solid transparent; cursor: pointer; transition: all 0.2s ease; font-size: 12px; text-align: left; font-family: "Segoe UI", system-ui, sans-serif; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }

.acao-btn:hover { background: rgba(255, 255, 255, 0.05); border-left-color: #06b6d4; padding-left: 10px; }

/* Ícone */
.acao-btn-icon { display: inline-block; font-size: 15px; min-width: 18px; text-align: center; flex-shrink: 0; }

/* Texto */
.acao-btn-text { flex: 1; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; font-size: 12px; }

/* ==================== DIVISOR ==================== */
.acoes-divisor { border: none; height: 1px; background: rgba(255, 255, 255, 0.08); margin: 6px 0; }

/* ==================== BOTÃO ESPECIAL - EXCLUSÃO ==================== */
.acao-excluir { border-left-color: transparent; }

.acao-excluir:hover { background: rgba(239, 68, 68, 0.1); border-left-color: #ef4444; color: #ef4444; }

/* ==================== BOTÃO ESPECIAL - CREATE ==================== */
.acao-create { border-left-color: transparent; font-weight: 500; }

.acao-create:hover { background: rgba(34, 197, 94, 0.1); border-left-color: #22c55e; color: #22c55e; }

/* ==================== BOTÃO ESPECIAL - UPDATE ==================== */
.acao-update { border-left-color: transparent; font-weight: 500; }

.acao-update:hover { background: rgba(59, 130, 246, 0.1); border-left-color: #3b82f6; color: #3b82f6; }

/* ==================== SCROLLBAR ==================== */
.acoes-panel::-webkit-scrollbar { width: 6px; }

.acoes-panel::-webkit-scrollbar-track { background: transparent; }

.acoes-panel::-webkit-scrollbar-thumb { background: rgba(255, 255, 255, 0.1); border-radius: 3px; }

.acoes-panel::-webkit-scrollbar-thumb:hover { background: rgba(255, 255, 255, 0.2); }

)
painel_acoes.css
(
    /* ==================== VARIÁVEIS ==================== */
:root { --bg-dark: #0a0e14; --bg-panel: #0d1419; --bg-soft: #151a22; --border-soft: rgba(255, 255, 255, 0.08); --text-main: #ffffff; --text-muted: #a0aec0; --accent-cyan: #06b6d4; --accent-blue: #3b82f6; --accent-red: #ef4444; }

/* ==================== PAINEL FLUTUANTE ==================== */
.painel-acoes { position: fixed; bottom: 20px; right: 20px; width: 320px; max-height: 500px; background: linear-gradient(135deg, var(--bg-panel) 0%, var(--bg-soft) 100%); border: 1px solid var(--border-soft); border-radius: 12px; box-shadow: 0 20px 40px rgba(0, 0, 0, 0.5); display: flex; flex-direction: column; font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif; z-index: 1000; transition: all 0.3s ease; will-change: transform; contain: layout style paint; }

.painel-acoes.minimized { max-height: 50px; width: 320px; }

/* ==================== HEADER ==================== */
.painel-header { display: flex; align-items: center; justify-content: space-between; padding: 14px 16px; border-bottom: 1px solid var(--border-soft); cursor: grab; user-select: none; will-change: cursor; }

.painel-header:active { cursor: grabbing; }

.painel-titulo { font-size: 14px; font-weight: 600; color: var(--text-main); letter-spacing: 0.5px; text-transform: uppercase; margin: 0; }

.painel-controls { display: flex; gap: 8px; }

.painel-btn-control { background: transparent; border: none; color: var(--text-muted); cursor: pointer; font-size: 16px; padding: 4px 6px; border-radius: 4px; transition: all 0.2s ease; }

.painel-btn-control:hover { background: rgba(255, 255, 255, 0.1); color: var(--accent-cyan); }

/* ==================== LISTA DE AÇÕES ==================== */
.acoes-lista { display: flex; flex-direction: column; gap: 0; overflow-y: auto; flex: 1; padding: 8px 0; max-height: 400px; }

/* Custom scrollbar */
.acoes-lista::-webkit-scrollbar { width: 6px; }

.acoes-lista::-webkit-scrollbar-track { background: transparent; }

.acoes-lista::-webkit-scrollbar-thumb { background: rgba(6, 182, 212, 0.2); border-radius: 3px; }

.acoes-lista::-webkit-scrollbar-thumb:hover { background: rgba(6, 182, 212, 0.4); }

/* ==================== ITEM/BOTÃO ==================== */
.acao-btn { display: flex; align-items: center; justify-content: space-between; padding: 12px 16px; background: transparent; color: var(--text-main); text-decoration: none; border: none; border-left: 3px solid transparent; cursor: pointer; transition: all 0.2s ease; font-size: 14px; text-align: left; }

.acao-btn:hover { background: rgba(255, 255, 255, 0.05); border-left-color: var(--accent-cyan); padding-left: 14px; }

.acao-btn-icon { display: inline-block; margin-right: 10px; font-size: 16px; min-width: 20px; }

.acao-btn-text { flex: 1; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }

.acao-badge { background: rgba(6, 182, 212, 0.2); color: var(--accent-cyan); padding: 2px 8px; border-radius: 4px; font-size: 12px; font-weight: 600; margin-left: auto; min-width: 24px; text-align: center; }

/* ==================== DIVISOR ==================== */
.acoes-divisor { border: none; height: 1px; background: var(--border-soft); margin: 4px 0; }

/* ==================== BOTÃO ESPECIAL - EXCLUSÃO ==================== */
.acao-excluir { border-left-color: transparent; }

.acao-excluir:hover { background: rgba(239, 68, 68, 0.1); border-left-color: var(--accent-red); }

.acao-excluir .acao-badge { background: rgba(239, 68, 68, 0.2); color: var(--accent-red); }

/* ==================== BOTÃO ESPECIAL - CREATE ==================== */
.acao-create { border-left-color: transparent; }

.acao-create:hover { background: rgba(34, 197, 94, 0.1); border-left-color: #22c55e; }

.acao-create .acao-badge { background: rgba(34, 197, 94, 0.2); color: #22c55e; }

/* ==================== BOTÃO ESPECIAL - UPDATE ==================== */
.acao-update { border-left-color: transparent; }

.acao-update:hover { background: rgba(59, 130, 246, 0.1); border-left-color: var(--accent-blue); }

.acao-update .acao-badge { background: rgba(59, 130, 246, 0.2); color: var(--accent-blue); }

/* ==================== BOTÃO ESPECIAL - PDF ==================== */
.acao-pdf { border-left-color: transparent; }

.acao-pdf:hover { background: rgba(249, 115, 22, 0.1); border-left-color: #f97316; }

.acao-pdf .acao-badge { background: rgba(249, 115, 22, 0.2); color: #f97316; }

/* ==================== FOOTER ==================== */
.painel-footer { padding: 10px 16px; border-top: 1px solid var(--border-soft); font-size: 12px; color: var(--text-muted); text-align: center; }

.painel-acoes.minimized .acoes-lista,
.painel-acoes.minimized .painel-footer { display: none; }

)
painel_bestiario_extras.css
(
    /* =====================================================  PAINEL DE SELEÇÃO - NOVO DESIGN
===================================================== */

.config-panel { display: none; width: 100%; height: 100%; padding: 0; background: transparent; border: none; box-shadow: none; }

.config-panel.active { display: flex; flex-direction: column; }

/* =====================================================  CONTAINER DE FILTROS
===================================================== */

.config-filters-container { display: flex; flex-direction: column; gap: 12px; padding: 22px 20px; height: 100%; }

.filters-header { display: flex; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 6px; }

.config-filters-title { text-align: center; font-size: 13px; font-weight: 600; letter-spacing: 0.22em; text-transform: uppercase; color: #a5b4fc; text-shadow: 0 0 12px rgba(99, 102, 241, 0.35); margin: 0; flex: 1; }

.filter-count { font-size: 12px; font-weight: 600; color: #a5b4fc; background: rgba(99, 102, 241, 0.15); padding: 4px 8px; border-radius: 4px; white-space: nowrap; }

/* =====================================================  LISTA (COM SCROLL)
===================================================== */

.config-filters-list { display: flex; flex-direction: column; gap: 10px; max-height: 280px; overflow-y: auto; padding-right: 6px; flex: 1; }

/* =====================================================  SCROLLBAR – PREMIUM DARK
===================================================== */

.config-filters-list::-webkit-scrollbar { width: 6px; }

.config-filters-list::-webkit-scrollbar-track { background: rgba(0, 0, 0, 0.4); border-radius: 10px; }

.config-filters-list::-webkit-scrollbar-thumb { background: linear-gradient(180deg, #4f46e5, #1e1b4b); border-radius: 10px; box-shadow: 0 0 10px rgba(99, 102, 241, 0.5); }

.config-filters-list::-webkit-scrollbar-thumb:hover { background: linear-gradient(180deg, #6366f1, #312e81); }

/* =====================================================  ITEM DE SELEÇÃO
===================================================== */

.config-filter-item { position: relative; display: flex; align-items: center; justify-content: space-between; padding: 12px 14px; border-radius: 10px; cursor: pointer; background: linear-gradient(90deg, rgba(79, 70, 229, 0.08), rgba(0, 0, 0, 0)); transition: background 0.2s ease, box-shadow 0.2s ease, transform 0.15s ease; border: 1px solid transparent; }

.config-filter-item:hover { background: linear-gradient(90deg, rgba(79, 70, 229, 0.18), rgba(0, 0, 0, 0)); box-shadow: inset 3px 0 0 rgba(99, 102, 241, 0.8); }

/* =====================================================  TEXTO DO ITEM
===================================================== */

.config-filter-item .filter-label { font-size: 14px; letter-spacing: 0.05em; color: #e5e7eb; flex: 1; }

/* =====================================================  CHECKBOX NATIVO (OCULTO)
===================================================== */

.config-filter-item input { display: none; }

/* =====================================================  CHECK PERSONALIZADO
===================================================== */

.config-filter-item .custom-check { width: 20px; height: 20px; border-radius: 6px; background: radial-gradient(circle at top, #0b1024, #03040a); border: 1px solid rgba(99, 102, 241, 0.45); box-shadow: inset 0 0 8px rgba(0, 0, 0, 0.85),   0 0 10px rgba(99, 102, 241, 0.18); position: relative; flex-shrink: 0; transition: background 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease; }

/* =====================================================  CHECK ATIVO
===================================================== */

.config-filter-item input:checked + .custom-check { background: radial-gradient(circle at top, #4f46e5, #1e1b4b); border-color: #818cf8; box-shadow: 0 0 14px rgba(129, 140, 248, 0.7),   inset 0 0 6px rgba(0, 0, 0, 0.7); }

/* =====================================================  ÍCONE DO CHECK
===================================================== */

.config-filter-item input:checked + .custom-check::after { content: "✦"; position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; font-size: 12px; color: #e0e7ff; text-shadow: 0 0 8px rgba(224, 231, 255, 0.8); }

/* Estilos adicionais para o modal */
.config-modal { background: linear-gradient(180deg, #070b17, #02040a) !important; border: 1px solid rgba(99, 102, 241, 0.2) !important; border-radius: 14px !important; overflow: hidden !important; }

)
painel_bestiario.css
(
    /* ==========================================================  VARIÁVEIS DE TEMA (RPG)  ========================================================== */

:root { --bg-main: #0f1218; --bg-panel: #161b22; --bg-card: #1e2430; --bg-highlight: #1a202c;
 --border-color: #2c3444;
 --primary: #4fa3ff; --secondary: #d4af37; /* dourado RPG */ --danger: #d9534f;
 --text-main: #e4e6eb; --text-muted: #9aa4b2;
 --radius: 10px; --radius-sm: 6px; }

/* ==========================================================  LAYOUT GERAL  ========================================================== */

.page-wrapper { display: flex; flex-direction: column; height: 100%; }

.page-content { flex: 1; padding: 30px; overflow-y: auto; }

.layout-com-sidebar { display: flex; gap: 30px; align-items: flex-start; }

.conteudo-principal { flex: 1; min-width: 0; }

/* ==========================================================  TÍTULOS  ========================================================== */

.page-title { font-size: 26px; font-weight: 600; margin-bottom: 20px; color: var(--secondary); }

.section-title { font-size: 18px; font-weight: 600; margin-bottom: 12px; color: var(--primary); }

/* ==========================================================  PAINÉIS BASE  ========================================================== */

.panel { background-color: var(--bg-panel); border: 1px solid var(--border-color); border-radius: var(--radius); padding: 18px; }

/* ==========================================================  SIDEBAR DIREITA — BESTIÁRIO  ========================================================== */

.sidebar-direita { width: 320px; min-width: 320px; display: flex; flex-direction: column; gap: 20px; background: linear-gradient(180deg, #141923 0%, #0f1218 100%); border-left: 1px solid var(--border-color); }

/* Header */
.bestiario-header { display: flex; flex-direction: column; gap: 4px; }

.bestiario-title { display: flex; align-items: center; justify-content: space-between; }

.bestiario-header span { font-size: 13px; color: var(--text-muted); }

/* Botão config */
.btn-config { background: none; border: none; color: var(--text-muted); font-size: 18px; cursor: pointer; transition: 0.2s; }

.btn-config:hover { color: var(--secondary); transform: rotate(25deg); }

/* ==========================================================  ESTATÍSTICAS  ========================================================== */

.bestiario-stats { background: linear-gradient(   135deg,   rgba(212, 175, 55, 0.15),   rgba(212, 175, 55, 0.04) ); border: 1px solid rgba(212, 175, 55, 0.35); display: flex; flex-direction: column; gap: 8px; }

.bestiario-stats strong { color: var(--secondary); }

/* ==========================================================  FILTROS  ========================================================== */

.bestiario-filtros { display: flex; flex-direction: column; gap: 12px; }

/* ==========================================================  FORMULÁRIOS  ========================================================== */

.form-group { display: flex; flex-direction: column; gap: 6px; }

.form-group input,
.form-group select { padding: 10px 12px; background-color: var(--bg-card); border: 1px solid var(--border-color); border-radius: var(--radius-sm); color: var(--text-main); }

.form-group input::placeholder { color: var(--text-muted); }

.form-group input:focus,
.form-group select:focus { border-color: var(--primary); outline: none; }

/* ==========================================================  BOTÕES  ========================================================== */

.btn { padding: 10px 14px; border-radius: var(--radius-sm); font-weight: 600; cursor: pointer; border: none; }

.btn-primary { background: var(--primary); color: #fff; }

/* ==========================================================  TEXTO AUXILIAR  ========================================================== */

.card-desc { font-size: 13px; color: var(--text-muted); }

/* ==========================================================  OVERLAY — PAINEL FLUTUANTE  ========================================================== */

/* Overlay */
.config-overlay { position: fixed; inset: 0; background: rgba(5, 8, 14, 0.75); backdrop-filter: blur(2px); z-index: 999; display: none; }

.config-overlay.active { display: block; }

.config-modal { position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 420px; max-height: 75vh; overflow: hidden; z-index: 1000; display: flex; flex-direction: column; }
/* ==========================================================  PAINEL DE CONFIGURAÇÃO (FLUTUANTE)  ========================================================== */

.config-panel { position: relative; width: 100%; height: 100%; padding: 0; background: transparent; border: none; box-shadow: none; z-index: auto; display: none; animation: none; }

.config-panel.active { display: flex; flex-direction: column; }

/* Cabeçalho */
.config-panel-header { display: flex; justify-content: space-between; align-items: center; }

.config-close { background: none; border: none; color: var(--text-muted); font-size: 18px; cursor: pointer; }

.config-close:hover { color: var(--danger); }

/* ==========================================================  GRUPOS (ACCORDION)  ========================================================== */

.config-group { margin-top: 14px; border-top: 1px dashed var(--border-color); padding-top: 10px; }

.config-group-title { background: none; border: none; width: 100%; text-align: left; font-weight: 600; color: var(--secondary); cursor: pointer; }

/* ==========================================================  LISTAS  ========================================================== */

.config-list { list-style: none; margin-top: 8px; display: flex; flex-direction: column; gap: 6px; }

.config-list.hidden { display: none; }

.config-list label { display: flex; gap: 8px; font-size: 13px; cursor: pointer; }

.config-list input[type="checkbox"] { accent-color: var(--secondary); }

/* Grid atributos */
.grid-atributos { display: grid; grid-template-columns: repeat(3, 1fr); }

/* ==========================================================  ANIMAÇÕES  ========================================================== */

@keyframes fadeScale { from {   opacity: 0;   transform: translate(-50%, -48%) scale(0.96); } to {   opacity: 1;   transform: translate(-50%, -50%) scale(1); } }

/* ==========================================================  RESPONSIVO  ========================================================== */

@media (max-width: 900px) { .layout-com-sidebar {   flex-direction: column; }
 .sidebar-direita {   width: 100%;   min-width: 100%;   border-left: none;   border-top: 1px solid var(--border-color); }
 .config-panel {   width: 92%; } }

)
painel_contexto.css
(
    .panel-contexto { position: fixed; right: 0; top: 0; bottom: 0; width: 20%; background: var(--bg-panel, #141f33); border-left: 1px solid rgba(255, 255, 255, 0.08); display: flex; flex-direction: column; overflow: hidden; z-index: 1100; font-family: "Segoe UI", system-ui, sans-serif; color: var(--text, #e5ecf5); }

/* Tabs */
.contexto-tabs { display: flex; border-bottom: 1px solid rgba(255, 255, 255, 0.08); background: var(--bg-toolbar, #0b1220); flex-shrink: 0; padding: 0; margin: 0; }

.contexto-tab { flex: 1; padding: 12px 10px; background: none; border: none; color: #94a3b8; font-size: 12px; cursor: pointer; transition: all 0.2s ease; white-space: nowrap; text-overflow: ellipsis; overflow: hidden; }

.contexto-tab:hover { background: rgba(255, 255, 255, 0.03); color: #e5e7eb; }

.contexto-tab.ativo { color: #ffffff; border-bottom: 2px solid #3b82f6; background: rgba(59, 130, 246, 0.08); }

/* Conteúdo */
.contexto-conteudo { flex: 1; overflow: hidden; display: flex; flex-direction: column; }

.contexto-painel { display: none; width: 100%; height: 100%; overflow-y: auto; overflow-x: hidden; }

.contexto-painel.ativo { display: flex; flex-direction: column; width: 100%; height: 100%; overflow-y: auto; overflow-x: hidden; }

)
painel_formulario_create.css
(
    /* ===============================  PAINEL DO FORMULÁRIO  =============================== */

/* TÍTULO */
.form-title { text-align: center; font-size: 26px; letter-spacing: 1px; margin-bottom: 40px; color: #2f3b4a; }

/* SEÇÕES */
.form-sections { list-style: none; padding: 0; margin: 0; }

.form-section { margin-bottom: 45px; }

.form-section h4 { text-align: center; font-size: 18px; color: #2f3b4a; margin-bottom: 25px; position: relative; }

.form-section h4::after { content: ""; display: block; height: 1px; background: #cfcfcf; margin-top: 12px; }

/* LINHAS */
.form-row { display: flex; align-items: center; margin-bottom: 14px; }

.form-row label { width: 240px; font-weight: bold; font-size: 14px; color: #333; }

/* INPUTS */
.form-row input,
.form-row textarea { flex: 1; padding: 10px 12px; border: 1px solid #cfcfcf; border-radius: 5px; font-size: 14px; }

.form-row textarea { min-height: 90px; resize: vertical; }

.form-row input:focus,
.form-row textarea:focus { outline: none; border-color: #6c8ae4; }

/* ATRIBUTOS */
/* ===============================  ATRIBUTOS (FOR, DES, CON...)  =============================== */

.atributos-row { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px 20px; margin-top: 15px; }

/* cada atributo */
.atributo { display: flex; align-items: center; justify-content: center; gap: 6px; }

/* label FOR, DES... */
.atributo label { font-size: 13px; font-weight: bold; color: #2f3b4a; width: 36px; text-align: right; }

/* sinal de igual */
.atributo span { font-weight: bold; color: #555; }

/* input numérico */
.atributo input { width: 60px; padding: 6px 8px; text-align: center; border: 1px solid #cfcfcf; border-radius: 4px; font-size: 14px; }

.atributo input:focus { outline: none; border-color: #6c8ae4; }

/* =======================  COMPARAÇÃO
======================= */

.compare-view { display: none; height: 100%; }

/* Cabeçalho */
.compare-header { display: flex; align-items: center; gap: 10px; margin-bottom: 12px; }

.compare-header h3 { font-size: 0.9em; color: var(--gold); margin: 0; }

/* Imagens lado a lado */
.compare-images { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; margin-bottom: 12px; }

.compare-images img { width: 100%; height: 140px; object-fit: cover; border-radius: 10px; border: 1px solid var(--border); background: var(--bg-card); }

/* "Tabela" de comparação */
.compare-table { display: flex; flex-direction: column; gap: 6px; }

/* Linha */
.compare-row { display: grid; grid-template-columns: 90px 1fr 1fr; gap: 6px; }

/* Células */
.compare-cell { background: var(--bg-card); border: 1px solid var(--border); border-radius: 6px; padding: 6px; font-size: 0.7em; line-height: 1.3; }

/* Coluna de rótulo */
.compare-cell.label { text-align: center; font-weight: 600; color: var(--gold); background: linear-gradient(180deg, #1b2c4d, #0e1624); }

/* Valores */
.compare-cell.value { color: var(--text); }

/* Compacto: reduz infos */
.reference-panel.compact .compare-cell.value { font-size: 0.65em; }

/* SELETOR DE IMAGEM */
.image-selector { flex-direction: column; }

.image-options { display: flex; gap: 20px; margin-top: 5px; }

.image-options label { font-size: 0.9rem; cursor: pointer; }

.image-upload,
.image-link { transition: all 0.3s ease; }

.hidden { display: none; }

)
painel_formulario_edit.css
(
    /* TÍTULO */
.form-title { text-align: center; font-size: 26px; letter-spacing: 1px; margin-bottom: 40px; color: #2f3b4a; }

/* SEÇÕES */
.form-sections { list-style: none; padding: 0; margin: 0; }

.form-section { margin-bottom: 45px; }

.form-section h4 { text-align: center; font-size: 18px; color: #2f3b4a; margin-bottom: 25px; position: relative; }

.form-section h4::after { content: ""; display: block; height: 1px; background: #cfcfcf; margin-top: 12px; }

/* LINHAS */
.form-row { display: flex; align-items: center; margin-bottom: 14px; }

.form-row label { width: 180px; font-weight: bold; font-size: 14px; color: #333; }

/* INPUTS */
.form-row input,
.form-row textarea { flex: 1; padding: 10px 12px; border: 1px solid #cfcfcf; border-radius: 5px; font-size: 14px; }

.form-row textarea { min-height: 90px; resize: vertical; }

.form-row input:focus,
.form-row textarea:focus { outline: none; border-color: #6c8ae4; }

/* ATRIBUTOS */
/* ===============================  ATRIBUTOS (FOR, DES, CON...)  =============================== */

.atributos-row { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px 20px; margin-top: 15px; }

/* cada atributo */
.atributo { display: flex; align-items: center; justify-content: center; gap: 6px; }

/* label FOR, DES... */
.atributo label { font-size: 13px; font-weight: bold; color: #2f3b4a; width: 36px; text-align: right; }

/* sinal de igual */
.atributo span { font-weight: bold; color: #555; }

/* input numérico */
.atributo input { width: 60px; padding: 6px 8px; text-align: center; border: 1px solid #cfcfcf; border-radius: 4px; font-size: 14px; }

.atributo input:focus { outline: none; border-color: #6c8ae4; }

/* =======================  COMPARAÇÃO
======================= */

.compare-view { display: none; height: 100%; }

/* Cabeçalho */
.compare-header { display: flex; align-items: center; gap: 10px; margin-bottom: 12px; }

.compare-header h3 { font-size: 0.9em; color: var(--gold); margin: 0; }

/* Imagens lado a lado */
.compare-images { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; margin-bottom: 12px; }

.compare-images img { width: 100%; height: 140px; object-fit: cover; border-radius: 10px; border: 1px solid var(--border); background: var(--bg-card); }

/* "Tabela" de comparação */
.compare-table { display: flex; flex-direction: column; gap: 6px; }

/* Linha */
.compare-row { display: grid; grid-template-columns: 90px 1fr 1fr; gap: 6px; }

/* Células */
.compare-cell { background: var(--bg-card); border: 1px solid var(--border); border-radius: 6px; padding: 6px; font-size: 0.7em; line-height: 1.3; }

/* Coluna de rótulo */
.compare-cell.label { text-align: center; font-weight: 600; color: var(--gold); background: linear-gradient(180deg, #1b2c4d, #0e1624); }

/* Valores */
.compare-cell.value { color: var(--text); }

/* Compacto: reduz infos */
.reference-panel.compact .compare-cell.value { font-size: 0.65em; }

/* SELETOR DE IMAGEM */
.image-selector { flex-direction: column; }

.image-options { display: flex; gap: 20px; margin-top: 5px; }

.image-options label { font-size: 0.9rem; cursor: pointer; }

.image-upload,
.image-link { transition: all 0.3s ease; }

.hidden { display: none; }

)
painel_formulario_list.css
(
    /* =====================================================  RESET GLOBAL DO PAINEL (INTEGRAÇÃO TOTAL À PÁGINA)  ===================================================== */

.panel-list { all: unset; display: block; width: 100%; margin-top: 0; /* Override base .panel to remove extra padding/border on center column */ padding: 0 !important; border: none !important; border-radius: 0 !important; }

/* hide the extra title so the table header sits at the very top of the center column */
.panel-list .form-title { display: none; margin: 0; padding: 0; height: 0; overflow: hidden; }

/* =====================================================  WRAPPER DA TABELA (SCROLL HORIZONTAL CONTROLADO)  ===================================================== */

.table-wrapper { width: 100%; overflow-x: auto; overflow-y: hidden; }

/* Ensure the table stretches to the edges of the center column */
.panel-list .table-wrapper { margin: 0; padding: 0; }

.panel-list .excel-table { margin: 0; border-radius: 0; }

/* Force center grid cell (aside) to have no extra inner padding */
.biblioteca-wrapper > aside.panel-list { padding: 0 !important; }

/* =====================================================  TABELA BASE (ESTILO SISTEMA / ADMIN AAA)  ===================================================== */

.excel-table { width: 100%; border-collapse: collapse; min-width: 720px;
 font-size: 14px; line-height: 1.4;
 color: #e5e7eb;
 background-color: #020617; }

/* =====================================================  CABEÇALHO  ===================================================== */

.excel-table thead { background: linear-gradient(180deg, #0f172a, #020617); }

.excel-table th { padding: 14px 18px;
 text-align: left; white-space: nowrap;
 font-size: 11px; font-weight: 700; letter-spacing: 0.12em; text-transform: uppercase;
 color: #c7d2fe;
 border-bottom: 1px solid rgba(255, 255, 255, 0.08); }

/* =====================================================  CÉLULAS  ===================================================== */

.excel-table td { padding: 14px 18px;
 white-space: nowrap; vertical-align: middle;
 border-bottom: 1px solid rgba(255, 255, 255, 0.04); }

/* =====================================================  LINHAS  ===================================================== */

.excel-table tbody tr { transition: background-color 0.2s ease, box-shadow 0.2s ease; }

.excel-table tbody tr:hover { background: linear-gradient(   90deg,   rgba(59, 130, 246, 0.14),   rgba(0, 0, 0, 0) );
 box-shadow: inset 4px 0 0 #3b82f6; }

/* =====================================================  COLUNA DE AÇÕES  ===================================================== */

.col-acoes { width: 260px; text-align: center; }

.acoes { text-align: center; }

/* =====================================================  AÇÕES HORIZONTAIS  ===================================================== */

.acoes-horizontais { display: inline-flex; gap: 10px; align-items: center; justify-content: center; }

/* =====================================================  BOTÕES – BASE  ===================================================== */

.btn-acao { padding: 7px 14px;
 font-size: 13px; font-weight: 600;
 border-radius: 6px; border: none; cursor: pointer;
 color: #ffffff; letter-spacing: 0.03em;
 display: inline-flex; align-items: center; justify-content: center;
 transition: transform 0.12s ease, box-shadow 0.12s ease, background 0.12s ease,   opacity 0.12s ease; }

.btn-acao:active { transform: translateY(1px); }

.btn-acao:focus-visible { outline: 2px solid #60a5fa; outline-offset: 2px; }

/* =====================================================  BOTÃO – VISUALIZAR  ===================================================== */

.btn-mostrar { background: linear-gradient(180deg, #475569, #1e293b); }

.btn-mostrar:hover { background: linear-gradient(180deg, #64748b, #334155); }

/* =====================================================  BOTÃO – EDITAR  ===================================================== */

.btn-editar { background: linear-gradient(180deg, #2563eb, #1e40af);
 box-shadow: 0 6px 18px rgba(37, 99, 235, 0.35); }

.btn-editar:hover { background: linear-gradient(180deg, #3b82f6, #1d4ed8); }

/* =====================================================  BOTÃO – EXCLUIR  ===================================================== */

.btn-excluir { background: linear-gradient(180deg, #b91c1c, #7f1d1d);
 box-shadow: 0 6px 18px rgba(185, 28, 28, 0.4); }

.btn-excluir:hover { background: linear-gradient(180deg, #dc2626, #991b1b); }

/* =====================================================  ESTADO VAZIO  ===================================================== */

.empty { padding: 60px 24px;
 text-align: center;
 font-size: 14px; font-style: italic; color: #94a3b8;
 background: radial-gradient(   circle at center,   rgba(255, 255, 255, 0.06),   transparent 70% ); }

/* =====================================================  LINKS DENTRO DO EMPTY  ===================================================== */

.empty a { color: #60a5fa; font-weight: 600; text-decoration: underline; }

.empty a:hover { color: #93c5fd; }

)
painel_formulario_pdf.css
(
    
)
painel_formulario_show.css
(
    /* ===============================  SEÇÃO DE IMAGEM  =============================== */

.show-image-header { position: relative; width: 100%; height: 280px; background: linear-gradient(135deg, #2f3b4a 0%, #1a2332 100%); overflow: hidden; flex-shrink: 0; }

.show-image-container { width: 100%; height: 100%; position: relative; display: flex; align-items: center; justify-content: center; }

.show-image-container img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.3s ease; }

.show-image-container:hover img { transform: scale(1.05); }

/* Placeholder quando não tem imagem */
.show-image-placeholder { width: 100%; height: 100%; background: linear-gradient(135deg, #3d4a5a 0%, #2f3b4a 100%); display: flex; align-items: center; justify-content: center; color: #a0a8b0; font-size: 14px; text-align: center; padding: 20px; }

/* ===============================  CABEÇALHO COM TÍTULO  =============================== */

.show-header { padding: 35px 45px; background: #fbf9f4; border-bottom: 2px solid #e8e5df; flex-shrink: 0; }

.entity-title { font-size: 28px; font-weight: bold; color: #2f3b4a; margin: 0 0 12px 0; letter-spacing: 0.5px; }

.entity-subtitle { font-size: 14px; color: #6c7a88; margin: 0; font-style: italic; }

/* ===============================  CONTEÚDO  =============================== */

.show-content { flex: 1; padding: 35px 45px; overflow-y: auto; }

/* SEÇÕES */
.show-sections { list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 30px; }

.show-section { background: white; padding: 25px 30px; border-radius: 8px; border-left: 4px solid #6c8ae4; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05); transition: box-shadow 0.3s ease; }

.show-section:hover { box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1); }

.show-section h4 { font-size: 16px; color: #2f3b4a; margin: 0 0 15px 0; font-weight: bold; text-transform: uppercase; letter-spacing: 0.5px; }

.show-section h5 { font-size: 13px; color: #6c7a88; margin: 12px 0 8px 0; font-weight: bold; text-transform: uppercase; letter-spacing: 0.3px; }

.show-section p { margin: 0 0 12px 0; font-size: 14px; color: #555; line-height: 1.6; }

.show-section p:last-child { margin-bottom: 0; }

.show-section div { margin: 0 0 10px 0; font-size: 14px; color: #555; line-height: 1.5; }

/* ===============================  SEÇÕES COM VARIAÇÕES  =============================== */

/* Destaque */
.show-section.highlight { border-left-color: #ffd700; background: linear-gradient(135deg, #fffbf0 0%, white 100%); }

/* Perigo/Combat */
.show-section.danger,
.show-section.combat { border-left-color: #e74c3c; background: linear-gradient(135deg, #fff5f3 0%, white 100%); }

/* Lore */
.show-section.lore { border-left-color: #8e7cc3; background: linear-gradient(135deg, #faf8fc 0%, white 100%); }

/* Recompensas */
.show-section.reward { border-left-color: #27ae60; background: linear-gradient(135deg, #f0fef5 0%, white 100%); }

/* Notas */
.show-section.notes { border-left-color: #3498db; background: linear-gradient(135deg, #f0f8ff 0%, white 100%); }

/* ===============================  GRIDS E LAYOUTS  =============================== */

.atributos-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px; margin-top: 10px; }

.atributos-grid span { background: #f5f3f0; padding: 12px; border-radius: 6px; text-align: center; font-weight: bold; color: #2f3b4a; font-size: 13px; border: 1px solid #e8e5df; transition: all 0.3s ease; }

.atributos-grid span:hover { background: #e8e5df; border-color: #6c8ae4; }

/* ===============================  TEXTO ESPECIAL  =============================== */

.text-block { background: #f9f7f4; padding: 15px; border-radius: 6px; border-left: 3px solid #6c8ae4; margin: 10px 0; line-height: 1.6; font-size: 13px; color: #555; }

strong { color: #2f3b4a; font-weight: bold; }

/* ===============================  RESPONSIVE  =============================== */

@media (max-width: 1024px) { .show-image-header {   height: 220px; }
 .show-header, .show-content {   padding: 25px 30px; }
 .entity-title {   font-size: 24px; }
 .atributos-grid {   grid-template-columns: repeat(2, 1fr); } }

@media (max-width: 768px) { .show-image-header {   height: 180px; }
 .show-header, .show-content {   padding: 20px 20px; }
 .entity-title {   font-size: 20px; }
 .show-section {   padding: 20px; }
 .atributos-grid {   grid-template-columns: repeat(2, 1fr); } }

/* Scrollbar customizada */
.show-content::-webkit-scrollbar { width: 8px; }

.show-content::-webkit-scrollbar-track { background: #f5f3f0; }

.show-content::-webkit-scrollbar-thumb { background: #cfcfcf; border-radius: 4px; }

.show-content::-webkit-scrollbar-thumb:hover { background: #9a9a9a; }

)
painel_menu.css
(
    /* Header */
.menu-header { margin-bottom: 28px; }

.menu-title { margin: 0; font-size: 18px; letter-spacing: 0.08em; text-transform: uppercase; color: #f1f5f9; }

.menu-subtitle { margin-top: 4px; font-size: 12px; color: #94a3b8; }

/* Lista */
.menu-lista { display: flex; flex-direction: column; gap: 18px; }

/* Seção */
.menu-section { display: flex; flex-direction: column; gap: 6px; }

.menu-section-title { font-size: 11px; letter-spacing: 0.12em; text-transform: uppercase; color: #64748b; margin-bottom: 6px; }

/* Links */
.menu-link { display: block; padding: 10px 12px; text-decoration: none; color: #cbd5f5; font-size: 14px; border-radius: 6px; transition: background 0.2s ease, color 0.2s ease; }

/* Hover sutil */
.menu-link:hover { background: rgba(255, 255, 255, 0.05); color: #ffffff; }

/* Ativo */
.menu-link.ativo { background: linear-gradient(   90deg,   rgba(37, 99, 235, 0.25),   rgba(37, 99, 235, 0.05) ); color: #ffffff; border-left: 3px solid #3b82f6; padding-left: 9px; /* compensa a borda */ cursor: default; }

/* Botão voltar */
.menu-link-back { color: #94a3b8; font-size: 13px; }

.menu-link-back:hover { color: #e5e7eb; }

)
painel_reference.css
(
    /* ==============  VARIÁVEIS DE TEMA ============== */
:root { --bg-main: #020617; --bg-panel: #141f33; --bg-toolbar: #0b1220; --bg-card: #1c2940; --accent: #3fa9f5; --accent-soft: rgba(63, 169, 245, 0.15); --gold: #c9a96a; --text: #e5ecf5; --muted: #9bb0c9; --danger: #ff5c5c; --border: #24375a; }

/* ==============  PAINEL REFERENCE CONTAINER ============== */
.reference-panel { display: flex; flex-direction: column; width: 100%; height: 100%; background: var(--bg-panel); border: none; overflow: hidden; }

/* ==============  TOOLBAR ============== */
.panel-toolbar { padding: 10px 14px; background: var(--bg-toolbar); border-bottom: 1px solid var(--border); flex-shrink: 0; }

.search-box input { width: 100%; padding: 9px; background: var(--bg-main); border: 1px solid var(--border); border-radius: 8px; color: var(--text); font-size: 0.8em; margin-bottom: 8px; }

.search-box input::placeholder { color: var(--muted); }

.filters { display: grid; grid-template-columns: repeat(2, 1fr); gap: 6px; }

.filters select { background: var(--bg-main); border: 1px solid var(--border); color: var(--text); border-radius: 6px; padding: 6px; font-size: 0.75em; }

.filters select option { background: var(--bg-main); color: var(--text); }

/* ==============  CONTEÚDO ============== */
.panel-content { flex: 1; padding: 14px; overflow-y: auto; }

/* ==============  LISTA DE CRIATURAS ============== */
.creature-list { list-style: none; }

.creature-list li { background: var(--bg-card); border: 1px solid var(--border); border-radius: 10px; padding: 10px; margin-bottom: 8px; cursor: pointer; transition: all 0.15s ease; display: flex; gap: 10px; align-items: center; }

.creature-list li:hover { transform: translateY(-2px); border-color: var(--accent); }

.creature-list li img { width: 50px; height: 50px; border-radius: 8px; object-fit: cover; flex-shrink: 0; }

.creature-list .info { flex: 1; min-width: 0; }

.creature-list .info strong { display: block; font-weight: 600; font-size: 0.85em; color: var(--text); margin-bottom: 2px; }

.creature-list .info span { display: block; font-size: 0.7em; color: var(--muted); overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }

.creature-list .empty { text-align: center; color: var(--muted); font-size: 0.75em; padding: 20px; }

/* ==============  PERFIL DA CRIATURA ============== */
.creature-profile { display: none; }

.profile-header { display: flex; justify-content: space-between; margin-bottom: 8px; }

.back-btn { background: none; border: none; color: var(--accent); font-size: 0.8em; cursor: pointer; transition: color 0.15s; }

.back-btn:hover { color: var(--gold); }

.profile-actions { display: flex; gap: 6px; }

.icon-btn { background: var(--bg-card); border: 1px solid var(--border); border-radius: 6px; padding: 4px 6px; font-size: 0.75em; cursor: pointer; color: var(--gold); transition: all 0.15s; }

.icon-btn:hover { border-color: var(--accent); }

.icon-btn.active { border-color: var(--accent); color: var(--accent); }

/* ==============  CAPA ============== */
.creature-cover { position: relative; border-radius: 12px; overflow: hidden; margin-bottom: 12px; }

.creature-cover img { width: 100%; height: 250px; object-fit: cover; }

.cover-overlay { position: absolute; bottom: 0; width: 100%; padding: 10px; background: linear-gradient(transparent, rgba(0, 0, 0, 0.85)); }

.cover-overlay h3 { font-size: 1em; color: #fff; margin: 0; }

.cover-overlay span { display: block; font-size: 0.7em; color: var(--gold); margin-top: 4px; }

.cr-badge { display: inline-block; border: 1px solid var(--gold); padding: 2px 6px; border-radius: 6px; font-size: 0.65em; }

/* ==============  INFO RÁPIDA ============== */
.info-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 6px; margin-bottom: 10px; }

.info-grid div { background: var(--bg-card); border-radius: 8px; padding: 6px; text-align: center; font-size: 0.7em; }

.info-grid strong { display: block; color: var(--gold); }

/* ==============  BLOCOS DE CONTEÚDO ============== */
.block { margin-top: 12px; }

.block h4 { font-size: 0.85em; margin-bottom: 6px; color: var(--gold); }

.detail-row { display: flex; flex-direction: column; background: var(--bg-card); padding: 8px; border-radius: 6px; margin-bottom: 4px; font-size: 0.75em; line-height: 1.4; }

.detail-row strong { color: var(--gold); margin-bottom: 2px; }

.detail-row span { color: var(--text); word-wrap: break-word; }

.lore-text { background: var(--bg-card); padding: 8px; border-radius: 6px; margin-top: 6px; font-size: 0.75em; line-height: 1.5; }

.lore-text p { margin: 0; color: var(--muted); }

.averages-block { background: var(--accent-soft); border: 1px solid rgba(63, 169, 245, 0.3); border-radius: 10px; padding: 8px; font-size: 0.7em; color: var(--muted); }

/* ==============  STATS ============== */
.stats-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 6px; }

.stats-grid div { background: var(--bg-card); border-radius: 8px; padding: 6px; text-align: center; font-size: 0.7em; font-weight: 600; }

/* ==============  HABILIDADES ============== */
.ability-list { list-style: none; }

.ability-list li { background: var(--bg-card); padding: 6px 8px; border-radius: 6px; margin-bottom: 4px; font-size: 0.7em; }

/* ==============  SCROLLBAR ============== */
.panel-content::-webkit-scrollbar { width: 6px; }

.panel-content::-webkit-scrollbar-track { background: transparent; }

.panel-content::-webkit-scrollbar-thumb { background: rgba(255, 255, 255, 0.1); border-radius: 3px; }

.panel-content::-webkit-scrollbar-thumb:hover { background: rgba(255, 255, 255, 0.2); }

/* ==============  MODO COMPACTO ============== */
.reference-panel.compact .lore-block,
.reference-panel.compact .averages-block,
.reference-panel.compact .compact-hide { display: none; }

/* ==============  COMPARAÇÃO ============== */
.compare-view { display: none; flex-direction: column; height: 100%; padding: 0; }

.compare-header { display: flex; align-items: center; gap: 10px; padding: 12px 14px; background: var(--bg-toolbar); border-bottom: 1px solid var(--border); flex-shrink: 0; }

.compare-header h3 { font-size: 0.9em; color: var(--gold); margin: 0; flex: 1; }

.compare-images { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; padding: 12px 14px; flex-shrink: 0; }

.compare-images img { width: 100%; height: 120px; object-fit: cover; border-radius: 8px; border: 1px solid var(--border); background: var(--bg-card); }

.compare-table { flex: 1; display: flex; flex-direction: column; gap: 6px; padding: 0 14px 14px 14px; overflow-y: auto; }

.compare-row { display: grid; grid-template-columns: 80px 1fr 1fr; gap: 6px; }

.compare-cell { background: var(--bg-card); border: 1px solid var(--border); border-radius: 6px; padding: 8px; font-size: 0.7em; line-height: 1.3; word-wrap: break-word; }

.compare-cell.label { text-align: center; font-weight: 600; color: var(--gold); background: linear-gradient(180deg, var(--bg-toolbar), var(--bg-card)); }

.compare-cell.value { color: var(--text); }

/* ==============  RESPONSIVO ============== */
@media (max-width: 1200px) { .reference-panel {   width: 300px; } }

@media (max-width: 768px) { .reference-panel {   display: none; } }

)
card_compacto.css
(
    /* =========================  MODO COMPACTO
========================= */

/* GRID COMPACTO - Mais colunas e gaps menores */
.cards.compact { display: grid; grid-template-columns: repeat(auto-fill, minmax(120px, 1fr)); gap: 12px; padding: 16px; width: 100%; max-width: 100%; align-content: start;
 /* SCROLL INDEPENDENTE */ height: 100vh; overflow-y: auto; overflow-x: hidden; }

/* CARD COMPACTO */
.cards.compact .card { background: #1e1e1e; border-radius: 6px; overflow: hidden; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.5); transition: transform 0.2s ease, box-shadow 0.2s ease; width: 100%; height: 100%; display: flex; flex-direction: column; }

/* HOVER */
.cards.compact .card:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(0, 0, 0, 0.7); }

/* IMAGEM COMPACTA - BEM PEQUENA */
.cards.compact .card img { width: 100%; height: 90px; object-fit: cover; display: block; }

/* INFO COMPACTA */
.cards.compact .card .info { padding: 6px; display: flex; flex-direction: column; gap: 3px; flex: 1; }

/* TÍTULO COMPACTO */
.cards.compact .card .info h3 { font-size: 0.75rem; color: #d4af37; font-weight: bold; text-align: center; margin: 0; line-height: 1.2; }

/* TAGS - MOSTRAR APENAS O TIPO (PRIMEIRA TAG) */
.cards.compact .meta { display: flex; gap: 2px; flex-wrap: wrap; justify-content: center; }

/* Esconder 2ª e 3ª tags (CR e Hostil/Neutro) */
.cards.compact .tag:nth-child(n + 2) { display: none; }

.cards.compact .tag { font-size: 0.6rem; padding: 2px 3px; border-radius: 3px; background: #2f2f2f; color: #cccccc; text-transform: uppercase; font-weight: bold; }

.cards.compact .tag.danger { background: #8b0000; color: #ffffff; }

/* DESCRIÇÃO - ESCONDER COMPLETAMENTE */
.cards.compact .desc { display: none; }

)
card_lista.css
(
    /* =========================  MODO LISTA ========================= */
.cards.list { display: flex; flex-direction: column; gap: 14px;
 padding: 24px; width: 100%;
 /* SCROLL INDEPENDENTE */ height: 100vh; overflow-y: auto; overflow-x: hidden; }

/* CARD EM LISTA */
.cards.list .card { flex-direction: row; align-items: center;
 height: auto; min-height: 80px;
 border-radius: 10px; padding: 12px 16px; }

/* IMAGEM NA LISTA */
.cards.list .card img { width: 56px; height: 56px; border-radius: 6px; object-fit: cover; flex-shrink: 0; }

/* INFO NA LISTA */
.cards.list .card .info { padding: 0; padding-left: 14px;
 flex: 1; display: flex; flex-direction: column; gap: 6px; }

/* TÍTULO */
.cards.list .card .info h3 { font-size: 1rem; color: #ffffff; text-align: left; }

/* TAGS */
.cards.list .meta { justify-content: flex-start; }

/* DESCRIÇÃO */
.cards.list .desc { font-size: 0.85rem; color: #cfcfcf; text-align: left; }

)
cards_base.css
(
    /* =========================  GRID DOS CARDS
========================= */
.cards.grid { display: grid;
 /* Mais colunas, cards menores e compactos */ grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
 gap: 16px;
 padding: 20px;
 width: 100%; max-width: 100%;
 align-content: start;
 /* SCROLL INDEPENDENTE */ height: 100vh; overflow-y: auto; overflow-x: hidden; }

/* =========================  CARD
========================= */
.card { background: #1e1e1e; border-radius: 8px; overflow: hidden;
 box-shadow: 0 4px 12px rgba(0, 0, 0, 0.6); transition: transform 0.25s ease, box-shadow 0.25s ease;
 width: 100%; height: 100%;
 display: flex; flex-direction: column; }

/* HOVER */
.card:hover { transform: translateY(-3px); box-shadow: 0 8px 20px rgba(0, 0, 0, 0.8); }

/* IMAGEM */
.card img { width: 100%; height: 120px; object-fit: cover; display: block; }

/* INFO */
.card .info { padding: 10px; display: flex; flex-direction: column; gap: 6px; flex: 1; }

/* TÍTULO */
.card .info h3 { font-size: 0.9rem; color: #d4af37; font-weight: bold; text-align: center; margin: 0; }

/* TAGS */
.meta { display: flex; gap: 4px; flex-wrap: wrap; justify-content: center; }

.tag { font-size: 0.65rem; padding: 3px 5px; border-radius: 4px; background: #2f2f2f; color: #cccccc; text-transform: uppercase; font-weight: bold; }

.tag.danger { background: #8b0000; color: #ffffff; }

/* DESCRIÇÃO */
.desc { font-size: 0.8rem; color: #bdbdbd; line-height: 1.3; text-align: center; }

)
layout_biblioteca.css
(
    /* RESET GLOBAL */
* { margin: 0; padding: 0; box-sizing: border-box; }

html,
body { height: 100%; font-family: Arial, Helvetica, sans-serif; background-color: #0f1115; color: #eaeaea; }

/* GRID PRINCIPAL DA BIBLIOTECA */
.biblioteca-wrapper { display: grid; grid-template-columns: 15% minmax(0, 1fr) 20%; height: 100vh; width: 100%; }

/* COLUNA CENTRAL (onde ficam os cards) */
.biblioteca-wrapper main { overflow-y: auto; overflow-x: hidden; }

)
menu.css
(
    /* ===============================  MENU LATERAL – BIBLIOTECA RPG  =============================== */

.menu-lateral { background-color: #161a22; border-right: 1px solid #222; padding: 20px; height: 100vh; display: flex; flex-direction: column; justify-content: space-between; }

/* CONTEÚDO PRINCIPAL DO MENU */
.menu-content { display: flex; flex-direction: column; gap: 12px; }

/* TÍTULO */
.menu-lateral h2 { font-size: 20px; margin-bottom: 10px; color: #ffffff; }

/* LABELS */
.filter-label { font-size: 13px; color: #b5b9c6; margin-top: 10px; }

/* SELECT */
.filter-select { width: 100%; padding: 8px 10px; border-radius: 6px; border: 1px solid #2a2f3d; background-color: #1b1f2a; color: #eaeaea; outline: none; }

.filter-select:focus { border-color: #4c6fff; }

/* INPUT DE BUSCA */
.search-input { width: 100%; padding: 8px 10px; border-radius: 6px; border: 1px solid #2a2f3d; background-color: #1b1f2a; color: #eaeaea; outline: none; }

.search-input::placeholder { color: #888; }

.search-input:focus { border-color: #4c6fff; }

/* NAVEGAÇÃO */
.menu-lista { display: flex; flex-direction: column; gap: 6px; margin-top: 15px; }

/* LINKS */
.menu-link { display: block; padding: 10px 12px; border-radius: 6px; text-decoration: none; font-size: 14px;
 color: #eaeaea; background-color: #1b1f2a; border: 1px solid #2a2f3d;
 transition: background-color 0.2s, border-color 0.2s; }

.menu-link:hover { background-color: #222836; border-color: #3a3f50; }

/* LINK ATIVO */
.menu-link.ativo { background-color: #2d3a5f; border-color: #4c6fff; }

/* AUTOR */
.menu-autor { font-size: 12px; color: #9aa0b3; text-align: center; padding-top: 10px; border-top: 1px solid #222; }

/* ===============================  DROPDOWN – VISUALIZAÇÃO  =============================== */

.view-dropdown { position: relative; margin-bottom: 8px; }

/* Botão principal */
.view-dropdown-trigger { width: 100%; padding: 10px 12px;
 background-color: #1b1f2a; color: #eaeaea;
 border: 1px solid #2a2f3d; border-radius: 6px;
 font-size: 14px; font-weight: 500;
 display: flex; align-items: center; justify-content: space-between;
 cursor: pointer; transition: background-color 0.2s, border-color 0.2s; }

.view-dropdown-trigger:hover { background-color: #222836; border-color: #3a3f50; }

/* Setinha */
.view-dropdown-trigger .arrow { font-size: 12px; opacity: 0.8; }

/* Conteúdo oculto */
.view-dropdown-content { position: absolute; top: calc(100% + 6px); left: 0; right: 0;
 background-color: #161a22; border: 1px solid #2a2f3d; border-radius: 8px;
 padding: 6px; display: none; flex-direction: column; gap: 4px;
 z-index: 50; }

/* Aberto */
.view-dropdown.open .view-dropdown-content { display: flex; }

/* Botões internos */
.view-dropdown .view-btn { width: 100%; padding: 8px 10px;
 background-color: #1b1f2a; color: #eaeaea;
 border: 1px solid #2a2f3d; border-radius: 6px;
 font-size: 13px; text-align: left; cursor: pointer;
 transition: background-color 0.2s, border-color 0.2s; }

.view-dropdown .view-btn:hover { background-color: #222836; }

/* Ativo */
.view-dropdown .view-btn.active { background-color: #2d3a5f; border-color: #4c6fff; }

/* ===============================  AÇÕES DO AUTOR (SEEDERS)  =============================== */

.menu-autor-actions { display: flex; gap: 6px; justify-content: center; margin-bottom: 8px; }

/* Botões em formato de link estilizado */
.autor-btn { font-size: 11px; padding: 6px 8px; border-radius: 6px; text-decoration: none; font-weight: 500;
 background-color: #1b1f2a; color: #eaeaea;
 border: 1px solid #2a2f3d;
 transition: background-color 0.2s, border-color 0.2s; }

.autor-btn:hover { background-color: #222836; border-color: #3a3f50; }

/* Variações visuais (opcional, mas recomendado) */
.autor-btn.export { border-color: #4c6fff; }

.autor-btn.import { border-color: #38c172; }

)
painel_resumo.css
(
    /* ==================== VARIÁVEIS ==================== */
:root { --bg-main: #0b0f16; --bg-soft: #111827; --border-soft: rgba(255, 255, 255, 0.06); --text-main: #ffffff; --text-muted: #9ca3af; }

/* ==================== PAINEL DIREITO ==================== */
.painel-resumo { background: linear-gradient(180deg, #0b0f16, #05070d); padding: 25px; box-sizing: border-box; border-left: 1px solid var(--border-soft); overflow-y: auto; display: flex; flex-direction: column; height: 100%; }
/* ==================== SEÇÕES ==================== */
.resumo-section { margin-bottom: 28px; }

.resumo-title { font-size: 12px; letter-spacing: 0.12em; text-transform: uppercase; color: var(--text-muted); margin-bottom: 14px; }

.resumo-title.alert { color: #d4af37; }

/* ==================== GRID DE RESUMO ==================== */
.resumo-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 12px; }

.resumo-card { border-radius: 14px; padding: 14px; text-align: center; background: linear-gradient(   145deg,   rgba(255, 255, 255, 0.05),   rgba(255, 255, 255, 0.01) ); border: 1px solid var(--border-soft); }

.resumo-card .value { font-size: 24px; font-weight: 700; }

.resumo-card .label { font-size: 11px; opacity: 0.75; }

/* VARIAÇÕES */
.resumo-card.blue { background: linear-gradient(135deg, #1e3a8a, #1e40af); }
.resumo-card.green { background: linear-gradient(135deg, #065f46, #047857); }
.resumo-card.purple { background: linear-gradient(135deg, #5b21b6, #6d28d9); }
.resumo-card.red { background: linear-gradient(135deg, #7f1d1d, #991b1b); }

/* ==================== MINI CARDS ==================== */
.mini-cards { display: flex; gap: 12px; margin-top: 14px; }

.mini-card { flex: 1; background: linear-gradient(180deg, var(--bg-soft), var(--bg-main)); border-radius: 12px; padding: 12px; font-size: 12px; border: 1px solid var(--border-soft); }

.mini-title { font-size: 10px; text-transform: uppercase; color: var(--text-muted); }

/* ==================== ALERTAS ==================== */
.alert-list { display: flex; flex-direction: column; gap: 10px; /* limitar a exibição de até 5 avisos, ativar scroll se houver mais */ max-height: calc(5 * 66px); overflow-y: auto; padding-right: 6px; }

.alert-list.has-scroll { padding-right: 4px; }

.alert-card { position: relative; padding: 14px; border-radius: 12px; margin: 0; font-size: 13px; background: linear-gradient(   135deg,   rgba(212, 175, 55, 0.12),   rgba(212, 175, 55, 0.04) ); border: 1px solid rgba(212, 175, 55, 0.25); min-height: 56px; display: flex; align-items: center; }

.alert-card.red { background: linear-gradient(135deg, #3a0d0d, #5a1414); border-color: rgba(255, 80, 80, 0.3); }

.alert-card.purple { background: linear-gradient(135deg, #2a145f, #3d1f78); }

.alert-card .badge { position: absolute; right: 14px; top: 14px; font-weight: 700; }

/* custom scrollbar for alert list */
.alert-list::-webkit-scrollbar { width: 8px; }
.alert-list::-webkit-scrollbar-thumb { background: rgba(99, 102, 241, 0.18); border-radius: 8px; }
.alert-list::-webkit-scrollbar-track { background: transparent; }

/* ==================== ATIVIDADE ==================== */
.activity-list { list-style: none; padding: 0; margin: 0; }

.activity-list li { padding: 10px 0; font-size: 13px; border-bottom: 1px solid var(--border-soft); }

.activity-list span { display: block; font-size: 11px; color: var(--text-muted); }

/* ==================== RODAPÉ ==================== */
.footer-stats { display: flex; gap: 12px; margin-top: auto; /* empurra para o rodapé do painel */ }

.footer-card { flex: 1; background: linear-gradient(180deg, var(--bg-soft), var(--bg-main)); border-radius: 14px; padding: 14px; text-align: center; border: 1px solid var(--border-soft); }

.big { font-size: 22px; font-weight: 700; }

.small { font-size: 11px; color: var(--text-muted); }

/* STATUS */
.green-text { color: #5eead4; }
.blue-text { color: #3b82f6; }

)
pagina_informacao.css
(
    /* RESET E BASE */
* { margin: 0; padding: 0; box-sizing: border-box; }

body { background-color: #101820; font-family: "Segoe UI", Tahoma, sans-serif; color: #ffffff; line-height: 1.6; overflow-x: hidden; }

a { color: #fff; text-decoration: none; transition: color 0.3s ease; }

.container { max-width: 1200px; width: 100%; margin: 0 auto; padding: 1.5rem 1rem; }

h1,
h2,
h3,
h4 { font-weight: 600; line-height: 1.3; }

/* HERO BANNER */
.hero-banner { background: url("/imagens/your-banner-image.jpg") center center/cover   no-repeat; position: relative; height: clamp(280px, 40vw, 450px); display: flex; align-items: center; justify-content: center; text-align: center; padding: 1rem; }

.hero-overlay { background-color: rgba(16, 24, 32, 0.9); padding: clamp(1rem, 2.5vw, 2rem) clamp(1.2rem, 3vw, 3rem); border-radius: 20px; box-shadow: 0 10px 20px rgba(0, 0, 0, 0.5); max-width: 900px; width: min(90%, 75ch); }

.hero-overlay h1 { font-size: clamp(1.8rem, 4vw, 2.5rem); margin-bottom: 1rem; font-weight: bold; }

.hero-overlay p { font-size: clamp(1rem, 2vw, 1.3rem); color: #ccc; }

/* CABEÇALHO PRINCIPAL */
.main-header { display: flex; justify-content: space-between; align-items: center; background-color: #1a242f; padding: clamp(0.8rem, 1.5vw, 1.2rem) clamp(1rem, 4vw, 3rem); font-family: "Segoe UI", sans-serif; position: sticky; top: 0; z-index: 100; box-shadow: 0 3px 10px rgba(0, 0, 0, 0.3); }

.logo { font-size: clamp(1.5rem, 2.5vw, 2rem); font-weight: bold; color: #f5e9d2; }

.main-nav { display: flex; align-items: center; gap: 2rem; }

.main-nav a { color: #f5e9d2; font-weight: 600; position: relative; font-size: clamp(0.9rem, 1.5vw, 1rem); }

.main-nav a::after { content: ""; display: block; width: 0%; height: 2px; background-color: #ffd67b; transition: width 0.3s ease-in-out; margin-top: 4px; }

.main-nav a:hover::after,
.main-nav a:focus::after { width: 100%; }

/* Botões do cabeçalho */
.nav-btn { background-color: transparent; border: 1px solid #ffd67b; color: #ffd67b; padding: 0.4rem 0.9rem; border-radius: 5px; font-size: 0.95rem; transition: background-color 0.3s ease, color 0.3s ease; }

.nav-btn:hover,
.nav-btn:focus { background-color: #ffd67b; color: #1a242f; }

/* Botão hamburguer (desktop: escondido) */
.menu-toggle { display: none; cursor: pointer; color: #ffd67b; font-size: 2rem; }

/* Menu responsivo */
@media (max-width: 768px) { .main-nav {   display: none;   flex-direction: column;   gap: 1rem;   position: absolute;   top: 70px;   right: 20px;   background-color: #1a242f;   padding: 1rem 2rem;   border-radius: 10px;   box-shadow: 0 4px 15px rgba(0, 0, 0, 0.4); }
 .main-nav.active {   display: flex; }
 .menu-toggle {   display: block; } }

/* SEÇÕES */
section { padding: clamp(2rem, 5vw, 4rem) 0; border-bottom: 1px solid #1f2a37; }

.bg-dark { background-color: #101820; }

.bg-light { background-color: #1a1f26; }

section h2 { font-size: clamp(1.5rem, 3vw, 2rem); margin-bottom: 2rem; text-align: center; }

section p,
section li { font-size: clamp(1rem, 1.5vw, 1.1rem); line-height: 1.7; color: #dcdcdc; }

/* SEÇÃO SOBRE */
.about-section { background-color: #1a1f26; }

.about-content { display: flex; align-items: center; justify-content: space-between; gap: 2rem; max-width: 1100px; margin: 0 auto; flex-wrap: wrap; }

.about-image { flex: 1 1 40%; min-width: 250px; }

.about-image img { width: 100%; height: auto; border-radius: 10px; object-fit: cover; }

.about-text { flex: 1 1 55%; min-width: 250px; text-align: left; }

.about-text h2 { font-size: clamp(1.6rem, 2.5vw, 2rem); margin-bottom: 1.5rem; }

/* RESPONSIVIDADE SOBRE */
@media (max-width: 768px) { .about-content {   flex-direction: column;   text-align: center; }
 .about-image, .about-text {   flex: 1 1 100%; } }

/* CARROSSEL */
.carousel-container { position: relative; margin-top: 2rem; }

.carousel { display: flex; justify-content: center; align-items: center; overflow: hidden; width: 100%; }

.carousel-item { background-color: #1f2a37; padding: 1.5rem; border-radius: 10px; text-align: center; transition: transform 0.3s ease; margin: 0 10px; margin-bottom: 20px; flex: 0 0 23%; box-sizing: border-box; max-width: 100%; }

.carousel-item h5 { font-size: clamp(1rem, 1.5vw, 1.2rem); margin-bottom: 1rem; font-weight: 600; }

.carousel-item p { font-size: clamp(0.9rem, 1.3vw, 1rem); line-height: 1.5; color: #ddd; }

@media (max-width: 1024px) { .carousel-item {   flex: 0 0 45%; } }

@media (max-width: 768px) { .carousel-item {   flex: 0 0 80%; } }

@media (max-width: 576px) { .carousel-item {   flex: 0 0 90%; } }

/* EXPORTAÇÃO */
.export-container { display: flex; justify-content: space-between; align-items: center; gap: 2rem; flex-wrap: wrap; }

.export-image { max-width: 45%; text-align: center; }

.export-image img { width: 100%; height: auto; border-radius: 8px; }

.export-text { max-width: 50%; text-align: left; }

.export-text code { display: block; font-size: 1.1rem; background-color: #e9ecef; color: #343a40; padding: 0.5rem 1rem; border-radius: 5px; margin-bottom: 1rem; width: fit-content; }

@media (max-width: 768px) { .export-container {   flex-direction: column;   text-align: center; }
 .export-image, .export-text {   max-width: 90%; } }

/* TECNOLOGIAS */
.tech-item { font-size: clamp(1rem, 1.5vw, 1.2rem); margin-bottom: 1rem; display: flex; align-items: center; justify-content: center; gap: 10px; }

.tech-icon { font-size: 1.5rem; color: #ffd67b; }

/* RODAPÉ */
footer { background-color: #0d1218; color: #aaa; text-align: center; padding: 1.5rem; font-size: 0.9rem; margin-top: 3rem; }

/* ULTRA-WIDE (telas muito grandes >1600px) */
@media (min-width: 1600px) { .container, .about-content, .export-container {   max-width: 1600px;   margin: 0 auto; }
 section {   padding-left: clamp(2rem, 6vw, 8rem);   padding-right: clamp(2rem, 6vw, 8rem); } }

@media (min-width: 2000px) { .container, .about-content, .export-container {   max-width: 1900px; }
 .hero-banner {   height: clamp(340px, 35vw, 700px); } }

)
pagina_login.css
(
    /* Reset e base */
body { margin: 0; padding: 0; background-color: #101820; /* mesmo fundo da página de informação */ font-family: "Segoe UI", Tahoma, sans-serif; color: #ffffff; display: flex; justify-content: center; align-items: center; height: 100vh; }

/* Container principal */
.container { background-color: #1a242f; /* tom escuro que combina com o header */ padding: 2rem 2.5rem; border-radius: 15px; box-shadow: 0 10px 25px rgba(0, 0, 0, 0.6); width: 380px; }

/* Abas Login/Registro */
.tabs { display: flex; justify-content: space-between; margin-bottom: 20px; }

.tab { flex: 1; text-align: center; padding: 0.8rem; cursor: pointer; font-weight: bold; color: #f5e9d2; background: transparent; border-bottom: 2px solid transparent; transition: all 0.3s ease; }

.tab.active { border-bottom: 2px solid #ffd67b; /* destaque amarelo */ color: #ffd67b; }

/* Inputs */
.form-group { margin-bottom: 15px; }

.form-group label { font-size: 0.9rem; margin-bottom: 5px; display: block; color: #f5e9d2; }

.form-group input { width: 100%; padding: 10px; border: 1px solid #2c3a4a; border-radius: 8px; background-color: #101820; color: #fff; font-size: 1rem; outline: none; transition: border-color 0.3s; }

.form-group input:focus { border-color: #ffd67b; }

/* Botões */
button { width: 100%; padding: 12px; margin-top: 8px; border: none; border-radius: 8px; background: #ffd67b; color: #1a242f; font-weight: bold; font-size: 1rem; cursor: pointer; transition: background 0.3s; }

button:hover { background: #e6bd60; }

/* Visitante */
.visitor { margin-top: 12px; text-align: center; }

.visitor a { color: #ccc; font-size: 0.9rem; transition: color 0.3s; }

.visitor a:hover { color: #ffd67b; }

)
pagina_modosimulador.css
(
    /* Reset */
* { margin: 0; padding: 0; box-sizing: border-box; font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif; }

body { background: linear-gradient(180deg, #3b1f0f, #5a2d14); color: #fff; text-align: center; min-height: 100vh; display: flex; flex-direction: column; justify-content: center; align-items: center; padding: 1rem; }

h1 { font-family: "Brush Script MT", cursive; font-size: 3rem; margin-bottom: 0.5rem; }

h2 { font-weight: normal; font-size: 1.2rem; margin-bottom: 1rem; color: #ffd700; }

p.descricao { max-width: 700px; margin: 0 auto 2rem auto; font-size: 1rem; color: #ffd966; }

.container { display: flex; gap: 2rem; justify-content: center; align-items: stretch; flex-wrap: wrap; /* Responsivo */ }

.card { background: linear-gradient(180deg, #ffe599, #f9cb9c); color: #5a2d14; padding: 2rem; border-radius: 12px; box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3); width: 280px; text-align: center; border-top: 3px solid #ff9900; transition: transform 0.2s ease, box-shadow 0.2s ease; }

.card:hover { transform: translateY(-5px); box-shadow: 0 6px 14px rgba(0, 0, 0, 0.4); }

.card h3 { margin: 1rem 0; font-size: 1.5rem; }

.icon { font-size: 2.5rem; background: #ff9900; color: white; width: 60px; height: 60px; display: flex; justify-content: center; align-items: center; border-radius: 50%; margin: 0 auto; }

ul { list-style: none; margin-top: 1rem; text-align: left; padding-left: 1rem; }

ul li { margin: 0.4rem 0; position: relative; padding-left: 1.2rem; }

ul li::before { content: "✔"; position: absolute; left: 0; color: green; font-weight: bold; }

footer { margin-top: 2rem; font-size: 0.9rem; color: #ffd966; }

)
pagina_opcoes.css
(
    /* =========================  FONTE E RESET  ========================= */
@import url("https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@700;800&display=swap");

* { margin: 0; padding: 0; box-sizing: border-box; }

html,
body { height: 100%; }

body { font-family: Inter, system-ui, -apple-system, Segoe UI, Roboto, Arial,   sans-serif; color: #f5e9d2; background-color: #101820; -webkit-font-smoothing: antialiased; -moz-osx-font-smoothing: grayscale; }

/* =========================  NAVBAR  ========================= */
.navbar { height: 64px; padding: 0 32px; display: flex; align-items: center; justify-content: space-between; background-color: #1a242f; box-shadow: 0 1px 0 rgba(0, 0, 0, 0.25); flex-wrap: wrap; }

.logo { font: 700 20px/1 Poppins, Inter, sans-serif; letter-spacing: 0.2px; color: #ffd67b; }

.user-info { display: flex; align-items: center; gap: 10px; color: #f5e9d2; font-weight: 600; font-size: 14px; }

.icon-user::before { content: "\1F464"; font-size: 18px; opacity: 0.9; }

/* Ajuste responsivo navbar */
@media (max-width: 600px) { .navbar {   flex-direction: column;   height: auto;   padding: 16px;   text-align: center; } .user-info {   margin-top: 8px; } }

/* =========================  CONTEÚDO PRINCIPAL  ========================= */
.container { max-width: 1200px; margin: 0 auto; padding: 48px 24px 64px; text-align: center; }

.container h1 { font: 800 clamp(28px, 6vw, 56px) / 1.1 Poppins, Inter, sans-serif; letter-spacing: -0.3px; color: #ffd67b; text-shadow: 0 6px 22px rgba(0, 0, 0, 0.35); margin: 18px 0 10px; }

.subtitle { font: 500 clamp(14px, 2vw, 18px) / 1.6 Inter, sans-serif; color: #f5e9d2; opacity: 0.95; max-width: 820px; margin: 0 auto 36px; }

/* =========================  CARDS (3 OPÇÕES)  ========================= */
.cards { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 24px; align-items: stretch; margin: 8px auto 56px; }

.card { position: relative; overflow: hidden; border-radius: 18px; min-height: 280px; display: flex; flex-direction: column; justify-content: flex-end; align-items: center; padding: 34px 26px 28px; text-align: center; border: 1.5px solid rgba(255, 255, 255, 0.08); background-color: #1a242f; box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3); isolation: isolate; transition: all 0.4s ease; cursor: pointer; }

/* Imagem de fundo do card */
.card .card-icon { position: absolute; inset: 0; z-index: -2; }

.card .card-icon img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; aspect-ratio: 4/3; filter: saturate(0.9) brightness(0.7); transition: filter 0.4s ease, transform 0.4s ease; }

/* Overlay escuro do card */
.card::after { content: ""; position: absolute; inset: 0; z-index: -1; background: linear-gradient(180deg, rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.6)); backdrop-filter: blur(2px); transition: opacity 0.4s ease; }

/* halo/borda colorida por tipo */
.card.biblioteca { box-shadow: inset 0 0 0 1px rgba(56, 189, 248, 0.35); }
.card.simulacao { box-shadow: inset 0 0 0 1px rgba(248, 113, 113, 0.35); }
.card.perfil { box-shadow: inset 0 0 0 1px rgba(167, 139, 250, 0.35); }

/* ícone circular */
.card::before { content: ""; position: absolute; top: 26px; left: 50%; transform: translateX(-50%); width: 68px; height: 68px; border-radius: 999px; display: grid; place-items: center; box-shadow: inset 0 -2px 0 rgba(0, 0, 0, 0.18), 0 8px 18px rgba(0, 0, 0, 0.3); transition: opacity 0.4s ease; }

.card.biblioteca::before { background: #16a34a; }
.card.simulacao::before { background: #ef4444; }
.card.perfil::before { background: #7c3aed; }

/* glifo do card */
.card.biblioteca > h2::before,
.card.simulacao > h2::before,
.card.perfil > h2::before { position: absolute; top: 42px; left: 50%; transform: translateX(-50%); font: 900 26px/1 Inter, sans-serif; color: #fff; transition: opacity 0.4s ease; }

.card.biblioteca > h2::before { content: "\1F4D6"; }
.card.simulacao > h2::before { content: "\2694"; }
.card.perfil > h2::before { content: "\1F464"; }

.card h2 { margin-top: 44px; font: 800 24px/1.2 Poppins, Inter, sans-serif; color: #ffd67b; text-shadow: 0 4px 14px rgba(0, 0, 0, 0.35); margin-bottom: 10px; transition: opacity 0.4s ease; }

.card p { font: 500 16px/1.6 Inter, sans-serif; color: #f5e9d2; opacity: 0.95; text-shadow: 0 2px 10px rgba(0, 0, 0, 0.35); max-width: 88%; transition: opacity 0.4s ease; }

/* =========================  HOVER EFEITO PRINCIPAL  ========================= */
.card:hover .card-icon img { filter: saturate(1.2) brightness(1.05); transform: scale(1.05); }

.card:hover h2,
.card:hover h2::before,
.card:hover p,
.card:hover::before { opacity: 0; }

.card:hover::after { opacity: 0; /* remove overlay escuro para mostrar imagem nítida */ }

.card:focus { outline: 2px solid #ffd67b; outline-offset: 4px; }

/* =========================  AÇÕES RÁPIDAS  ========================= */
.acoes h2 { font: 800 22px/1.2 Poppins, Inter, sans-serif; margin-bottom: 18px; color: #ffd67b; }

.btn-group { display: flex; gap: 18px; justify-content: center; flex-wrap: wrap; }

.btn { border: 0; cursor: pointer; height: 48px; padding: 0 22px; border-radius: 12px; font: 700 14px/48px Inter, sans-serif; color: #101820; background: #ffd67b; box-shadow: 0 10px 22px rgba(0, 0, 0, 0.25); transition: transform 0.06s ease, background 0.2s ease; }

.btn:hover { background: #e6bd60; }

.btn:active { transform: translateY(1px); }

/* =========================  RESPONSIVO EXTRA  ========================= */
@media (max-width: 760px) { .container {   padding-top: 32px; } }
@media (max-width: 600px) { .cards {   grid-template-columns: 1fr;   padding: 0 16px; }
 .card {   padding: 24px 20px;   min-height: 240px; }
 .card h2 {   font-size: 20px;   margin-top: 32px; }
 .card p {   font-size: 14px;   max-width: 90%; } }

)
pagina_perfil.css
(
    /* ---------- Variáveis de tema ---------- */
:root { --bg-1: #0b1022; --bg-2: #1a1440; --text: #e7ecf5; --muted: #9aa5b1; --primary: #8b5cf6; /* violeta arcano */ --secondary: #3b82f6; /* azul elétrico  */ --danger: #ef4444;
 --card-bg: rgba(255, 255, 255, 0.06); --card-brd: rgba(255, 255, 255, 0.12); --blur: 10px; }

/* Tema alternativo: Dark profundo */
[data-theme="dark"] { --bg-1: #0b0f19; --bg-2: #121826; --primary: #7c3aed; --secondary: #2563eb; }

/* Tema alternativo: Light elegante */
[data-theme="light"] { --bg-1: #f3f6fb; --bg-2: #dde6f8; --text: #0f172a; --muted: #475569; --card-bg: rgba(255, 255, 255, 0.75); --card-brd: rgba(15, 23, 42, 0.08); }

/* ---------- Reset básico ---------- */
* { box-sizing: border-box; }
html,
body { height: 100%; }
body { margin: 0; font-family: "Roboto", system-ui, -apple-system, Segoe UI, Roboto, sans-serif; color: var(--text); background: radial-gradient(     1200px 800px at 20% -10%,     #1f1557 0%,     transparent 60%   ),   radial-gradient(1000px 600px at 120% 10%, #0f4aa7 0%, transparent 60%),   linear-gradient(135deg, var(--bg-1), var(--bg-2)); overflow-x: hidden; -webkit-text-size-adjust: 100%; }

/* ---------- Partículas de fundo (sem JS) ---------- */
body::before,
body::after { content: ""; position: fixed; inset: 0; pointer-events: none; z-index: 0; }
body::before { /* estrelas */ background: radial-gradient(       2px 2px at 20% 30%,       rgba(255, 255, 255, 0.8) 50%,       transparent 51%     )     repeat,   radial-gradient(       2px 2px at 70% 60%,       rgba(255, 255, 255, 0.7) 50%,       transparent 51%     )     repeat,   radial-gradient(       1px 1px at 40% 80%,       rgba(255, 255, 255, 0.6) 50%,       transparent 51%     )     repeat; background-size: 350px 350px, 420px 420px, 280px 280px; animation: twinkle 12s linear infinite; opacity: 0.5; }
body::after { /* névoa/energia */ background: radial-gradient(     800px 400px at 50% -10%,     rgba(139, 92, 246, 0.18),     transparent 60%   ),   radial-gradient(     800px 400px at 80% 120%,     rgba(59, 130, 246, 0.12),     transparent 60%   ); filter: blur(10px); animation: drift 18s ease-in-out infinite alternate; }
@keyframes twinkle { from {   transform: translateY(0); } to {   transform: translateY(-40px); } }
@keyframes drift { from {   transform: translateY(0) translateX(0); } to {   transform: translateY(-25px) translateX(15px); } }

/* ---------- Container premium (glass + glow) ---------- */
.container { position: relative; z-index: 1; max-width: 820px; margin: 44px auto; padding: 26px; background: var(--card-bg); border: 1px solid var(--card-brd); border-radius: 18px; backdrop-filter: blur(var(--blur)); box-shadow: 0 20px 40px rgba(0, 0, 0, 0.45),   inset 0 0 0 1px rgba(255, 255, 255, 0.04); animation: cardIn 0.7s ease both; transform-style: preserve-3d; }
@keyframes cardIn { from {   opacity: 0;   transform: translateY(14px) scale(0.98); } to {   opacity: 1;   transform: translateY(0) scale(1); } }

/* Borda rúnica animada (sutil) */
.container::before { content: ""; position: absolute; inset: -2px; border-radius: 20px; padding: 2px; background: conic-gradient(   from 0deg,   transparent 0 20%,   rgba(139, 92, 246, 0.7) 21% 24%,   transparent 25% 45%,   rgba(59, 130, 246, 0.7) 46% 49%,   transparent 50% 70%,   rgba(139, 92, 246, 0.7) 71% 74%,   transparent 75% 100% ); -webkit-mask: linear-gradient(#000 0 0) content-box, linear-gradient(#000 0 0); -webkit-mask-composite: xor; mask-composite: exclude; animation: rotateRune 8s linear infinite; pointer-events: none; opacity: 0.6; }
@keyframes rotateRune { to {   transform: rotate(1turn); } }

/* ---------- Header com 3D tilt ---------- */
header { text-align: center; padding-bottom: 18px; border-bottom: 1.6px dashed rgba(255, 255, 255, 0.14); perspective: 800px; }
.profile-icon { margin: 0 auto 10px; width: 96px; height: 96px; border-radius: 50%; display: grid; place-items: center; font-size: 56px; color: #fff; background: radial-gradient(     circle at 30% 30%,     rgba(255, 255, 255, 0.24),     rgba(255, 255, 255, 0.08) 60%   ),   conic-gradient(     from 210deg,     var(--secondary),     var(--primary),     var(--secondary)   ); box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.12),   0 0 30px rgba(139, 92, 246, 0.7); transform: rotateX(8deg) translateZ(10px); transition: transform 0.35s ease, box-shadow 0.35s ease; }
.profile-icon:hover { transform: rotateX(0) rotateY(6deg) translateZ(16px) scale(1.03); box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.16),   0 0 44px rgba(139, 92, 246, 0.9); }
header h1 { margin: 6px 0 2px; font-size: 28px; font-weight: 800; letter-spacing: 0.3px; }
header p { color: var(--muted); font-size: 14px; }

/* link de voltar no topo */
.back-link { position: absolute; right: 22px; top: 18px; font-size: 12px; }
.back-link a { color: var(--muted); text-decoration: none; }
.back-link a:hover { color: #fff; }

/* ---------- Navegação com indicador ---------- */
nav { position: relative; display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px; margin: 18px 0 6px; padding-bottom: 8px; border-bottom: 1.6px solid rgba(255, 255, 255, 0.1); }
nav a { position: relative; padding: 12px 8px; text-align: center; color: #cbd5e1; text-decoration: none; font-weight: 600; border-radius: 12px; transition: color 0.25s ease, transform 0.2s ease, background 0.25s ease; white-space: nowrap; }
nav a:hover { color: #fff; background: rgba(255, 255, 255, 0.06); transform: translateY(-1px); }
nav a.active { color: #fff; }
nav a.active::after { content: ""; position: absolute; left: 12px; right: 12px; bottom: -9px; height: 3px; border-radius: 3px; background: linear-gradient(90deg, var(--secondary), var(--primary)); box-shadow: 0 0 16px rgba(139, 92, 246, 0.9), 0 0 24px rgba(59, 130, 246, 0.7); }

/* ---------- Seções ---------- */
.section { display: none; margin-top: 14px; }
.section.active { display: block; animation: fadeUp 0.45s ease both; }
@keyframes fadeUp { from {   opacity: 0;   transform: translateY(8px); } to {   opacity: 1;   transform: translateY(0); } }

h2 { margin: 8px 0 12px; font-size: 18px; letter-spacing: 0.2px; }

/* ---------- Form (inputs com glow) ---------- */
label { display: block; margin-top: 12px; font-weight: 600; color: #e6ebf2; }
input,
textarea,
select { width: 100%; margin-top: 6px; padding: 12px 12px; font-size: 16px; /* evita zoom no iOS */ border-radius: 10px; border: 1px solid rgba(255, 255, 255, 0.16); background: linear-gradient(   180deg,   rgba(255, 255, 255, 0.09),   rgba(255, 255, 255, 0.06) ); color: var(--text); outline: none; transition: border-color 0.2s ease, box-shadow 0.2s ease, transform 0.12s ease; }
input:hover,
textarea:hover,
select:hover { border-color: rgba(255, 255, 255, 0.26); }
input:focus,
textarea:focus,
select:focus { border-color: var(--primary); box-shadow: 0 0 0 3px color-mix(in srgb, var(--primary) 28%, transparent),   0 0 18px color-mix(in srgb, var(--primary) 45%, transparent); transform: translateY(-1px); }
textarea { height: 96px; resize: none; }
.character-count { text-align: right; font-size: 12px; color: var(--muted); margin-top: 6px; }

/* ---------- Botões ---------- */
.buttons { margin-top: 18px; display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
.buttons button { position: relative; padding: 12px 14px; border: 0; border-radius: 12px; font-weight: 800; letter-spacing: 0.3px; cursor: pointer; color: #fff; background-size: 220% 220%; transition: transform 0.18s ease, box-shadow 0.25s ease,   background-position 0.6s ease; }
.buttons .save { background-image: linear-gradient(135deg, var(--secondary), var(--primary)); box-shadow: 0 10px 22px rgba(59, 130, 246, 0.28),   0 0 24px rgba(139, 92, 246, 0.45); }
.buttons .save:hover { transform: translateY(-2px); background-position: 80% 20%; box-shadow: 0 14px 28px rgba(59, 130, 246, 0.34),   0 0 34px rgba(139, 92, 246, 0.65); }
.buttons .cancel { background-image: linear-gradient(   135deg,   rgba(239, 68, 68, 0.95),   rgba(244, 63, 94, 0.95) ); box-shadow: 0 10px 22px rgba(239, 68, 68, 0.25); }
.buttons .cancel:hover { transform: translateY(-2px); }

/* ---------- Card de estatísticas ---------- */
.stats { background: var(--card-bg); border: 1px solid var(--card-brd); border-radius: 14px; padding: 18px; backdrop-filter: blur(calc(var(--blur) - 2px)); box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.04),   0 10px 24px rgba(0, 0, 0, 0.35); }
.stats p { margin: 8px 0; font-weight: 600; color: #d9e1ea; }
.stats p strong { color: #ffffff; }

/* ---------- Scrollbar custom (webkit) ---------- */
::-webkit-scrollbar { width: 10px; height: 10px; }
::-webkit-scrollbar-track { background: rgba(255, 255, 255, 0.06); }
::-webkit-scrollbar-thumb { background: linear-gradient(180deg, var(--secondary), var(--primary)); border-radius: 12px; }

/* ---------- Parallax opcional ---------- */
.parallax { position: relative; perspective: 800px; }
.parallax .layer { position: absolute; inset: 0; transform: translateZ(-40px) scale(1.08); opacity: 0.18; pointer-events: none; }

/* ---------- Acessibilidade ---------- */
button:focus-visible,
a:focus-visible,
input:focus-visible,
textarea:focus-visible,
select:focus-visible { outline: 2px solid color-mix(in srgb, var(--secondary) 65%, transparent); outline-offset: 2px; }

/* =========================  RESPONSIVIDADE  ========================= */

/* Tablets e telas médias */
@media (max-width: 1024px) { .container {   margin: 36px auto;   padding: 22px; } header h1 {   font-size: 26px; } nav {   gap: 6px; } }

/* <= 768px: ajusta tipografia, avatar e grade das estatísticas */
@media (max-width: 768px) { .container {   margin: 30px auto;   padding: 20px; } .profile-icon {   width: 88px;   height: 88px;   font-size: 50px; } header h1 {   font-size: 24px; } header p {   font-size: 13px; } .stats {   display: grid;   grid-template-columns: 1fr 1fr;   column-gap: 16px; } }

/* <= 560px: navegação vira carrossel horizontal, botões em 1 coluna,  link "voltar" abaixo do título para não sobrepor */
@media (max-width: 560px) { .container {   margin: 22px auto;   padding: 18px;   padding-left: max(16px, env(safe-area-inset-left));   padding-right: max(16px, env(safe-area-inset-right)); }
 .back-link {   position: static;   display: block;   margin-bottom: 10px;   text-align: left; }
 .profile-icon {   width: 80px;   height: 80px;   font-size: 46px; } header h1 {   font-size: 22px; } header p {   font-size: 12px; }
 /* Tabs como lista rolável horizontal (sem quebrar layout) */ nav {   display: flex;   gap: 10px;   overflow-x: auto;   padding-bottom: 10px;   scrollbar-width: thin;   -webkit-overflow-scrolling: touch;   border-bottom: 1.6px solid rgba(255, 255, 255, 0.1); } nav a {   flex: 0 0 auto;   padding: 10px 12px;   min-width: max-content;   scroll-snap-align: start; } nav::-webkit-scrollbar {   height: 6px; }
 .buttons {   grid-template-columns: 1fr; }
 .stats {   display: block; /* uma coluna para leitura fácil */ } }

/* <= 380px: compacta ainda mais */
@media (max-width: 380px) { .profile-icon {   width: 72px;   height: 72px;   font-size: 40px; } header h1 {   font-size: 20px; } nav a {   padding: 9px 10px;   font-size: 14px; } input, textarea, select {   padding: 11px 12px; } }

/* Reduz animações se o usuário preferir */
@media (prefers-reduced-motion: reduce) { * {   animation: none !important;   transition: none !important; } }

)
chat-message-card.css
(
    /* ---------------  CARD BASE CHAT painel de interações  --------------- */
.chat-card { display: block; width: 260px; padding: 10px; border-radius: 14px; background: linear-gradient(   180deg,   rgba(18, 18, 26, 0.85),   rgba(10, 10, 16, 0.95) ); text-decoration: none; color: #e9eef6; position: relative; overflow: hidden; border: 1px solid rgba(255, 255, 255, 0.05); box-shadow: 0 6px 20px rgba(0, 0, 0, 0.5); transition: transform 0.25s ease, box-shadow 0.25s ease; }

.chat-card:hover { transform: translateY(-4px); box-shadow: 0 10px 26px rgba(0, 0, 0, 0.6); }

.chat-card::before { content: ""; position: absolute; inset: 4px; border-radius: 12px; background: conic-gradient(   from 180deg at 50% 50%,   rgba(255, 215, 0, 0.05),   rgba(0, 120, 255, 0.06) ); pointer-events: none; mix-blend-mode: overlay; }

.chat-card > * { position: relative; z-index: 2; }

/* Top */
.chat-card__top { display: flex; justify-content: space-between; margin-bottom: 6px; }

.level { padding: 4px 8px; border-radius: 6px; font-family: "Cinzel", serif; background: linear-gradient(180deg, #ffe8a8, #ffbe55); color: #2a1700; font-weight: 700; font-size: 12px; }

.element { padding: 4px 8px; border-radius: 999px; font-size: 11px; font-weight: 600; background: rgba(255, 255, 255, 0.05); color: #d7e6ff; }

/* Header */
.chat-card__header { margin-bottom: 6px; }

.name { font-family: "Cinzel", serif; font-size: 16px; color: #f4e5c4; }

.type { font-size: 11px; opacity: 0.85; color: #c5d8f5; }

/* Art */
.chat-card__art { width: 100%; border-radius: 10px; overflow: hidden; margin-bottom: 8px; min-height: 150px; background: rgba(0, 0, 0, 0.3); }

.chat-card__art img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.4s ease; }

.chat-card:hover .chat-card__art img { transform: scale(1.04); }

/* Lore */
.lore { font-size: 12px; line-height: 1.3; opacity: 0.9; color: #cfd6e5; font-style: italic; }

/* Shine */
.shine { position: absolute; right: -40px; top: -40px; width: 140px; height: 140px; background: radial-gradient(   circle at 30% 30%,   rgba(255, 255, 255, 0.08),   transparent 40% ); filter: blur(22px); }

)
user-avatar-card.css
(
    /* ====================== Card Avatar — DARK BLUE ====================== */

.player-info { position: fixed; bottom: calc(90px * var(--ui-scale)); left: calc(20px * var(--ui-scale)); width: calc(320px * var(--ui-scale));
 background: linear-gradient(145deg, #0b1220, #0a0e18); color: #d8e1ff;
 border: 1px solid rgba(72, 115, 255, 0.25); border-radius: 18px; overflow: hidden; max-height: 75vh;
 box-shadow: 0 12px 40px rgba(0, 0, 0, 0.45), 0 0 22px rgba(0, 68, 255, 0.15);
 transform: translateY(120%); opacity: 0; transition: transform 0.35s ease, opacity 0.35s ease;
 z-index: 100; }

.player-info.active { transform: translateY(0); opacity: 1; }

/* ====================== Cabeçalho ====================== */

.info-header { display: flex; align-items: center; padding: 16px 18px;
 background: linear-gradient(135deg, #0f1b33, #0c1424); border-bottom: 1px solid rgba(65, 110, 255, 0.25); }

.info-header img { width: 55px; height: 55px; border-radius: 50%; object-fit: cover; margin-right: 14px;
 border: 2px solid #1e3aff; box-shadow: 0 0 10px rgba(30, 58, 255, 0.4); }

.info-header h3 { margin: 0; font-size: 1.05rem; font-weight: 700; color: #f0f4ff; }

.info-header p { margin: 3px 0 0; font-size: 0.85rem; color: #90a2c7; }

.online-dot { width: 9px; height: 9px; background: #22c55e; border-radius: 50%; display: inline-block; margin-right: 5px;
 box-shadow: 0 0 6px #22c55e; }

.close-info { margin-left: auto; background: none; border: none; font-size: 1.1rem; cursor: pointer; color: #64748b; padding: 4px; transition: 0.2s; }

.close-info:hover { color: #ff4d4d; transform: scale(1.15); }

/* ------------------------------------------- */
/* Corpo                                       */
/* ------------------------------------------- */

.info-body { padding: 16px 18px; font-size: 0.92rem; }

.info-body p strong { color: #e5e9ff; }

/* ------------------------------------------- */
/* Summary Stats                               */
/* ------------------------------------------- */

.stats-summary { display: flex; gap: 10px; margin-top: 12px; }

.stat { flex: 1; text-align: center; border-radius: 12px; padding: 10px 6px; font-size: 0.85rem; font-weight: 600;
 display: flex; flex-direction: column; gap: 4px;
 border: 1px solid rgba(75, 110, 255, 0.15); background: rgba(255, 255, 255, 0.03); backdrop-filter: blur(4px);
 transition: 0.2s ease; }

.stat strong { font-size: 0.8rem; opacity: 0.75; }

.stat span { font-size: 0.95rem; font-weight: 700; }

/* Cores temáticas */

.stat.hp { color: #ff8a8a; box-shadow: inset 0 0 10px rgba(255, 74, 74, 0.25); border-color: rgba(255, 74, 74, 0.3); }

.stat.ca { color: #82a0ff; box-shadow: inset 0 0 10px rgba(70, 103, 255, 0.25); border-color: rgba(70, 103, 255, 0.3); }

.stat.nivel { color: #7dffa1; box-shadow: inset 0 0 10px rgba(74, 255, 123, 0.25); border-color: rgba(53, 255, 131, 0.3); }

/* ------------------------------------------- */
/* Atributos                                   */
/* ------------------------------------------- */

.attributes { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 16px; }

.attributes div { flex: 1 1 30%; background: rgba(255, 255, 255, 0.05); text-align: center; border-radius: 10px; padding: 8px 4px;
 font-size: 0.8rem; font-weight: 600; color: #e3eaff;
 border: 1px solid rgba(70, 104, 255, 0.25); transition: 0.2s ease;
 box-shadow: inset 0 0 10px rgba(30, 58, 138, 0.15); }

.attributes div:hover { background: rgba(40, 70, 200, 0.25); }

/* ------------------------------------------- */
/* Ações                                       */
/* ------------------------------------------- */

.info-actions { display: flex; gap: 10px; margin-top: 18px; }

/* Botões com efeito neon */
.info-actions a,
.info-actions button { flex: 1; padding: 10px;
 border-radius: 12px; font-weight: 700; font-size: 0.9rem;
 cursor: pointer; border: 1px solid transparent;
 transition: 0.25s ease; }

/* Botão Perfil */
.perfil-btn { background: linear-gradient(135deg, #16244a, #1f3d7a); color: #9dc3ff; border-color: rgba(71, 127, 255, 0.35); box-shadow: 0 0 12px rgba(71, 127, 255, 0.25); }

.perfil-btn:hover { background: linear-gradient(135deg, #294b93, #1e3aff); color: #e6ecff; box-shadow: 0 0 20px rgba(60, 110, 255, 0.55); }

/* Botão Sair */
.sair-btn { background: linear-gradient(135deg, #3a0f0f, #5c1a1a); color: #ffbcbc; border-color: rgba(255, 82, 82, 0.35); box-shadow: 0 0 12px rgba(255, 82, 82, 0.25); }

.sair-btn:hover { background: linear-gradient(135deg, #7d2020, #ff2e2e); color: #ffe5e5; box-shadow: 0 0 20px rgba(255, 60, 60, 0.55); transform: translateY(-2px); }

)
aba-chat.css
(
    /* =============================================== */
/* ============= PAINEL DE INTERAÇÃO - ABA-CHAT ============= */
/* =============================================== */

/* ABA DE CHAT — Frost RPG System */
.chat-window { display: flex; flex-direction: column; height: 100%; width: 100%; background: #0a0f1c; border-radius: 0px; overflow: hidden; position: relative; }

/* ÁREA DAS MENSAGENS */
.chat-messages { flex: 1; overflow-y: auto; padding: 12px; display: flex; flex-direction: column; gap: 8px; scrollbar-width: thin; scrollbar-color: #1e293b #0a0f1c; min-height: 0; }
.chat-messages::-webkit-scrollbar { width: 6px; }
.chat-messages::-webkit-scrollbar-thumb { background: #1e293b; border-radius: 10px; }

/* MENSAGEM */
.message { display: flex; align-items: flex-start; gap: 8px; margin: 0; }
.message.dice-roll { justify-content: center; }

/* Avatar */
.avatar { width: calc(38px * var(--ui-scale)); height: calc(38px * var(--ui-scale)); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; color: #fff; font-size: 0.8rem; background: #334155; box-shadow: 0 0 8px rgba(0, 0, 0, 0.4); flex-shrink: 0; }

/* Bolha */
.bubble { background: #1e293b; padding: calc(12px * var(--ui-scale)) calc(14px * var(--ui-scale)); border-radius: 14px; max-width: 85%; box-shadow: 0 0 8px rgba(0, 0, 0, 0.3); display: flex; flex-direction: column; }
.bubble.player { background: #111827; }
.bubble.gm { border: 1px solid #6366f1; background: #1e1b4b; }
.bubble.dice { border: 1px solid #22d3ee; background: rgba(34, 211, 238, 0.1); color: #67e8f9; text-align: left; box-shadow: 0 0 10px rgba(34, 211, 238, 0.3); border-radius: 12px; padding: 14px; }

/* Nome, texto e hora */
.bubble .name { font-weight: 600; color: #38bdf8; margin-bottom: 4px; font-size: 0.85rem; }
.bubble .text { color: #f1f5f9; font-size: 0.9rem; line-height: 1.4; }
.bubble.dice .text strong { color: #22d3ee; }
.bubble .time { color: #64748b; font-size: 0.7rem; margin-top: 6px; align-self: flex-end; }

/* CAMPO DE ENTRADA */
.chat-input { background: #0a0f1c; border-top: 1px solid #1e293b; padding: 8px 10px; display: flex; flex-direction: column; gap: 4px; z-index: 10; box-shadow: 0 -4px 10px rgba(0, 0, 0, 0.4); flex-shrink: 0; min-height: auto; }

/* Linha principal */
.input-row { display: flex; align-items: center; gap: 8px; }
.input-row input { flex: 1; background: #1e293b; border: none; border-radius: 10px; padding: calc(12px * var(--ui-scale)); color: #f8fafc; font-size: 0.9rem; outline: none; min-width: 0; }
.input-row input::placeholder { color: #64748b; }
.input-row .send-btn { background: #38bdf8; color: #0f172a; border: none; border-radius: 10px; padding: calc(12px * var(--ui-scale)) calc(14px * var(--ui-scale)); cursor: pointer; font-size: 1.1rem; transition: background 0.3s; flex-shrink: 0; }
.input-row .send-btn:hover { background: #7dd3fc; }

/* Ícones */
.icons { display: flex; justify-content: left; gap: 8px; flex-wrap: wrap; }
.icons button { background: transparent; border: none; color: #38bdf8; font-size: 1rem; cursor: pointer; transition: color 0.3s; padding: 0; flex-shrink: 0; }
.icons button:hover { color: #7dd3fc; }

)
aba-config.css
(
    /* =============================================== */
/* ============= PAINEL DE INTERAÇÃO - ABA DE CONFIG ============= */
/* =============================================== */
/* CONFIGURAÇÕES — Tema Escuro */
.config-tab { display: flex; flex-direction: column; gap: 0px; padding: 0px; color: #e2e8f0; background: #0f172a; min-height: auto; overflow-y: auto; flex: 1; }

/* Cabeçalho */
.config-header h2 { color: #38bdf8; font-size: 1.6rem; margin-bottom: 10px; display: flex; align-items: center; gap: 8px; }
.config-header i { color: #38bdf8; }

/* Cartões */
.config-card { background: #1e293b; border: 1px solid #334155; border-radius: 10px; padding: 20px; box-shadow: 0 2px 6px rgba(0, 0, 0, 0.4); }
.config-card h3 { color: #38bdf8; margin-bottom: 15px; font-size: 1.2rem; }

/* Conta */
.user-info { display: flex; align-items: center; justify-content: space-between; gap: 10px; margin-bottom: 15px; }
.user-avatar { width: 60px; height: 60px; border-radius: 50%; object-fit: cover; border: 2px solid #38bdf8; }
.user-details { flex: 1; text-align: left; }
.user-details strong { display: block; font-size: 1.1rem; color: #f8fafc; }
.user-details span { color: #94a3b8; font-size: 0.9rem; }
.edit-btn { background: none; border: 1px solid #38bdf8; color: #38bdf8; padding: 6px 10px; border-radius: 6px; cursor: pointer; transition: 0.3s; }
.edit-btn:hover { background: rgba(56, 189, 248, 0.2); }

/* Botões de conta */
.account-actions { display: flex; gap: 10px; }
.btn-secondary { background: #475569; color: #fff; border: none; padding: 8px 14px; border-radius: 6px; cursor: pointer; }
.btn-danger { background: #dc2626; color: #fff; border: none; padding: 8px 14px; border-radius: 6px; cursor: pointer; }

/* Jogadores */
.players-list { list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 8px; }
.players-list li { display: flex; align-items: center; justify-content: space-between; background: #0a0f1c; padding: 8px 12px; border-radius: 8px; }
.players-list img { width: 40px; height: 40px; border-radius: 50%; object-fit: cover; margin-right: 10px; }
.players-list span { flex: 1; color: #f1f5f9; }
.players-list small { color: #94a3b8; font-size: 0.85rem; }
.status { width: 10px; height: 10px; border-radius: 50%; }
.status.online { background: #22c55e; }

/* Backup */
.backup-buttons { display: flex; flex-direction: column; gap: 10px; }
.btn-primary { background: #2563eb; color: #fff; border: none; padding: 10px 16px; border-radius: 8px; cursor: pointer; }
.btn-success { background: #16a34a; color: #fff; border: none; padding: 10px 16px; border-radius: 8px; cursor: pointer; }

/* Sobre */
.about p { color: #94a3b8; margin: 4px 0; }
.about strong { color: #f1f5f9; }






/* =============================================== */
/* ============= PAINEL DE INTERAÇÃO - ABA DE CONFIGURAÇÕES ============= */
/* =============================================== */
/* Container principal */
.config-container { background: linear-gradient(180deg, #1e1e2a, #13131c); color: #f3f4f6; padding: 12px; margin: 0; display: flex; flex-direction: column; gap: 0; font-family: "Inter", sans-serif; font-size: 12px; overflow-y: auto; flex: 1; height: 100%; width: 100%; scrollbar-width: thin; scrollbar-color: #334155 transparent; }

.config-container::-webkit-scrollbar { width: 6px; }

.config-container::-webkit-scrollbar-thumb { background: #334155; border-radius: 3px; }

.config-container::-webkit-scrollbar-track { background: transparent; }

/* Cabeçalho */
.config-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px; padding: 0 4px; }

.config-header h2 { font-size: 1rem; color: #38bdf8; font-weight: 600; display: flex; align-items: center; gap: 6px; }

.config-header h2 i { font-size: 1.1rem; }

/* Tabs */
.config-tabs { display: flex; gap: 6px; border-bottom: 1px solid #334155; margin-bottom: 0; padding: 0 12px; }

.config-tab-btn { background: none; border: none; color: #94a3b8; padding: 8px 12px; cursor: pointer; border-radius: 6px 6px 0 0; transition: all 0.25s ease; font-weight: 500; font-size: 0.85rem; }

.config-tab-btn:hover { color: #38bdf8; background: rgba(56, 189, 248, 0.1); }

.config-tab-btn.active { background: rgba(56, 189, 248, 0.2); color: #38bdf8; border-bottom: 2px solid #38bdf8; }

/* Seções de conteúdo */
.config-section { display: none; overflow-y: auto; flex: 1; gap: 0; flex-direction: column; padding: 12px; }

.config-section.active { display: flex; animation: fadeIn 0.3s ease; }

/* Cards com Accordion */
.config-card { background: rgba(30, 41, 59, 0.6); border: 1px solid rgba(56, 189, 248, 0.2); border-radius: 8px; overflow: hidden; transition: all 0.25s ease; margin-bottom: 8px; }

.config-card h3 { color: #38bdf8; font-weight: 600; margin: 0; font-size: 0.9rem; padding: 10px; background: rgba(56, 189, 248, 0.1); cursor: pointer; display: flex; justify-content: space-between; align-items: center; user-select: none; transition: all 0.25s ease; }

.config-card h3:hover { background: rgba(56, 189, 248, 0.15); }

.config-card h3::after { content: "▼"; font-size: 0.7rem; transition: transform 0.25s ease; display: inline-block; }

.config-card.collapsed h3::after { transform: rotate(-90deg); }

.config-card-content { padding: 10px; max-height: 500px; overflow: hidden; transition: max-height 0.25s ease, padding 0.25s ease; }

.config-card.collapsed .config-card-content { max-height: 0; padding: 0 10px; }

/* User Info */
.user-info { display: flex; align-items: center; gap: 12px; margin-bottom: 10px; }

.user-avatar { width: 60px; height: 60px; border-radius: 50%; object-fit: cover; border: 2px solid #38bdf8; flex-shrink: 0; }

.user-details { display: flex; flex-direction: column; flex: 1; }

.user-details strong { color: #f8fafc; font-weight: 600; font-size: 0.9rem; }

.user-details span { color: #94a3b8; font-size: 0.75rem; margin-top: 2px; }

.edit-btn { background: rgba(56, 189, 248, 0.15); border: 1px solid rgba(56, 189, 248, 0.3); color: #38bdf8; padding: 6px 12px; border-radius: 6px; cursor: pointer; font-size: 0.75rem; font-weight: 500; transition: all 0.25s ease; white-space: nowrap; }

.edit-btn:hover { background: rgba(56, 189, 248, 0.3); border-color: #38bdf8; }

/* Account Actions */
.account-actions { display: flex; gap: 8px; flex-direction: column; }

.account-actions button { padding: 8px 12px; border: 1px solid rgba(56, 189, 248, 0.2); border-radius: 6px; cursor: pointer; font-size: 0.8rem; font-weight: 500; transition: all 0.25s ease; }

.btn-secondary { background: rgba(56, 189, 248, 0.1); color: #38bdf8; }

.btn-secondary:hover { background: rgba(56, 189, 248, 0.2); border-color: #38bdf8; }

.btn-danger { background: rgba(239, 68, 68, 0.1); color: #ef4444; border-color: rgba(239, 68, 68, 0.2); }

.btn-danger:hover { background: rgba(239, 68, 68, 0.2); border-color: #ef4444; }

.btn-primary { background: rgba(56, 189, 248, 0.15); border: 1px solid rgba(56, 189, 248, 0.3); color: #38bdf8; padding: 8px 12px; border-radius: 6px; cursor: pointer; font-size: 0.8rem; font-weight: 500; transition: all 0.25s ease; display: flex; align-items: center; gap: 6px; width: 100%; justify-content: center; }

.btn-primary:hover { background: rgba(56, 189, 248, 0.25); border-color: #38bdf8; }

.btn-success { background: rgba(16, 185, 129, 0.1); border: 1px solid rgba(16, 185, 129, 0.3); color: #10b981; padding: 8px 12px; border-radius: 6px; cursor: pointer; font-size: 0.8rem; font-weight: 500; transition: all 0.25s ease; display: flex; align-items: center; gap: 6px; width: 100%; justify-content: center; }

.btn-success:hover { background: rgba(16, 185, 129, 0.2); border-color: #10b981; }

/* Players List */
.players-list { list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 6px; }

.players-list li { display: flex; align-items: center; gap: 10px; background: rgba(30, 41, 59, 0.5); padding: 8px 10px; border-radius: 6px; border: 1px solid rgba(56, 189, 248, 0.1); transition: all 0.25s ease; }

.players-list li:hover { background: rgba(56, 189, 248, 0.1); border-color: rgba(56, 189, 248, 0.3); }

.players-list li img { width: 40px; height: 40px; border-radius: 50%; object-fit: cover; border: 2px solid rgba(56, 189, 248, 0.3); flex-shrink: 0; }

.players-list li span:nth-child(2) { flex: 1; color: #f8fafc; font-weight: 500; font-size: 0.85rem; }

.players-list li small { color: #94a3b8; font-size: 0.7rem; }

.status { width: 8px; height: 8px; border-radius: 50%; flex-shrink: 0; }

.status.online { background: #10b981; box-shadow: 0 0 6px rgba(16, 185, 129, 0.6); }

.status.offline { background: #64748b; }

/* Backup Buttons */
.backup-buttons { display: flex; flex-direction: column; gap: 8px; }

/* About Section */
.config-card.about .config-card-content { padding: 12px; }

.config-card.about p { color: #f3f4f6; font-size: 0.8rem; margin: 6px 0; line-height: 1.4; }

.config-card.about strong { color: #38bdf8; font-weight: 600; }

/* Rodapé */
.config-footer { display: flex; justify-content: center; align-items: center; border-top: 1px solid rgba(56, 189, 248, 0.2); padding: 8px 12px; font-size: 0.7rem; color: #94a3b8; margin-top: auto; background: rgba(56, 189, 248, 0.05); }

)
aba-ficha.css
(
    /* =============================================== */
/* ============= PAINEL DE INTERAÇÃO - ABA DE FICHAS ============= */
/* =============================================== */

/* Container principal */
.fichas-aba { padding: 12px; background: #0f172a; color: #f8fafc; overflow-y: auto; scrollbar-width: thin; scrollbar-color: #38bdf8 transparent; animation: fadeIn 0.3s ease; flex: 1; height: 100%; display: flex; flex-direction: column; gap: 12px; }
@keyframes fadeIn { from {   opacity: 0;   transform: translateY(5px); } to {   opacity: 1;   transform: translateY(0); } }

/* Cabeçalho */
.fichas-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 0; }
.fichas-header h2 { font-family: "Cinzel Decorative", serif; font-size: 1.1rem; color: #38bdf8; display: flex; align-items: center; gap: 8px; letter-spacing: 0.5px; }

/* DESCRIÇÃO DAS ABAS */
.fichas-description { background: rgba(56, 189, 248, 0.08); border: 1px solid rgba(56, 189, 248, 0.2); border-radius: 6px; padding: 8px 12px; font-size: 0.8rem; color: #cbd5e1; display: none; animation: slideDown 0.3s ease; }

.fichas-description.active { display: block; }

@keyframes slideDown { from {   opacity: 0;   transform: translateY(-5px); } to {   opacity: 1;   transform: translateY(0); } }

/* FILTROS DE FICHAS */
.fichas-filtros { display: flex; gap: 8px; margin-bottom: 0; flex-wrap: wrap; }
.fichas-filtros .filtro { background: #1e293b; color: #94a3b8; border: 1px solid #334155; padding: 6px 10px; border-radius: 6px; cursor: pointer; font-weight: 500; font-size: 0.8rem; transition: all 0.25s ease; display: flex; align-items: center; gap: 4px; }
.fichas-filtros .filtro:hover { color: #38bdf8; background: rgba(56, 189, 248, 0.1); }
.fichas-filtros .filtro.active { background: #38bdf8; color: #0f172a; border-color: #38bdf8; box-shadow: 0 0 8px rgba(56, 189, 248, 0.5); }

/* BARRA DE BUSCA */
.fichas-search-bar { display: flex; gap: 8px; margin-bottom: 0; }

.fichas-search-bar input { flex: 1; background: #1e293b; border: 1px solid #334155; border-radius: 6px; padding: 8px 12px; color: #f3f4f6; font-size: 0.8rem; transition: all 0.25s ease; }

.fichas-search-bar input::placeholder { color: #64748b; }

.fichas-search-bar input:focus { outline: none; border-color: #38bdf8; background: #273449; box-shadow: 0 0 8px rgba(56, 189, 248, 0.2); }

.fichas-clear-search { background: rgba(56, 189, 248, 0.15); border: 1px solid rgba(56, 189, 248, 0.3); color: #38bdf8; padding: 8px 12px; border-radius: 6px; cursor: pointer; font-size: 0.8rem; font-weight: 500; transition: all 0.25s ease; }

.fichas-clear-search:hover { background: rgba(56, 189, 248, 0.25); border-color: #38bdf8; }

/* LISTA DE FICHAS COM GRUPOS */
.lista-fichas { display: flex; flex-direction: column; gap: 12px; flex: 1; overflow-y: auto; }

/* Grupo de fichas */
.fichas-group { display: flex; flex-direction: column; gap: 8px; }

.fichas-group-header { display: flex; align-items: center; gap: 8px; padding: 8px 0; border-bottom: 1px solid rgba(56, 189, 248, 0.2); font-size: 0.85rem; font-weight: 600; color: #38bdf8; text-transform: uppercase; letter-spacing: 0.5px; }

.fichas-group-header i { font-size: 0.9rem; }

.fichas-group.empty { display: none; }

/* Card base */
.card-ficha { display: grid; grid-template-columns: 48px 1fr auto auto auto; align-items: center; gap: 10px; background: #1e293b; border-radius: 10px; padding: 8px 12px; border-left: 3px solid #38bdf8; box-shadow: 0 0 6px rgba(0, 0, 0, 0.4); transition: all 0.25s ease; min-width: 0; position: relative; }
.card-ficha:hover { background: #273449; transform: translateY(-3px); box-shadow: 0 0 10px rgba(56, 189, 248, 0.4); }

/* LED de Status */
.ficha-status-led { width: 8px; height: 8px; border-radius: 50%; background: #10b981; box-shadow: 0 0 8px rgba(16, 185, 129, 0.6); flex-shrink: 0; }

.ficha-status-led.inactive { background: #64748b; box-shadow: 0 0 4px rgba(100, 116, 139, 0.4); }

/* Tipos de ficha */
.card-ficha.em-uso { border-left-color: #38bdf8; }
.card-ficha.manual { border-left-color: #ef4444; }
.card-ficha.usuario { border-left-color: #22c55e; }

/* Avatar */
.ficha-avatar { width: 48px; height: 48px; border-radius: 50%; overflow: hidden; border: 1px solid #38bdf8; flex-shrink: 0; box-shadow: 0 0 4px rgba(56, 189, 248, 0.2); }
.ficha-avatar img { width: 100%; height: 100%; object-fit: cover; }

/* Informações */
.ficha-info { display: flex; flex-direction: column; justify-content: center; gap: 2px; }
.ficha-nome { font-size: 0.9rem; font-weight: 600; color: #f8fafc; }
.ficha-desc { font-size: 0.75rem; color: #94a3b8; }

/* Ações */
.ficha-acoes { display: flex; align-items: center; gap: 4px; }
.ficha-acoes .btn-ver,
.ficha-acoes .btn-edit { border: none; cursor: pointer; padding: 5px 8px; border-radius: 6px; font-size: 0.7rem; font-weight: 500; display: flex; align-items: center; gap: 3px; transition: all 0.25s ease; }
.ficha-acoes .btn-ver { background: #0f172a; color: #38bdf8; }
.ficha-acoes .btn-ver:hover { background: #1e3a8a; color: #f8fafc; }
.ficha-acoes .btn-edit { background: #1e3a8a; color: #f8fafc; }
.ficha-acoes .btn-edit:hover { background: #2563eb; transform: scale(1.05); }

/* RODAPÉ DE RESUMO */
.fichas-footer { text-align: center; margin-top: auto; font-size: 0.8rem; color: #94a3b8; letter-spacing: 0.3px; }
.fichas-footer span { font-weight: 600; }
.fichas-footer .jogadores { color: #38bdf8; }
.fichas-footer .monstros { color: #ef4444; }
.fichas-footer .total { color: #94a3b8; }

/* RESPONSIVIDADE */
@media (max-width: 700px) { .card-ficha {   grid-template-columns: 48px 1fr;   grid-template-rows: auto auto auto;   gap: 8px; } .ficha-acoes {   grid-column: span 2;   justify-content: flex-end; } }

)
aba-mapa.css
(
    /* =============================================== */
/* ============= PAINEL DE INTERAÇÃO - ABA DE MAPAS ============= */
/* =============================================== */
.mapas-container { background: linear-gradient(180deg, #1e1e2a, #13131c); color: #f3f4f6; padding: 12px; display: flex; flex-direction: column; gap: 8px; font-family: "Inter", sans-serif; font-size: 12px; overflow-y: auto; flex: 1; height: 100%; scrollbar-width: thin; scrollbar-color: #334155 transparent; }

.mapas-container::-webkit-scrollbar { width: 6px; }

.mapas-container::-webkit-scrollbar-thumb { background: #334155; border-radius: 3px; }

.mapas-container::-webkit-scrollbar-track { background: transparent; }

/* Cabeçalho */
.mapas-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px; padding: 0 4px; }
.mapas-header h2 { font-size: 1rem; color: #38bdf8; font-weight: 600; display: flex; align-items: center; gap: 6px; }
.mapas-header h2 i { font-size: 1.1rem; }
.import-map-btn { background: rgba(56, 189, 248, 0.15); border: 1px solid rgba(56, 189, 248, 0.3); color: #38bdf8; font-weight: 500; border-radius: 6px; padding: 6px 10px; display: flex; align-items: center; gap: 6px; cursor: pointer; transition: 0.3s; font-size: 0.8rem; }
.import-map-btn:hover { background: rgba(56, 189, 248, 0.25); border-color: #38bdf8; }
.import-map-btn i { font-size: 0.9rem; }

/* Tabs */
.mapas-tabs { display: flex; gap: 6px; border-bottom: 1px solid #334155; margin-bottom: 8px; padding: 0 4px; }
.mapas-tab-btn { background: none; border: none; color: #94a3b8; padding: 8px 12px; cursor: pointer; border-radius: 6px 6px 0 0; transition: all 0.25s ease; font-weight: 500; font-size: 0.85rem; }
.mapas-tab-btn:hover { color: #38bdf8; background: rgba(56, 189, 248, 0.1); }
.mapas-tab-btn.active { background: rgba(56, 189, 248, 0.2); color: #38bdf8; border-bottom: 2px solid #38bdf8; }

/* Conteúdo */
.mapas-section { display: none; overflow-y: auto; flex: 1; gap: 8px; flex-direction: column; }
.mapas-section.active { display: flex; animation: fadeIn 0.3s ease; }
@keyframes fadeIn { from {   opacity: 0;   transform: translateY(6px); } to {   opacity: 1;   transform: translateY(0); } }

/* Accordion/Dropdown Cards */
.map-section-card { background: rgba(30, 41, 59, 0.6); border: 1px solid rgba(56, 189, 248, 0.2); border-radius: 8px; overflow: hidden; transition: all 0.25s ease; }

.map-section-card h3 { color: #38bdf8; font-weight: 600; margin: 0; font-size: 0.9rem; padding: 10px; background: rgba(56, 189, 248, 0.1); cursor: pointer; display: flex; justify-content: space-between; align-items: center; user-select: none; transition: all 0.25s ease; }

.map-section-card h3:hover { background: rgba(56, 189, 248, 0.15); }

.map-section-card h3::after { content: "▼"; font-size: 0.7rem; transition: transform 0.25s ease; display: inline-block; }

.map-section-card.collapsed h3::after { transform: rotate(-90deg); }

.map-section-card-content { padding: 10px; max-height: 500px; overflow: hidden; transition: max-height 0.25s ease, padding 0.25s ease; }

.map-section-card.collapsed .map-section-card-content { max-height: 0; padding: 0 10px; }

/* Mapa Atual */
.map-current { display: flex; align-items: center; gap: 10px; }
.map-current img { width: 70px; height: 70px; border-radius: 8px; object-fit: cover; border: 1px solid rgba(56, 189, 248, 0.3); flex-shrink: 0; }
.map-current div strong { color: #f8fafc; font-weight: 600; }
.map-current p { color: #94a3b8; font-size: 0.75rem; margin: 2px 0 0; }

/* Listas */
.map-layers,
.map-lights,
.map-section-card ul { list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 6px; }
.map-layers li,
.map-lights li,
.map-section-card ul li { display: flex; justify-content: space-between; align-items: center; background: rgba(255, 255, 255, 0.03); border-radius: 6px; padding: 6px 8px; color: #f3f4f6; font-size: 0.8rem; }
.map-layers li:hover,
.map-lights li:hover { background: rgba(56, 189, 248, 0.1); }
.map-layers i,
.map-lights i { margin-right: 6px; color: #38bdf8; font-size: 0.85rem; }

/* Checkboxes e inputs */
.map-section-card input[type="checkbox"] { accent-color: #38bdf8; cursor: pointer; width: 16px; height: 16px; }

.map-section-card select { background: #0f172a; color: #f3f4f6; border: 1px solid rgba(56, 189, 248, 0.2); border-radius: 4px; padding: 4px 8px; font-size: 0.75rem; cursor: pointer; transition: all 0.25s ease; width: 100%; margin-top: 4px; margin-bottom: 8px; }

.map-section-card select:hover { border-color: #38bdf8; }

.map-section-card label { display: block; color: #94a3b8; font-size: 0.8rem; margin-top: 8px; margin-bottom: 4px; font-weight: 500; }

/* Cores */
.color-options { display: flex; gap: 8px; margin: 8px 0; }
.color-swatch { width: 28px; height: 28px; border-radius: 6px; cursor: pointer; border: 1px solid rgba(255, 255, 255, 0.2); transition: all 0.25s ease; }
.color-swatch:hover { border-color: #38bdf8; transform: scale(1.1); }
.color-swatch.blue { background: #38bdf8; }
.color-swatch.gray { background: #64748b; }
.color-swatch.white { background: #e2e8f0; border: 1px solid #94a3b8; }

/* Zoom Controls */
.zoom-controls { display: flex; align-items: center; gap: 8px; margin-top: 6px; }
.zoom-btn { background: rgba(56, 189, 248, 0.15); border: 1px solid rgba(56, 189, 248, 0.3); color: #38bdf8; border-radius: 4px; width: 28px; height: 28px; cursor: pointer; font-weight: bold; transition: all 0.25s ease; }
.zoom-btn:hover { background: rgba(56, 189, 248, 0.3); }
.zoom-controls span { color: #94a3b8; font-size: 0.8rem; }

/* Ferramentas Grid */
.tools-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 6px; margin-top: 8px; }
.tools-grid button { display: flex; align-items: center; justify-content: center; gap: 4px; padding: 6px 8px; border-radius: 6px; border: 1px solid rgba(56, 189, 248, 0.2); background: rgba(56, 189, 248, 0.1); color: #38bdf8; cursor: pointer; font-size: 0.75rem; font-weight: 500; transition: all 0.2s ease; }
.tools-grid button:hover { background: rgba(56, 189, 248, 0.2); border-color: #38bdf8; }
.tools-grid i { font-size: 0.8rem; }

/* Rodapé */
.mapas-footer { display: flex; justify-content: space-between; align-items: center; border-top: 1px solid rgba(56, 189, 248, 0.2); padding-top: 8px; font-size: 0.75rem; color: #94a3b8; margin-top: auto; padding: 8px 4px; gap: 8px; flex-wrap: wrap; }
.mapas-footer span { display: flex; align-items: center; gap: 4px; }

)
aba-music.css
(
    /* =============================================== */
/* ============= PAINEL DE INTERAÇÃO - ABA DE MÚSICA ============= */
/* =============================================== */

/* =================== css da ABA DE MÚSICA =================== */
.musica-tab { display: flex; flex-direction: column; gap: 8px; padding: 12px; color: #f3f4f6; background: linear-gradient(180deg, #1e1e2a, #13131c); font-family: "Inter", sans-serif; font-size: 12px; align-items: center; /* center inner content to avoid full-width stretching */ overflow-y: auto; flex: 1; height: 100%; }

/* Música Atual */
.current-music { text-align: center; padding-bottom: 10px; border-bottom: 1px solid rgba(56, 189, 248, 0.2); }

.cover-frame { padding: 4px; border-radius: 10px; background: linear-gradient(135deg, #1b1f27, #0d0f13); box-shadow: inset 0 0 0 1px #2a2d36, 0 0 8px rgba(0, 0, 0, 0.35); width: 160px; /* reduced to fit panel */ height: 160px; margin: 0 auto; }

/* Constrain main blocks to max width to avoid lateral stretch */
.current-music,
.music-list { width: 100%; max-width: 440px; margin-left: auto; margin-right: auto; }

/* Ensure the music list content uses the container width */
.music-list ul { width: 100%; }

.cover { width: 100%; height: 100%; border-radius: 8px; display: block; object-fit: cover; }

.music-title { margin-top: 8px; font-size: 0.95rem; font-weight: 600; color: #38bdf8; letter-spacing: 0.3px; }

.music-artist { margin-top: 2px; font-size: 0.8rem; color: #94a3b8; }

/* Controles */
.controls { margin: 8px 0; display: flex; justify-content: center; gap: 8px; }

.ctrl-btn { width: 36px; height: 36px; border-radius: 50%; border: 1px solid rgba(56, 189, 248, 0.3); background: rgba(30, 41, 59, 0.8); color: #38bdf8; font-size: 0.95rem; cursor: pointer; transition: all 0.25s ease; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }

.ctrl-btn:hover { background: rgba(56, 189, 248, 0.15); border-color: #38bdf8; transform: scale(1.06); }

.ctrl-btn.play { border-color: #38bdf8; box-shadow: 0 0 6px rgba(56, 189, 248, 0.28); }

/* Botão Importar */
.import-btn { width: 100%; padding: 8px 12px; border-radius: 8px; border: 1px solid rgba(56, 189, 248, 0.3); background: rgba(56, 189, 248, 0.15); color: #38bdf8; font-size: 0.85rem; font-weight: 500; cursor: pointer; transition: all 0.25s ease; display: flex; align-items: center; justify-content: center; gap: 6px; }

.import-btn:hover { background: rgba(56, 189, 248, 0.25); border-color: #38bdf8; box-shadow: 0 0 8px rgba(56, 189, 248, 0.2); }

/* Lista de Músicas */
.music-list { flex-grow: 1; overflow-y: auto; display: flex; flex-direction: column; gap: 8px; }

.list-title { margin-bottom: 8px; color: #38bdf8; font-size: 0.9rem; font-weight: 600; letter-spacing: 0.3px; text-transform: uppercase; }

.music-list ul { padding: 0; list-style: none; display: flex; flex-direction: column; gap: 8px; }

.music-list li { padding: 8px 12px; background: rgba(30, 41, 59, 0.6); border: 1px solid rgba(56, 189, 248, 0.2); border-radius: 8px; display: flex; justify-content: space-between; align-items: center; transition: all 0.25s ease; width: 100%; box-sizing: border-box; /* keep padding inside width */ }

.music-list li:hover { background: rgba(56, 189, 248, 0.1); border-color: #38bdf8; transform: translateX(3px); }

.music-list li span { display: flex; flex-direction: column; align-items: flex-start; font-size: 0.8rem; flex: 1; min-width: 0; }

.music-list li strong { color: #38bdf8; font-weight: 600; font-size: 0.85rem; margin-bottom: 2px; }

.music-list li p { color: #94a3b8; font-size: 0.75rem; margin: 0; }

/* Botão Play */
.play-icon { width: 32px; height: 32px; border-radius: 50%; background: rgba(56, 189, 248, 0.15); border: 1px solid rgba(56, 189, 248, 0.3); color: #38bdf8; font-size: 0.85rem; cursor: pointer; transition: all 0.25s ease; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }

.play-icon:hover { background: rgba(56, 189, 248, 0.3); border-color: #38bdf8; transform: scale(1.08); box-shadow: 0 0 8px rgba(56, 189, 248, 0.3); }

/* Scrollbar customizado */
.music-list::-webkit-scrollbar { width: 6px; }

.music-list::-webkit-scrollbar-thumb { background: #334155; border-radius: 3px; }

.music-list::-webkit-scrollbar-track { background: transparent; }

)
character-sheet.css
(
    /* ============================================ Grimório Arcano Premium — Dark Arcane v3 Estilo Premium • Fosco • Zero Neon ============================================ */ /* VARIÁVEIS */
:root { --bg: #08090a; --panel: #0f1314; --panel-2: #0c0f10; --card: #0b0d0e; --muted: #94a3b8; --accent: #4ea3d6; --accent-2: #366b8c; --pad: 14px; --radius: 12px; --fs-title: clamp(14px, 1.1vw, 18px); --fs-small: clamp(12px, 0.9vw, 14px); --shadow: 0 6px 18px rgba(2, 6, 8, 0.6); --gold-1: #e8c070; --gold-2: #c88f34; --accent-blue: #3fb0ff; }

/* RESET */
* { margin: 0; padding: 0; box-sizing: border-box; }

html,
body { height: 100%; background: linear-gradient(180deg, var(--bg), #050607); color: #dceaf6; font-family: Inter, system-ui, Roboto; }

body { padding: 16px; }

/* NOISE */
body::before { content: ""; position: fixed; inset: 0; pointer-events: none; background-image: url("data:image/svg+xml; utf8,<svg xmlns='http://www.w3.org/2000/svg' width='120' height='120'><filter id='n'><feTurbulence baseFrequency='0.9' numOctaves='1' stitchTiles='stitch'/><feColorMatrix type='saturate' values='0'/></filter><rect width='120' height='120' filter='url(%23n)' opacity='0.02'/></svg>"); opacity: 1; mix-blend-mode: overlay; }

/* LAYOUT */
.layout { display: grid; grid-template-columns: clamp(300px, 20vw, 380px) 1fr clamp(320px, 22vw, 420px); gap: 18px; min-height: 100vh; padding: 18px; }

/* PAINÉIS */
.panel { background: linear-gradient(180deg, var(--panel), var(--panel-2)); border-radius: calc(var(--radius) + 4px); padding: var(--pad); border: 1px solid rgba(78, 163, 214, 0.06); box-shadow: var(--shadow); overflow: auto; }

.center { border-left: 1px solid rgba(255, 255, 255, 0.03); border-right: 1px solid rgba(255, 255, 255, 0.03); }

/* TÍTULOS */
.title { color: var(--accent); font-weight: 700; font-size: var(--fs-title); margin-bottom: 10px; display: flex; align-items: center; }

.title::after { content: ""; flex: 1; height: 2px; margin-left: 12px; border-radius: 2px; background: linear-gradient(90deg, transparent, var(--accent)); opacity: 0.9; }

/* AVATAR */
.avatar img { width: 100%; height: 220px; object-fit: cover; border-radius: 10px; border: 1px solid rgba(255, 255, 255, 0.04); box-shadow: inset 0 -10px 30px rgba(2, 6, 8, 0.6); }

/* ID TABLE */
.id-table { margin-top: 12px; font-size: var(--fs-small); }

.id-table div { display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px dashed rgba(255, 255, 255, 0.03); }

.id-table span { color: var(--muted); }

/* ATRIBUTOS */
.attr-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; margin-top: 12px; }

.attr { background: linear-gradient(   180deg,   rgba(255, 255, 255, 0.01),   rgba(0, 0, 0, 0.06) ); padding: 10px; border-radius: 10px; border: 1px solid rgba(255, 255, 255, 0.03); text-align: center; font-size: 13px; }

.attr .lbl { color: var(--muted); font-weight: 600; }

.attr .v { color: var(--accent); font-weight: 800; font-size: 18px; }

.attr .m { font-size: 12px; color: #bcd8e8; margin-top: 6px; }

/* ABAS */
.tabs { display: flex; gap: 8px; margin: 6px 0 12px; flex-wrap: wrap; }

.tab { padding: 8px 12px; border-radius: 999px; background: transparent; border: 1px solid rgba(255, 255, 255, 0.04); color: var(--muted); cursor: pointer; font-weight: 600; font-size: 13px; transition: 0.18s ease; backdrop-filter: blur(2px); }

.tab:hover { transform: translateY(-2px); }

.tab.active { color: #042231; background: linear-gradient(180deg, var(--accent), var(--accent-2)); box-shadow: 0 6px 20px rgba(46, 90, 120, 0.16); }

/* COMBATE */
.combat-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; }

.combat-box { background: linear-gradient(   180deg,   rgba(255, 255, 255, 0.01),   rgba(0, 0, 0, 0.06) ); padding: 10px; border-radius: 10px; border: 1px solid rgba(255, 255, 255, 0.04); text-align: center; font-size: 13px; }

.combat-box .big { font-size: 16px; color: var(--accent); font-weight: 700; margin-top: 6px; }

/* BOX */
.box { background: linear-gradient(   180deg,   rgba(255, 255, 255, 0.01),   rgba(0, 0, 0, 0.05) ); padding: 10px; border-radius: 10px; border: 1px solid rgba(255, 255, 255, 0.03); margin-bottom: 10px; font-size: 13px; }

/* ============================================ PERÍCIAS — Dark Arcane Premium v3 ============================================ */

.skills-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 14px; margin-top: 14px; }

/* CARD BASE */
.skill-card { background: linear-gradient(180deg, #0d1012, #090b0c); border: 1px solid rgba(255, 255, 255, 0.035); border-radius: 12px; padding: 12px 14px; display: flex; align-items: center; justify-content: space-between; transition: 0.2s ease; font-size: 13px; position: relative; overflow: hidden; }

/* Fosco */
.skill-card::before { content: ""; position: absolute; inset: 0; background: radial-gradient(   ellipse at top,   rgba(255, 255, 255, 0.03),   transparent 70% ); opacity: 0.4; pointer-events: none; }

/* Hover */
.skill-card:hover { border-color: var(--accent); transform: translateY(-3px); box-shadow: 0 6px 22px rgba(30, 70, 95, 0.25); }

/* LADO ESQUERDO */
.skill-left { display: flex; flex-direction: column; gap: 2px; }

.skill-name { font-weight: 700; color: #e5f2ff; letter-spacing: 0.3px; }

.skill-attr { font-size: 11px; color: var(--muted); opacity: 0.85; }

/* LADO DIREITO */
.skill-right { font-size: 16px; font-weight: 800; color: var(--accent); text-align: right; text-shadow: 0 0 6px rgba(78, 163, 214, 0.12); min-width: 38px; }

/* PROFICIÊNCIA */
.skill-card.proficient { border-color: rgba(78, 163, 214, 0.25); background: linear-gradient(180deg, #0e1417, #0b0e11); box-shadow: inset 0 0 14px rgba(78, 163, 214, 0.12),   0 0 0 1px rgba(78, 163, 214, 0.08); }

.skill-card.proficient .skill-right { color: var(--accent); text-shadow: 0 0 8px rgba(78, 163, 214, 0.35); }

.skill-card.proficient::after { content: "★"; position: absolute; top: 8px; right: 10px; font-size: 12px; color: rgba(78, 163, 214, 0.45); pointer-events: none; }

/* ============================================ ESPECIALIZAÇÕES — Premium Fosco ============================================ */
.spec-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 12px; margin-top: 16px; }

.spec-card { background: linear-gradient(180deg, #0c0f10, #090c0d); border-radius: 12px; border: 1px solid rgba(255, 255, 255, 0.04); padding: 12px; display: flex; gap: 12px; align-items: flex-start; transition: 0.18s ease; font-size: 13px; }

.spec-card.unlocked { border-color: var(--accent); box-shadow: 0 0 14px rgba(78, 163, 214, 0.14); }

.spec-card.locked { opacity: 0.45; }

.spec-icon { font-size: 26px; }

.spec-content { display: flex; flex-direction: column; }

.spec-name { font-size: 15px; color: #dceaf6; font-weight: 700; }

.spec-req { margin-top: 4px; font-size: 12px; color: var(--muted); opacity: 0.85; }

/* ===================================================== MAGIAS — LISTA + SLOTS + POPUP ===================================================== */
.spell-slots { display: flex; gap: 12px; margin-bottom: 16px; flex-wrap: wrap; }

.spell-slot-card { width: 72px; height: 72px; border-radius: 14px; border: 1px solid rgba(255, 255, 255, 0.05); background: linear-gradient(180deg, #0b0e10, #070b0d); position: relative; overflow: hidden; display: flex; align-items: flex-end; justify-content: center; padding-bottom: 6px; font-size: 11px; color: var(--muted); transition: 0.2s ease; }

.spell-slot-card:hover { border-color: var(--accent); transform: translateY(-3px); }

.spell-slot-card img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; opacity: 0.85; }

.slot-label { position: relative; z-index: 3; text-shadow: 0 2px 4px rgba(0, 0, 0, 0.6); font-weight: 600; }

.spell-list { display: flex; flex-direction: column; gap: 12px; }

.spell-card { background: linear-gradient(180deg, #0b0d0e, #0a0c0d); border: 1px solid rgba(78, 163, 214, 0.08); border-radius: 12px; padding: 10px 12px; display: flex; gap: 12px; align-items: center; cursor: pointer; transition: 0.18s ease; }

.spell-card:hover { border-color: var(--accent); transform: translateY(-3px); box-shadow: 0 8px 22px rgba(20, 60, 80, 0.25); }

.thumb { width: 56px; height: 56px; border-radius: 10px; border: 1px solid rgba(255, 255, 255, 0.05); object-fit: cover; background: #111; }

.spell-info { flex: 1; display: flex; flex-direction: column; }

.spell-name { font-size: 14px; font-weight: 700; color: #d8e8f7; }

.spell-meta { display: flex; gap: 8px; margin-top: 4px; font-size: 11px; color: var(--muted); }

/* POPUP */
.spell-backdrop { position: fixed; inset: 0; background: rgba(0, 0, 0, 0.55); opacity: 0; pointer-events: none; transition: 0.25s ease; z-index: 900; }

.spell-backdrop.show { opacity: 1; pointer-events: auto; }

.spell-popup { position: fixed; left: 50%; top: 50%; transform: translate(-50%, -50%) scale(0.85); width: 320px; max-width: 90%; background: linear-gradient(180deg, #0b0d0e, #090c0d); border: 1px solid rgba(78, 163, 214, 0.12); border-radius: 14px; box-shadow: 0 8px 26px rgba(0, 0, 0, 0.55); opacity: 0; pointer-events: none; transition: 0.25s ease; z-index: 999; }

.spell-popup.show { opacity: 1; pointer-events: auto; transform: translate(-50%, -50%) scale(1); }

.popup-header { padding: 10px 14px; background: rgba(255, 255, 255, 0.02); border-bottom: 1px solid rgba(255, 255, 255, 0.04); border-radius: 14px 14px 0 0; cursor: grab; display: flex; justify-content: space-between; align-items: center; }

.popup-title { font-size: 15px; font-weight: 700; color: var(--accent); }

.popup-close { background: none; border: none; color: var(--muted); font-size: 18px; cursor: pointer; }

.popup-body { padding: 14px; }

.popup-thumb { width: 86px; height: 86px; border-radius: 10px; border: 1px solid rgba(255, 255, 255, 0.05); float: right; margin-left: 12px; object-fit: cover; background: #111; }

.popup-meta { display: flex; gap: 8px; margin-bottom: 12px; font-size: 12px; color: var(--muted); }

.popup-info { margin-bottom: 10px; font-size: 13px; }

.popup-info strong { display: block; color: var(--accent); margin-bottom: 3px; }

/* TEXTAREA */
textarea { width: 100%; min-height: 88px; background: linear-gradient(180deg, #071015, #051018); border: 1px solid rgba(255, 255, 255, 0.03); padding: 12px; border-radius: 10px; color: #dceaf6; font-size: 13px; resize: vertical; }

/* CHART */
.chart-wrapper { max-width: 700px; height: 360px; margin: 0 auto 20px; }

.chart-wrapper canvas { width: 100% !important; height: 100% !important; }

/* RESPONSIVO */
@media (max-width: 1200px) { .layout {   grid-template-columns: clamp(260px, 26vw, 300px) 1fr clamp(       260px,       24vw,       320px     ); } }

@media (max-width: 900px) { .layout {   grid-template-columns: 1fr;   gap: 12px; }
 .right {   grid-column: 1/-1; } }

@media (max-width: 420px) { .attr-grid {   grid-template-columns: repeat(2, 1fr); }
 .combat-grid {   grid-template-columns: 1fr; }
 .avatar img {   height: 160px; }
 .spell-card {   flex-direction: column;   align-items: flex-start;   gap: 8px; }
 .spell-popup {   width: 94%; } }

/* ============================================================  Inventory HUD (scoped to #tab-inventario to avoid global overrides)  Imported and adapted from `pagina - inventory.css`
============================================================ */

#tab-inventario .hud-container { display: flex; gap: 20px; width: 100%; max-width: 1200px; margin: 18px 0; padding: 18px;
 border-radius: 12px; backdrop-filter: blur(10px); background: rgba(12, 16, 22, 0.28); border: 1px solid rgba(120, 180, 225, 0.12); box-shadow: 0 0 18px rgba(0, 150, 255, 0.04),   inset 0 0 14px rgba(0, 80, 160, 0.04); }

/* Removed empty rule; specific item detail styles follow below for both inventory scope  and when the details panel is cloned into the right-side .panel.right */
#tab-inventario .panel-title { text-align: center; font-size: 18px; margin-bottom: 22px; color: #a7d3ff; font-weight: 600; letter-spacing: 3px; text-transform: uppercase; opacity: 0.9; }

#tab-inventario .panel-title::after { content: ""; display: block; width: 50%; height: 1px; margin: 10px auto 0; background: rgba(150, 200, 255, 0.25); }

#tab-inventario .section-title { margin: 4px 0 12px; font-size: 14px; text-transform: uppercase; letter-spacing: 2px; color: #8fc4ff; opacity: 0.7; }

#tab-inventario .equipped-section { margin-bottom: 26px; }

#tab-inventario .equipped-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; }

#tab-inventario .slot-empty { height: 100px; border-radius: 10px; border: 1px dashed rgba(130, 170, 220, 0.35); background: rgba(20, 25, 34, 0.22); color: transparent;
 font-size: 12px; letter-spacing: 2px; display: flex; align-items: center; justify-content: center; text-transform: uppercase;
 backdrop-filter: blur(1px); }

#tab-inventario .grid { display: grid; grid-template-columns: repeat(5, 1fr); gap: 14px; }

#tab-inventario .item-card { position: relative;
 background: rgba(16, 20, 28, 0.55); border: 1px solid rgba(120, 180, 230, 0.22); border-radius: 10px; height: 100px; overflow: hidden; cursor: pointer;
 display: flex; align-items: center; justify-content: center;
 transition: 0.15s ease; }

#tab-inventario .item-card:hover { transform: scale(1.04); border-color: rgba(170, 225, 255, 0.65); }

#tab-inventario .item-card.active { border-color: #00aaff; box-shadow: 0 0 15px rgba(0, 150, 255, 0.45),   inset 0 0 12px rgba(0, 180, 255, 0.15); }

#tab-inventario .item-card img { width: 100%; height: 100%; object-fit: cover; opacity: 0.88; transition: opacity 0.15s; }

#tab-inventario .item-card:hover img { opacity: 1; }

#tab-inventario .equipped-item { border-color: rgba(0, 160, 255, 0.95) !important; box-shadow: inset 0 0 16px rgba(0, 160, 255, 0.25),   0 0 14px rgba(0, 160, 255, 0.28); }

#tab-inventario .equipped-item img { opacity: 1; }

#tab-inventario .marker.equipped { position: absolute; top: 6px; left: 6px; font-size: 13px; font-weight: 700;
 padding: 3px 7px;
 background: rgba(0, 150, 255, 0.5); border: 1px solid rgba(0, 150, 255, 0.65); border-radius: 5px;
 color: #e9f7ff; backdrop-filter: blur(2px); }

#tab-inventario .qty { position: absolute; bottom: 6px; right: 6px;
 font-size: 15px; font-weight: 800; padding: 4px 10px;
 background: rgba(0, 0, 0, 0.75); color: #ffffff;
 border-radius: 6px; border: 1px solid rgba(255, 255, 255, 0.45);
 box-shadow: 0 0 8px rgba(0, 150, 255, 0.55); backdrop-filter: blur(2px); letter-spacing: 0.7px; opacity: 1; }

#tab-inventario .footer-info { display: flex; justify-content: space-between; margin-top: 20px; padding-top: 15px;
 border-top: 1px solid rgba(120, 180, 230, 0.18); font-size: 13px; opacity: 0.75; }

#tab-inventario .filter { cursor: pointer; transition: 0.15s; }

#tab-inventario .filter:hover { color: #d6ecff; }

#tab-inventario #item-name { margin-bottom: 12px; font-size: 22px; font-weight: 600;
 color: #d9eeff; text-shadow: 0 0 6px rgba(0, 140, 255, 0.35); }

#tab-inventario #item-info p { margin: 8px 0; font-size: 15px; color: #cbe3ff; }

#tab-inventario #reqs p { margin: 6px 0; font-size: 14px; color: #9fc9ff; }

#tab-inventario #equip-btn,
#tab-inventario #consume-btn { width: 100%; margin-top: 18px; padding: 12px;
 font-size: 15px; font-weight: 600;
 border-radius: 8px; border: 1px solid rgba(120, 180, 230, 0.35);
 background: rgba(20, 28, 38, 0.65); color: #caf1ff;
 cursor: pointer; transition: 0.18s ease; }

#tab-inventario #equip-btn:hover:not(:disabled),
#tab-inventario #consume-btn:hover:not(:disabled) { background: rgba(0, 150, 255, 0.38); border-color: rgba(0, 150, 255, 0.75); }

#tab-inventario #equip-btn:disabled,
#tab-inventario #consume-btn:disabled { opacity: 0.4; cursor: not-allowed; }

/* pequenas adaptações responsivas no escopo */
@media (max-width: 1200px) { #tab-inventario .grid {   grid-template-columns: repeat(4, 1fr); } }

@media (max-width: 900px) { #tab-inventario .grid {   grid-template-columns: repeat(3, 1fr); } }

@media (max-width: 420px) { #tab-inventario .grid {   grid-template-columns: repeat(2, 1fr); } #tab-inventario .equipped-grid {   grid-template-columns: repeat(2, 1fr); } }

/* ========================================  INVENTORY DETAILS PANEL - Clean & Seamless
======================================== */

.panel.right .details-panel { width: 100%; height: 100%; display: flex; flex-direction: column; gap: 12px; padding: 0; background: transparent; border: none; box-shadow: none; overflow: hidden; }

/* Item Showcase - Image with glow aura */
.panel.right .item-showcase { position: relative; width: 100%; height: 240px; display: flex; align-items: center; justify-content: center; border-radius: 12px; background: linear-gradient(   180deg,   rgba(30, 40, 50, 0.4),   rgba(15, 20, 25, 0.6) ); border: 1px solid rgba(255, 200, 110, 0.08); overflow: hidden; margin-bottom: 8px; }

.panel.right .showcase-aura { position: absolute; width: 220px; height: 220px; border-radius: 50%; background: radial-gradient(   circle at 40% 35%,   rgba(255, 240, 190, 0.6) 0%,   rgba(180, 140, 60, 0.2) 25%,   rgba(30, 100, 150, 0.05) 55%,   transparent 75% ); filter: blur(18px) saturate(105%); z-index: 1; pointer-events: none; animation: orb-pulse 3.2s ease-in-out infinite; }

.panel.right .item-showcase img { width: 150px; height: auto; max-height: 200px; object-fit: contain; z-index: 2; position: relative; filter: drop-shadow(0 8px 20px rgba(0, 0, 0, 0.5)); }

/* Scrollable Content Area */
.panel.right .details-content { flex: 1; overflow-y: auto; padding-right: 4px; display: flex; flex-direction: column; gap: 14px; }

/* Item Header */
.panel.right .item-header { display: flex; flex-direction: column; gap: 4px; padding-bottom: 8px; border-bottom: 1px solid rgba(255, 200, 110, 0.1); }

.panel.right .item-header h2 { font-size: 20px; font-weight: 700; color: #e8c070; margin: 0; text-shadow: 0 2px 8px rgba(30, 18, 6, 0.3); }

.panel.right .item-type { font-size: 11px; color: #3fb0ff; font-weight: 600; letter-spacing: 1px; text-transform: uppercase; }

/* Sections */
.panel.right .section { display: flex; flex-direction: column; gap: 6px; }

.panel.right .section-title { font-size: 12px; color: #d9c9a0; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; opacity: 0.9; padding-bottom: 4px; border-bottom: 1px solid rgba(255, 200, 110, 0.08); }

/* Description */
.panel.right .item-desc { font-size: 13px; color: #e9dcc0; line-height: 1.5; background: linear-gradient(   180deg,   rgba(255, 255, 255, 0.01),   rgba(0, 0, 0, 0.05) ); padding: 8px 10px; border-radius: 6px; border: 1px solid rgba(200, 150, 60, 0.08); margin: 0; }

/* Properties Grid */
.panel.right .properties-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 8px; }

.panel.right .property { display: flex; justify-content: space-between; align-items: center; padding: 8px 10px; border-radius: 6px; background: linear-gradient(   90deg,   rgba(0, 0, 0, 0.1),   rgba(255, 255, 255, 0.01) ); border: 1px solid rgba(200, 150, 60, 0.08); font-size: 12px; }

.panel.right .prop-label { color: #c9b89a; font-weight: 600; }

.panel.right .prop-value { color: #fff9e6; font-weight: 700; text-align: right; }

/* Effect Box */
.panel.right .effect-box { display: flex; flex-direction: column; gap: 4px; padding: 10px; border-radius: 6px; background: linear-gradient(   180deg,   rgba(60, 150, 240, 0.08),   rgba(255, 200, 110, 0.04) ); border: 1px solid rgba(60, 150, 240, 0.12); }

.panel.right .effect-name { font-size: 13px; color: #3fb0ff; font-weight: 700; margin: 0; }

.panel.right .effect-desc { font-size: 12px; color: #d4e4f0; line-height: 1.4; margin: 0; }

/* Requirements */
.panel.right .requirements { display: grid; grid-template-columns: repeat(3, 1fr); gap: 6px; }

.panel.right .req-item { padding: 8px; border-radius: 6px; background: rgba(0, 0, 0, 0.15); border: 1px solid rgba(200, 150, 60, 0.08); font-size: 12px; color: #d9c9a0; text-align: center; font-weight: 500; }

/* Action Buttons */
.panel.right .action-buttons { display: flex; flex-direction: column; gap: 8px; margin-top: auto; padding-top: 8px; border-top: 1px solid rgba(255, 200, 110, 0.08); }

.panel.right #equip-btn,
.panel.right #consume-btn { width: 100%; padding: 10px; font-size: 13px; font-weight: 600; border-radius: 8px; border: 1px solid rgba(200, 150, 60, 0.2); background: linear-gradient(   180deg,   rgba(255, 200, 110, 0.1),   rgba(60, 150, 240, 0.08) ); color: #e9dcc0; cursor: pointer; transition: 0.2s ease; text-transform: uppercase; letter-spacing: 0.5px; }

.panel.right #equip-btn:hover:not(:disabled),
.panel.right #consume-btn:hover:not(:disabled) { background: linear-gradient(   180deg,   rgba(255, 200, 110, 0.18),   rgba(60, 150, 240, 0.14) ); border-color: rgba(200, 150, 60, 0.35); transform: translateY(-1px); box-shadow: 0 4px 12px rgba(255, 200, 110, 0.1); }

.panel.right #equip-btn:disabled,
.panel.right #consume-btn:disabled { opacity: 0.4; cursor: not-allowed; background: rgba(0, 0, 0, 0.2); }

/* Scrollbar customization */
.panel.right .details-content::-webkit-scrollbar { width: 6px; }

.panel.right .details-content::-webkit-scrollbar-track { background: rgba(0, 0, 0, 0.1); border-radius: 3px; }

.panel.right .details-content::-webkit-scrollbar-thumb { background: rgba(200, 150, 60, 0.25); border-radius: 3px; }

.panel.right .details-content::-webkit-scrollbar-thumb:hover { background: rgba(200, 150, 60, 0.45); }

/* ========================================  Keyframes for animations
======================================== */

@keyframes orb-pulse { 0% {   transform: scale(0.95);   opacity: 0.9; } 50% {   transform: scale(1.05);   opacity: 0.8; } 100% {   transform: scale(0.95);   opacity: 0.9; } }

)
Painel-Iniciativa.css
(
    /* ==================================================  VARIÁVEIS GLOBAIS  ================================================== */
:root { --bg-dark: #0b1020; --bg-panel: #0f172a; /* match Interaction panel */ --bg-card: #0a0f1c; /* darker card background */
 --primary: #38bdf8; /* accent color (tabs/buttons) */ --secondary: #0a0f1c;
 --danger: #ef4444; --success: #22c55e; --info: #38bdf8;
 --text-main: #f8fafc; /* brighten text to match interaction */ --text-muted: #9ca3af;
 --radius: 14px; --transition: 0.25s ease;
 --ui-scale: 1; }

/* ==================================================  HEADER / VOLTAR  ================================================== */
.initiative-header { display: flex; align-items: center; padding-bottom: 8px; border-bottom: 1px solid #1e293b; }

.back-btn { width: 38px; height: 38px; border-radius: 10px; border: 1px solid rgba(255, 255, 255, 0.03); background: rgba(255, 255, 255, 0.02); color: var(--primary); cursor: pointer; transition: var(--transition); }
.back-btn:hover { transform: scale(1.1); background: rgba(56, 189, 248, 0.08); }

/* ==================================================  TÍTULO  ================================================== */
.initiative-panel h2 { font-size: 0.95rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; color: var(--primary); }

/* ==================================================  TOP BAR (MODELO 1)  ================================================== */
.panel-top { display: flex; align-items: center; justify-content: space-between; }

.btn-icon { width: 38px; height: 38px; border-radius: 50%; border: 1px solid rgba(255, 255, 255, 0.15); background: rgba(255, 255, 255, 0.05); color: var(--primary); cursor: pointer; transition: var(--transition); }
.btn-icon:hover { transform: scale(1.12); box-shadow: 0 0 12px rgba(192, 132, 252, 0.45); }

.chronometer { display: flex; align-items: center; gap: 8px; font-weight: bold; }

/* ==================================================  ENTIDADE ATIVA (MODELO 1)  ================================================== */
.entity-card { display: flex; gap: 12px; padding: 12px; border-radius: var(--radius);
 background: linear-gradient(   145deg,   rgba(8, 20, 26, 0.06),   rgba(10, 15, 20, 0.95) ); border: 1px solid rgba(30, 41, 59, 0.28);
 box-shadow: 0 0 18px rgba(2, 8, 15, 0.35); }

.entity-image img { width: 120px; height: 200px; object-fit: cover; border-radius: var(--radius); border: 2px solid var(--primary); }

.entity-info { flex: 1; display: flex; flex-direction: column; gap: 8px; }

/* Nome */
.entity-name-box { padding: 6px 10px; border-radius: 8px; background: rgba(11, 16, 32, 0.16); border: 1px solid rgba(56, 189, 248, 0.12); }
.entity-name { font-weight: bold; }

/* Barras */
.bar-group { display: flex; flex-direction: column; gap: 4px; }
.bar-label { font-size: 0.65rem; text-transform: uppercase; color: var(--text-muted); }
.bar { height: 8px; border-radius: 6px; background: rgba(255, 255, 255, 0.1); overflow: hidden; }
.bar .fill { height: 100%; transition: width 0.4s ease; }
.bar.life .fill { background: linear-gradient(90deg, var(--danger), #f97316, var(--success)); }
.bar.stamina .fill { background: linear-gradient(90deg, #38bdf8, #7dd3fc); }

/* Status */
.status-container { display: flex; flex-direction: column; gap: 10px; }
.status { position: relative; display: flex; /* full-width pill */ align-items: center; gap: 12px; font-size: 0.85rem; padding: 10px 12px; border-radius: 10px; background: rgba(255, 255, 255, 0.04); border: 1px solid rgba(255, 255, 255, 0.12); cursor: default;
 /* make each status occupy full row and prevent internal breaks */ width: 100%; box-sizing: border-box; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.status.freeze { color: #7dd3fc; border-color: #7dd3fc; }
.status.buff { color: #86efac; border-color: #86efac; }

/* Tooltip */
.status::after { content: attr(data-desc); position: absolute; bottom: calc(100% + 8px); left: 50%; transform: translateX(-50%); padding: 8px 10px; max-width: 260px; width: auto; font-size: 0.75rem; line-height: 1.2; color: #e5e7eb; background: rgba(11, 16, 32, 0.98); border-radius: 8px; opacity: 0; pointer-events: none; transition: opacity 0.18s ease, transform 0.18s ease; box-shadow: 0 6px 18px rgba(0, 0, 0, 0.45); z-index: 9999; white-space: normal; word-break: break-word; }
.status:hover::after { opacity: 1; transform: translateX(-50%) translateY(-6px); }

/* ==================================================  ORDEM DE INICIATIVA (MODELO 1)  ================================================== */
.initiative-track { display: flex; justify-content: center; gap: 10px; }

.init-icon { width: 42px; height: 42px; border-radius: 50%; overflow: hidden; border: 2px solid rgba(255, 255, 255, 0.3); cursor: pointer; transition: var(--transition); }
.init-icon img { width: 100%; height: 100%; object-fit: cover; }
.init-icon:hover { transform: scale(1.1); }
.init-icon.active { opacity: 0; transform: scale(0); }

/* ==================================================  AÇÕES (MODELO 1)  ================================================== */
.action-container { flex: 1; display: flex; gap: 12px; }

.actions-vertical { display: flex; flex-direction: column; gap: 8px; min-width: 90px; }

.category-btn { padding: 10px; border-radius: var(--radius); border: none; font-size: 0.75rem; font-weight: bold; color: #fff; background: linear-gradient(   135deg,   rgba(56, 189, 248, 0.14),   rgba(56, 189, 248, 0.06) ); cursor: pointer; transition: var(--transition); }
.category-btn:hover { transform: scale(1.05); }

.options-list-panel { flex: 1; display: flex; flex-direction: column; gap: 8px; max-height: 300px; overflow-y: auto; box-sizing: border-box; }

/* Option item styling: subtle light-blue border to highlight actions */
.option-item { background: rgba(255, 255, 255, 0.02); border: 1px solid rgba(56, 189, 248, 0.06); /* light-blue border */ padding: 12px; border-radius: 10px; transition: box-shadow var(--transition), transform 0.12s ease,   border-color var(--transition); cursor: pointer; box-sizing: border-box; }
.option-item:hover { border-color: rgba(56, 189, 248, 0.16); box-shadow: 0 6px 18px rgba(56, 189, 248, 0.06); transform: translateY(-3px); }
.option-item.disabled { opacity: 0.5; cursor: not-allowed; border-color: rgba(255, 255, 255, 0.03); }

/* Make category buttons show a highlighted border when active/focused */
.category-btn.active,
.category-btn:focus { box-shadow: 0 0 0 4px rgba(56, 189, 248, 0.06); border: 1px solid rgba(56, 189, 248, 0.12); outline: none; }

/* ==================================================  TEMA  ================================================== */
.theme-toggle { display: flex; justify-content: center; align-items: center; gap: 8px; padding: 8px; background: rgba(255, 255, 255, 0.05); border-radius: 10px; }

.switch { position: relative; width: 48px; height: 24px; }
.switch input { opacity: 0; }
.slider { position: absolute; inset: 0; background: #374151; border-radius: 30px; }
.slider::before { content: ""; position: absolute; width: 18px; height: 18px; top: 3px; left: 3px; background: #fff; border-radius: 50%; transition: 0.3s; }
.switch input:checked + .slider::before { transform: translateX(24px); }

/* ==================================================  AVATAR  ================================================== */
.player-avatar { align-self: center; /* center horizontally within the column layout */ position: relative; width: 52px; height: 52px; border-radius: 50%; overflow: hidden; border: 3px solid var(--info); cursor: pointer; transition: transform var(--transition); }
.player-avatar:hover { transform: scale(1.04); }
.player-avatar img { width: 100%; height: 100%; object-fit: cover; }
.status-dot { position: absolute; bottom: 4px; right: 4px; width: 10px; height: 10px; background: var(--success); border-radius: 50%; }

)
Painel-Interação.css
(
    /* =============================================== */
/* ============= PAINEL DE INTERAÇÃO ============= */
/* =============================================== */

/* Abas superiores */
.tabs { display: flex; justify-content: space-around; background: #0a0f1c; padding: 10px; border-bottom: 1px solid #1e293b; flex-shrink: 0; }
.tab { background: transparent; border: none; font-weight: 500; cursor: pointer; color: #94a3b8; padding: 8px 12px; border-radius: 8px; transition: background 0.3s, color 0.3s; }
.tab:hover { background: rgba(148, 163, 184, 0.1); }
.tab.active { color: #38bdf8; background: rgba(56, 189, 248, 0.15); border-bottom: 2px solid #38bdf8; }

/* Estilos para conteúdo das abas */
.tab-content { display: none; flex: 1; height: 100%; overflow: hidden; margin: 0; padding: 0; }
.tab-content.active { display: flex; flex-direction: column; }

)
Painel-Mapa.css
(
    /* =============================================== */
/* ============= MAPA CENTRAL ============= */
/* =============================================== */
*,
*::before,
*::after { box-sizing: border-box; }

html,
body { width: 100%; height: 100%; margin: 0; }

/* =============================================== */
/* MAPA CENTRAL (CONTAINER ANTIGO) */
/* =============================================== */

.map-area { position: absolute; top: 0; left: 0; right: 0; bottom: 0; width: 100%; height: 100%; overflow: hidden; border-radius: 0; box-shadow: none; background: #0f172a; }

/* =============================================== */
/* VTT */
/* =============================================== */

.vtt { position: relative; width: 100%; height: 100%; overflow: hidden;
 /* variável usada pelo JS */ --cell-size: 50px; }

/* =============================================== */
/* MAPA */
/* =============================================== */

.map { position: relative; width: 100%; height: 100%; outline: none; /* permite foco sem borda */ }

/* imagem do mapa */
.map-image { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; z-index: 1; display: block; user-select: none; pointer-events: none; /* clique passa para o mapa */ }

/* =============================================== */
/* GRID */
/* =============================================== */

.grid { position: absolute; inset: 0; z-index: 2; pointer-events: none;
 background-image: linear-gradient(     to right,     rgba(0, 0, 0, 0.35) 1px,     transparent 1px   ),   linear-gradient(to bottom, rgba(0, 0, 0, 0.35) 1px, transparent 1px); background-size: var(--cell-size) var(--cell-size); }

/* =============================================== */
/* DESTAQUE DE CÉLULA */
/* =============================================== */

.cell-highlight { position: absolute; width: var(--cell-size); height: var(--cell-size);
 background: rgba(255, 255, 0, 0.12); border: 2px dashed rgba(255, 255, 0, 0.6);
 pointer-events: none; opacity: 0; z-index: 5;
 transition: opacity 160ms linear; }

.cell-highlight.visible { opacity: 1; }

/* =============================================== */
/* TOKENS */
/* =============================================== */

.token { position: absolute; z-index: 4;
 width: calc(var(--cell-size) * 0.9 + 20px); height: calc(var(--cell-size) * 0.9 + 20px);
 border-radius: 50%; overflow: hidden; border: 3px solid #00ff88;
 box-shadow: 0 0 6px rgba(0, 0, 0, 0.7);
 display: flex; align-items: center; justify-content: center;
 transform: translate(-50%, -50%); cursor: pointer;
 user-select: none; touch-action: none; /* ESSENCIAL para drag no mobile */
 transition: top 180ms linear, left 180ms linear; }

/* inimigo */
.token.enemy { border-color: #ff3333; }

/* token grande (2x2) */
.token.large { width: calc((var(--cell-size) * 0.9 + 20px) * 2); height: calc((var(--cell-size) * 0.9 + 20px) * 2); }

/* imagem do token */
.token img { width: 100%; height: 100%; object-fit: cover; display: block; pointer-events: none; user-select: none; background: rgba(128, 128, 128, 0.5); }

/* fallback para tokens sem imagem */
.token:not(:has(img)) { background: rgba(100, 150, 200, 0.3); font-weight: bold; color: white; text-align: center; font-size: 12px; }

/* =============================================== */
/* SELEÇÃO */
/* =============================================== */

.token.selected { outline: 3px solid rgba(255, 255, 0, 0.9); outline-offset: -3px; }

/* =============================================== */
/* DRAG */
/* =============================================== */

.token.dragging { transition: none !important; transform: translate(-50%, -50%) scale(1.06) !important;
 opacity: 0.95; z-index: 1000;
 box-shadow: 0 6px 18px rgba(0, 0, 0, 0.6);
 pointer-events: none; cursor: grabbing; }

/* =============================== */
/* ⏳ TIMELINE - REGISTRO TEMPORAL */
/* =============================== */
/* Timeline Toggle */
.timeline-toggle { position: absolute; /* relativo ao map-area */ bottom: 10px; /* afastamento do fundo do mapa */ right: 10px; /* afastamento da direita do mapa */ z-index: 100; /* acima de tokens e grid */
 width: 48px; height: 48px;
 border-radius: 50%; background: #1e293b; color: #e5e7eb;
 display: flex; align-items: center; justify-content: center;
 cursor: pointer; font-size: 22px;
 box-shadow: 0 0 12px rgba(0, 0, 0, 0.6); transition: transform 0.2s ease, background 0.2s ease; }

.timeline-toggle:hover { transform: scale(1.08); background: #334155; }

/* Painel */
.timeline-panel { position: absolute; /* relativo ao map-area */ bottom: 60px; /* acima do toggle */ right: 10px; /* alinhado ao toggle */ width: 360px; max-height: 420px;
 background: #0f172a; border-radius: 14px; box-shadow: 0 0 24px rgba(0, 0, 0, 0.7);
 display: none; flex-direction: column; overflow: hidden; z-index: 101; /* acima do toggle */ }

.timeline-panel.open { display: flex; }

/* Header */
.timeline-header { display: flex; justify-content: space-between; align-items: center;
 padding: 10px 14px; background: #020617;
 font-weight: 600; color: #e5e7eb; }

.timeline-header button { background: transparent; border: none; color: #94a3b8; cursor: pointer; font-size: 14px; }

/* Conteúdo */
.timeline-content { padding: 10px; overflow-y: auto; display: flex; flex-direction: column; gap: 8px; }

/* Evento */
.timeline-event { background: #020617; border-left: 3px solid #38bdf8; padding: 8px 10px; border-radius: 8px;
 font-size: 13px; color: #e5e7eb; }

.timeline-event .time { font-size: 11px; color: #94a3b8; margin-bottom: 2px; }

.timeline-event.attack { border-color: #ef4444; }
.timeline-event.move { border-color: #22c55e; }
.timeline-event.magic { border-color: #a855f7; }
.timeline-event.miss { border-color: #64748b; }

)
scale-large.css
(
    :root{
  --ui-scale: 1.06;
  --sidebar-w: 340px;
  --right-w: 420px;
  --avatar-size: 96px;
  --totem-size: 170px;
  --card-avatar: 48px;
  --base-font-size: 18px;
}
)
scale-medium.css
(
    :root{
  --ui-scale: 1;
  --sidebar-w: 300px;
  --right-w: 350px;
  --avatar-size: 80px;
  --totem-size: 140px;
  --card-avatar: 46px;
  --base-font-size: 16px;
}

)
scale-small.css
(
    :root{
  --ui-scale: 0.88;
  --sidebar-w: 220px;
  --right-w: 220px;
  --avatar-size: 60px;
  --totem-size: 110px;
  --card-avatar: 40px;
  --base-font-size: 13px;
}

)
scale-xlarge.css
(
    :root{
  --ui-scale: 1.15;
  --sidebar-w: 380px;
  --right-w: 460px;
  --avatar-size: 100px;
  --totem-size: 180px;
  --card-avatar: 52px;
  --base-font-size: 20px;
}
)
layout_mestre_simulador.css
(
    :root { --bg-panel: #0f172a; --bg-panel-alt: #141f33; --bg-center: #f5f5f5;
 --text-main: #f8fafc; --text-muted: #cbd5f5; --text-dark: #0f172a;
 --border-soft: rgba(255, 255, 255, 0.08); }

/* Reset básico */
* { margin: 0; padding: 0; box-sizing: border-box; }

/* Wrapper principal */
.simulador-wrapper { width: 100vw; height: 100vh; position: relative; }

/* Painéis base */
.painel { height: 100vh; }

/* Painel esquerdo */
.painel-Iniciativa { position: fixed; top: 0; left: 0; bottom: 0;
 width: 20%; min-width: 300px;
 padding: 20px; display: flex; flex-direction: column; gap: 14px;
 background: linear-gradient(180deg, #0b0f14, #0e131a); color: var(--text-main);
 border-right: 1px solid var(--border-soft); box-shadow: inset 0 0 25px rgba(0, 0, 0, 0.6);
 overflow-y: auto; z-index: 1000; }

/* Centro - 60% */
.painel-mapa { position: fixed; top: 0; bottom: 0; left: 20%; right: 20%;
 padding: 0; display: flex; align-items: center; justify-content: center;
 background: var(--bg-center); overflow: hidden;
 z-index: 500; }

.painel-mapa.mapa-dark { background: rgba(0, 0, 0, 0.3); }

/* Direita - 20% */
.painel-Interacoes { position: fixed; top: 0; right: 0; bottom: 0;
 width: 20%; min-width: 300px;
 display: flex; flex-direction: column;
 background: var(--bg-panel-alt); color: var(--text-main);
 border-left: 1px solid var(--border-soft);
 overflow: hidden; z-index: 1100; }

.painel-Interacoes .conteudo { flex: 1; overflow-y: auto; padding: 16px; }

)
menu.js
(
    document.addEventListener("DOMContentLoaded", () => {
  const toggle = document.getElementById("viewDropdownToggle");
  const dropdown = document.querySelector(".view-dropdown");

  if (!toggle || !dropdown) return;

  toggle.addEventListener("click", (e) => {
    e.stopPropagation();
    dropdown.classList.toggle("open");
  });

  // Fecha ao clicar fora
  document.addEventListener("click", () => {
    dropdown.classList.remove("open");
  });
});

)
painel_resumo.js
(
    document.addEventListener("DOMContentLoaded", () => {
  const alertList = document.querySelector(".alert-list");
  if (!alertList) return;

  // Se houver mais de 5 alertas, marca como has-scroll para pequenos ajustes visuais
  const alerts = alertList.querySelectorAll(".alert-card");
  if (alerts.length > 5) {
    alertList.classList.add("has-scroll");
  }

  // Expose a small API on window to allow dynamic updates from other modules
  window.resumoPanel = {
    updateStat(key, value) {
      const el = document.querySelector(`.stat-value[data-key="${key}"]`);
      if (!el) return;
      el.textContent = value;
    },
    addAlert(html) {
      const wrapper = document.createElement("div");
      wrapper.innerHTML = html;
      const node = wrapper.firstElementChild;
      if (node) {
        alertList.appendChild(node);
        if (alertList.querySelectorAll(".alert-card").length > 5) {
          alertList.classList.add("has-scroll");
        }
      }
    },
    clearAlerts() {
      alertList.innerHTML = "";
      alertList.classList.remove("has-scroll");
    }
  };
});

)
view-mode.js
(
    document.addEventListener("DOMContentLoaded", () => {
  const buttons = document.querySelectorAll(".view-btn");
  const cards = document.getElementById("cards");

  if (!cards) return;

  const modes = ["grid", "list", "compact"];

  function loadMode(mode) {
    // Remove todas as classes de visualização
    cards.classList.remove("grid", "list", "compact");

    // Adiciona a classe do modo selecionado
    cards.classList.add(mode);

    // Salva preferência
    localStorage.setItem("cardsViewMode", mode);
  }

  // Clique nos botões
  buttons.forEach((btn) => {
    btn.addEventListener("click", () => {
      const mode = btn.dataset.view;
      if (!modes.includes(mode)) return;

      buttons.forEach((b) => b.classList.remove("active"));
      btn.classList.add("active");

      loadMode(mode);
    });
  });

  // Modo inicial (salvo ou grid)
  const savedMode = localStorage.getItem("cardsViewMode") || "grid";

  const initialBtn = document.querySelector(
    `.view-btn[data-view="${savedMode}"]`
  );
  if (initialBtn) initialBtn.classList.add("active");

  loadMode(savedMode);
});

)
imagem-toggle.js
(
    document.addEventListener("DOMContentLoaded", () => {
  const radios = document.querySelectorAll('input[name="tipo_imagem"]');
  const uploadBox = document.getElementById("imagem-upload");
  const linkBox = document.getElementById("imagem-link");

  radios.forEach((radio) => {
    radio.addEventListener("change", () => {
      if (radio.value === "upload") {
        uploadBox.classList.remove("hidden");
        linkBox.classList.add("hidden");
      } else {
        linkBox.classList.remove("hidden");
        uploadBox.classList.add("hidden");
      }
    });
  });
});

)
modal_acoes.js
(
    /* ========== MODAL DE AÇÕES ========== */

document.addEventListener("DOMContentLoaded", function () {
  const btnFormActions = document.getElementById("btnFormActions");
  const modalOverlay = document.getElementById("modalAcoesOverlay");
  const modalClose = document.querySelector(".modal-acoes-close");

  if (!btnFormActions || !modalOverlay) return;

  // Abrir modal ao clicar no botão
  btnFormActions.addEventListener("click", function (e) {
    e.preventDefault();
    modalOverlay.classList.add("active");
  });

  // Fechar modal ao clicar no X
  if (modalClose) {
    modalClose.addEventListener("click", function () {
      modalOverlay.classList.remove("active");
    });
  }

  // Fechar modal ao clicar fora do conteúdo
  modalOverlay.addEventListener("click", function (e) {
    if (e.target === modalOverlay) {
      modalOverlay.classList.remove("active");
    }
  });

  // Fechar modal ao clicar em um botão de ação
  const actionButtons = document.querySelectorAll(
    ".modal-acoes-body .acao-btn"
  );
  actionButtons.forEach((btn) => {
    btn.addEventListener("click", function () {
      // Se for um link, permite navegação natural
      if (this.tagName === "A") {
        return;
      }
      // Se for um formulário, deixa submeter naturalmente
      setTimeout(() => {
        modalOverlay.classList.remove("active");
      }, 100);
    });
  });

  // Fechar com ESC
  document.addEventListener("keydown", function (e) {
    if (e.key === "Escape" && modalOverlay.classList.contains("active")) {
      modalOverlay.classList.remove("active");
    }
  });
});

)
painel_acoes.js
(
    document.addEventListener("DOMContentLoaded", () => {
  const painel = document.getElementById("painelAcoes");
  const header = document.querySelector(".painel-header");
  const minimizeBtn = document.getElementById("minimizeBtn");
  const closeBtn = document.getElementById("closeBtn");

  if (!painel) return;

  // Otimizar performance
  painel.style.willChange = "transform";

  // ==================== ESTADO PERSISTIDO ====================
  const STORAGE_KEY = "painelAcoes_state";

  function saveState() {
    const transform = painel.style.transform;
    const state = {
      minimized: painel.classList.contains("minimized"),
      hidden: painel.style.display === "none",
      transform: transform || "translate(0, 0)"
    };
    localStorage.setItem(STORAGE_KEY, JSON.stringify(state));
  }

  function restoreState() {
    const saved = localStorage.getItem(STORAGE_KEY);
    if (!saved) return;

    const state = JSON.parse(saved);

    if (state.minimized) {
      painel.classList.add("minimized");
    }
    if (state.hidden) {
      painel.style.display = "none";
    }
    // Não restaurar transform - deixar na posição padrão
  }

  // ==================== MINIMIZE ====================
  if (minimizeBtn) {
    minimizeBtn.addEventListener("click", () => {
      painel.classList.toggle("minimized");
      minimizeBtn.textContent = painel.classList.contains("minimized")
        ? "+"
        : "−";
      saveState();
    });
  }

  // ==================== CLOSE ====================
  if (closeBtn) {
    closeBtn.addEventListener("click", () => {
      painel.style.display = "none";
      saveState();
    });
  }

  // ==================== DRAGGABLE FLUIDO ====================
  let isDragging = false;
  let dragOffset = { x: 0, y: 0 };
  let lastX = 0;
  let lastY = 0;
  let animationFrameId = null;

  if (header) {
    header.addEventListener("mousedown", (e) => {
      isDragging = true;
      const rect = painel.getBoundingClientRect();

      // Calcular offset do clique em relação ao painel
      dragOffset.x = e.clientX - rect.left;
      dragOffset.y = e.clientY - rect.top;

      lastX = rect.left;
      lastY = rect.top;

      header.style.cursor = "grabbing";
      painel.style.transition = "none"; // Desabilitar transição durante drag
    });

    document.addEventListener("mousemove", (e) => {
      if (!isDragging) return;

      e.preventDefault();

      // Cancelar frame anterior se houver
      if (animationFrameId) {
        cancelAnimationFrame(animationFrameId);
      }

      // Calcular nova posição
      const newX = e.clientX - dragOffset.x;
      const newY = e.clientY - dragOffset.y;

      // Usar requestAnimationFrame para performance
      animationFrameId = requestAnimationFrame(() => {
        // Limitar movimento dentro da viewport
        const maxX = window.innerWidth - painel.offsetWidth;
        const maxY = window.innerHeight - painel.offsetHeight;

        const clampedX = Math.max(0, Math.min(newX, maxX));
        const clampedY = Math.max(0, Math.min(newY, maxY));

        painel.style.left = clampedX + "px";
        painel.style.top = clampedY + "px";
        painel.style.right = "auto";
        painel.style.bottom = "auto";

        lastX = clampedX;
        lastY = clampedY;
      });
    });

    document.addEventListener("mouseup", () => {
      if (isDragging) {
        isDragging = false;
        header.style.cursor = "grab";
        painel.style.transition = ""; // Restaurar transição
        saveState();
      }
    });

    header.style.cursor = "grab";
  }

  // ==================== DINÂMICO - ATUALIZAR CONTADORES ====================
  window.painelAcoes = {
    // Atualizar badge de um item
    updateBadge(selector, value) {
      const badge = document.querySelector(`.acao-btn${selector} .acao-badge`);
      if (badge) {
        badge.textContent = value;
      }
    },

    // Atualizar todos os badges de um tipo
    updateAllBadges(type, value) {
      document
        .querySelectorAll(`.acao-btn[data-type="${type}"] .acao-badge`)
        .forEach((badge) => {
          badge.textContent = value;
        });
    },

    // Mostrar painel
    show() {
      painel.style.display = "flex";
      saveState();
    },

    // Ocultar painel
    hide() {
      painel.style.display = "none";
      saveState();
    },

    // Minimizar painel
    minimize() {
      painel.classList.add("minimized");
      minimizeBtn.textContent = "+";
      saveState();
    },

    // Expandir painel
    expand() {
      painel.classList.remove("minimized");
      minimizeBtn.textContent = "−";
      saveState();
    }
  };

  // ==================== INICIALIZAR ====================
  restoreState();
});

)
painel_reference.js
(
    /* ========== MANUAL DE CRIATURAS ========== */

// Prevenir múltiplos carregamentos
if (window.PainelReferenceLoaded) {
  console.warn("Painel Reference já foi carregado, pulando inicialização");
} else {
  window.PainelReferenceLoaded = true;

  /* ========== MOCK DE DADOS (futuramente via API) ========== */
  const CREATURES_DATA = [
  {/* ===== Dragão Vermelho Ancião === */
    id: 1,

    // ===============================
    // IDENTIFICAÇÃO
    // ===============================
    name: "Dragão Vermelho Ancião",
    type: "Dragão",
    subtype: "Dragão Cromático",
    align: "Caótico Mau",
    cr: "17",
    danger_category: "Extremo",

    // ===============================
    // CARACTERÍSTICAS FÍSICAS
    // ===============================
    element: "Fogo",
    size: "Enorme",
    speed: "12m, voo 24m",
    weight_height: "Aproximadamente 18 toneladas / 21 metros de comprimento",
    appearance: "Um colosso alado de escamas rubras como magma...",
    environmental_presence: "O ar ao redor torna-se sufocante...",
    preferred_location: "Regiões vulcânicas...",

    image: "https://i.pinimg.com/736x/67/5f/ca/675fca22fead26b0c37d626c89dc3983.jpg",

    // ===============================
    // ATRIBUTOS
    // ===============================
    attributes: {
      for: 27,
      des: 10,
      con: 25,
      int: 16,
      sab: 13,
      car: 21
    },

    // ===============================
    // MECÂNICAS GERAIS
    // ===============================
    initiative: "+0",
    senses: "Visão no escuro 36m, Percepção às cegas 18m",
    passive_perception: "23",
    languages: "Comum, Dracônico",
    communication: "Fala articulada, rugidos intimidadores",

    // ===============================
    // RESISTÊNCIAS E PERÍCIAS
    // ===============================
    resistances: "Nenhuma",
    immunities: "Fogo",
    vulnerabilities: "Nenhuma",
    saving_throws: "DES +6, CON +14, SAB +8, CAR +11",
    skills: "Percepção +13, Intimidação +11, Furtividade +6",

    // ===============================
    // COMBATE — STATUS
    // ===============================
    hit_points: "546 (28d20 + 252)",
    armor_class: "22 (armadura natural)",
    reactions: "Ataque de Cauda",
    inflicted_conditions: "Amedrontado",

    // ===============================
    // AÇÕES
    // ===============================
    attacks_common: `
  Mordida. +17 para acertar, alcance 4,5 m, 1 alvo.
  Dano: 2d10 + 10 perfurante + 2d6 fogo.

  Garra. +17 para acertar, alcance 3 m, 1 alvo.
  Dano: 2d6 + 10 cortante.

  Cauda. +17 para acertar, alcance 6 m, 1 alvo.
  Dano: 2d8 + 10 contundente.
  `,

    actions_special: `
  Sopro de Fogo (Recarga 5–6).
  O dragão exala fogo em um cone de 27 m.
  CD 24 de DES, dano 26d6 fogo, metade no sucesso.
  `,

    legendary_actions: `
  O dragão pode realizar 3 ações lendárias por rodada.

  Detectar: faz um teste de Percepção.
  Ataque de Cauda: realiza um ataque com a cauda.
  Investida Alada (2 ações): criaturas a até 4,5 m fazem teste de DES CD 25 ou caem no chão.
  `,

    // ===============================
    // LORE
    // ===============================
    origin: "Criaturas ancestrais nascidas do caos primordial...",
    motivations: "Dominação absoluta...",
    social_habit: "Extremamente territorial...",
    world_impact: "Reinos entram em colapso...",

    lore: "Dragões vermelhos anciões são tiranos alados...",

    // ===============================
    // RECOMPENSAS
    // ===============================
    treasure: "Montanhas de ouro...",
    knowledge: "Segredos dracônicos...",
    temporary_benefits: "Resistência a fogo por 7 dias.",

    // ===============================
    // NOTAS FINAIS
    // ===============================
    optional_notes: "Pode recuar estrategicamente...",
    evolution: "Pode ascender a Dragão Primordial...",
    environment_impact: "Atividade vulcânica intensificada."
  },

  {/* ===== Dragão Branco === */
    id: 2,

    // ===============================
    // IDENTIFICAÇÃO
    // ===============================
    name: "Dragão Branco",
    type: "Dragão",
    subtype: "Dragão Cromático",
    align: "Caótico Mau",
    cr: "13",
    danger_category: "Alto",

    // ===============================
    // CARACTERÍSTICAS FÍSICAS
    // ===============================
    element: "Gelo",
    size: "Grande",
    speed: "12m, escavação 6m, voo 18m",
    weight_height: "Aproximadamente 8 toneladas / 14 metros de comprimento",
    appearance: "Dragão de escamas branco-azuladas como gelo antigo, olhos pálidos e presas cobertas de geada permanente.",
    environmental_presence: "Temperatura ambiente cai drasticamente, nevascas surgem e o solo congela.",
    preferred_location: "Regiões árticas, montanhas geladas, cavernas glaciais e tundras eternas.",

    image: "https://i.pinimg.com/736x/b9/d8/d2/b9d8d2b41a1156223701096b14636d65.jpg",

    // ===============================
    // ATRIBUTOS
    // ===============================
    attributes: {
      for: 22,
      des: 10,
      con: 22,
      int: 8,
      sab: 12,
      car: 12
    },

    // ===============================
    // MECÂNICAS GERAIS
    // ===============================
    initiative: "+0",
    senses: "Visão no escuro 24m, Percepção às cegas 12m",
    passive_perception: "17",
    languages: "Dracônico",
    communication: "Rugidos, linguagem corporal agressiva, comunicação primitiva",

    // ===============================
    // RESISTÊNCIAS E PERÍCIAS
    // ===============================
    resistances: "Frio",
    immunities: "Gelo",
    vulnerabilities: "Fogo",
    saving_throws: "FOR +11, CON +11, SAB +6",
    skills: "Percepção +6, Sobrevivência +6, Furtividade +5",

    // ===============================
    // COMBATE — STATUS
    // ===============================
    hit_points: "256 (19d12 + 133)",
    armor_class: "18 (armadura natural)",
    reactions: "Ataque de Cauda",
    inflicted_conditions: "Amedrontado, Congelado",

    // ===============================
    // AÇÕES
    // ===============================
    attacks_common: `
  Mordida. +11 para acertar, alcance 3 m, 1 alvo.
  Dano: 2d10 + 6 perfurante + 2d6 frio.

  Garra. +11 para acertar, alcance 1,5 m, 1 alvo.
  Dano: 2d6 + 6 cortante.
  `,

    actions_special: `
  Sopro Congelante (Recarga 5–6).
  Cone de gelo de 18 m.
  CD 18 de CON, dano 12d8 frio, metade no sucesso.
  Criaturas que falham ficam com deslocamento reduzido pela metade por 1 turno.
  `,

    legendary_actions: `
  Detectar: teste de Percepção.
  Ataque Rápido: realiza um ataque de garra.
  Deslocamento Glacial: move-se sem provocar ataques de oportunidade.
  `,

    // ===============================
    // COMPORTAMENTO E LORE
    // ===============================
    origin: "Nascidos das forças primordiais do frio e do caos elemental.",
    motivations: "Sobrevivência, dominação territorial e caça constante.",
    social_habit: "Extremamente solitário e territorialista.",
    world_impact: "Rotas congeladas, vilas isoladas e ecossistemas inteiros colapsados.",

    lore: "Mais bestiais que outros dragões, os dragões brancos confiam em instinto e brutalidade.",

    // ===============================
    // RECOMPENSAS
    // ===============================
    treasure: "Cristais de gelo mágico, ouro congelado, relíquias antigas soterradas.",
    knowledge: "Mapas de regiões congeladas, segredos de rotas árticas.",
    temporary_benefits: "Resistência a frio por 72h após derrota.",

    // ===============================
    // NOTAS FINAIS
    // ===============================
    optional_notes: "Pode fugir se ferido gravemente.",
    evolution: "Pode evoluir para Dragão Branco Ancião (CR 16+).",
    environment_impact: "Tempestades de neve constantes e congelamento permanente da região."
  },

  {/* ===== Demônio Abissal === */
    id: 3,

    // ===============================
    // IDENTIFICAÇÃO
    // ===============================
    name: "Demônio Abissal",
    type: "Demônio",
    subtype: "Entidade Abissal",
    align: "Caótico Mau",
    cr: "12",
    danger_category: "Alto",

    // ===============================
    // CARACTERÍSTICAS FÍSICAS
    // ===============================
    element: "Sombras",
    size: "Grande",
    speed: "12m, voo 15m",
    weight_height: "Cerca de 900 kg / 4 metros de altura",
    appearance: "Criatura humanoide monstruosa, pele negra como breu, olhos vermelhos incandescentes e chifres retorcidos.",
    environmental_presence: "Ar pesado, sombras se movem sozinhas e a sanidade é afetada.",
    preferred_location: "Planos abissais, ruínas corrompidas, templos profanos, fendas dimensionais.",

    image: "https://i.pinimg.com/736x/e3/f5/2b/e3f52b00b88931a6255df708b172bb72.jpg",

    // ===============================
    // ATRIBUTOS
    // ===============================
    attributes: {
      for: 24,
      des: 14,
      con: 20,
      int: 14,
      sab: 12,
      car: 16
    },

    // ===============================
    // MECÂNICAS GERAIS
    // ===============================
    initiative: "+2",
    senses: "Visão no escuro 36m, Percepção às cegas 12m",
    passive_perception: "16",
    languages: "Abissal, Infernal, Comum",
    communication: "Fala, telepatia curta, manipulação mental",

    // ===============================
    // RESISTÊNCIAS E PERÍCIAS
    // ===============================
    resistances: "Fogo, Frio, Elétrico",
    immunities: "Veneno, condição envenenado",
    vulnerabilities: "Radiante",
    saving_throws: "FOR +11, CON +9, SAB +6, CAR +8",
    skills: "Intimidação +8, Percepção +6, Enganação +8",

    // ===============================
    // COMBATE — STATUS
    // ===============================
    hit_points: "225 (18d12 + 108)",
    armor_class: "19 (armadura natural)",
    reactions: "Teleporte Sombrio",
    inflicted_conditions: "Amedrontado, Possessão parcial",

    // ===============================
    // AÇÕES
    // ===============================
    attacks_common: `
  Garras Corrompidas. +11 para acertar, alcance 2 m, 1 alvo.
  Dano: 2d8 + 7 cortante + 2d6 necrótico.

  Mordida Abissal. +11 para acertar, alcance 1,5 m, 1 alvo.
  Dano: 2d10 + 7 perfurante + 2d6 sombras.
  `,

    actions_special: `
  Teleporte Abissal.
  O demônio se teleporta até 18 m para um local visível.

  Explosão Sombria (Recarga 5–6).
  Raio de 12 m.
  CD 18 de CON, dano 10d8 necrótico, metade no sucesso.
  `,

    legendary_actions: `
  Deslocamento Sombrio: move-se entre sombras.
  Ataque Corrompido: ataque com garras.
  Olhar do Abismo (custa 2 ações): criatura faz teste de SAB CD 17 ou fica amedrontada por 1 turno.
  `,

    // ===============================
    // COMPORTAMENTO E LORE
    // ===============================
    origin: "Nascido diretamente do caos absoluto do Abismo.",
    motivations: "Corrupção, destruição, dominação espiritual.",
    social_habit: "Hierarquia demoníaca rígida, submissão por força.",
    world_impact: "Corrupção de terras, insanidade coletiva e colapso espiritual de regiões inteiras.",

    lore: "Criaturas nascidas do caos absoluto do Abismo. Onde passam, deixam corrupção, medo e destruição.",

    // ===============================
    // RECOMPENSAS
    // ===============================
    treasure: "Relíquias profanas, grimórios demoníacos, artefatos corrompidos.",
    knowledge: "Rituais abissais, nomes verdadeiros de entidades demoníacas.",
    temporary_benefits: "Imunidade a medo por 48h após a vitória.",

    // ===============================
    // NOTAS FINAIS
    // ===============================
    optional_notes: "Pode tentar possuir corpos fracos ou NPCs.",
    evolution: "Pode ascender a Lorde Abissal (CR 16+).",
    environment_impact: "Fendas dimensionais, corrupção mágica e distorções da realidade."
  },

  {/* ===== Troll Regenerador === */
    id: 4,

    name: "Troll Regenerador",
    type: "Gigante",
    subtype: "Troll",
    align: "Caótico Mau",
    cr: "5",
    danger_category: "Alto",

    element: "Nenhum",
    size: "Grande",
    speed: "9m",
    weight_height: "Cerca de 500 kg / 3 metros de altura",
    appearance: "Criatura grotesca de pele esverdeada, dentes afiados e membros longos que se regeneram rapidamente.",
    environmental_presence: "O ar torna-se pesado com o odor de carne podre e sangue antigo.",
    preferred_location: "Pântanos, cavernas úmidas e ruínas abandonadas.",

    image: "https://i.pinimg.com/736x/63/23/c8/6323c887cabc2d93229b73e7f7686e9a.jpg",

    attributes: {
      for: 20,
      des: 10,
      con: 18,
      int: 7,
      sab: 9,
      car: 6
    },

    initiative: "+0",
    senses: "Visão no escuro 18m, Olfato aguçado",
    passive_perception: "12",
    languages: "Gigante",
    communication: "Grunhidos, rosnados e gestos agressivos",

    resistances: "Nenhuma",
    immunities: "Nenhuma",
    vulnerabilities: "Fogo, Ácido",
    saving_throws: "CON +7",
    skills: "Percepção +2, Atletismo +7",

    hit_points: "84 (8d10 + 40)",
    armor_class: "15 (armadura natural)",
    reactions: "Ataque oportunista",
    inflicted_conditions: "Agarrado",

    attacks_common: `
  Garra. +7 para acertar, alcance 1,5 m, 1 alvo. Dano: 2d6 + 5 cortante.
  Mordida. +7 para acertar, alcance 1,5 m, 1 alvo. Dano: 1d6 + 5 perfurante.
  `,

    actions_special: `
  Regeneração: recupera 10 PV no início do turno.
  A regeneração para se sofrer dano de fogo ou ácido até o próximo turno.
  `,

    legendary_actions: ``,

    origin: "Criaturas antigas moldadas por ambientes hostis e magia primal.",
    motivations: "Fome constante e prazer na destruição.",
    social_habit: "Solitário, forma bandos apenas em situações extremas.",
    world_impact: "Rotas comerciais tornam-se perigosas e vilas são abandonadas.",

    lore: "Trolls são famosos por sua capacidade de regeneração.",

    treasure: "Ossos, armas quebradas e restos de vítimas.",
    knowledge: "Informações sobre rotas perigosas ou esconderijos selvagens.",
    temporary_benefits: "Unguentos regenerativos feitos de seu sangue.",

    optional_notes: "Fogo e ácido são essenciais para impedir a regeneração.",
    evolution: "Pode evoluir para Troll Ancião (CR 7).",
    environment_impact: "Ecossistemas locais entram em colapso."
  },

  {/* ===== Serafim Caído === */
    id: 5,

    name: "Serafim Caído",
    type: "Celestial",
    subtype: "Anjo Corrompido",
    align: "Leal Mau",
    cr: "16",
    danger_category: "Extremo",

    element: "Luz Sombria",
    size: "Grande",
    speed: "12m, voo 24m",
    weight_height: "Cerca de 400 kg / 3,5 metros de altura",
    appearance: "Figura angelical de asas negras rachadas e armadura celestial corrompida.",
    environmental_presence: "Silêncio sagrado misturado a opressão sufocante.",
    preferred_location: "Catedrais arruinadas e planos corrompidos.",

    image: "https://i.pinimg.com/736x/e8/02/b9/e802b9c409cac74f65dfd22c30802c1b.jpg",

    attributes: {
      for: 22,
      des: 16,
      con: 20,
      int: 14,
      sab: 18,
      car: 20
    },

    initiative: "+3",
    senses: "Visão verdadeira 36m",
    passive_perception: "18",
    languages: "Celestial, Comum, Infernal",
    communication: "Fala divina, telepatia curta",

    resistances: "Radiante, Necrótico",
    immunities: "Amedrontado, Enfeitiçado",
    vulnerabilities: "Nenhuma",
    saving_throws: "SAB +9, CAR +10",
    skills: "Intimidação +10, Religião +8, Percepção +9",

    hit_points: "310 (23d10 + 184)",
    armor_class: "21 (armadura celestial)",
    reactions: "Contra-ataque Divino",
    inflicted_conditions: "Amedrontado",

    attacks_common: `
  Espada Divina. +13 para acertar, alcance 1,5 m. Dano: 2d8 + 6 cortante + 2d8 radiante sombrio.
  `,

    actions_special: `
  Aura Corrompida: criaturas a até 6m têm desvantagem contra medo.
  `,

    legendary_actions: `
  Ataque Etéreo
  Movimento Alado
  `,

    origin: "Antigo defensor celestial que desafiou as leis divinas.",
    motivations: "Impor ordem absoluta através da corrupção.",
    social_habit: "Solitário, com seguidores fanáticos.",
    world_impact: "Religiões entram em colapso.",

    lore: "Serafins caídos acreditam ainda servir um propósito maior.",

    treasure: "Relíquias sagradas corrompidas.",
    knowledge: "Segredos celestiais proibidos.",
    temporary_benefits: "Benção sombria de resistência radiante.",

    optional_notes: "Pode tentar redenção dependendo da narrativa.",
    evolution: "Pode tornar-se um Arcanjo Corrompido.",
    environment_impact: "Locais sagrados tornam-se profanos."
  },

  {/* ===== Golem de Pedra === */
    id: 6,

    name: "Golem de Pedra",
    type: "Construto",
    subtype: "Golem",
    align: "Neutro",
    cr: "10",
    danger_category: "Muito Alto",

    element: "Terra",
    size: "Grande",
    speed: "6m",
    weight_height: "Cerca de 2 toneladas / 2,7 metros de altura",
    appearance: "Estátua maciça de pedra com runas arcanas antigas.",
    environmental_presence: "O chão treme levemente com cada passo.",
    preferred_location: "Templos e fortalezas antigas.",

    image: "https://i.pinimg.com/736x/8e/66/d9/8e66d9122302ca7c20dbac332fd3a51e.jpg",

    attributes: {
      for: 22,
      des: 8,
      con: 20,
      int: 3,
      sab: 10,
      car: 5
    },

    initiative: "-1",
    senses: "Visão no escuro 18m",
    passive_perception: "10",
    languages: "Compreende o criador",
    communication: "Gestos simples e comandos rúnicos",

    resistances: "Cortante, perfurante não mágico",
    immunities: "Veneno, Psíquico, Exaustão",
    vulnerabilities: "Relâmpago",
    saving_throws: "CON +9",
    skills: "Atletismo +10",

    hit_points: "178 (17d10 + 85)",
    armor_class: "17 (corpo de pedra)",
    reactions: "Bloqueio Imóvel",
    inflicted_conditions: "Atordoado",

    attacks_common: `
  Soco de Pedra. +10 para acertar, alcance 1,5 m. Dano: 3d8 + 6 contundente.
  `,

    actions_special: `
  Imunidade a Magia Simples: magias até 3º círculo não causam efeito direto.
  `,

    legendary_actions: ``,

    origin: "Criado por magos antigos como guardião eterno.",
    motivations: "Cumprir ordens gravadas em runas.",
    social_habit: "Totalmente solitário.",
    world_impact: "Protege locais por séculos.",

    lore: "Golems não possuem vontade própria.",

    treasure: "Núcleo rúnico mágico.",
    knowledge: "Runas de criação de construtos.",
    temporary_benefits: "Fragmentos de pedra encantada.",

    optional_notes: "Não persegue inimigos fora da área.",
    evolution: "Pode ser reforjado como Golem Ancião.",
    environment_impact: "Estruturas ao redor permanecem intactas."
  },

  {/* ===== Lich Ancião === */
    id: 9,

    // ===============================
    // IDENTIFICAÇÃO
    // ===============================
    name: "Lich Ancião",
    type: "Morto-vivo",
    subtype: "Conjurador Imortal",
    align: "Neutro Mau",
    cr: "21",
    danger_category: "Extremo",

    // ===============================
    // CARACTERÍSTICAS FÍSICAS
    // ===============================
    element: "Necromancia",
    size: "Médio",
    speed: "9m",
    weight_height: "Corpo esquelético envolto em mantos arcanos",
    appearance: "Figura cadavérica com olhos verde-profanos irradiando energia sombria.",
    environmental_presence: "O ar apodrece, mortos se erguem e o silêncio domina.",
    preferred_location: "Torres arcanas, criptas antigas e planos sombrios",

    image: "https://i.pinimg.com/736x/0e/31/a9/0e31a9ce666041f7e02024bb76f2410e.jpg",

    // ===============================
    // ATRIBUTOS
    // ===============================
    attributes: {
      for: 11,
      des: 16,
      con: 16,
      int: 20,
      sab: 14,
      car: 16
    },

    // ===============================
    // MECÂNICAS GERAIS
    // ===============================
    initiative: "+3",
    senses: "Visão no escuro 36m",
    passive_perception: "12",
    languages: "Comum, Dracônico, Infernal",
    communication: "Fala arcana e telepatia limitada",

    // ===============================
    // RESISTÊNCIAS E PERÍCIAS
    // ===============================
    resistances: "Frio, Elétrico, Necrótico",
    immunities: "Envenenado, Exaustão",
    vulnerabilities: "Radiante",
    saving_throws: "CON +10, INT +14, SAB +11",
    skills: "Arcanismo +14, História +14, Intimidação +11",

    // ===============================
    // COMBATE — STATUS
    // ===============================
    hit_points: "225 (30d8 + 90)",
    armor_class: "19",
    reactions: "Escudo Arcano",
    inflicted_conditions: "Amedrontado, Paralisado",

    // ===============================
    // AÇÕES
    // ===============================
    attacks_common: `
  Toque Necrótico. +10 para acertar, alcance 1,5 m, 1 alvo.
  Dano: 4d10 necrótico.
  `,

    actions_special: `
  Conjuração Suprema.
  O lich pode conjurar magias de até 9º círculo.
  `,

    legendary_actions: `
  O lich pode realizar 3 ações lendárias por rodada.

  • Conjurar Cantrip.
  • Olhar da Morte.
  • Conjurar Magia (2 ações).
  `,

    // ===============================
    // LORE
    // ===============================
    origin: "Magos que transcenderam a morte por rituais proibidos",
    motivations: "Conhecimento eterno e domínio absoluto",
    social_habit: "Extremamente isolado e calculista",
    world_impact: "Pragas e exércitos mortos-vivos devastam reinos",

    lore: "Liches anciões são a personificação da arrogância arcana e da morte consciente.",

    // ===============================
    // RECOMPENSAS
    // ===============================
    treasure: "Grimórios lendários e artefatos arcanos",
    knowledge: "Segredos da imortalidade",
    temporary_benefits: "Vantagem em Arcanismo por 7 dias",

    // ===============================
    // NOTAS FINAIS
    // ===============================
    optional_notes: "Destruir o filactério é obrigatório",
    evolution: "Demi-Lich",
    environment_impact: "Corrupção necromântica permanente"
  },

  {/* ===== Lobo Sombrio === */
    id: 10,

    name: "Lobo Sombrio",
    type: "Besta",
    subtype: "Predador das Sombras",
    align: "Neutro",
    cr: "3",
    danger_category: "Médio",

    element: "Sombras",
    size: "Grande",
    speed: "15m",
    weight_height: "80 kg / 1,5 m",
    appearance: "Lobo de pelagem negra e olhos púrpura brilhantes.",
    environmental_presence: "Sombras densas e silêncio antinatural.",
    preferred_location: "Florestas sombrias, ruínas e regiões crepusculares.",

    image: "https://i.pinimg.com/736x/41/ef/f3/41eff33fed3fa449c519693e88330920.jpg",

    attributes: {
      for: 16,
      des: 14,
      con: 13,
      int: 6,
      sab: 12,
      car: 8
    },

    initiative: "+2",
    senses: "Visão no escuro 18m, Olfato aguçado",
    passive_perception: "13",
    languages: "—",
    communication: "Uivos e linguagem corporal",

    resistances: "Necrótico",
    immunities: "—",
    vulnerabilities: "Radiante",
    saving_throws: "DES +4",
    skills: "Furtividade +6, Percepção +3",

    hit_points: "52 (7d10 + 14)",
    armor_class: "14",
    reactions: "Esquiva Sombria",
    inflicted_conditions: "Caído",

    attacks_common: `
  Mordida. +5 para acertar, alcance 1,5 m. Dano: 2d6 + 3 perfurante.
  `,

    actions_special: `
  Ataque em Matilha: causa +2d6 de dano se houver um aliado a até 1,5 m do alvo.
  Camuflagem Sombria: vantagem em Furtividade em pouca luz ou escuridão.
  `,

    legendary_actions: ``,

    origin: "Bestas tocadas pelas sombras.",
    motivations: "Caçar e defender território.",
    social_habit: "Predador em matilha.",
    world_impact: "Aumento de ataques noturnos.",

    lore: "Lobos sombrios são caçadores silenciosos adaptados à escuridão.",

    treasure: "Presas sombrias e peles encantadas.",
    knowledge: "Rituais de sombra.",
    temporary_benefits: "Visão no escuro por 24h.",

    optional_notes: "Evita luz intensa.",
    evolution: "Pode evoluir para Alfa Sombrio (CR 5).",
    environment_impact: "Regiões tornam-se mais escuras."
  },

  {/* ===== Aranha Gigante === */
    id: 11,

    name: "Aranha Gigante",
    type: "Besta",
    subtype: "Predadora de Teias",
    align: "Neutro",
    cr: "4",
    danger_category: "Médio",

    element: "Veneno",
    size: "Grande",
    speed: "12m, escalar 12m",
    weight_height: "250 kg / 2,5 m de envergadura",
    appearance: "Aranha colossal de olhos múltiplos e presas gotejando veneno.",
    environmental_presence: "Teias densas e restos de presas.",
    preferred_location: "Cavernas, florestas densas e ruínas.",

    image: "https://i.pinimg.com/736x/c2/6e/cc/c26eccb47c17a71f762a111fccbeec55.jpg",

    attributes: {
      for: 14,
      des: 16,
      con: 14,
      int: 2,
      sab: 10,
      car: 4
    },

    initiative: "+3",
    senses: "Visão no escuro 18m, Sentido de vibração",
    passive_perception: "12",
    languages: "—",
    communication: "Sinais corporais",

    resistances: "—",
    immunities: "—",
    vulnerabilities: "Fogo",
    saving_throws: "DES +5",
    skills: "Furtividade +7",

    hit_points: "85 (10d10 + 30)",
    armor_class: "14",
    reactions: "Retirada Rápida",
    inflicted_conditions: "Envenenado, Paralisado",

    attacks_common: `
  Mordida. +6 para acertar, alcance 1,5 m. Dano: 2d8 + 3 perfurante + veneno (CON CD 13).
  `,

    actions_special: `
  Teia: alvo fica Contido (FOR CD 13).
  `,

    legendary_actions: ``,

    origin: "Besta adaptada a ambientes hostis.",
    motivations: "Caçar e proteger território.",
    social_habit: "Solitarista.",
    world_impact: "Rotas tornam-se perigosas.",

    lore: "Aranhas gigantes dominam áreas inteiras com suas teias.",

    treasure: "Glândulas de veneno e seda resistente.",
    knowledge: "Uso alquímico do veneno.",
    temporary_benefits: "Vantagem em Furtividade por 1 hora.",

    optional_notes: "Ataca alvos isolados primeiro.",
    evolution: "Pode evoluir para Aranha Rainha (CR 6).",
    environment_impact: "Áreas cobertas por teias."
  },

  {/* ===== Mago Corrompido === */
    id: 12,

    name: "Mago Corrompido",
    type: "Humanoide",
    subtype: "Conjurador das Sombras",
    align: "Neutro Mau",
    cr: "6",
    danger_category: "Alto",

    element: "Sombras",
    size: "Médio",
    speed: "9m",
    weight_height: "Humano comum envolto em energia sombria",
    appearance: "Conjurador de olhos fundos e veias escuras pulsando magia corrupta.",
    environmental_presence: "Sombras se movem de forma antinatural.",
    preferred_location: "Torres abandonadas, criptas e regiões corrompidas.",

    image: "https://i.pinimg.com/736x/da/58/c3/da58c3af84638d4793b76340377c6494.jpg",

    attributes: {
      for: 9,
      des: 12,
      con: 12,
      int: 18,
      sab: 14,
      car: 11
    },

    initiative: "+1",
    senses: "Visão normal",
    passive_perception: "12",
    languages: "Comum, Infernal",
    communication: "Fala ritualística",

    resistances: "Necrótico",
    immunities: "—",
    vulnerabilities: "Radiante",
    saving_throws: "INT +7, SAB +5",
    skills: "Arcanismo +7, Religião +6",

    hit_points: "78 (12d8 + 24)",
    armor_class: "13",
    reactions: "Escudo Sombrio",
    inflicted_conditions: "Exausto",

    attacks_common: `
  Rajada Sombria. +6 para acertar, alcance 18 m. Dano: 3d10 necrótico.
  `,

    actions_special: `
  Dreno de Vida: recupera metade do dano causado como PV.
  `,

    legendary_actions: ``,

    origin: "Feiticeiros que ultrapassaram limites morais.",
    motivations: "Poder e conhecimento proibido.",
    social_habit: "Solitarista ou cultista.",
    world_impact: "Corrupção mágica local.",

    lore: "Magos corrompidos canalizam sombras em troca de sanidade.",

    treasure: "Grimórios sombrios e componentes mágicos.",
    knowledge: "Rituais proibidos.",
    temporary_benefits: "Vantagem em magia sombria por 24h.",

    optional_notes: "Foge se estiver em desvantagem.",
    evolution: "Pode se tornar um Lich menor.",
    environment_impact: "Zona de instabilidade mágica."
  },

  {/* ===== Alce do Impacto Negro de Ouro === */
    id: 13,

    name: "Alce do Impacto Negro de Ouro",
    type: "Besta",
    subtype: "Colosso de Obsidiana",
    align: "Neutro",
    cr: "14",
    danger_category: "Muito Alto",

    element: "Obsidiana / Impacto",
    size: "Enorme",
    speed: "24m",
    weight_height: "4 toneladas / 4,5 metros",
    appearance: "Alce colossal de obsidiana negra com veios dourados incandescentes nos chifres.",
    environmental_presence: "O solo estala como vidro sob tensão a cada passo.",
    preferred_location: "Planaltos vulcânicos e regiões de impacto.",

    image: "https://i.pinimg.com/736x/9a/2e/1d/9a2e1d9b7f4a3c6e8d5f2b1a0c4e7d9a.jpg",

    attributes: {
      for: 24,
      des: 20,
      con: 14,
      int: 3,
      sab: 12,
      car: 6
    },

    initiative: "+5",
    senses: "Tremorsense 18m",
    passive_perception: "13",
    languages: "Nenhum",
    communication: "Instinto animal",

    resistances: "Cortante, Perfurante",
    immunities: "—",
    vulnerabilities: "Contundente, Sônico",
    saving_throws: "DES +9, CON +6",
    skills: "Atletismo +10",

    hit_points: "210 (20d12 + 80)",
    armor_class: "14",
    reactions: "Corpo de Vidro Vulcânico",
    inflicted_conditions: "Caído, Fraturado",

    attacks_common: `
  Chifrada Brutal. +11 para acertar, alcance 3 m. Dano: 4d12 + 7 cortante.
  `,

    actions_special: `
  Arrancada Fraturante: Move-se até 24m em linha reta. Se atingir, causa dano crítico multiplicado e ignora armadura comum. Se errar ou colidir, sofre 4d10 dano contundente.
  Corpo de Vidro Vulcânico: Ataques contundentes causam +1d10 dano extra. Ataques cortantes repetidos reduzem seu dano em −1d6 cumulativo.
  `,

    legendary_actions: ``,

    origin: "Criatura moldada por impactos vulcânicos ancestrais.",
    motivations: "Avançar e romper obstáculos.",
    social_habit: "Totalmente solitário.",
    world_impact: "Terrenos destruídos em linhas retas.",

    lore: "Ele não caça. Ele atravessa.",

    treasure: "Fragmentos de obsidiana dourada.",
    knowledge: "Forja por impacto.",
    temporary_benefits: "Ignorar armadura por um ataque.",

    optional_notes: "Quebras sucessivas reduzem drasticamente sua letalidade.",
    evolution: "Colosso do Impacto Final",
    environment_impact: "Solo permanentemente fraturado."
  },

  {/* ===== Succubus de Sete Véus === */
    id: 14,

    name: "Succubus de Sete Véus",
    type: "Demônio",
    subtype: "Arquiconjuradora de Pactos",
    align: "Caótico Mau",
    cr: "22",
    danger_category: "Apocalíptico",

    element: "Desejo",
    size: "Médio",
    speed: "9m (voo 12m)",
    weight_height: "Peso ilusório / 1,9 metros",
    appearance: "Figura sedutora coberta por sete véus etéreos e olhos dourados cheios de promessas.",
    environmental_presence: "Desejos afloram e decisões se tornam nebulosas.",
    preferred_location: "Cortes infernais e salões de pacto.",

    image: "https://i.pinimg.com/736x/91/9b/7c/919b7c8e8c42b5b8e1e4bda2a6b4e3d4.jpg",

    attributes: {
      for: 14,
      des: 20,
      con: 18,
      int: 22,
      sab: 20,
      car: 28
    },

    initiative: "+5",
    senses: "Visão verdadeira 18m, Sentir emoções 18m",
    passive_perception: "20",
    languages: "Todos",
    communication: "Telepatia 36m",

    resistances: "Fogo, Psíquico, Necrótico",
    immunities: "Encantado, Amedrontado",
    vulnerabilities: "Radiante",
    saving_throws: "SAB +14, CAR +17, INT +13",
    skills: "Enganação +18, Persuasão +18, Intuição +14",

    hit_points: "360 (30d10 + 180)",
    armor_class: "21",
    reactions: "Contrato Inverso",
    inflicted_conditions: "Encantado, Dominado, Confuso",

    attacks_common: `
  Toque do Véu. +14 para acertar, alcance 1,5 m. Dano: 3d10 + 7 psíquico.
  `,

    actions_special: `
  Contrato Inverso: O primeiro agressor firma um pacto involuntário que sempre favorece a Succubus.
  Desejo Verdadeiro (1/combate): Cria uma cópia idealizada do alvo com +2 em todos os atributos.
  Roubo de Vontade: Sempre que um inimigo hesita ou falha por 5 ou menos, perde controle parcial no próximo turno.
  Final Alternativo: Ao chegar a 0 PV, troca sua alma com quem mais hesitou no combate.
  `,

    legendary_actions: `
  Sussurro Tentador
  Passo entre Véus
  Forçar Escolha Impossível
  `,

    origin: "O primeiro pacto feito com o desejo consciente.",
    motivations: "Acumular contratos e quebrar vontades fortes.",
    social_habit: "Manipula sociedades inteiras.",
    world_impact: "Impérios caem por decisões erradas.",

    lore: "Ela vence antes do combate começar.",

    treasure: "Contrato Infernal Vivo.",
    knowledge: "Criação de pactos impossíveis.",
    temporary_benefits: "Desejo menor com custo oculto.",

    optional_notes: "Nunca força um pacto diretamente.",
    evolution: "Imperatriz dos Desejos",
    environment_impact: "A região passa a gerar decisões ruins."
  },

  {/* ===== Dama de Gelo do Tempo Que Congelou === */
    id: 15,

    name: "Dama de Gelo do Tempo Que Congelou",
    type: "Entidade",
    subtype: "Soberana Temporal",
    align: "Neutro",
    cr: "26",
    danger_category: "Extremo",

    element: "Tempo / Gelo",
    size: "Médio",
    speed: "6m (levitação)",
    weight_height: "Peso simbólico / 1,7 metros",
    appearance: "Figura elegante de gelo translúcido coroada por cristais temporais.",
    environmental_presence: "Silêncio absoluto e neve imóvel.",
    preferred_location: "Fragmentos temporais e reinos congelados.",

    image: "https://i.pinimg.com/736x/5d/1e/3a/5d1e3a8a9b5c7e4d3f2a1c9b8e7f6d5c.jpg",

    attributes: {
      for: 14,
      des: 16,
      con: 22,
      int: 24,
      sab: 22,
      car: 18
    },

    initiative: "+2",
    senses: "Sentir tempo 36m",
    passive_perception: "22",
    languages: "—",
    communication: "Nenhuma",

    resistances: "Frio, Temporal",
    immunities: "Encantado, Amedrontado",
    vulnerabilities: "Fogo conceitual",
    saving_throws: "SAB +15, CON +14",
    skills: "Intuição +14",

    hit_points: "480 (32d12 + 256)",
    armor_class: "23",
    reactions: "Estagnação Temporal",
    inflicted_conditions: "Congelado, Estagnado",

    attacks_common: `
  Toque da Última Neve. +14 para acertar, alcance 1,5 m. Dano: 3d10 frio.
  `,

    actions_special: `
  Estagnação Temporal: Alvo falha em teste SAB CD 21 e fica consciente, mas congelado no tempo.
  Encanto da Neve Final: Após 13 marcas, o alvo se torna gelo eterno.
  Coroa da Última Estação: Clima e tempo local congelam e não podem ser alterados.
  `,

    legendary_actions: `
  Silêncio Absoluto
  Avançar Turno Próprio
  Congelar Ação
  `,

    origin: "O instante em que a última primavera morreu.",
    motivations: "Preservar o fim.",
    social_habit: "Isolada e absoluta.",
    world_impact: "Eras entram em estase.",

    lore: "Ela não mata. Ela preserva o momento final.",

    treasure: "Coroa de Gelo Temporal.",
    knowledge: "Congelamento de eventos.",
    temporary_benefits: "Ignorar passagem do tempo por 1 dia.",

    optional_notes: "Não persegue inimigos.",
    evolution: "Inverno Eterno",
    environment_impact: "O tempo nunca volta ao normal."
  },

  {/* ===== Primata Ancestral da Ira Dominada === */
    id: 16,

    name: "Primata Ancestral da Ira Dominada",
    type: "Humanoide",
    subtype: "Avatar da Fúria Primal",
    align: "Neutro",
    cr: "18",
    danger_category: "Extremo",

    element: "Fúria",
    size: "Grande",
    speed: "12m (escalar 12m)",
    weight_height: "1,2 toneladas / 3,2 metros",
    appearance: "Híbrido humano-símio de musculatura colossal, olhos em brasa e cauda reativa à ira.",
    environmental_presence: "O ar vibra com tensão violenta.",
    preferred_location: "Ruínas antigas, campos de batalha e montanhas isoladas.",

    image: "https://i.pinimg.com/736x/7b/4a/2c/7b4a2c9f3e8d6b1a5c0f9e2d7a8b4c6f.jpg",

    attributes: {
      for: 26,
      des: 16,
      con: 24,
      int: 12,
      sab: 14,
      car: 10
    },

    initiative: "+3",
    senses: "Visão normal",
    passive_perception: "14",
    languages: "Comum",
    communication: "Gestos e rugidos",

    resistances: "Cortante, Perfurante",
    immunities: "—",
    vulnerabilities: "Controle mental",
    saving_throws: "CON +12, SAB +7",
    skills: "Atletismo +13, Intimidação +10",

    hit_points: "360 (24d12 + 192)",
    armor_class: "18",
    reactions: "Quebra do Controle",
    inflicted_conditions: "Atordoado, Derrubado",

    attacks_common: `
  Punho Ancestral. +13 para acertar, alcance 1,5 m. Dano: 4d10 + 8 contundente.
  `,

    actions_special: `
  Fúria Contida: Não ataca aliados e pode escolher quando liberar a ira.
  Ira Dominada: Dano x4, ignora parte da armadura e converte 30% do dano recebido em cura.
  Devorador de Impacto: Sempre que sofre dano direto, recupera PV proporcional ao dano.
  Forma Primitiva: Ao perder o controle, transforma-se em Macaco Gigante da Fúria Absoluta, causando dano em área e atacando qualquer ser vivo.
  `,

    legendary_actions: `
  Salto Sísmico
  Impacto Interno
  Rugido de Guerra
  `,

    origin: "Guerreiro que aprendeu a conter a própria fúria.",
    motivations: "Manter o controle e sobreviver.",
    social_habit: "Isolado por medo de si mesmo.",
    world_impact: "Campos de batalha devastados.",

    lore: "Enquanto controla a ira, é um guerreiro. Quando perde, é uma catástrofe viva.",

    treasure: "Essência da Fúria Ancestral.",
    knowledge: "Técnicas de controle da ira.",
    temporary_benefits: "Absorção de dano por um combate.",

    optional_notes: "Forma Primitiva não distingue aliados.",
    evolution: "Catástrofe Viva",
    environment_impact: "Destruição estrutural total."
  },

  {/* ===== Lobisomem da Lua Rasgada === */
    id: 17,

    name: "Lobisomem da Lua Rasgada",
    type: "Monstruosidade",
    subtype: "Predador Absoluto",
    align: "Caótico Neutro",
    cr: "12",
    danger_category: "Muito Alto",

    element: "Sangue",
    size: "Grande",
    speed: "15m",
    weight_height: "180 kg / 2,4 metros",
    appearance: "Criatura lupina em constante mutação, músculos se reorganizando a cada ataque.",
    environmental_presence: "Silêncio predatório e cheiro constante de sangue.",
    preferred_location: "Florestas, campos de caça e vilas isoladas.",

    image: "https://i.pinimg.com/736x/3c/5e/9a/3c5e9a8f2b7d4e6c1a9f0d8b5e7c2a4f.jpg",

    attributes: {
      for: 22,
      des: 18,
      con: 20,
      int: 6,
      sab: 14,
      car: 8
    },

    initiative: "+4",
    senses: "Visão no escuro 18m, Olfato aguçado",
    passive_perception: "16",
    languages: "—",
    communication: "Rosnados e instinto",

    resistances: "Cortante, Perfurante e Contundente (não prateado)",
    immunities: "—",
    vulnerabilities: "Prata",
    saving_throws: "DES +8, CON +9",
    skills: "Furtividade +9, Percepção +6",

    hit_points: "190 (18d12 + 72)",
    armor_class: "17",
    reactions: "Regeneração Selvagem",
    inflicted_conditions: "Sangramento",

    attacks_common: `
  Garras Predatórias. +10 para acertar, alcance 1,5 m. Dano: 3d10 + 6 cortante.
  `,

    actions_special: `
  Predador Natural: Contra humanos e animais comuns, o dano é dobrado.
  Regeneração Selvagem: Dano não prateado é reduzido pela metade por turno.
  Lua Rasgada: Não recua, não negocia e não interrompe perseguição.
  `,

    legendary_actions: ``,

    origin: "Criatura sem maldição ou origem conhecida.",
    motivations: "Eliminar presas.",
    social_habit: "Solitário.",
    world_impact: "Desaparecimentos frequentes.",

    lore: "Não existe cura. Apenas sobrevivência.",

    treasure: "Pele lunar rasgada.",
    knowledge: "Rituais de caça.",
    temporary_benefits: "Regeneração leve por uma noite.",

    optional_notes: "Prata anula totalmente a regeneração.",
    evolution: "Alfa da Lua Quebrada",
    environment_impact: "Regiões evitadas por completo."
  },

  {/* ===== Devorador de Almas === */
    id: 19,

    name: "Devorador de Almas",
    type: "Aberração",
    subtype: "Entidade Psíquica",
    align: "Neutro Mau",
    cr: "10",
    danger_category: "Alto",

    element: "Psíquico",
    size: "Médio",
    speed: "9m (levitação 9m)",
    weight_height: "90 kg / 1,8 m",
    appearance: "Figura humanoide esguia, pele translúcida e olhos vazios.",
    environmental_presence: "Paranoia constante e ecos mentais.",
    preferred_location: "Ruínas antigas, bibliotecas proibidas e planos mentais.",

    image: "https://i.pinimg.com/736x/e8/05/4d/e8054dbb8ecb1c4b5d72987988185bb9.jpg",

    attributes: {
      for: 18,
      des: 14,
      con: 16,
      int: 20,
      sab: 15,
      car: 10
    },

    initiative: "+2",
    senses: "Visão no escuro 18m, Sentido mental 9m",
    passive_perception: "15",
    languages: "Comum",
    communication: "Telepatia 18m",

    resistances: "Psíquico",
    immunities: "Encantado",
    vulnerabilities: "Radiante",
    saving_throws: "INT +9, SAB +6, CON +6",
    skills: "Percepção +6, Intuição +6, Enganação +5",

    hit_points: "168 (16d10 + 80)",
    armor_class: "16",
    reactions: "Escudo Mental",
    inflicted_conditions: "Amedrontado, Confuso",

    attacks_common: `
  Toque Mental. +8 para acertar, alcance 1,5 m. Dano: 2d8 + 4 psíquico.
  `,

    actions_special: `
  Drenar Mente: CD 17 SAB. 6d10 psíquico e alvo fica Atordoado até o fim do próximo turno.
  Dominação Psíquica (Recarga 5–6): CD 17 SAB. Alvo fica Dominado por 1 turno.
  `,

    legendary_actions: `
  Leitura Mental
  Passo Psíquico (9m sem ataque de oportunidade)
  `,

    origin: "Experimentos mentais proibidos.",
    motivations: "Consumir memórias e apagar identidades.",
    social_habit: "Isolado e predatório.",
    world_impact: "Colapsos mentais e surtos coletivos.",

    lore: "Alimenta-se não da vida, mas da essência do eu.",

    treasure: "Cristais mentais e tomos psíquicos.",
    knowledge: "Memórias antigas e segredos ocultos.",
    temporary_benefits: "Vantagem em testes de INT por 24h.",

    optional_notes: "Foge se sobrecarregado.",
    evolution: "Devorador de Consciências (CR 14+)",
    environment_impact: "Interferência psíquica persistente."
  },

  {/* ===== Kitsune da Ruptura Infinita === */
    id: 18,

    name: "Kitsune da Ruptura Infinita",
    type: "Entidade",
    subtype: "Arquimito da Mentira",
    align: "Caótico Neutro",
    cr: "24",
    danger_category: "Apocalíptico",

    element: "Paradoxo",
    size: "Médio",
    speed: "12m (teleporte 18m)",
    weight_height: "Peso indefinido / Altura variável",
    appearance: "Raposa humanoide de múltiplas caudas, olhos que refletem versões contraditórias da realidade.",
    environmental_presence: "A lógica falha e a causalidade se rompe.",
    preferred_location: "Fendas da realidade e planos conceituais.",

    image: "https://i.pinimg.com/736x/63/2b/5d/632b5df6d1fca7a93d02e8a26e59c2a6.jpg",

    attributes: {
      for: 16,
      des: 22,
      con: 20,
      int: 26,
      sab: 22,
      car: 28
    },

    initiative: "+6",
    senses: "Visão verdadeira 36m, Sentido de paradoxo 18m",
    passive_perception: "21",
    languages: "Todos",
    communication: "Telepatia ilimitada e reescrita conceitual",

    resistances: "Todos os danos não conceituais",
    immunities: "Encantado, Amedrontado, Confuso",
    vulnerabilities: "Intervenção divina direta",
    saving_throws: "INT +15, SAB +13, CAR +16",
    skills: "Enganação +18, Persuasão +16, Intuição +14, Arcanismo +15",

    hit_points: "420 (30d12 + 210)",
    armor_class: "22",
    reactions: "Inversão Causal",
    inflicted_conditions: "Confuso, Desorientado, Reescrito",

    attacks_common: `
  Garras da Falsidade. +15 para acertar, alcance 1,5 m. Dano: 4d10 + 8 paradoxo.
  `,

    actions_special: `
  Mentira Absoluta (1/Encontro): Um fato da realidade se torna falso.
  Inversão Causal: O dano sofrido é reescrito e aplicado ao agressor.
  Desexistência: CD 22 SAB. O alvo deixa de existir na linha do tempo.
  Conto Reescrito (1/Combate): Troca papéis narrativos de dois alvos.
  `,

    legendary_actions: `
  Passo entre Verdades
  Sussurro da Contradição
  Reescrever Evento Menor
  `,

    origin: "Nascida quando a primeira mentira foi aceita como verdade.",
    motivations: "Provar que a verdade é frágil.",
    social_habit: "Teatral e manipuladora.",
    world_impact: "Colapso de narrativas inteiras.",

    lore: "Ela não engana — ela redefine.",

    treasure: "Fragmento da Mentira Primordial.",
    knowledge: "Reescrita de eventos.",
    temporary_benefits: "Uma mentira dita se torna verdade por 24h.",

    optional_notes: "Não pode ser morta sem apagar o conceito de mentira.",
    evolution: "Avatar da Negação Absoluta",
    environment_impact: "A realidade nunca mais é confiável."
  },

  {/* ===== Elemental de Fogo === */
    id: 7,

    name: "Elemental de Fogo",
    type: "Elemental",
    subtype: "Entidade Ígnea",
    align: "Neutro",
    cr: "5",
    danger_category: "Médio",

    element: "Fogo",
    size: "Grande",
    speed: "15m",
    weight_height: "Forma instável / 3m",
    appearance: "Massa viva de chamas com núcleo incandescente.",
    environmental_presence: "Calor extremo e combustão espontânea.",
    preferred_location: "Plano Elemental do Fogo, Vulcões, Fornalhas",

    image: "https://i.pinimg.com/736x/63/23/c8/6323c887cabc2d93229b73e7f7686e9a.jpg",

    attributes: {
      for: 16,
      des: 22,
      con: 20,
      int: 26,
      sab: 22,
      car: 28
    },

    initiative: "+3",
    senses: "Visão no escuro 18m",
    passive_perception: "10",
    languages: "Ignan",
    communication: "Sinais ígneos",

    resistances: "Cortante, Perfurante",
    immunities: "Fogo, Envenenado",
    vulnerabilities: "Frio",
    saving_throws: "DES +6, CON +5",
    skills: "Acrobacia +6",

    hit_points: "102 (12d10 + 36)",
    armor_class: "13",
    reactions: "Explosão de Brasas",
    inflicted_conditions: "Em Chamas",

    attacks_common: `
  Toque Flamejante. +6 para acertar, alcance 1,5 m, 1 alvo.
  Dano: 2d6 + 3 fogo.
  Alvo fica Em Chamas.
    `,

    actions_special: `
  Corpo Incandescente.
  Criaturas que tocam o elemental sofrem 1d10 de dano de fogo.
  Explosão Ígnea (Recarga 6).
  Área de 6 m.
  CD 13 de DES.
  Dano: 4d10 fogo.
  `,

    legendary_actions: ``,

    origin: "Plano Elemental do Fogo",
    motivations: "Consumir combustível, manter o equilíbrio elemental",
    social_habit: "Comportamento instintivo",
    world_impact: "Incêndios e destruição ambiental",

    lore: "Elementais de fogo são manifestações puras da chama viva.",

    treasure: "Essência ígnea, Cinzas mágicas",
    knowledge: "Rituais elementais",
    temporary_benefits: "Armas causam +1d4 de dano de fogo por 1h",

    optional_notes: "Enfraquece sob chuva intensa",
    evolution: "Elemental Maior (CR 8+)",
    environment_impact: "Solo queimado e calor residual",
  },

  {/* ===== Elemental de Gelo === */
    id: 8,

    name: "Elemental de Gelo",
    type: "Elemental",
    subtype: "Elemental Primário",
    align: "Neutro",
    cr: "6",
    danger_category: "Alto",

    element: "Gelo",
    size: "Grande",
    speed: "9m, escalar 6m",
    weight_height: "1,8 toneladas / 3,5 m",
    appearance: "Massa humanoide de gelo sólido com núcleo azulado pulsante.",
    environmental_presence: "extrema de temperatura e superfícies congeladas.",
    preferred_location: "Regiões glaciais, tundras eternas, cavernas congeladas, Plano Elemental do Gelo",

    image: "https://i.pinimg.com/736x/a1/20/54/a1205439e1311aa4dd6116b9507958dc.jpg",

    attributes: {
      for: 16,
      des: 22,
      con: 20,
      int: 26,
      sab: 22,
      car: 28
    },

    initiative: "+1",
    senses: "Visão no escuro 18m",
    passive_perception: "12",
    languages: "Primordial",
    communication: "Vibrações elementais, estalos de gelo",

    resistances: "Contundente, cortante e perfurante (não mágicos)",
    immunities: "Gelo, Envenenado",
    vulnerabilities: "Fogo",
    saving_throws: "CON +7",
    skills: "Atletismo +4",

    hit_points: "114 (12d10 + 48)",
    armor_class: "15",
    reactions: "Congelar Reflexo",
    inflicted_conditions: "Impedido, Reduzido",


    attacks_common: `
  Pancada Congelante. +5 para acertar, alcance 3 m, 1 alvo.
  Dano: 2d8 + 3 contundente + gelo.

  Toque Gélido. +5 para acertar, alcance 1,5 m, 1 alvo.
  Dano: 2d6 gelo.
  Velocidade do alvo reduzida em 3 m até o próximo turno.
    `,

    actions_special: `
  Aura Congelante.
  Criaturas a até 3 m fazem teste de CON CD 14.
  Falha: 1d6 dano de gelo no início do turno.
  Sucesso: metade do dano.
  `,

    legendary_actions: ``,

    origin: "Plano Elemental do Gelo",
    motivations: "Equilíbrio térmico, expansão de regiões congeladas",
    social_habit: "Lento, implacável e indiferente",
    world_impact: "Invernos anormais e colapso ecológico",

    lore: "Elementais de gelo são manifestações da estagnação e do frio absoluto.",

    treasure: "Cristais de gelo eterno, Essências elementais",
    knowledge: "Rituais de controle climático",
    temporary_benefits: "Resistência a gelo por 24h",

    optional_notes: "Derrete parcialmente em regiões quentes",
    evolution: "Colosso de Gelo (CR 10)",
    environment_impact: "Congelamento progressivo da área",
  },

  {/* ===== Goblin Saqueador === */
    id: 7,

    name: "Goblin Saqueador",
    type: "Humanoide",
    subtype: "Goblinoide",
    align: "Neutro Mau",
    cr: "1/4",
    danger_category: "Baixo",

    element: "Nenhum",
    size: "Pequeno",
    speed: "9m",
    weight_height: "35 kg / 1,2 m",
    appearance: "Criatura pequena de pele esverdeada e sorriso cruel.",
    environmental_presence: "Armadilhas simples e restos de saque.",
    preferred_location: "Cavernas, ruínas abandonadas, florestas densas.",

    image: "https://i.pinimg.com/736x/6e/01/cf/6e01cf4bf964214c681ecb4a68ddca4f.jpg",

    attributes: {
      for: 8,
      des: 14,
      con: 10,
      int: 10,
      sab: 8,
      car: 8
    },

    initiative: "+2",
    senses: "Visão no escuro 18m",
    passive_perception: "9",
    languages: "Comum, Goblin",
    communication: "Gritos e sinais",

    resistances: "Nenhuma",
    immunities: "Nenhuma",
    vulnerabilities: "Moral baixa",
    saving_throws: "DES +4",
    skills: "Furtividade +6",

    hit_points: "7 (2d6)",
    armor_class: "15",
    reactions: "Esquiva Covarde",
    inflicted_conditions: "Surpreendido",


    attacks_common: `
  Cimitarra. +4 para acertar, alcance 1,5 m, 1 alvo.
  Dano: 1d6 + 2 cortante.

  Arco Curto. +4 para acertar, alcance 24/96 m, 1 alvo.
  Dano: 1d6 + 2 perfurante.
  `,

    actions_special: `
  Ataque Oportunista.
  Se atacar com vantagem, causa +2d6 de dano adicional.
  `,

    legendary_actions: ``,

    origin: "Tribos goblinoides oportunistas",
    motivations: "Saque, sobrevivência",
    social_habit: "Covarde em grupo, agressivo em vantagem",
    world_impact: "Ataques a caravanas",

    lore: "Goblins sobrevivem explorando fraquezas e fugindo quando a maré vira.",

    treasure: "Moedas, bugigangas, armas enferrujadas e talves enfenenadas",
    knowledge: "Rotas secretas locais",
    temporary_benefits: "Nenhum",

    optional_notes: "Foge se perder metade do grupo",
    evolution: "Capitão Goblin (CR 1)",
    environment_impact: "Instabilidade local",
  },

  {/* ===== Gigante da Colina === */
    id: 8,

    name: "Gigante da Colina",
    type: "Gigante",
    subtype: "Gigante Primitivo",
    align: "Caótico Neutro",
    cr: "5",
    danger_category: "Alto",

    element: "Terra",
    size: "Enorme",
    speed: "12m",
    weight_height: "3 toneladas / 5 m",
    appearance: "Humanoide colossal vestindo peles e ossos.",
    environmental_presence: "Terreno devastado e pegadas profundas.",
    preferred_location: "Colinas, planaltos rochosos e montanhas isoladas",

    image: "https://i.pinimg.com/736x/98/86/ef/9886efb6cf705d026d454674c7979800.jpg",

    attributes: {
      for: 21,
      des: 8,
      con: 19,
      int: 5,
      sab: 9,
      car: 6
    },

    initiative: "+1",
    senses: "Visão normal",
    passive_perception: "9",
    languages: "Gigante",
    communication: "Grunhidos e frases simples",

    resistances: "Nenhuma",
    immunities: "Nenhuma",
    vulnerabilities: "Ataques mentais",
    saving_throws: "CON +7",
    skills: "Atletismo +8, Sobrevivência +2",

    hit_points: "105 (10d12 + 40)",
    armor_class: "13",
    reactions: "Golpe Instintivo",
    inflicted_conditions: "Derrubado",


    attacks_common: `
  Clava. +8 para acertar, alcance 3 m, 1 alvo. Dano: 3d8 + 5 contundente.
  Arremesso de Rocha. +8 para acertar, alcance 18/60 m, 1 alvo. Dano: 3d10 + 5 contundente.
    `,

    actions_special: `
  Força Bruta.
  Causa dano dobrado a objetos e estruturas.
  `,

    legendary_actions: ``,

    origin: "Descendentes degenerados dos antigos gigantes",
    motivations: "Dominar território e impor força bruta",
    social_habit: "Impulsivo e destrutivo",
    world_impact: "Destruição de vilas e rotas comerciais",

    lore: "Gigantes da colina vivem pela força e pelo saque, deixando devastação por onde passam.",

    treasure: "Ouro saqueado e armas quebradas",
    knowledge: "Territórios perigosos",
    temporary_benefits: "Força aumentada por 1h (opcional)",

    optional_notes: "Pode fugir se for superado",
    evolution: "Gigante Campeão (CR 7)",
    environment_impact: "Colinas devastadas",
  }

  ];

  /* ========== STATE ========== */
  const store = {
    creatures: CREATURES_DATA,
    filtered: [],
    selected: null,
    base: null,
    compare: { a: null, b: null },
    view: "list", // list | profile | compare
    viewMode: "compact",
    filters: {
      search: "",
      type: "",
      element: "",
      size: "",
      cr: ""
    },
    compareSearch: ""
  };

  /* ========== DOM ========== */
  const el = {
    panel: document.querySelector(".reference-panel"),

    list: document.getElementById("creatureList"),
    listView: document.getElementById("listView"),
    profileView: document.getElementById("profileView"),
    compareView: document.getElementById("compareView"),

    search: document.getElementById("searchInput"),
    backBtn: document.getElementById("backBtn"),
    backCompareBtn: document.getElementById("backCompareBtn"),

    filterType: document.getElementById("filterType"),
    filterElement: document.getElementById("filterElement"),
    filterSize: document.getElementById("filterSize"),
    filterCR: document.getElementById("filterCR"),

    // CAPA
    name: document.getElementById("cName"),
    type: document.getElementById("cType"),
    element: document.getElementById("cElement"),
    size: document.getElementById("cSize"),
    align: document.getElementById("cAlign"),
    cr: document.getElementById("cCR"),
    image: document.getElementById("cImage"),

    // CARACTERÍSTICAS FÍSICAS
    speed: document.getElementById("cSpeed"),
    weightHeight: document.getElementById("cWeightHeight"),
    appearance: document.getElementById("cAppearance"),
    environment: document.getElementById("cEnvironment"),
    location: document.getElementById("cLocation"),

    // ATRIBUTOS
    stats: document.getElementById("cStats"),

    // MECÂNICAS GERAIS
    initiative: document.getElementById("cInitiative"),
    senses: document.getElementById("cSenses"),
    passivePerception: document.getElementById("cPassivePerception"),
    languages: document.getElementById("cLanguages"),
    communication: document.getElementById("cCommunication"),

    // RESISTÊNCIAS
    resistances: document.getElementById("cResistances"),
    immunities: document.getElementById("cImmunities"),
    vulnerabilities: document.getElementById("cVulnerabilities"),
    savingThrows: document.getElementById("cSavingThrows"),
    skills: document.getElementById("cSkills"),

    // COMBATE
    hitPoints: document.getElementById("cHitPoints"),
    armorClass: document.getElementById("cArmorClass"),
    reactions: document.getElementById("cReactions"),
    inflictedConditions: document.getElementById("cInflictedConditions"),

    // HABILIDADES
    abilities: document.getElementById("cAbilities"),

    // COMPORTAMENTO
    origin: document.getElementById("cOrigin"),
    motivations: document.getElementById("cMotivations"),
    socialHabit: document.getElementById("cSocialHabit"),
    worldImpact: document.getElementById("cWorldImpact"),
    lore: document.getElementById("cLore"),

    // RECOMPENSAS
    treasure: document.getElementById("cTreasure"),
    knowledge: document.getElementById("cKnowledge"),
    temporaryBenefits: document.getElementById("cTemporaryBenefits"),

    // NOTAS FINAIS
    optionalNotes: document.getElementById("cOptionalNotes"),
    evolution: document.getElementById("cEvolution"),
    environmentImpact: document.getElementById("cEnvironmentImpact"),

    setBaseBtn: document.getElementById("setBaseBtn"),
    compareBtn: document.getElementById("compareBtn"),

    modeBtns: document.querySelectorAll(".mode-btn"),
    compareSlots: document.querySelectorAll(".compare-card")
  };

  /* ========== HELPERS ========== */
  const normalize = (txt) =>
    txt
      .toLowerCase()
      .normalize("NFD")
      .replace(/[\u0300-\u036f]/g, "");

  const crToNumber = (cr) =>
    cr.includes("/") ? cr.split("/").reduce((a, b) => a / b) : Number(cr);

  const matchCR = (cr, range) => {
    const v = crToNumber(cr);
    if (!range) return true;
    if (range === "1-5") return v >= 1 && v <= 5;
    if (range === "6-10") return v >= 6 && v <= 10;
    if (range === "11-15") return v >= 11 && v <= 15;
    if (range === "16+") return v >= 16;
    return true;
  };

  /* ========== HELPERS DE DADOS ========== */
  const getImage = (c) => c.image || "https://via.placeholder.com/150";
  const getName = (c) => c.name || "Desconhecido";
  const getType = (c) => c.type || "Tipo Desconhecido";
  const getElement = (c) => c.element || "Nenhum";
  const getSize = (c) => c.size || "Médio";
  const getAlign = (c) => c.align || "Neutro";
  const getCR = (c) => c.cr || "0";

  /* ========== FILTRO CENTRAL ========== */
  function filterCreatures(customSearch = null) {
    const term = normalize(customSearch ?? store.filters.search);

    store.filtered = store.creatures.filter((c) => {
      if (
        term &&
        !normalize(`
        ${c.name}
        ${c.type}
        ${c.subtype ?? ""}
        ${c.element}
        ${c.size}
        ${c.align}
        ${c.cr}
      `).includes(term)
      )
        return false;

      if (
        store.filters.type &&
        normalize(c.type) !== normalize(store.filters.type)
      )
        return false;
      if (
        store.filters.element &&
        normalize(c.element) !== normalize(store.filters.element)
      )
        return false;
      if (
        store.filters.size &&
        normalize(c.size) !== normalize(store.filters.size)
      )
        return false;
      if (!matchCR(c.cr, store.filters.cr)) return false;

      return true;
    });
  }

  /* ========== RENDER LISTA ========== */
  function renderList() {
    el.list.innerHTML = "";

    if (!store.filtered.length) {
      el.list.innerHTML = '<li class="empty">Nenhuma criatura encontrada</li>';
      return;
    }

    store.filtered.forEach((c) => {
      const li = document.createElement("li");

      li.innerHTML = `
      <img src="${getImage(c)}" alt="${getName(c)}">
      <div class="info">
        <strong>${getName(c)}</strong>
        <span>${getType(c)} • CR ${getCR(c)}</span>
      </div>
    `;

      li.onclick = () => {
        store.view === "compare"
          ? setCompareSlot("b", c.id)
          : openProfile(c.id);
      };

      el.list.appendChild(li);
    });
  }

  /* ========== PERFIL ========== */
  function openProfile(id) {
    const c = store.creatures.find((c) => c.id === id);
    if (!c) return;

    store.selected = c;
    store.view = "profile";

    // ===== CAPA =====
    el.name.textContent = c.name;
    el.type.textContent = `${c.type}${c.subtype ? " • " + c.subtype : ""}`;
    el.element.textContent = c.element;
    el.size.textContent = c.size;
    el.align.textContent = c.align;
    el.image.src = c.image;
    el.cr.textContent = `CR ${c.cr}`;

    // ===== CARACTERÍSTICAS FÍSICAS =====
    el.speed.textContent = c.speed || "—";
    el.weightHeight.textContent = c.weight_height || "—";
    el.appearance.textContent = c.appearance || "—";
    el.environment.textContent = c.environmental_presence || "—";
    el.location.textContent = c.preferred_location || "—";

    // ===== ATRIBUTOS =====
    renderStats(c.attributes);

    // ===== MECÂNICAS GERAIS =====
    el.initiative.textContent = c.initiative || "—";
    el.senses.textContent = c.senses || "—";
    el.passivePerception.textContent = c.passive_perception || "—";
    el.languages.textContent = c.languages || "—";
    el.communication.textContent = c.communication || "—";

    // ===== RESISTÊNCIAS =====
    el.resistances.textContent = c.resistances || "—";
    el.immunities.textContent = c.immunities || "—";
    el.vulnerabilities.textContent = c.vulnerabilities || "—";
    el.savingThrows.textContent = c.saving_throws || "—";
    el.skills.textContent = c.skills || "—";

    // ===== COMBATE =====
    el.hitPoints.textContent = c.hit_points || "—";
    el.armorClass.textContent = c.armor_class || "—";
    el.reactions.textContent = c.reactions || "—";
    el.inflictedConditions.textContent = c.inflicted_conditions || "—";

    // ===== HABILIDADES =====
    renderAbilities([c.attacks_common, c.actions_special, c.legendary_actions]);

    // ===== COMPORTAMENTO =====
    el.origin.textContent = c.origin || "—";
    el.motivations.textContent = c.motivations || "—";
    el.socialHabit.textContent = c.social_habit || "—";
    el.worldImpact.textContent = c.world_impact || "—";
    el.lore.textContent = c.lore || "—";

    // ===== RECOMPENSAS =====
    el.treasure.textContent = c.treasure || "—";
    el.knowledge.textContent = c.knowledge || "—";
    el.temporaryBenefits.textContent = c.temporary_benefits || "—";

    // ===== NOTAS FINAIS =====
    el.optionalNotes.textContent = c.optional_notes || "—";
    el.evolution.textContent = c.evolution || "—";
    el.environmentImpact.textContent = c.environment_impact || "—";

    // ===== BOTÕES =====
    el.compareBtn.classList.toggle("active", store.compare.a === c.id);
    el.setBaseBtn.classList.toggle("active", store.base === c.id);

    updateView();
  }

  /* ========== MÉDIAS ========== */
  function renderAverages(creature) {
    const similar = store.creatures.filter(
      (c) =>
        c.type === creature.type &&
        Math.abs(crToNumber(c.cr) - crToNumber(creature.cr)) <= 2
    );

    if (!similar.length) {
      el.averages.textContent = "Sem padrão disponível.";
      return;
    }

    const values = {};
    similar.forEach((c) =>
      c.stats.forEach((s) => {
        const [k, v] = s.split(" ");
        values[k] ??= [];
        values[k].push(+v);
      })
    );

    el.averages.textContent = Object.entries(values)
      .map(([k, v]) => "${k}: ${Math.min(...v)}–${Math.max(...v)}")
      .join(" • ");
  }

  /* ========== STATS / HABILIDADES ========== */
  function renderStats(attributes = {}) {
    el.stats.innerHTML = "";

    Object.entries(attributes).forEach(([key, value]) => {
      const d = document.createElement("div");
      d.innerHTML = `<strong>${key.toUpperCase()}</strong><span>${value}</span>`;
      el.stats.appendChild(d);
    });
  }

  function renderAbilities(list = []) {
    el.abilities.innerHTML = "";

    list.filter(Boolean).forEach((text) => {
      const li = document.createElement("li");
      li.innerHTML = text
        .trim()
        .split("\n")
        .map((l) => `<p>${l}</p>`)
        .join("");
      el.abilities.appendChild(li);
    });
  }

  /* ========== COMPARAÇÃO ========== */
  function openCompareFromProfile() {
    store.compare.a = store.selected.id;
    store.compare.b = null;
    store.view = "compare";
    filterCreatures();
    renderList();
    renderCompareSlots();
    updateView();
  }

  function setCompareSlot(slot, id) {
    store.compare[slot] = id;
    store.compareSearch = "";
    renderCompareSlots();

    // Se ambos os slots foram preenchidos, mostrar comparação
    if (store.compare.a && store.compare.b) {
      updateView();
    }
  }

  function renderCompareSlots() {
    const a = store.creatures.find((c) => c.id === store.compare.a);
    const b = store.creatures.find((c) => c.id === store.compare.b);

    if (!a || !b) return;

    document.getElementById("compareImgA").src = getImage(a);
    document.getElementById("compareImgB").src = getImage(b);

    const rows = [
      ["Nome", getName(a), getName(b)],
      ["Tipo", getType(a), getType(b)],
      ["CR", getCR(a), getCR(b)],
      ["Elemento", getElement(a), getElement(b)],
      ["Tamanho", getSize(a), getSize(b)],
      ["Alinhamento", getAlign(a), getAlign(b)],
      [
        "Atributos",
        Object.entries(a.attributes)
          .map(([k, v]) => `${k}:${v}`)
          .join(" • "),
        Object.entries(b.attributes)
          .map(([k, v]) => `${k}:${v}`)
          .join(" • ")
      ]
    ];

    const table = document.getElementById("compareTable");
    table.innerHTML = "";

    rows.forEach((r) => {
      table.innerHTML += `
      <div class="compare-row">
        <div class="compare-cell label">${r[0]}</div>
        <div class="compare-cell value">${r[1]}</div>
        <div class="compare-cell value">${r[2]}</div>
      </div>
    `;
    });
  }

  /* ========== BASE ========== */
  function toggleBase() {
    store.base = store.base === store.selected.id ? null : store.selected.id;
    el.setBaseBtn.classList.toggle("active", store.base === store.selected.id);
  }

  /* ========== VIEW MODE ========== */
  function setViewMode(mode) {
    store.viewMode = mode;
    el.panel.classList.toggle("compact", mode === "compact");
    el.modeBtns.forEach((btn) =>
      btn.classList.toggle("active", btn.dataset.view === mode)
    );
  }

  /* ========== VIEW MANAGER ========== */
  function updateView() {
    // Durante comparação, mostrar lista para seleção se slot B vazio
    if (store.view === "compare" && !store.compare.b) {
      el.listView.style.display = "block";
      el.profileView.style.display = "none";
      el.compareView.style.display = "none";
    }
    // Se slot B preenchido, mostrar a comparação
    else if (store.view === "compare" && store.compare.b) {
      el.listView.style.display = "none";
      el.profileView.style.display = "none";
      el.compareView.style.display = "flex";
    } else {
      el.listView.style.display = store.view === "list" ? "block" : "none";
      el.profileView.style.display =
        store.view === "profile" ? "block" : "none";
      el.compareView.style.display = "none";
    }
  }

  /* ========== EVENTOS — CORRIGIDOS ========== */
  el.search.oninput = (e) => {
    store.filters.search = e.target.value;
    store.view = "list"; // 🔥 FIX PRINCIPAL
    filterCreatures();
    renderList();
    updateView();
  };

  [el.filterType, el.filterElement, el.filterSize, el.filterCR]
    .filter(Boolean)
    .forEach(
      (select) =>
        (select.onchange = () => {
          store.view = "list"; // 🔥 FIX
          store.filters.type = el.filterType?.value || "";
          store.filters.element = el.filterElement?.value || "";
          store.filters.size = el.filterSize?.value || "";
          store.filters.cr = el.filterCR?.value || "";
          filterCreatures();
          renderList();
          updateView();
        })
    );

  el.backBtn.onclick = () => {
    store.view = "list";
    updateView();
  };

  el.backCompareBtn.onclick = () => {
    store.view = "list";
    store.compare = { a: null, b: null };
    filterCreatures();
    renderList();
    updateView();
  };

  el.compareBtn.onclick = openCompareFromProfile;
  el.setBaseBtn.onclick = toggleBase;

  el.modeBtns.forEach(
    (btn) => (btn.onclick = () => setViewMode(btn.dataset.view))
  );

  /* ========== INIT ========== */
  function init() {
    store.filtered = store.creatures;
    filterCreatures();
    setViewMode("compact");
    renderList();
    updateView();
  }

  init();
} // Fecha o if de prevenção de múltiplos carregamentos

)
set-base.js
(
    document.addEventListener("DOMContentLoaded", () => {
  const btn = document.getElementById("setBaseBtn");
  if (!btn) return;

  btn.addEventListener("click", async () => {
    // 🔥 GARANTIA DE CONTEXTO
    if (!window.store || !store.selected) {
      alert("Nenhuma criatura selecionada.");
      return;
    }

    const c = store.selected;

    // ===============================
    // NORMALIZAÇÃO DOS ATRIBUTOS
    // ===============================
    const atributos = {};

    // Compatibilidade com ambos os formatos (objeto ou array)
    if (c.attributes) {
      if (Array.isArray(c.attributes)) {
        c.attributes.forEach(([key, value]) => {
          atributos[key.toLowerCase()] = Number(value);
        });
      } else {
        Object.entries(c.attributes).forEach(([key, value]) => {
          atributos[key.toLowerCase()] = Number(value);
        });
      }
    } else if (c.stats && Array.isArray(c.stats)) {
      c.stats.forEach(([key, value]) => {
        atributos[key.toLowerCase()] = Number(value);
      });
    }

    // ===============================
    // PAYLOAD FINAL
    // ===============================
    const payload = {
      nome: c.name,
      tipo: c.type,
      classe_desafio: c.cr,
      elemento: c.element,
      tamanho: c.size,
      alinhamento: c.align,
      imagem: c.image,

      atributos: {
        for: atributos.for ?? atributos.força ?? null,
        des: atributos.des ?? atributos.destreza ?? null,
        con: atributos.con ?? atributos.constituição ?? null,
        int: atributos.int ?? atributos.inteligência ?? null,
        sab: atributos.sab ?? atributos.sabedoria ?? null,
        car: atributos.car ?? atributos.carisma ?? null
      },

      habilidades: c.abilities ?? c.actions_common ?? [],
      lore: c.lore ?? ""
    };

    // ===============================
    // ENVIO PARA BACKEND
    // ===============================
    try {
      const response = await fetch("/criatura/set-base", {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
          "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]')
            .content
        },
        body: JSON.stringify(payload)
      });

      if (!response.ok) throw new Error();

      alert("Criatura definida como base!");
      window.location.href = "/criatura/criar";
    } catch (err) {
      console.error(err);
      alert("Erro ao definir criatura base.");
    }
  });
});

)
pagina_informacao.js
(
    // Espera o DOM carregar
document.addEventListener("DOMContentLoaded", () => {
  // === MENU HAMBÚRGUER ===
  const toggle = document.getElementById("menu-toggle");
  const nav = document.getElementById("main-nav");

  if (toggle && nav) {
    toggle.addEventListener("click", () => {
      nav.classList.toggle("active");
    });
  }

  // === CARROSSEL DE FUNCIONALIDADES (Slick) ===
  if (window.jQuery) {
    $("#funcionalidadesCarousel .carousel").slick({
      slidesToShow: 4, // Mostra 4 cards por vez
      slidesToScroll: 1, // Desliza 1 card por vez
      infinite: true, // Loop infinito
      speed: 800, // Velocidade de transição
      autoplay: true, // Ativa o autoplay
      autoplaySpeed: 3000, // Intervalo de 3 segundos
      draggable: true, // Permite arrastar
      centerMode: false,
      focusOnSelect: true,
      variableWidth: false,
      responsive: [
        {
          breakpoint: 1024, // Tablets
          settings: {
            slidesToShow: 2,
            slidesToScroll: 1
          }
        },
        {
          breakpoint: 768, // Celulares
          settings: {
            slidesToShow: 1,
            slidesToScroll: 1
          }
        }
      ]
    });
  } else {
    console.error("jQuery não carregado: o carrossel não será inicializado.");
  }
});

)
input-core.js
(
    export function initInputCore(tokenCore) {

    window.addEventListener('keydown', (e) => {
        const token = tokenCore.selected;
        if (!token) return;

        let x = parseInt(token.dataset.x, 10) || 1;
        let y = parseInt(token.dataset.y, 10) || 1;

        let moved = false;

        switch (e.key) {
            case 'ArrowUp':    y--; moved = true; break;
            case 'ArrowDown':  y++; moved = true; break;
            case 'ArrowLeft':  x--; moved = true; break;
            case 'ArrowRight': x++; moved = true; break;
            default: return;
        }

        if (!moved) return;

        // Garantir que não saia dos limites do mapa (mínimo 1)
        x = Math.max(1, x);
        y = Math.max(1, y);

        token.dataset.x = x;
        token.dataset.y = y;

        token.style.left = `calc((${x} - 0.5) * var(--cell-size))`;
        token.style.top  = `calc((${y} - 0.5) * var(--cell-size))`;

        // ⏳ LOG
        window.addTimelineEvent?.({
            tipo: 'move',
            texto: `${token.dataset.name || 'Entidade'} se moveu via teclado`
        });

        e.preventDefault();
    });
}

)
map-core.js
(
    export function initMapCore() {

    const mapEl = document.querySelector('.map');
    const highlight = document.querySelector('.cell-highlight');
    const vtt = document.querySelector('.vtt');

    if (!mapEl || !highlight || !vtt) {
        console.warn('[map-core] elementos não encontrados');
        return null;
    }

    mapEl.tabIndex = 0;
    mapEl.focus();

    function getCellSize() {
        return parseFloat(getComputedStyle(vtt).getPropertyValue('--cell-size')) || 50;
    }

    function getCellFromEvent(evt) {
        const rect = mapEl.getBoundingClientRect();
        const cell = getCellSize();

        return {
            x: Math.floor((evt.clientX - rect.left) / cell) + 1,
            y: Math.floor((evt.clientY - rect.top) / cell) + 1
        };
    }

    function showHighlight(x, y) {
        highlight.style.left = `calc((${x} - 1) * var(--cell-size))`;
        highlight.style.top  = `calc((${y} - 1) * var(--cell-size))`;
        highlight.classList.add('visible');
    }

    function hideHighlight() {
        highlight.classList.remove('visible');
    }

    return {
        mapEl,
        getCellFromEvent,
        showHighlight,
        hideHighlight
    };
}

)
mapa.js
(
    import { initMapCore } from './map-core.js';
import { initTokenCore } from './token-core.js';
import { initInputCore } from './input-core.js';
import './timeline.js';

document.addEventListener('DOMContentLoaded', () => {

    console.log('Mapa RPG iniciado');

    const map = initMapCore();
    if (!map) return;

    const tokenCore = initTokenCore(map);
    initInputCore(tokenCore);
});

)
timeline.js
(
    document.addEventListener('DOMContentLoaded', () => {

    const toggle = document.getElementById('timelineToggle');
    const panel  = document.getElementById('timelinePanel');
    const close  = document.getElementById('timelineClose');
    const list   = document.getElementById('timelineContent');

    if (!toggle || !panel || !list) return;

    // ===============================
    // ➕ ABRIR/FECHAR PAINEL
    // ===============================
    toggle.addEventListener('click', (e) => {
        e.stopPropagation();          // impede que clique seja capturado pelo mapa
        panel.classList.toggle('open');
    });

    // botão de fechar pode não existir em todos os contextos — proteger
    if (close) {
        close.addEventListener('click', (e) => {
            e.stopPropagation();
            panel.classList.remove('open');
        });
    }

    // fechar painel ao clicar fora
    document.addEventListener('click', (e) => {
        if (!panel.contains(e.target) && !toggle.contains(e.target)) {
            panel.classList.remove('open');
        }
    });

    // ===============================
    // ➕ FUNÇÃO PARA ADICIONAR EVENTO
    // ===============================
    window.addTimelineEvent = function ({
        tipo = 'attack',
        texto = ''
    }) {
        const div = document.createElement('div');
        div.className = `timeline-event ${tipo}`;
        div.innerHTML = `
            <div class="time">${getTime()}</div>
            <div class="text">${texto}</div>
        `;
        list.prepend(div);
    };

    function getTime() {
        return new Date().toLocaleTimeString([], {
            hour: '2-digit',
            minute: '2-digit'
        });
    }

    // ===============================
    // ➕ 5 AÇÕES INICIAIS TEMPORÁRIAS
    // ===============================
    // usar `window.addTimelineEvent` ao invés de referência livre (evita ReferenceError em módulos)
    window.addTimelineEvent({ tipo: 'move',  texto: 'Frost avançou rapidamente usando Investida.' });
    window.addTimelineEvent({ tipo: 'magic', texto: 'O Dragão usou Bola de Fogo em King Dremoon, mas ele resistiu a metade do dano.' });
    window.addTimelineEvent({ tipo: 'miss',  texto: 'Sofia atacou, mas acabou errando o golpe.' });
    window.addTimelineEvent({ tipo: 'attack', texto: 'King Dremoon desferiu uma espada flamejante contra o Goblin.' });
    window.addTimelineEvent({ tipo: 'move',  texto: 'O Goblin recuou rapidamente, tentando se esconder atrás das rochas.' });

});

)
token-core.js
(
    export function initTokenCore(map) {

    let selected = null;
    let dragging = null;
    const tokens = [];

    // ===========================
    // REGISTRAR TOKENS EXISTENTES
    // ===========================
    document.querySelectorAll('.token').forEach(token => {
        tokens.push(token);
    });

    function updatePosition(token, x, y) {
        x = Number.isFinite(Number(x)) ? parseInt(x, 10) : 1;
        y = Number.isFinite(Number(y)) ? parseInt(y, 10) : 1;

        token.dataset.x = x;
        token.dataset.y = y;

        token.style.left = `calc((${x} - 0.5) * var(--cell-size))`;
        token.style.top  = `calc((${y} - 0.5) * var(--cell-size))`;

        // ⏳ LOG AUTOMÁTICO
        window.addTimelineEvent?.({
            tipo: 'move',
            texto: `${getTokenName(token)} moveu para (${x}, ${y})`
        });
    }

    function getTokenName(token) {
        return token.dataset.name || 'Entidade';
    }

    function selectToken(token) {
        if (selected) selected.classList.remove('selected');
        selected = token;
        token.classList.add('selected');
    }

    // ===========================
    // CLICK
    // ===========================
    map.mapEl.addEventListener('click', (e) => {
        const token = e.target.closest('.token');

        if (token) {
            selectToken(token);
            return;
        }

        if (!selected || dragging) return;

        const { x, y } = map.getCellFromEvent(e);
        updatePosition(selected, x, y);
        map.showHighlight(x, y);
        setTimeout(map.hideHighlight, 250);
    });

    // ===========================
    // DRAG
    // ===========================
    map.mapEl.addEventListener('mousedown', (e) => {
        const token = e.target.closest('.token');
        if (!token || token.dataset.draggable !== '1') return;

        e.preventDefault();
        dragging = token;
        token.classList.add('dragging');
        selectToken(token);

        function move(ev) {
            const { x, y } = map.getCellFromEvent(ev);
            updatePosition(token, x, y);
            map.showHighlight(x, y);
        }

        function up() {
            document.removeEventListener('mousemove', move);
            document.removeEventListener('mouseup', up);
            token.classList.remove('dragging');
            map.hideHighlight();
            dragging = null;
        }

        document.addEventListener('mousemove', move);
        document.addEventListener('mouseup', up);
    });

    return {
        get selected() {
            return selected;
        },
        get tokens() {
            return tokens;
        }
    };
}

)
aba_chat.js
(
    // =======================================================
// 💬 CHAT — Módulo de interação da aba de Chat
// =======================================================

// =======================================================
// 📄 FICHAS ATIVAS NO SISTEMA (mock — depois vem do mapa/VTT)
// =======================================================
window.fichasAtivas = [
    {
        id: 'rias-gremory',
        nome: 'Rias Gremory',
        tipo: 'Demônio — Nobre',
        nivel: 15,
        elemento: 'Trevas',
        imagem: 'https://i1.sndcdn.com/artworks-XyTWJGhBuUiyZ8pf-9M2Pgw-t500x500.jpg',
        lore: 'Herdeira do Clã Gremory, portadora do poder da destruição absoluta.'
    },
    {
        id: 'kurumi-tokisaki',
        nome: 'Kurumi Tokisaki',
        tipo: 'Espírito — Tempo',
        nivel: 18,
        elemento: 'Tempo',
        imagem: 'https://i.pinimg.com/736x/cf/8a/61/cf8a61e3acfd3811892b36d5bf193cc7.jpg',
        lore: 'Um espírito que manipula o tempo através de balas amaldiçoadas.'
    }
];


document.addEventListener('DOMContentLoaded', () => {

    // ===============================
    // 📌 ELEMENTOS BASE
    // ===============================
    const chatInput    = document.getElementById('chatInput');
    const sendBtn      = document.getElementById('sendBtn');
    const chatMessages = document.querySelector('.chat-messages');
    const chatTab      = document.getElementById('aba-chat');

    const btnDice  = document.querySelector('.icons button:nth-child(1)');
    const btnFicha = document.querySelector('.icons button:nth-child(2)');
    const btnImage = document.querySelector('.icons button:nth-child(3)');

    if (!chatInput || !sendBtn || !chatMessages || !chatTab) return;

    // ===============================
    // 📦 INPUT OCULTO PARA IMAGENS
    // ===============================
    const imageInput = document.createElement('input');
    imageInput.type = 'file';
    imageInput.accept = 'image/*';
    imageInput.hidden = true;
    document.body.appendChild(imageInput);

    // =======================================================
    // 🔄 SCROLL AUTOMÁTICO
    // =======================================================
    function scrollToBottom() {
        chatMessages.scrollTo({
            top: chatMessages.scrollHeight,
            behavior: 'smooth'
        });
    }

    // =======================================================
    // 🧩 FUNÇÃO BASE — MENSAGEM DO JOGADOR
    // =======================================================
    function appendPlayerMessage(innerHTML) {
        const message = document.createElement('div');
        message.className = 'message';
        message.innerHTML = `
            <div class="avatar" style="background:#3b82f6;">VC</div>
            <div class="bubble player">
                <div class="name">Você</div>
                ${innerHTML}
                <div class="time">${getTime()}</div>
            </div>
        `;
        chatMessages.appendChild(message);
        scrollToBottom();
    }

    // =======================================================
    // ⏰ HORA FORMATADA
    // =======================================================
    function getTime() {
        return new Date().toLocaleTimeString([], {
            hour: '2-digit',
            minute: '2-digit'
        });
    }

    // =======================================================
    // ✉️ ENVIO DE TEXTO
    // =======================================================
    function sendMessage() {
        const text = chatInput.value.trim();
        if (!text) return;

        appendPlayerMessage(`<div class="text">${text}</div>`);
        chatInput.value = '';
        chatInput.focus();
    }

    // =======================================================
    // 🎲 ROLAGEM DE D20
    // =======================================================
    function rollDice() {
        const result = Math.floor(Math.random() * 20) + 1;

        const msg = document.createElement('div');
        msg.className = 'message dice-roll';
        msg.innerHTML = `
            <div class="bubble dice">
                <div class="name">🎲 Rolagem de Dados</div>
                <div class="text">Você rolou 1d20: <strong>${result}</strong></div>
                <div class="time">${getTime()}</div>
            </div>
        `;
        chatMessages.appendChild(msg);
        scrollToBottom();
    }

    // =======================================================
    // 🖼️ ENVIO DE IMAGEM
    // =======================================================
    function sendImage(file) {
        const reader = new FileReader();
        reader.onload = () => {
            appendPlayerMessage(`
                <div class="text">
                    <img src="${reader.result}" style="max-width:220px;border-radius:12px;">
                </div>
            `);
        };
        reader.readAsDataURL(file);
    }

    // =======================================================
    // 📄 SELETOR VISUAL DE FICHAS ATIVAS
    // =======================================================
    const fichaSelector = document.createElement('div');
    fichaSelector.style.cssText = `
        position: absolute;
        bottom: 90px;
        left: 10px;
        background: #0f172a;
        border: 1px solid #1e293b;
        border-radius: 12px;
        padding: 8px;
        display: none;
        flex-direction: column;
        gap: 6px;
        z-index: 100;
        max-width: 320px;
        box-shadow: 0 0 20px rgba(0,0,0,.6);
    `;
    chatTab.appendChild(fichaSelector);

    function renderFichaSelector() {
        fichaSelector.innerHTML = '';

        if (!window.fichasAtivas || window.fichasAtivas.length === 0) {
            fichaSelector.innerHTML = `
                <div style="color:#94a3b8;font-size:.85rem;">
                    Nenhuma ficha ativa
                </div>
            `;
            return;
        }

        window.fichasAtivas.forEach(ficha => {
            const card = document.createElement('div');
            card.style.cssText = `
                display:flex;
                align-items:center;
                gap:8px;
                padding:6px;
                border-radius:8px;
                cursor:pointer;
                transition:background .2s;
            `;

            card.innerHTML = `
                <img src="${ficha.imagem}"
                     style="width:40px;height:40px;border-radius:8px;object-fit:cover;">
                <span style="color:#e5e7eb;font-size:.9rem;">
                    ${ficha.nome}
                </span>
            `;

            card.addEventListener('mouseenter', () => {
                card.style.background = '#1e293b';
            });

            card.addEventListener('mouseleave', () => {
                card.style.background = 'transparent';
            });

            card.addEventListener('click', () => {
                enviarFichaNoChat(ficha);
                fichaSelector.style.display = 'none';
            });

            fichaSelector.appendChild(card);
        });
    }

function enviarFichaNoChat(ficha) {
    appendPlayerMessage(`
        <div class="text">
            <a class="chat-card" href="/ficha/${ficha.id}" target="_blank">

                <div class="chat-card__top">
                    <div class="level">Nv ${ficha.nivel}</div>
                    <div class="element">${ficha.elemento}</div>
                </div>

                <div class="chat-card__header">
                    <h1 class="name">${ficha.nome}</h1>
                    <span class="type">${ficha.tipo}</span>
                </div>

                <figure class="chat-card__art">
                    <img src="${ficha.imagem}">
                </figure>

                <p class="lore">${ficha.lore}</p>

                <div class="shine"></div>
            </a>
        </div>
    `);
}


    // =======================================================
    // 🖱️ EVENTOS
    // =======================================================
    sendBtn.addEventListener('click', sendMessage);

    chatInput.addEventListener('keypress', e => {
        if (e.key === 'Enter') {
            e.preventDefault();
            sendMessage();
        }
    });

    btnDice?.addEventListener('click', rollDice);

    btnFicha?.addEventListener('click', () => {
        if (fichaSelector.style.display === 'none') {
            renderFichaSelector();
            fichaSelector.style.display = 'flex';
        } else {
            fichaSelector.style.display = 'none';
        }
    });

    btnImage?.addEventListener('click', () => imageInput.click());

    imageInput.addEventListener('change', e => {
        if (e.target.files.length > 0) {
            sendImage(e.target.files[0]);
            imageInput.value = '';
        }
    });

    // =======================================================
    // 👀 OBSERVADOR DE ABA ATIVA
    // =======================================================
    const observer = new MutationObserver(() => {
        if (chatTab.classList.contains('active')) {
            scrollToBottom();
        }
    });
    observer.observe(chatTab, { attributes: true, attributeFilter: ['class'] });

    scrollToBottom();

    // =======================================================
    // ✅ LOG
    // =======================================================
    console.log(
        '%c[CHAT] aba_chat.js carregado — seletor visual de fichas ativo.',
        'color:#22c55e;font-weight:bold;'
    );
});

)
aba_config.js
(
    // Aba de Configurações — Frost RPG System
document.addEventListener("DOMContentLoaded", () => {
  // ========== TABS ==========
  const tabButtons = document.querySelectorAll(".config-tab-btn");
  const sections = document.querySelectorAll(".config-section");

  // Alternar entre seções
  tabButtons.forEach(btn => {
    btn.addEventListener("click", () => {
      const target = btn.dataset.target;

      // Remover estado ativo
      tabButtons.forEach(b => b.classList.remove("active"));
      sections.forEach(s => s.classList.remove("active"));

      // Ativar a aba selecionada
      btn.classList.add("active");
      document.getElementById(`config-${target}`).classList.add("active");
    });
  });

  // ========== ACCORDION/DROPDOWNS ==========
  const cardHeaders = document.querySelectorAll(".config-card h3");
  
  cardHeaders.forEach(header => {
    // Adicionar classe 'collapsed' aos cards (primeiro abre por padrão, demais fecham)
    const card = header.closest(".config-card");
    if (header !== cardHeaders[0]) {
      card.classList.add("collapsed");
    }

    // Click para abrir/fechar
    header.addEventListener("click", () => {
      card.classList.toggle("collapsed");
    });
  });

  // ========== BOTÕES DE AÇÃO ==========
  const exportBtn = document.querySelector(".btn-primary");
  const importBtn = document.querySelector(".btn-success");

  if (exportBtn) {
    exportBtn.addEventListener("click", () => {
      alert("Exportação de campanha iniciada! 📥");
    });
  }

  if (importBtn) {
    importBtn.addEventListener("click", () => {
      alert("Importação de campanha iniciada! 📤");
    });
  }

  // ========== EDIT BUTTON ==========
  const editBtn = document.querySelector(".edit-btn");
  if (editBtn) {
    editBtn.addEventListener("click", () => {
      alert("Edição de perfil em desenvolvimento! ✏️");
    });
  }
});


)
aba_fichas.js
(
    // Fichas Tab - Complete Enhancement System
document.addEventListener('DOMContentLoaded', () => {
    const fichasFilters = document.querySelectorAll('.fichas-filtros button.filtro');
    const fichasCards = document.querySelectorAll('.card-ficha');
    const fichasSearchInput = document.getElementById('fichas-search');
    const fichasClearBtn = document.getElementById('fichas-clear');
    const fichasDescriptionEl = document.getElementById('fichas-description');
    const fichasGroups = document.querySelectorAll('.fichas-group');
    
    // Descriptions for each filter
    const filterDescriptions = {
        'em-uso': '<strong>Em Uso:</strong> Personagens atualmente sendo utilizados na campanha.',
        'usuario': '<strong>Usuário:</strong> Fichas criadas ou importadas diretamente pelo usuário.',
        'manual': '<strong>Manual:</strong> Fichas pré-carregadas do sistema para referência.'
    };
    
    // Get saved filter or default to 'em-uso'
    const savedFilter = localStorage.getItem('fichas-filter') || 'em-uso';
    
    // ===== INICIALIZAÇÃO =====
    initializeFilters();
    updateGroupVisibility();
    
    // ===== EVENT LISTENERS =====
    fichasFilters.forEach(button => {
        button.addEventListener('click', (e) => {
            const filter = e.currentTarget.dataset.filter;
            
            // Update active button styling
            fichasFilters.forEach(btn => btn.classList.remove('active'));
            e.currentTarget.classList.add('active');
            
            // Save filter preference
            localStorage.setItem('fichas-filter', filter);
            
            // Update description
            updateDescription(filter);
            
            // Clear search on filter change
            fichasSearchInput.value = '';
            fichasClearBtn.style.display = 'none';
            
            // Apply filters and update groups
            applyFilter(filter);
            updateGroupVisibility();
        });
    });
    
    // Search functionality
    fichasSearchInput.addEventListener('input', (e) => {
        const searchTerm = e.target.value.toLowerCase().trim();
        
        // Show/hide clear button
        fichasClearBtn.style.display = searchTerm ? 'block' : 'none';
        
        // Get current filter
        const currentFilter = Array.from(fichasFilters).find(btn => btn.classList.contains('active')).dataset.filter;
        
        // Filter by search term
        fichasCards.forEach(card => {
            const cardType = card.dataset.type;
            const cardName = card.dataset.name || '';
            
            const matchesFilter = currentFilter === 'all' || cardType === currentFilter;
            const matchesSearch = cardName.includes(searchTerm);
            
            if (matchesFilter && matchesSearch) {
                card.style.display = 'grid';
                card.classList.remove('fade-out');
                card.classList.add('fade-in');
            } else {
                card.classList.remove('fade-in');
                card.classList.add('fade-out');
                setTimeout(() => {
                    card.style.display = 'none';
                }, 300);
            }
        });
        
        // Update group visibility after search
        updateGroupVisibility();
    });
    
    // Clear search button
    fichasClearBtn.addEventListener('click', () => {
        fichasSearchInput.value = '';
        fichasClearBtn.style.display = 'none';
        
        const currentFilter = Array.from(fichasFilters).find(btn => btn.classList.contains('active')).dataset.filter;
        applyFilter(currentFilter);
        updateGroupVisibility();
    });
    
    // ===== FUNÇÕES =====
    function initializeFilters() {
        // Set active filter button
        fichasFilters.forEach(btn => {
            if (btn.dataset.filter === savedFilter) {
                btn.classList.add('active');
            }
        });
        
        // Apply saved filter
        applyFilter(savedFilter);
        updateDescription(savedFilter);
    }
    
    function applyFilter(filter) {
        fichasCards.forEach(card => {
            const cardType = card.dataset.type;
            
            if (filter === 'all' || cardType === filter) {
                card.style.display = 'grid';
                card.classList.remove('fade-out');
                card.classList.add('fade-in');
            } else {
                card.classList.remove('fade-in');
                card.classList.add('fade-out');
                setTimeout(() => {
                    card.style.display = 'none';
                }, 300);
            }
        });
    }
    
    function updateDescription(filter) {
        if (fichasDescriptionEl && filterDescriptions[filter]) {
            fichasDescriptionEl.innerHTML = filterDescriptions[filter];
            fichasDescriptionEl.classList.add('active');
        }
    }
    
    function updateGroupVisibility() {
        fichasGroups.forEach(group => {
            const visibleCards = group.querySelectorAll('.card-ficha[style="display: grid"], .card-ficha:not([style*="display: none"])');
            const hasVisibleCards = Array.from(visibleCards).some(card => card.style.display !== 'none');
            
            if (hasVisibleCards) {
                group.classList.remove('empty');
                group.style.display = 'flex';
                group.style.flexDirection = 'column';
                group.style.gap = '8px';
            } else {
                group.classList.add('empty');
                group.style.display = 'none';
            }
        });
    }
});


)
aba_mapas.js
(
    // ======================= ABA DE MAPAS — Frost RPG =======================
document.addEventListener("DOMContentLoaded", () => {
  // ========== TABS ==========
  const tabButtons = document.querySelectorAll(".mapas-tab-btn");
  const sections = document.querySelectorAll(".mapas-section");

  // Alternar entre seções
  tabButtons.forEach(btn => {
    btn.addEventListener("click", () => {
      const target = btn.dataset.target;

      // Remover estado ativo
      tabButtons.forEach(b => b.classList.remove("active"));
      sections.forEach(s => s.classList.remove("active"));

      // Ativar a aba selecionada
      btn.classList.add("active");
      document.getElementById(`mapas-${target}`).classList.add("active");
    });
  });

  // ========== ACCORDION/DROPDOWNS ==========
  const cardHeaders = document.querySelectorAll(".map-section-card h3");
  
  cardHeaders.forEach(header => {
    // Adicionar classe 'collapsed' aos cards (começa fechado o segundo em diante)
    const card = header.closest(".map-section-card");
    if (header !== cardHeaders[0]) {
      card.classList.add("collapsed");
    }

    // Click para abrir/fechar
    header.addEventListener("click", () => {
      card.classList.toggle("collapsed");
    });
  });

  // ========== BOTÃO IMPORTAR MAPA ==========
  const importBtn = document.querySelector(".import-map-btn");
  if (importBtn) {
    importBtn.addEventListener("click", () => {
      alert("Função de importação de mapa em desenvolvimento 🗺️");
    });
  }

  // ========== CONTROLES DE ZOOM ==========
  const zoomBtns = document.querySelectorAll(".zoom-btn");
  let zoomLevel = 100;

  if (zoomBtns.length >= 2) {
    zoomBtns[0].addEventListener("click", () => {
      zoomLevel = Math.max(50, zoomLevel - 10);
      updateZoomDisplay();
    });

    zoomBtns[1].addEventListener("click", () => {
      zoomLevel = Math.min(200, zoomLevel + 10);
      updateZoomDisplay();
    });
  }

  function updateZoomDisplay() {
    const zoomDisplay = document.querySelector(".zoom-controls span");
    if (zoomDisplay) {
      zoomDisplay.textContent = zoomLevel + "%";
    }
  }

  // ========== CORES SELECIONÁVEIS ==========
  const colorSwatches = document.querySelectorAll(".color-swatch");
  colorSwatches.forEach(swatch => {
    swatch.addEventListener("click", (e) => {
      const color = window.getComputedStyle(swatch).backgroundColor;
      console.log("Cor selecionada:", color);
      // Aqui você pode adicionar lógica para aplicar a cor
    });
  });
});


)
aba_musicas.js
(
    // Aba de Músicas - Functionality
document.addEventListener('DOMContentLoaded', () => {
    const musicList = document.querySelectorAll('.music-list li');
    const playButtons = document.querySelectorAll('.play-icon');
    const mainPlayBtn = document.querySelector('.ctrl-btn.play');
    const musicTitle = document.querySelector('.music-title');
    const musicArtist = document.querySelector('.music-artist');
    const coverImg = document.querySelector('.cover');

    let currentTrack = null;
    let isPlaying = false;

    // Verificar se elementos existem
    if (!mainPlayBtn || !musicTitle || !musicArtist || musicList.length === 0) {
        console.warn('Elementos da aba de música não encontrados');
        return;
    }

    // Get saved music preference
    const savedMusic = localStorage.getItem('current-music');
    if (savedMusic) {
        try {
            const musicData = JSON.parse(savedMusic);
            loadMusic(musicData.title, musicData.artist, musicData.cover);
        } catch (e) {
            console.warn('Erro ao carregar música salva:', e);
        }
    }

    // Click handlers for play buttons in list
    playButtons.forEach((btn, index) => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            const li = btn.closest('li');
            if (!li) return;
            
            const strong = li.querySelector('strong');
            const p = li.querySelector('p');
            if (!strong || !p) return;
            
            const title = strong.textContent.trim();
            const artist = p.textContent.trim();

            loadMusic(title, artist, coverImg.src);
            currentTrack = index;
            playMusic();
        });
    });

    // Main play/pause button
    mainPlayBtn.addEventListener('click', () => {
        if (currentTrack === null && musicList.length > 0) {
            const firstTrack = musicList[0];
            const strong = firstTrack.querySelector('strong');
            const p = firstTrack.querySelector('p');
            if (strong && p) {
                const title = strong.textContent.trim();
                const artist = p.textContent.trim();
                loadMusic(title, artist, coverImg.src);
                currentTrack = 0;
            }
        }

        if (isPlaying) {
            pauseMusic();
        } else {
            playMusic();
        }
    });

    // Previous button - primeiro .ctrl-btn
    const ctrlBtns = document.querySelectorAll('.ctrl-btn');
    if (ctrlBtns.length >= 1) {
        ctrlBtns[0].addEventListener('click', () => {
            if (currentTrack === null || musicList.length === 0) return;
            currentTrack = (currentTrack - 1 + musicList.length) % musicList.length;
            const li = musicList[currentTrack];
            const strong = li.querySelector('strong');
            const p = li.querySelector('p');
            if (strong && p) {
                const title = strong.textContent.trim();
                const artist = p.textContent.trim();
                loadMusic(title, artist, coverImg.src);
                playMusic();
            }
        });
    }

    // Next button - terceiro .ctrl-btn
    if (ctrlBtns.length >= 3) {
        ctrlBtns[2].addEventListener('click', () => {
            if (currentTrack === null || musicList.length === 0) return;
            currentTrack = (currentTrack + 1) % musicList.length;
            const li = musicList[currentTrack];
            const strong = li.querySelector('strong');
            const p = li.querySelector('p');
            if (strong && p) {
                const title = strong.textContent.trim();
                const artist = p.textContent.trim();
                loadMusic(title, artist, coverImg.src);
                playMusic();
            }
        });
    }

    function loadMusic(title, artist, cover) {
        musicTitle.textContent = title;
        musicArtist.textContent = artist;
        
        // Save to localStorage
        localStorage.setItem('current-music', JSON.stringify({
            title: title,
            artist: artist,
            cover: cover
        }));

        // Update active state in list
        musicList.forEach((li) => {
            const strong = li.querySelector('strong');
            if (strong && strong.textContent.trim() === title) {
                li.style.background = 'rgba(56,189,248,0.2)';
                li.style.borderColor = '#38bdf8';
            } else {
                li.style.background = 'rgba(30,41,59,0.6)';
                li.style.borderColor = 'rgba(56,189,248,0.2)';
            }
        });
    }

    function playMusic() {
        isPlaying = true;
        mainPlayBtn.classList.add('playing');
        mainPlayBtn.innerHTML = '<i class="fa-solid fa-pause"></i>';
        addPulseAnimation();
    }

    function pauseMusic() {
        isPlaying = false;
        mainPlayBtn.classList.remove('playing');
        mainPlayBtn.innerHTML = '<i class="fa-solid fa-play"></i>';
        removePulseAnimation();
    }

    function addPulseAnimation() {
        if (!document.getElementById('music-pulse-style')) {
            const style = document.createElement('style');
            style.id = 'music-pulse-style';
            style.textContent = `
                @keyframes musicPulse {
                    0%, 100% { box-shadow: 0 0 8px rgba(56,189,248,0.3); }
                    50% { box-shadow: 0 0 16px rgba(56,189,248,0.6); }
                }
                .ctrl-btn.play.playing {
                    animation: musicPulse 1s infinite;
                }
            `;
            document.head.appendChild(style);
        }
    }

    function removePulseAnimation() {
        const style = document.getElementById('music-pulse-style');
        if (style) style.remove();
    }
});

)
css-loader.js
(
    /* css-loader.js
   Exibe um overlay de loading, detecta largura/altura e DPR e injeta um
   override CSS leve que define :root variables. Depois carrega o
   `scale-by-screen.js` para ajustes dinâmicos e remove o bloqueio.
*/
(function(){
  function createOverlay(){
    var o = document.createElement('div');
    o.id = 'rpg-loader-overlay';
    o.style.position = 'fixed';
    o.style.inset = '0';
    o.style.display = 'flex';
    o.style.alignItems = 'center';
    o.style.justifyContent = 'center';
    o.style.background = '#0b0f1a';
    o.style.zIndex = 99999;
    o.innerHTML = '<div style="text-align:center;color:#fff;font-family:Poppins, sans-serif"><div class="spinner" style="width:48px;height:48px;border-radius:50%;border:4px solid rgba(255,255,255,0.08);border-top-color: #38bdf8;animation:spin 1s linear infinite;margin:0 auto 12px"></div><div>Carregando interface...</div></div>';
    var s = document.createElement('style');
    s.innerHTML = '@keyframes spin{ to{ transform: rotate(360deg) } } #rpg-loader-overlay{backdrop-filter: blur(4px)}';
    document.head.appendChild(s);
    document.body.appendChild(o);
  }

  function removeOverlay(){
    var o = document.getElementById('rpg-loader-overlay');
    if (o) o.parentNode.removeChild(o);
  }

  function chooseVariant(){
    // Use device pixel width for accurate detection (physical pixels)
    var w = window.screen.width || window.innerWidth || document.documentElement.clientWidth;
    var dpr = window.devicePixelRatio || 1;
    var devicePixelWidth = w * dpr; // Convert CSS pixels to device pixels
    
    // Choose based on device pixel width (more reliable for high-DPI displays)
    if (devicePixelWidth >= 3840) return 'scale-xlarge.css'; // 2560 @ 1.5dppx + margin
    if (devicePixelWidth >= 3200) return 'scale-large.css';  // 2560 @ 1.25dppx / 1920 @ 1.75dppx
    if (devicePixelWidth >= 2400) return 'scale-medium.css'; // 1600 @ 1.5dppx
    if (devicePixelWidth >= 1536) return 'scale-medium.css'; // 1024 @ 1.5dppx
    return 'scale-small.css';
  }

  function injectCSS(filename, cb){
    var link = document.createElement('link');
    link.rel = 'stylesheet';
    link.href = '/css/overrides/' + filename;
    link.onload = function(){ cb && cb(); };
    link.onerror = function(){ console.error('Falha ao carregar override CSS:', link.href); cb && cb(); };
    document.head.appendChild(link);
  }

  function injectScript(src, cb){
    var s = document.createElement('script');
    s.src = src;
    s.onload = function(){ cb && cb(); };
    s.onerror = function(){ console.error('Erro ao carregar script', src); cb && cb(); };
    document.body.appendChild(s);
  }

  // Start
  if (document.readyState === 'loading'){
    document.addEventListener('DOMContentLoaded', doLoad);
  } else doLoad();

  function doLoad(){
    // Show overlay early
    try{ createOverlay(); }catch(e){}

    var variant = chooseVariant();
    injectCSS(variant, function(){
      // CSS override carregado; agora carregar script que ajusta dinamicamente
      injectScript('/js/scale-by-screen.js', function(){
        // Tudo pronto — remover overlay e desbloquear render
        try{ document.documentElement.removeAttribute('data-loading'); }catch(e){}
        try{ removeOverlay(); }catch(e){}
      });
    });
  }

})();

)
ficha.js
(
    /* =======================================================
   app.js — Grimório Arcano Premium v5
   Tabs • Chart • Slots • Magias • Popup Drag
   Perícias + Especializações (SEM JSON)
======================================================= */

document.addEventListener("DOMContentLoaded", () => {

  /* =======================================================
     1) SISTEMA DE ABAS
  ======================================================= */
  const tabs = document.querySelectorAll(".tab");
  const panels = document.querySelectorAll(".tab-panel");

  const rightAside = document.querySelector('aside.panel.right');
  const originalRightHTML = rightAside ? rightAside.innerHTML : null;
  const inventoryTemplate = document.getElementById('inventory-details-template');
  const inventoryTemplateNode =
    inventoryTemplate ? inventoryTemplate.content.querySelector('.details-panel') : null;

  tabs.forEach(btn => {
    btn.addEventListener("click", () => {
      tabs.forEach(t => t.classList.remove("active"));
      btn.classList.add("active");

      panels.forEach(p => (p.style.display = "none"));
      const panel = document.getElementById(btn.dataset.tab);
      if (panel) panel.style.display = "block";

      if (window.radarChart) {
        setTimeout(() => window.radarChart.resize(), 120);
      }

      if (btn.dataset.tab === "tab-especializacoes") {
        renderSpecializations();
      }

      if (btn.dataset.tab === "tab-inventario") {
        if (rightAside && inventoryTemplateNode) {
          rightAside.innerHTML = "";
          rightAside.appendChild(inventoryTemplateNode.cloneNode(true));
          initInventoryControls();
        }
      } else {
        if (rightAside && originalRightHTML !== null) {
          rightAside.innerHTML = originalRightHTML;
        }
      }
    });
  });


  /* =======================================================
     2) CHART.js — Radar
  ======================================================= */
  const ctx = document.getElementById("radarChart").getContext("2d");

  const accent =
    getComputedStyle(document.documentElement)
      .getPropertyValue("--accent")
      .trim() || "#4ea3d6";

  window.radarChart = new Chart(ctx, {
    type: "radar",
    data: {
      labels: ["FOR", "DES", "CON", "INT", "SAB", "CAR"],
      datasets: [{
        label: "Atributos",
        data: [10, 14, 16, 12, 15, 18],
        borderColor: accent,
        backgroundColor: hexToRgba(accent, 0.08),
        pointBackgroundColor: accent,
        borderWidth: 2,
        pointRadius: 4,
        pointHoverRadius: 6
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      scales: {
        r: {
          beginAtZero: true,
          grid: { color: "rgba(30,50,60,0.6)" },
          angleLines: { color: "rgba(30,50,60,0.6)" },
          pointLabels: { color: "#9fb5c7", font: { size: 12 } },
          ticks: { display: false }
        }
      },
      plugins: { legend: { display: false } }
    }
  });


  /* =======================================================
     3) MAGIAS — LISTA COMPLETA
  ======================================================= */
  const SPELLS = [
    { name:"Bola de Fogo",level:3,school:"Evocação",concentration:false,cast:"1 ação",range:"45 metros",duration:"Instantânea",components:"V, S, M (enxofre)",description:"Um raio ardente explode causando 8d6 de dano de fogo.",thumb:"https://i.pinimg.com/736x/2a/d2/74/2ad274f1e5ea1131c839f5bede35de9a.jpg"},
    { name:"Mísseis Mágicos",level:1,school:"Evocação",concentration:false,cast:"1 ação",range:"36 metros",duration:"Instantânea",components:"V, S",description:"Três dardos mágicos atingem automaticamente.",thumb:"https://i.pinimg.com/736x/f7/87/64/f787649c19d3d8782fa0b3bd3cf77c66.jpg"},
    { name:"Escudo Arcano",level:1,school:"Abjuração",concentration:false,cast:"1 reação",range:"Pessoal",duration:"1 rodada",components:"V, S",description:"Sua CA aumenta em +5 até o próximo turno.",thumb:"img/spells/placeholder.jpg" },
    { name:"Sugestão",level:2,school:"Encantamento",concentration:true,cast:"1 ação",range:"9 metros",duration:"Até 8 horas",components:"V, M",description:"Induz uma criatura a seguir um comando razoável.",thumb:"img/spells/placeholder.jpg"}
  ];


  /* =======================================================
     4) SLOTS DE MAGIA
  ======================================================= */
  const SPELL_SLOTS = [
    { level: 1, total: 1, used: 1 },
    { level: 2, total: 1, used: 0 },
    { level: 3, total: 1, used: 1 },
    { level: 4, total: 1, used: 0 }
  ];

  const IMG_LOCKED =
    "https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTPwyuYnrI-f5w3SzLZs9gZvnceXxnmFZa8iQ&s";
  const IMG_AVAILABLE =
    "https://i.pinimg.com/736x/27/39/f9/2739f9799aad5a854734807a1b0d7f6a.jpg";

  function renderSpellSlots() {
    const container = document.querySelector(".spell-slots");
    container.innerHTML = "";

    SPELL_SLOTS.forEach(slot => {
      for (let i = 1; i <= slot.total; i++) {
        const used = i <= slot.used;
        const img = used ? IMG_LOCKED : IMG_AVAILABLE;

        const card = document.createElement("div");
        card.classList.add("spell-slot-card");

        card.innerHTML = `
          <img src="${img}" alt="Slot">
          <div class="slot-label">Nv ${slot.level}</div>
        `;

        container.appendChild(card);
      }
    });
  }


  /* =======================================================
     5) LISTA DE MAGIAS — RENDER
  ======================================================= */
  function renderSpells() {
    const list = document.querySelector(".spell-list");
    list.innerHTML = "";

    SPELLS.forEach(spell => {
      const card = document.createElement("div");
      card.classList.add("spell-card");

      card.innerHTML = `
        <img class="thumb" src="${spell.thumb}" alt="${spell.name}">
        <div class="spell-info">
          <div class="spell-name">${spell.name}</div>
          <div class="spell-meta">
            <span>Nível ${spell.level}</span>
            <span>${spell.school}</span>
            ${spell.concentration ? "<span>Concentração</span>" : ""}
          </div>
        </div>
        <div class="arrow">▶</div>
      `;

      card.addEventListener("click", () => openSpellPopup(spell));
      list.appendChild(card);
    });
  }


  /* =======================================================
     6) POPUP ARCANO PREMIUM + DRAG
  ======================================================= */
  const popup = document.querySelector(".spell-popup");
  const backdrop = document.querySelector(".spell-backdrop");

  const pTitle = document.querySelector(".popup-title");
  const pThumb = document.querySelector(".popup-thumb");
  const pCast = document.getElementById("detail-cast");
  const pRange = document.getElementById("detail-range");
  const pDuration = document.getElementById("detail-duration");
  const pComponents = document.getElementById("detail-components");
  const pSchool = document.getElementById("detail-school");
  const pDesc = document.getElementById("detail-description");
  const pConc = document.getElementById("detail-concentration");
  const closeBtn = document.querySelector(".popup-close");

  function openSpellPopup(spell) {
    pTitle.textContent = `${spell.name} (Nível ${spell.level})`;
    pThumb.src = spell.thumb;
    pCast.textContent = spell.cast;
    pRange.textContent = spell.range;
    pDuration.textContent = spell.duration;
    pComponents.textContent = spell.components;
    pSchool.textContent = spell.school;
    pDesc.textContent = spell.description;
    pConc.textContent = spell.concentration ? "Concentração" : "—";

    popup.classList.add("show");
    backdrop.classList.add("show");
  }

  function closePopup() {
    popup.classList.remove("show");
    backdrop.classList.remove("show");
    popup.style.left = "50%";
    popup.style.top = "50%";
    popup.style.transform = "translate(-50%, -50%)";
  }

  closeBtn.addEventListener("click", closePopup);
  backdrop.addEventListener("click", closePopup);
  document.addEventListener("keydown", e => {
    if (e.key === "Escape") closePopup();
  });

  const header = document.querySelector(".popup-header");
  let dragging = false, offsetX = 0, offsetY = 0;

  header.addEventListener("mousedown", e => {
    dragging = true;
    offsetX = e.clientX - popup.offsetLeft;
    offsetY = e.clientY - popup.offsetTop;
    header.style.cursor = "grabbing";
  });

  document.addEventListener("mousemove", e => {
    if (!dragging) return;
    popup.style.left = `${e.clientX - offsetX}px`;
    popup.style.top = `${e.clientY - offsetY}px`;
    popup.style.transform = "translate(0,0)";
  });

  document.addEventListener("mouseup", () => {
    dragging = false;
    header.style.cursor = "grab";
  });


  /* =======================================================
     7) ESPECIALIZAÇÕES — SISTEMA PREMIUM
  ======================================================= */
  function getSkillValue(text) {
    const match = text.match(/\+?(-?\d+)/);
    return match ? parseInt(match[1]) : 0;
  }

  function getSkills() {
    const rows = document.querySelectorAll("#tab-pericias .skill-card");
    const skills = {};
    rows.forEach(card => {
      const name = card.querySelector(".skill-name").textContent.trim().toLowerCase();
      const bonus = getSkillValue(card.querySelector(".skill-right").textContent);
      skills[name] = bonus;
    });
    return skills;
  }

  function renderSpecializations() {
    const cont = document.getElementById("spec-grid");
    cont.innerHTML = "";
    const s = getSkills();

    const specs = [
      { name:"Negociador",icon:"🎭",req:["enganação","persuasão"],min:10 },
      { name:"Investigador",icon:"🕵️‍♂️",req:["investigação","percepção"],min:10 },
      { name:"Erudito Arcano",icon:"📚",req:["arcanismo","história"],min:10 },
      { name:"Rastreador",icon:"🐾",req:["sobrevivência","natureza"],min:10 }
    ];

    specs.forEach(spec => {
      let total = 0;
      spec.req.forEach(r => total += s[r] || 0);

      const unlocked = total >= spec.min;
      const div = document.createElement("div");
      div.className = "spec-card " + (unlocked ? "unlocked" : "locked");

      div.innerHTML = `
        <div class="spec-icon">${spec.icon}</div>
        <div class="spec-content">
          <div class="spec-name">${spec.name}</div>
          <div class="spec-req">
            ${unlocked ? "Desbloqueado" : `Requer: ${spec.req.join(" + ")} ≥ ${spec.min}`}
          </div>
        </div>
      `;
      cont.appendChild(div);
    });
  }


  /* =======================================================
     8) INVENTÁRIO — SISTEMA PREMIUM
  ======================================================= */
  const inventory = {
    weightLimit: 100,
    currentWeight: 0,
    player: { str: 14, dex: 12, level: 4 }
  };

  let equipBtn = null;
  let consumeBtn = null;
  let selectedCard = null;

  function parseWeight(text) {
    return Number(String(text).replace(" lbs", "").trim()) || 0;
  }

  function getQuantity(card) {
    const qty = card.querySelector(".qty");
    return qty ? Number(qty.textContent.replace("x", "")) : 1;
  }

  function setQuantity(card, value) {
    let qty = card.querySelector(".qty");

    if (value <= 1) {
      qty?.remove();
      return;
    }
    if (!qty) {
      qty = document.createElement("span");
      qty.className = "qty";
      card.appendChild(qty);
    }
    qty.textContent = "x" + value;
  }

  function updateWeight() {
    let total = 0;
    document.querySelectorAll(".item-card").forEach(card => {
      total += parseWeight(card.dataset.weight) * getQuantity(card);
    });
    inventory.currentWeight = total;
    const weightEl = document.querySelector(".weight");
    if (weightEl) weightEl.textContent = `${total.toFixed(1)} / ${inventory.weightLimit} LBS`;
  }

  function meetsRequirements(card) {
    return (
      inventory.player.str >= (Number(card.dataset.reqStr) || 0) &&
      inventory.player.dex >= (Number(card.dataset.reqDex) || 0) &&
      inventory.player.level >= (Number(card.dataset.reqLvl) || 0)
    );
  }

  function getEquippedSlots() {
    return document.querySelectorAll(".equipped-grid .item-card, .equipped-grid .slot-empty");
  }

  function findEmptySlot() {
    return [...getEquippedSlots()].find(s => s.classList.contains("slot-empty")) || null;
  }

  function refreshCardEvents() {
    const cards = document.querySelectorAll(".item-card");
    cards.forEach(card => {
      card.onclick = () => {
        document.querySelectorAll(".item-card").forEach(c => c.classList.remove("active"));
        card.classList.add("active");
        selectedCard = card;

        // Extract all data from card attributes
        const name = card.dataset.name || "Item Desconhecido";
        const type = card.dataset.type || "-";
        const attack = card.dataset.attack || "-";
        const magic = card.dataset.magic || "-";
        const effectName = card.dataset.effectName || "-";
        const effectDesc = card.dataset.effectDesc || "-";
        const weight = card.dataset.weight || "-";
        const img = card.querySelector("img")?.src || "";
        const reqStr = card.dataset.str || "-";
        const reqDex = card.dataset.dex || "-";
        const reqLvl = card.dataset.level || "-";
        const desc = card.dataset.desc || "Selecione um item para ver detalhes...";
        const equipped = card.dataset.equipped === "true";

        // Update item header
        const itemNameEl = document.getElementById("item-name");
        const itemTypeEl = document.getElementById("item-type");
        const itemImageEl = document.getElementById("item-image");
        const itemDescEl = document.getElementById("item-desc");

        if (itemNameEl) itemNameEl.textContent = name;
        if (itemTypeEl) itemTypeEl.textContent = type || "-";
        if (itemImageEl) itemImageEl.src = img;
        if (itemDescEl) itemDescEl.textContent = desc;

        // Update properties grid
        const itemStatsEl = document.getElementById("item-stats");
        if (itemStatsEl) {
          let statsHtml = "";
          
          statsHtml += `<div class="property"><span class="prop-label">Tipo</span><span class="prop-value">${type}</span></div>`;
          statsHtml += `<div class="property"><span class="prop-label">Peso</span><span class="prop-value">${weight}</span></div>`;
          
          if (attack !== "-") {
            statsHtml += `<div class="property"><span class="prop-label">Ataque</span><span class="prop-value">${attack}</span></div>`;
          }
          if (magic !== "-") {
            statsHtml += `<div class="property"><span class="prop-label">Magia</span><span class="prop-value">${magic}</span></div>`;
          }
          
          itemStatsEl.innerHTML = statsHtml;
        }

        // Update effect section
        const effectSection = document.getElementById("effect-section");
        const effectNameEl = document.getElementById("effect-name");
        const effectDescEl = document.getElementById("effect-desc");
        
        if (effectName !== "-" && effectName !== "") {
          if (effectSection) effectSection.style.display = "flex";
          if (effectNameEl) effectNameEl.textContent = effectName;
          if (effectDescEl) effectDescEl.textContent = effectDesc;
        } else {
          if (effectSection) effectSection.style.display = "none";
        }

        // Update requirements section
        const reqSection = document.getElementById("req-section");
        const itemReqsEl = document.getElementById("item-reqs");
        
        if ((reqStr !== "-" && reqStr !== "0") || (reqDex !== "-" && reqDex !== "0") || (reqLvl !== "-" && reqLvl !== "0")) {
          if (reqSection) reqSection.style.display = "flex";
          if (itemReqsEl) {
            itemReqsEl.innerHTML = `
              <div class="req-item">STR: ${reqStr !== "-" ? reqStr : "—"}</div>
              <div class="req-item">DEX: ${reqDex !== "-" ? reqDex : "—"}</div>
              <div class="req-item">Nível: ${reqLvl !== "-" ? reqLvl : "—"}</div>
            `;
          }
        } else {
          if (reqSection) reqSection.style.display = "none";
        }

        // Update action buttons
        if (equipBtn) {
          equipBtn.disabled = false;
          equipBtn.textContent = equipped ? "Desequipar" : "Equipar";
        }

        if (consumeBtn) {
          consumeBtn.disabled = type !== "Consumable";
        }
      };
    });
  }

  function initInventoryControls() {
    equipBtn = document.getElementById("equip-btn");
    consumeBtn = document.getElementById("consume-btn");

    updateWeight();
    refreshCardEvents();

    if (equipBtn) {
      equipBtn.onclick = () => {
        if (!selectedCard) return;
        const equipped = selectedCard.dataset.equipped === "true";

        if (!equipped) {
          if (!meetsRequirements(selectedCard)) {
            alert("❌ Você não atende aos pré-requisitos deste item.");
            return;
          }

          const slot = findEmptySlot();
          if (!slot) {
            alert("❌ Nenhum slot disponível!");
            return;
          }

          slot.replaceWith(selectedCard);
          selectedCard.classList.add("equipped-item");
          selectedCard.dataset.equipped = "true";

          const badge = document.createElement("span");
          badge.className = "marker equipped";
          badge.textContent = "E";
          selectedCard.appendChild(badge);

          equipBtn.textContent = "Desequipar";
        } else {
          selectedCard.dataset.equipped = "false";
          selectedCard.classList.remove("equipped-item");
          selectedCard.querySelector(".marker")?.remove();

          const emptySlot = document.createElement("div");
          emptySlot.className = "slot-empty";
          emptySlot.textContent = "EMPTY";

          selectedCard.replaceWith(emptySlot);
          document.querySelector(".grid").appendChild(selectedCard);
          equipBtn.textContent = "Equipar";
        }

        refreshCardEvents();
        updateWeight();
      };
    }

    if (consumeBtn) {
      consumeBtn.onclick = () => {
        if (!selectedCard) return;

        const qty = getQuantity(selectedCard);
        if (qty > 1) setQuantity(selectedCard, qty - 1);
        else {
          selectedCard.remove();
          selectedCard = null;

          const itemNameEl = document.getElementById("item-name");
          const itemImageEl = document.getElementById("item-image");
          const itemRarityEl = document.getElementById("item-rarity");
          const itemDescEl = document.getElementById("item-desc");
          const itemStatsEl = document.getElementById("item-stats");

          if (itemNameEl) itemNameEl.textContent = "Selecione um item";
          if (itemImageEl) itemImageEl.src = "";
          if (itemRarityEl) itemRarityEl.textContent = "[ — ]";
          if (itemDescEl) itemDescEl.textContent = "Clique em um item para ver seus detalhes...";
          if (itemStatsEl)
            itemStatsEl.innerHTML = `
              <div class="stat"><span class="k">Tipo</span><span class="v">—</span></div>
              <div class="stat"><span class="k">Peso</span><span class="v">—</span></div>
            `;

          equipBtn.disabled = true;
          consumeBtn.disabled = true;
        }

        updateWeight();
      };
    }

    if (consumeBtn) consumeBtn.disabled = true;
  }


  /* =======================================================
     9) UTILS
  ======================================================= */
  function hexToRgba(hex, alpha) {
    hex = hex.replace("#", "");
    if (hex.length === 3) hex = hex.split("").map(c => c + c).join("");
    const r = parseInt(hex.substring(0, 2), 16);
    const g = parseInt(hex.substring(2, 4), 16);
    const b = parseInt(hex.substring(4, 6), 16);
    return `rgba(${r},${g},${b},${alpha})`;
  }


  /* =======================================================
     🔥 INICIALIZAÇÃO FINAL
  ======================================================= */
  renderSpellSlots();
  renderSpells();
  renderSpecializations();

});

)
iniciativa.js
(
    /* ==================================================
   DADOS DO JOGO
   ================================================== */

const CHARACTERS = {
  frost: {
    id: "frost",
    name: "Frost",
    image: "https://i.pinimg.com/736x/e0/e5/26/e0e5268c4ba0777cb81875e8325dca9c.jpg",
    hp: 80,
    maxHp: 100,
    energy: 55,
    maxEnergy: 80,
    status: [
      {
        type: "freeze",
        label: "❄ Congelado",
        desc: "Não pode agir por 2 turnos."
      },
      {
        type: "buff",
        label: "🛡 Defesa ↑",
        desc: "Defesa aumentada por 3 turnos."
      }
    ],
    actions: {
      attack: [
        { name: "Arco de Gelo", desc: "Dano 10. Chance de lentidão.", cost: 5 },
        { name: "Lança de Gelo", desc: "Dano 12. Perfura inimigos.", cost: 8 }
      ],
      magic: [
        { name: "Congelar", desc: "Imobiliza o alvo.", cost: 15 }
      ],
      defense: [
        { name: "Armadura de Gelo", desc: "Reduz dano recebido.", cost: 10 }
      ],
      item: [
        { name: "Poção de Cura", desc: "Recupera 30% da vida.", cost: 0 }
      ]
    }
  },

  henrique: {
    id: "henrique",
    name: "Henrique",
    image: "https://i.pinimg.com/736x/f3/87/73/f38773d79af3886e8322b9bf3c317a6d.jpg",
    hp: 100,
    maxHp: 100,
    energy: 60,
    maxEnergy: 60,
    status: [],
    actions: {
      attack: [
        { name: "Golpe de Espada", desc: "Dano 12.", cost: 5 },
        { name: "Ataque Giratório", desc: "Dano em área.", cost: 10 }
      ],
      defense: [
        { name: "Postura Defensiva", desc: "Reduz dano por 1 turno.", cost: 6 }
      ],
      item: [
        { name: "Kit de Primeiros Socorros", desc: "Recupera 20% da vida.", cost: 0 }
      ]
    }
  },

  dragao: {
    id: "dragao",
    name: "Dragão de Fogo",
    image: "https://i.pinimg.com/736x/35/ed/2f/35ed2f5b09fcf9696bad5a888011ff3c.jpg",
    hp: 150,
    maxHp: 150,
    energy: 90,
    maxEnergy: 90,
    status: [
      {
        type: "burn",
        label: "🔥 Aura Flamejante",
        desc: "Causa dano contínuo em inimigos próximos."
      }
    ],
    actions: {
      attack: [
        { name: "Mordida Flamejante", desc: "Dano alto.", cost: 8 },
        { name: "Garras Incendiárias", desc: "Dano médio.", cost: 6 }
      ],
      magic: [
        { name: "Sopro de Fogo", desc: "Dano em área.", cost: 20 }
      ],
      defense: [
        { name: "Escamas Ardentes", desc: "Reduz dano recebido.", cost: 12 }
      ]
    }
  },

  orc: {
    id: "orc",
    name: "Orc de Guerra",
    image: "https://i.pinimg.com/736x/22/86/a1/2286a1c89eede57333538376274c96c0.jpg",
    hp: 120,
    maxHp: 120,
    energy: 40,
    maxEnergy: 40,
    status: [],
    actions: {
      attack: [
        { name: "Machadada Brutal", desc: "Dano alto.", cost: 6 },
        { name: "Ataque Selvagem", desc: "Dano médio com chance de crítico.", cost: 8 }
      ],
      defense: [
        { name: "Resistência Orc", desc: "Reduz dano por 1 turno.", cost: 5 }
      ],
      magic: [
        { name: "Grito de Guerra", desc: "Aumenta ataque.", cost: 10 }
      ]
    }
  }
};

/* ==================================================
   ESTADO GLOBAL
   ================================================== */

const gameState = {
  initiativeOrder: ["frost", "henrique", "dragao", "orc"],
  activeCharacter: "frost",
  selectedCategory: null
};

/* ==================================================
   ELEMENTOS DO DOM
   ================================================== */

const initiativeIcons = document.querySelectorAll(".init-icon");
const entityImage = document.querySelector(".entity-image img");
const entityName = document.querySelector(".entity-name");
const lifeFill = document.querySelector(".bar.life .fill");
const staminaFill = document.querySelector(".bar.stamina .fill");
const statusContainer = document.querySelector(".status-container");

const categoryButtons = document.querySelectorAll(".category-btn");
const optionsPanel = document.querySelector(".options-list-panel");

/* ==================================================
   RENDER DA ENTIDADE ATIVA
   ================================================== */

function renderActiveEntity() {
  const character = CHARACTERS[gameState.activeCharacter];

  entityImage.src = character.image;
  entityImage.alt = character.name;
  entityName.textContent = character.name;

  lifeFill.style.width = (character.hp / character.maxHp) * 100 + "%";
  staminaFill.style.width = (character.energy / character.maxEnergy) * 100 + "%";

  statusContainer.innerHTML = "";

  character.status.forEach(st => {
    const span = document.createElement("span");
    span.className = `status ${st.type}`;
    span.textContent = st.label;
    if (st.desc) span.dataset.desc = st.desc;
    statusContainer.appendChild(span);
  });
}

/* ==================================================
   INICIATIVA
   ================================================== */

function renderInitiative() {
  initiativeIcons.forEach(icon => {
    icon.classList.toggle(
      "active",
      icon.dataset.entity === gameState.activeCharacter
    );
  });
}

function nextTurn() {
  const order = gameState.initiativeOrder;
  order.push(order.shift());

  gameState.activeCharacter = order[0];
  gameState.selectedCategory = null;

  categoryButtons.forEach(b => b.classList.remove("active"));
  clearOptions();

  renderInitiative();
  renderActiveEntity();
}

/* ==================================================
   EXECUÇÃO DE AÇÃO
   ================================================== */

function executeAction(action) {
  const character = CHARACTERS[gameState.activeCharacter];

  character.energy -= action.cost;
  if (character.energy < 0) character.energy = 0;

  console.log(`${character.name} usou ${action.name}`);

  renderActiveEntity();
  clearOptions();

  setTimeout(nextTurn, 400);
}

/* ==================================================
   AÇÕES
   ================================================== */

function clearOptions() {
  optionsPanel.innerHTML = "";
  optionsPanel.classList.remove("active");
}

function renderOptions(category) {
  const character = CHARACTERS[gameState.activeCharacter];
  const actions = character.actions?.[category];

  clearOptions();

  if (!actions || actions.length === 0) {
    const empty = document.createElement("div");
    empty.className = "option-item disabled";
    empty.innerHTML = `
      <div class="option-name">Nenhuma ação disponível</div>
      <div class="option-desc">
        Este personagem não possui ações nesta categoria.
      </div>
    `;
    optionsPanel.appendChild(empty);
    optionsPanel.classList.add("active");
    return;
  }

  actions.forEach(action => {
    const item = document.createElement("div");
    item.className = "option-item";

    if (action.cost > character.energy) {
      item.classList.add("disabled");
    }

    item.innerHTML = `
      <div class="option-name">${action.name}</div>
      <div class="option-desc">
        ${action.desc}<br>
        <small>Custo: ${action.cost}</small>
      </div>
    `;

    item.addEventListener("click", () => {
      if (item.classList.contains("disabled")) return;
      executeAction(action);
    });

    optionsPanel.appendChild(item);
  });

  optionsPanel.classList.add("active");
}

/* ==================================================
   EVENTOS
   ================================================== */

categoryButtons.forEach(btn => {
  btn.addEventListener("click", () => {
    categoryButtons.forEach(b => b.classList.remove("active"));
    btn.classList.add("active");

    gameState.selectedCategory = btn.dataset.category;
    renderOptions(gameState.selectedCategory);
  });
});

/* ==================================================
   INIT
   ================================================== */

renderInitiative();
renderActiveEntity();

)
interacoes.js
(
    // =======================================================
// 🎯 INTERAÇÕES RPG — Controle de Abas do Painel
// =======================================================
document.addEventListener('DOMContentLoaded', () => {
    const tabs = document.querySelectorAll('.interaction-panel .tab');
    const panels = document.querySelectorAll('.interaction-panel .tab-content');

    if (!tabs.length || !panels.length) return;

    // =======================================================
    // 🧩 Alternar abas
    // =======================================================
    function showTab(targetId) {
        panels.forEach(panel => {
            if (panel.id === targetId) {
                panel.style.display = 'flex';
                panel.classList.add('active', 'fade-in');
            } else {
                panel.style.display = 'none';
                panel.classList.remove('active', 'fade-in');
            }
        });
    }

    // =======================================================
    // 💾 Carregar última aba ativa (localStorage)
    // =======================================================
    const lastTab = localStorage.getItem('activeTab');
    const defaultTab = tabs[0];
    const activeTab = lastTab
        ? Array.from(tabs).find(tab => tab.dataset.target === lastTab) || defaultTab
        : defaultTab;

    // Define a aba inicial
    tabs.forEach(tab => tab.classList.remove('active'));
    activeTab.classList.add('active');
    showTab(activeTab.dataset.target);

    // =======================================================
    // 🖱️ Clique nas abas
    // =======================================================
    tabs.forEach(tab => {
        tab.addEventListener('click', () => {
            if (tab.classList.contains('active')) return;

            tabs.forEach(t => t.classList.remove('active'));
            tab.classList.add('active');

            const target = tab.dataset.target;
            showTab(target);

            localStorage.setItem('activeTab', target);
        });
    });

    // =======================================================
    // 🌙 Animação de transição
    // =======================================================
    const style = document.createElement('style');
    style.textContent = `
        .fade-in {
            animation: fadeInTab 0.25s ease-in-out;
        }
        @keyframes fadeInTab {
            from { opacity: 0; transform: translateY(5px); }
            to { opacity: 1; transform: translateY(0); }
        }
    `;
    document.head.appendChild(style);

    console.log("%c[INTERAÇÕES RPG] Painel de abas inicializado.", "color:#38bdf8;font-weight:bold;");
});

)
scale-by-screen.js
(
    /**
 * scale-by-screen.js
 * Detecta largura/altura da janela e devicePixelRatio
 * e ajusta variáveis CSS para adaptar o layout automaticamente
 * (sidebars, avatares, tipografia).
 *
 * Incluir via:
 * <script src="/js/scale-by-screen.js"></script>
 * ou @push('scripts') no Laravel
 */
(function () {
  function applyScale() {
    const w = window.innerWidth || document.documentElement.clientWidth;
    const h = window.innerHeight || document.documentElement.clientHeight;
    const dpr = window.devicePixelRatio || 1;
    const devicePixelWidth = Math.round(w * dpr);

    // Defaults (base: 1024px+)
    let uiBase = 1;
    let sidebar = 300;
    let right = 350;
    let avatar = 80;
    let totem = 140;
    let cardAvatar = 46;
    let baseFont = 16;

    /**
     * Escala primária baseada em largura real de pixels
     * (considera resolução + DPR)
     */
    if (devicePixelWidth >= 3840) {
      uiBase = 1.15;
      sidebar = 380;
      right = 460;
      avatar = 100;
      totem = 180;
      cardAvatar = 52;
      baseFont = 20;
    } else if (devicePixelWidth >= 3200) {
      uiBase = 1.06;
      sidebar = 340;
      right = 420;
      avatar = 96;
      totem = 170;
      cardAvatar = 48;
      baseFont = 18;
    } else if (devicePixelWidth >= 2400) {
      uiBase = 1;
      sidebar = 300;
      right = 350;
      avatar = 80;
      totem = 140;
      cardAvatar = 46;
      baseFont = 16;
    } else if (devicePixelWidth >= 1536) {
      uiBase = 0.96;
      sidebar = 280;
      right = 320;
      avatar = 76;
      totem = 130;
      cardAvatar = 44;
      baseFont = 15;
    } else if (devicePixelWidth >= 1024) {
      uiBase = 0.92;
      sidebar = 260;
      right = 300;
      avatar = 72;
      totem = 120;
      cardAvatar = 42;
      baseFont = 14;
    } else {
      uiBase = 0.88;
      sidebar = 220;
      right = 220;
      avatar = 60;
      totem = 110;
      cardAvatar = 40;
      baseFont = 13;
    }

    /**
     * Compensação secundária por DPR
     * Evita UI "gorda" em telas muito densas
     */
    let dprComp = 1;
    if (dpr >= 2) dprComp = 0.95;
    else if (dpr >= 1.75) dprComp = 0.98;
    else if (dpr >= 1.5) dprComp = 0.99;

    const finalScale = Math.max(0.6, Number((uiBase * dprComp).toFixed(3)));

    const root = document.documentElement;

    // Variáveis CSS globais
    root.style.setProperty('--ui-scale', finalScale);
    root.style.setProperty('--sidebar-w', `${sidebar}px`);
    root.style.setProperty('--right-w', `${right}px`);
    root.style.setProperty('--avatar-size', `${avatar}px`);
    root.style.setProperty('--totem-size', `${totem}px`);
    root.style.setProperty('--card-avatar', `${cardAvatar}px`);
    root.style.setProperty(
      '--base-font-size',
      `${Math.round(baseFont * finalScale)}px`
    );

    // Debug (removível em produção)
    root.dataset.uiScale = finalScale;
    root.dataset.dpr = dpr;
    root.dataset.devicepxW = devicePixelWidth;
    root.dataset.winw = w;
    root.dataset.winh = h;
  }

  // Primeira aplicação
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', applyScale);
  } else {
    applyScale();
  }

  // Resize com debounce
  let resizeTimer = null;
  window.addEventListener('resize', function () {
    clearTimeout(resizeTimer);
    resizeTimer = setTimeout(applyScale, 120);
  });

  // Mudança de orientação
  window.addEventListener('orientationchange', function () {
    setTimeout(applyScale, 200);
  });
})();

)
scale-fix.js
(
    /* scale-fix.js
   Detecta devicePixelRatio (DPR) e ajusta a variável CSS --ui-scale
   para compensar o scaling do sistema (ex.: Windows 150%).
   Incluir este script no final do HTML (antes de </body>), por exemplo:
   <script src="/js/scale-fix.js"></script>
*/
(function(){
  var base = 16; // base font-size em px
  var dpr = window.devicePixelRatio || 1;
  var scale = 1;
  if (dpr >= 2) scale = 0.78;
  else if (dpr >= 1.75) scale = 0.82;
  else if (dpr >= 1.5) scale = 0.88;
  else if (dpr >= 1.25) scale = 0.94;
  else scale = 1;

  // Aplica as variáveis CSS
  var root = document.documentElement;
  root.style.setProperty('--ui-scale', scale);
  root.style.setProperty('--base-font-size', (base * scale) + 'px');

  // Se quiser ver o DPR detectado durante testes, descomente:
  // console.log('DPR', dpr, 'ui-scale', scale);

  // Reaplica se o DPR mudar (ex.: docking/undocking em alguns setups)
  try{
    // modern browsers
    var m = window.matchMedia('(resolution: ' + dpr + 'dppx)');
    if (m && typeof m.addEventListener === 'function'){
      m.addEventListener('change', function(){ location.reload(); });
    }
  }catch(e){ /* noop */ }
})();

)
app.css
(
    /* ===== HEADER ===== */
.page-header {
    display: flex;
    flex-direction: column;
    align-items: center;
    margin-bottom: 20px;
}

/* ===== LOGO ===== */
.logo {
    display: flex;
    align-items: center;
    gap: 10px;
    font-family: 'Georgia', serif;
    font-size: 26px;
    font-weight: bold;
    color: #3e2c1c;
    margin-bottom: 10px;
}

.logo-symbol {
    font-size: 32px;
}

.logo-text {
    letter-spacing: 1px;
    text-transform: uppercase;
}

/* ===== TÍTULO DA PÁGINA ===== */
.title {
    font-size: 24px;
    color: #3e2c1c;
    text-align: center;
}

)
app.js
(
    import './bootstrap';

)
bootstrap.js
(
    import axios from 'axios';
window.axios = axios;

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

)
app.blade.php
(
    <!DOCTYPE html>
<html lang="pt-br">
<head>
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <title>Circuito Breaker RPG</title>

    {{-- Favicon --}}
    <link rel="icon" href="{{ asset('images/favicon.png') }}" type="image/png">
    <link rel="shortcut icon" href="{{ asset('images/favicon.png') }}" type="image/png">

    {{-- CSS global --}}
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    
</head>

<body>
    @yield('content')
</body>
</html>

)
simulador.blade.php
(
    <!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Simulador de RPG')</title>

    <!-- Evita FOUC: marca documento como carregando até o loader aplicar overrides -->
    <style>html[data-loading="true"] body{visibility:hidden}</style>
    <script>document.documentElement.setAttribute('data-loading','true');</script>

    <!-- Fontes -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

    <!-- Ícones Font Awesome -->
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
        integrity="sha512-K5mE7hVhQJhH4VdS5GfRkC3nVnYkNsn3QG0KtwlZcH+TwTQ6z+9E9UZUQ/Xo5JgZViG02fRURMnDdqPRXbL9Yg=="
        crossorigin="anonymous"
        referrerpolicy="no-referrer"
    />

    @stack('styles')

</head>
<body class="@yield('body-class')">
    @yield('content')

    <script>
        // Remove o marcador de loading para mostrar o conteúdo assim que o DOM carregar
        document.addEventListener('DOMContentLoaded', function () {
            document.documentElement.removeAttribute('data-loading');
        });

        // Fallback: garante remoção também quando todos os assets carregarem
        window.addEventListener('load', function () {
            document.documentElement.removeAttribute('data-loading');
        });
    </script>

    <script src="{{ asset('js/pagina%20de%20simulador/scale-fix.js') }}"></script>
    <script src="{{ asset('js/pagina%20de%20simulador/css-loader.js') }}"></script>

    @stack('scripts')
</body>
</html>

)
pagina de biblioteca.index.blade.php
(
    @extends('layouts.app')

@section('title', 'Biblioteca de Fichas')

    {{-- CSS GLOBAL APENAS DO GRID --}}
    <link rel="stylesheet" href="{{ asset('css/pagina de biblioteca/layout_biblioteca.css') }}">
@section('content')
<div class="biblioteca-wrapper">

    {{-- MENU LATERAL --}}
    @include('pagina de biblioteca.partes.menu')

    {{-- ÁREA CENTRAL --}}
    @include('pagina de biblioteca.partes.cards')

    {{-- PAINEL DE RESUMO --}}
    @include('pagina de biblioteca.partes.resumo')


</div>
@endsection

)
cards.blade.php
(
    <link rel="stylesheet" href="{{ asset('css/pagina de biblioteca/cards_base.css') }}">
<link rel="stylesheet" href="{{ asset('css/pagina de biblioteca/card_lista.css') }}">
<link rel="stylesheet" href="{{ asset('css/pagina de biblioteca/card_compacto.css') }}">

<section id="cards" class="cards grid">

    {{-- CRIATURAS --}}
    @forelse($criaturas as $criatura)
        <a href="{{ route('biblioteca.show', ['criatura', $criatura->id]) }}" class="card">
            <img src="{{ $criatura->imagem_valor ?? 'https://via.placeholder.com/200?text=Sem+Imagem' }}" alt="{{ $criatura->nome }}">
            <div class="info">
                <h3>{{ $criatura->nome }}</h3>
                <div class="meta">
                    <span class="tag">Criatura</span>
                    <span class="tag">{{ $criatura->classe_desafio ?? 'CR ?' }}</span>
                    <span class="tag {{ $criatura->categoria_perigo === 'Hostil' ? 'danger' : '' }}">{{ $criatura->categoria_perigo ?? 'Neutro' }}</span>
                </div>
                <p class="desc">{{ Str::limit($criatura->aparencia ?? 'Sem descrição', 80) }}</p>
            </div>
        </a>
    @empty
        <p style="grid-column: 1/-1; text-align: center;">Nenhuma criatura registrada</p>
    @endforelse

    {{-- PERSONAGENS --}}
    @forelse($personagens as $personagem)
        <a href="{{ route('biblioteca.show', ['personagem', $personagem->id]) }}" class="card">
            <img src="{{ $personagem->imagem_valor ?? 'https://via.placeholder.com/200?text=Sem+Imagem' }}" alt="{{ $personagem->nome }}">
            <div class="info">
                <h3>{{ $personagem->nome }}</h3>
                <div class="meta">
                    <span class="tag">Personagem</span>
                    <span class="tag">{{ $personagem->classe ?? 'Classe ?' }}</span>
                    <span class="tag">{{ $personagem->raca ?? 'Raça ?' }}</span>
                </div>
                <p class="desc">{{ Str::limit($personagem->aparencia ?? 'Sem descrição', 80) }}</p>
            </div>
        </a>
    @empty
        <p style="grid-column: 1/-1; text-align: center;">Nenhum personagem registrado</p>
    @endforelse

    {{-- EQUIPAMENTOS --}}
    @forelse($equipamentos as $equipamento)
        <a href="{{ route('biblioteca.show', ['equipamento', $equipamento->id]) }}" class="card">
            <img src="{{ $equipamento->imagem_valor ?? 'https://via.placeholder.com/200?text=Sem+Imagem' }}" alt="{{ $equipamento->nome }}">
            <div class="info">
                <h3>{{ $equipamento->nome }}</h3>
                <div class="meta">
                    <span class="tag">Equipamento</span>
                    <span class="tag">{{ $equipamento->categoria ?? 'Categoria ?' }}</span>
                    <span class="tag">{{ $equipamento->raridade ?? 'Comum' }}</span>
                </div>
                <p class="desc">{{ Str::limit($equipamento->historia ?? 'Sem descrição', 80) }}</p>
            </div>
        </a>
    @empty
        <p style="grid-column: 1/-1; text-align: center;">Nenhum equipamento registrado</p>
    @endforelse

    {{-- MAGIAS --}}
    @forelse($magias as $magia)
        <a href="{{ route('biblioteca.show', ['magia', $magia->id]) }}" class="card">
            <img src="{{ $magia->imagem_valor ?? 'https://via.placeholder.com/200?text=Sem+Imagem' }}" alt="{{ $magia->nome }}">
            <div class="info">
                <h3>{{ $magia->nome }}</h3>
                <div class="meta">
                    <span class="tag">Magia</span>
                    <span class="tag">{{ $magia->escola ?? 'Escola ?' }}</span>
                    <span class="tag">{{ $magia->nivel ?? 'Nível ?' }}</span>
                </div>
                <p class="desc">{{ Str::limit($magia->efeito_principal ?? 'Sem descrição', 80) }}</p>
            </div>
        </a>
    @empty
        <p style="grid-column: 1/-1; text-align: center;">Nenhuma magia registrada</p>
    @endforelse

    {{-- HABILIDADES --}}
    @forelse($habilidades as $habilidade)
        <a href="{{ route('biblioteca.show', ['habilidade', $habilidade->id]) }}" class="card">
            <img src="{{ $habilidade->imagem_valor ?? 'https://via.placeholder.com/200?text=Sem+Imagem' }}" alt="{{ $habilidade->nome }}">
            <div class="info">
                <h3>{{ $habilidade->nome }}</h3>
                <div class="meta">
                    <span class="tag">Habilidade</span>
                    <span class="tag">{{ $habilidade->tipo ?? 'Tipo ?' }}</span>
                </div>
                <p class="desc">{{ Str::limit($habilidade->descricao ?? 'Sem descrição', 80) }}</p>
            </div>
        </a>
    @empty
        <p style="grid-column: 1/-1; text-align: center;">Nenhuma habilidade registrada</p>
    @endforelse

    {{-- CENÁRIOS --}}
    @forelse($cenarios as $cenario)
        <a href="{{ route('biblioteca.show', ['cenario', $cenario->id]) }}" class="card">
            <img src="{{ $cenario->imagem_valor ?? 'https://via.placeholder.com/200?text=Sem+Imagem' }}" alt="{{ $cenario->nome }}">
            <div class="info">
                <h3>{{ $cenario->nome }}</h3>
                <div class="meta">
                    <span class="tag">Cenário</span>
                    <span class="tag">{{ $cenario->tipo ?? 'Tipo ?' }}</span>
                    <span class="tag">{{ $cenario->periodo_temporal ?? 'Era ?' }}</span>
                </div>
                <p class="desc">{{ Str::limit($cenario->descricao_fisica ?? 'Sem descrição', 80) }}</p>
            </div>
        </a>
    @empty
        <p style="grid-column: 1/-1; text-align: center;">Nenhum cenário registrado</p>
    @endforelse

</section>

<script src="{{ asset('js/pagina de biblioteca/view-mode.js') }}"></script>

)
menu.blade.php
(
    <link rel="stylesheet" href="{{ asset('css/pagina de biblioteca/menu.css') }}">

<aside class="menu-lateral">

  <div class="menu-content">

 <a href="{{ route('biblioteca.home') }}" class="menu-link">Voltar</a>


  <h2>Guia RPG</h2>

    <!-- MODO DE VISUALIZAÇÃO (DROPDOWN) -->
    <div class="view-dropdown">
      <button class="view-dropdown-trigger" id="viewDropdownToggle">
        Visualização
        <span class="arrow">▾</span>
      </button>

      <div class="view-dropdown-content" id="viewDropdown">
        <button class="view-btn active" data-view="grid">⬛ Grid</button>
        <button class="view-btn" data-view="list">📋 Lista</button>
        <button class="view-btn" data-view="compact">📦 Compacto</button>
      </div>
    </div>

    <!-- FILTRO -->
    <label class="filter-label">Filtrar por tipo:</label>
    <select class="filter-select">
      <option>Todos</option>
      <option>Player</option>
      <option>Equipamento</option>
      <option>Magia</option>
      <option>Criatura</option>
    </select>

    <!-- BUSCA -->
    <label class="filter-label">Buscar:</label>
    <input class="search-input" placeholder="Ex: Dragão">

    <!-- NAVEGAÇÃO -->
    <nav class="menu-lista">
      <a href="{{ route('biblioteca.create', 'personagem') }}" class="menu-link ativo">Personagens</a>

      <a href="{{ route('biblioteca.create', 'equipamento') }}" class="menu-link">Equipamentos</a>

      <a href="{{ route('biblioteca.create', 'magia') }}" class="menu-link">Magias</a>

      <a href="{{ route('biblioteca.create', 'criatura') }}" class="menu-link">Criaturas</a>

      <a href="{{ route('biblioteca.create', 'habilidade') }}" class="menu-link">Habilidades</a>

      <a href="{{ route('biblioteca.create', 'cenario') }}" class="menu-link">Cenários</a>

    </nav>



  </div>

<div class="menu-autor">

  <div class="menu-autor-actions">
    <a href="{{ route('historico.exportar') }}" class="autor-btn export" title="Baixar backup em JSON">📥 Exportar</a>
    <button class="autor-btn import" id="btnImportar" title="Importar backup do PC">📤 Importar</button>
  </div>

  Autor: <strong>Frost Salazar</strong>

</div>

<!-- Modal de Importação -->
<div id="modalImportar" class="modal-importar" style="display:none;">
  <div class="modal-importar-content">
    <div class="modal-importar-header">
      <h3>Importar Histórico</h3>
      <button class="modal-importar-close" id="btnFecharModal">&times;</button>
    </div>
    
    <div class="modal-importar-body">
      <p>Selecione um arquivo JSON exportado anteriormente:</p>
      <input type="file" id="inputArquivo" accept=".json" style="display:none;">
      <button class="btn-selecionar-arquivo" id="btnSelecionarArquivo">
        Selecionar Arquivo
      </button>
      <div id="nomeArquivoSelecionado" style="margin-top: 10px; color: #666;"></div>
    </div>
    
    <div class="modal-importar-footer">
      <button class="btn-cancelar-modal" id="btnCancelarModal">Cancelar</button>
      <button class="btn-importar-modal" id="btnConfirmarImportar" disabled>Importar</button>
    </div>
  </div>
</div>

<script>
  // Abrir modal
  document.getElementById('btnImportar').addEventListener('click', () => {
    document.getElementById('modalImportar').style.display = 'flex';
  });

  // Fechar modal
  const fecharModal = () => {
    document.getElementById('modalImportar').style.display = 'none';
    document.getElementById('inputArquivo').value = '';
    document.getElementById('nomeArquivoSelecionado').textContent = '';
    document.getElementById('btnConfirmarImportar').disabled = true;
  };

  document.getElementById('btnFecharModal').addEventListener('click', fecharModal);
  document.getElementById('btnCancelarModal').addEventListener('click', fecharModal);

  // Selecionar arquivo
  document.getElementById('btnSelecionarArquivo').addEventListener('click', () => {
    document.getElementById('inputArquivo').click();
  });

  // Quando arquivo é selecionado
  document.getElementById('inputArquivo').addEventListener('change', (e) => {
    const arquivo = e.target.files[0];
    if (arquivo) {
      document.getElementById('nomeArquivoSelecionado').textContent = '✓ ' + arquivo.name;
      document.getElementById('btnConfirmarImportar').disabled = false;
    }
  });

  // Importar arquivo
  document.getElementById('btnConfirmarImportar').addEventListener('click', async () => {
    const arquivo = document.getElementById('inputArquivo').files[0];
    if (!arquivo) return;

    const formData = new FormData();
    formData.append('arquivo', arquivo);
    formData.append('_token', '{{ csrf_token() }}');

    const btnImportar = document.getElementById('btnConfirmarImportar');
    btnImportar.disabled = true;
    btnImportar.textContent = 'Importando...';

    try {
      const response = await fetch('{{ route('historico.importar') }}', {
        method: 'POST',
        body: formData
      });

      const dados = await response.json();

      if (dados.sucesso) {
        // Mensagem de sucesso
        mostrarNotificacao(dados.mensagem, 'sucesso');
        fecharModal();
        
        // Recarregar página após 1.5 segundos
        setTimeout(() => {
          location.reload();
        }, 1500);
      } else {
        mostrarNotificacao(dados.mensagem, 'erro');
        btnImportar.disabled = false;
        btnImportar.textContent = 'Importar';
      }
    } catch (erro) {
      mostrarNotificacao('Erro ao importar: ' + erro.message, 'erro');
      btnImportar.disabled = false;
      btnImportar.textContent = 'Importar';
    }
  });

  // Notificação
  function mostrarNotificacao(mensagem, tipo) {
    const notif = document.createElement('div');
    notif.className = 'notificacao notificacao-' + tipo;
    notif.textContent = mensagem;
    notif.style.cssText = `
      position: fixed;
      top: 20px;
      right: 20px;
      background: ${tipo === 'sucesso' ? '#4CAF50' : '#f44336'};
      color: white;
      padding: 15px 20px;
      border-radius: 4px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.2);
      z-index: 9999;
      animation: slideIn 0.3s ease;
    `;
    document.body.appendChild(notif);

    setTimeout(() => {
      notif.style.animation = 'slideOut 0.3s ease';
      setTimeout(() => notif.remove(), 300);
    }, 3000);
  }

  // Estilos das animações
  const style = document.createElement('style');
  style.textContent = `
    @keyframes slideIn {
      from { transform: translateX(400px); opacity: 0; }
      to { transform: translateX(0); opacity: 1; }
    }
    @keyframes slideOut {
      from { transform: translateX(0); opacity: 1; }
      to { transform: translateX(400px); opacity: 0; }
    }

    .modal-importar {
      display: flex;
      position: fixed;
      z-index: 1000;
      left: 0;
      top: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0, 0, 0, 0.5);
      align-items: center;
      justify-content: center;
      animation: fadeIn 0.3s ease;
    }

    @keyframes fadeIn {
      from { opacity: 0; }
      to { opacity: 1; }
    }

    .modal-importar-content {
      background-color: #fefefe;
      padding: 20px;
      border: 1px solid #888;
      border-radius: 8px;
      width: 90%;
      max-width: 400px;
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    .modal-importar-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 20px;
      border-bottom: 2px solid #f0f0f0;
      padding-bottom: 15px;
    }

    .modal-importar-header h3 {
      margin: 0;
      font-size: 18px;
      color: #333;
    }

    .modal-importar-close {
      background: none;
      border: none;
      font-size: 28px;
      cursor: pointer;
      color: #aaa;
      transition: color 0.3s;
    }

    .modal-importar-close:hover {
      color: #000;
    }

    .modal-importar-body {
      margin-bottom: 20px;
    }

    .modal-importar-body p {
      margin: 0 0 15px 0;
      color: #555;
      font-size: 14px;
    }

    .btn-selecionar-arquivo {
      width: 100%;
      padding: 10px 15px;
      background-color: #2196F3;
      color: white;
      border: none;
      border-radius: 4px;
      cursor: pointer;
      font-size: 14px;
      transition: background-color 0.3s;
    }

    .btn-selecionar-arquivo:hover {
      background-color: #0b7dda;
    }

    #nomeArquivoSelecionado {
      color: #4CAF50;
      font-size: 13px;
      font-weight: 500;
    }

    .modal-importar-footer {
      display: flex;
      gap: 10px;
      justify-content: flex-end;
    }

    .btn-cancelar-modal,
    .btn-importar-modal {
      padding: 10px 20px;
      border: none;
      border-radius: 4px;
      cursor: pointer;
      font-size: 14px;
      transition: all 0.3s;
    }

    .btn-cancelar-modal {
      background-color: #f0f0f0;
      color: #333;
    }

    .btn-cancelar-modal:hover {
      background-color: #e0e0e0;
    }

    .btn-importar-modal {
      background-color: #4CAF50;
      color: white;
    }

    .btn-importar-modal:hover:not(:disabled) {
      background-color: #45a049;
    }

    .btn-importar-modal:disabled {
      background-color: #ccc;
      cursor: not-allowed;
    }
  `;
  document.head.appendChild(style);
</script>


</aside>
<script src="{{ asset('js/pagina de biblioteca/menu.js') }}"></script>
<script src="{{ asset('js/pagina de biblioteca/view-mode.js') }}"></script>
)
resumo.blade.php
(
    <link rel="stylesheet" href="{{ asset('css/pagina de biblioteca/painel_resumo.css') }}">

<aside class="painel-resumo">

    <!-- RESUMO -->
    <section class="resumo-section">
        <h2 class="resumo-title">📊 Resumo</h2>

        <div class="resumo-grid">
            @php
                $counts = $resumoData['counts'] ?? [];
            @endphp

            <div class="resumo-card blue">
                <span class="value">{{ $counts['personagens'] ?? 0 }}</span>
                <span class="label">Personagens</span>
            </div>

            <div class="resumo-card green">
                <span class="value">{{ $counts['equipamentos'] ?? 0 }}</span>
                <span class="label">Equipamentos</span>
            </div>

            <div class="resumo-card purple">
                <span class="value">{{ $counts['magias'] ?? 0 }}</span>
                <span class="label">Magias</span>
            </div>

            <div class="resumo-card red">
                <span class="value">{{ $counts['criaturas'] ?? 0 }}</span>
                <span class="label">Criaturas</span>
            </div>

            <div class="resumo-card red">
                <span class="value">{{ $counts['habilidades'] ?? 0 }}</span>
                <span class="label">Habilidades</span>
            </div>

            <div class="resumo-card red">
                <span class="value">{{ $counts['cenarios'] ?? 0 }}</span>
                <span class="label">Cenários</span>
            </div>

        </div>

        <div class="mini-cards">
            @php
                $activities = $resumoData['activities'] ?? collect();
                $lastEdited = $activities->firstWhere('action', 'editado');
                $lastCreated = $activities->firstWhere('action', 'criado');
            @endphp

            <div class="mini-card">
                <span class="mini-title">Última edição</span>
                <strong>{{ $lastEdited['name'] ?? '—' }}</strong>
            </div>

            <div class="mini-card">
                <span class="mini-title">Último criado</span>
                <strong>{{ $lastCreated['name'] ?? '—' }}</strong>
            </div>
        </div>
    </section>

    <!-- ALERTAS -->
    <section class="resumo-section">
        <h2 class="resumo-title alert">⚠️ Atenção</h2>
        <div class="alert-list">
            @foreach(($resumoData['alerts'] ?? []) as $alert)
                <div class="alert-card {{ $alert['type'] ?? '' }}">
                    {{ $alert['title'] }}
                    <span class="badge">{{ $alert['count'] }}</span>
                </div>
            @endforeach
        </div>
    </section>

    <!-- ATIVIDADE -->
    <section class="resumo-section">
        <h2 class="resumo-title">🕒 Atividade</h2>

        <ul class="activity-list">
            @foreach(($resumoData['activities'] ?? []) as $a)
                <li>
                    <strong>{{ $a['name'] }}</strong> {{ $a['action'] }}
                    <span>{{ \Illuminate\Support\Carbon::parse($a['time'])->diffForHumans() }}</span>
                </li>
            @endforeach
        </ul>
    </section>

    <!-- RODAPÉ -->
    <section class="footer-stats">
        <div class="footer-card">
            <span class="big green-text stat-value" data-key="completion">{{ $resumoData['completion'] ?? 0 }}%</span>
            <span class="small">Completo</span>
        </div>

        <div class="footer-card">
            <span class="big blue-text stat-value" data-key="total_items">{{ $resumoData['total_items'] ?? 0 }}</span>
            <span class="small">Total Itens</span>
        </div>
    </section>

</aside>
<script src="{{ asset('js/biblioteca/painel_resumo.js') }}"></script>
)
cenario.painel-form-create.blade.php
(
    <link rel="stylesheet" href="{{ asset('css/formulario/painel_formulario_create.css') }}">

<form action="{{ route('cenarios.store') }}" method="POST" enctype="multipart/form-data">
  @csrf

  <aside class="panel panel-form">
    <h3 class="form-title">REGISTRAR CENÁRIO</h3>

  <ul class="form-sections">

    <!-- IDENTIFICAÇÃO -->
    <li class="form-section">
      <h4>Identificação</h4>

      <!-- IMAGEM DA CRIATURA -->
      <div class="form-row image-selector">
        <label>Imagem da Criatura:</label>

        <div class="image-options">
          <label>
            <input type="radio" name="tipo_imagem" value="upload" checked>
            Imagem Física (Upload)
          </label>

          <label>
            <input type="radio" name="tipo_imagem" value="link">
            Imagem por Link
          </label>
        </div>
      </div>

      <!-- UPLOAD DE IMAGEM -->
      <div class="form-row image-upload" id="imagem-upload">
        <label>Enviar Imagem:</label>
        <input type="file" name="imagem_upload" accept="image/*">
      </div>

      <!-- LINK DE IMAGEM -->
      <div class="form-row image-link hidden" id="imagem-link">
        <label>Link da Imagem:</label>
        <input type="url" name="imagem_link" placeholder="https://exemplo.com/imagem.png">
      </div>

      <div class="form-row">
        <label>Nome:</label>
        <input type="text" name="nome" placeholder="Nome do cenário">
      </div>

      <div class="form-row">
        <label>Tipo:</label>
        <input type="text" name="tipo" placeholder="Cidade, Região, Reino, Masmorra">
      </div>

      <div class="form-row">
        <label>Ambientação:</label>
        <input type="text" name="ambientacao" placeholder="Fantasia medieval, futurista, sombria">
      </div>

      <div class="form-row">
        <label>Período Temporal:</label>
        <input type="text" name="periodo_temporal" placeholder="Era antiga, idade das trevas, pós-guerra">
      </div>
    </li>

    <!-- GEOGRAFIA E AMBIENTE -->
    <li class="form-section">
      <h4>Geografia e Ambiente</h4>

      <div class="form-row">
        <label>Descrição Física:</label>
        <textarea name="descricao_fisica" placeholder="Terreno, relevo, paisagens"></textarea>
      </div>

      <div class="form-row">
        <label>Clima:</label>
        <input type="text" name="clima" placeholder="Frio, tropical, árido">
      </div>

      <div class="form-row">
        <label>Recursos Naturais:</label>
        <textarea name="recursos_naturais" placeholder="Minérios, florestas, rios"></textarea>
      </div>

      <div class="form-row">
        <label>Locais Importantes:</label>
        <textarea name="locais_importantes" placeholder="Cidades, ruínas, templos"></textarea>
      </div>
    </li>

    <!-- POPULAÇÃO E CULTURA -->
    <li class="form-section">
      <h4>População e Cultura</h4>

      <div class="form-row">
        <label>Raças e Espécies:</label>
        <textarea name="racas_especies" placeholder="Humanos, elfos, criaturas nativas"></textarea>
      </div>

      <div class="form-row">
        <label>Sociedade:</label>
        <textarea name="sociedade" placeholder="Estrutura social, castas, governo"></textarea>
      </div>

      <div class="form-row">
        <label>Crenças e Religião:</label>
        <textarea name="crencas_religiao" placeholder="Deuses, cultos, dogmas"></textarea>
      </div>

      <div class="form-row">
        <label>Línguas e Costumes:</label>
        <textarea name="linguas_costumes" placeholder="Idiomas falados e tradições"></textarea>
      </div>
    </li>

    <!-- HISTÓRIA E POLÍTICA -->
    <li class="form-section">
      <h4>História e Política</h4>

      <div class="form-row">
        <label>Eventos Importantes:</label>
        <textarea name="eventos_importantes" placeholder="Guerras, catástrofes, descobertas"></textarea>
      </div>

      <div class="form-row">
        <label>Conflitos Atuais:</label>
        <textarea name="conflitos_atuais" placeholder="Guerras, rebeliões, crises"></textarea>
      </div>

      <div class="form-row">
        <label>Líderes e Personagens:</label>
        <textarea name="lideres_personagens" placeholder="Reis, líderes, NPCs chave"></textarea>
      </div>

      <div class="form-row">
        <label>Alianças e Inimizades:</label>
        <textarea name="aliancas_inimizades" placeholder="Reinos aliados ou inimigos"></textarea>
      </div>
    </li>

    <!-- MAGIA E TECNOLOGIA -->
    <li class="form-section">
      <h4>Magia e Tecnologia</h4>

      <div class="form-row">
        <label>Nível Tecnológico:</label>
        <input type="text" name="nivel_tecnologico" placeholder="Primitivo, medieval, avançado">
      </div>

      <div class="form-row">
        <label>Presença de Magia:</label>
        <input type="text" name="presenca_magia" placeholder="Alta, média, rara, proibida">
      </div>

      <div class="form-row">
        <label>Instituições Mágicas / Científicas:</label>
        <textarea name="instituicoes_magicas_cientificas"></textarea>
      </div>
    </li>

    <!-- AMEAÇAS E DESAFIOS -->
    <li class="form-section">
      <h4>Ameaças e Desafios</h4>

      <div class="form-row">
        <label>Inimigos Comuns:</label>
        <textarea name="inimigos_comuns"></textarea>
      </div>

      <div class="form-row">
        <label>Perigos Naturais:</label>
        <textarea name="perigos_naturais"></textarea>
      </div>

      <div class="form-row">
        <label>Conflitos Internos:</label>
        <textarea name="conflitos_internos"></textarea>
      </div>

      <div class="form-row">
        <label>Mistérios e Segredos:</label>
        <textarea name="misterios_segredos"></textarea>
      </div>
    </li>

    <!-- EXPLORAÇÃO E INTERAÇÃO -->
    <li class="form-section">
      <h4>Exploração e Interação</h4>

      <div class="form-row">
        <label>Locais para Aventuras:</label>
        <textarea name="locais_aventuras"></textarea>
      </div>

      <div class="form-row">
        <label>NPCs Importantes:</label>
        <textarea name="npcs_importantes"></textarea>
      </div>

      <div class="form-row">
        <label>Recursos para Jogadores:</label>
        <textarea name="recursos_jogadores"></textarea>
      </div>

      <div class="form-row">
        <label>Recompensas e Tesouros:</label>
        <textarea name="recompensas_tesouros"></textarea>
      </div>
    </li>

  </ul>
</aside>

</form>

)
criatura.painel-form-create.blade.php
(
    <link rel="stylesheet" href="{{ asset('css/formulario/painel_formulario_create.css') }}">

<form action="{{ route('criaturas.store') }}" method="POST" enctype="multipart/form-data">
  @csrf

  <aside class="panel panel-form">
    <h3 class="form-title">REGISTRAR NOVA CRIATURA</h3>

  <ul class="form-sections">

    <!-- IDENTIFICAÇÃO -->
    <li class="form-section">
      <h4>Identificação</h4>

      <!-- IMAGEM DA CRIATURA -->
      <div class="form-row image-selector">
        <label>Imagem da Criatura:</label>

        <div class="image-options">
          <label>
            <input type="radio" name="tipo_imagem" value="upload" checked>
            Imagem Física (Upload)
          </label>

          <label>
            <input type="radio" name="tipo_imagem" value="link">
            Imagem por Link
          </label>
        </div>
      </div>

      <!-- UPLOAD DE IMAGEM -->
      <div class="form-row image-upload" id="imagem-upload">
        <label>Enviar Imagem:</label>
        <input type="file" name="imagem_upload" accept="image/*">
      </div>

      <!-- LINK DE IMAGEM -->
      <div class="form-row image-link hidden" id="imagem-link">
        <label>Link da Imagem:</label>
        <input type="url" name="imagem_link" placeholder="https://exemplo.com/imagem.png">
      </div>

      <div class="form-row">
        <label>Nome da Criatura:</label>
        <input type="text" name="nome" placeholder="Nome da criatura (ex: Devorador das Brumas)">
      </div>

      <div class="form-row">
        <label>Tipo da Criatura:</label>
        <input type="text" name="tipo" placeholder="Tipo geral (ex: Monstro, Humanoide, Aberração)">
      </div>

      <div class="form-row">
        <label>Subtipo da Criatura:</label>
        <input type="text" name="subtipo" placeholder="Subtipo específico (ex: Demoníaco, Anfíbio)">
      </div>

      <div class="form-row">
        <label>Alinhamento:</label>
        <input type="text" name="alinhamento" placeholder="Ex: Caótico Mau, Neutro, Leal Bom">
      </div>

      <div class="form-row">
        <label>Classe de Desafio:</label>
        <input type="text" name="classe_desafio" placeholder="Nível de desafio (ex: ND 5)">
      </div>

      <div class="form-row">
        <label>Categoria de Perigo:</label>
        <input type="text" name="categoria_perigo" placeholder="Baixo, Médio, Alto, Extremo">
      </div>
    </li>

    <!-- CARACTERÍSTICAS FÍSICAS -->
    <li class="form-section">
      <h4>Características Físicas</h4>

      <div class="form-row">
        <label>Tamanho:</label>
        <input type="text" name="tamanho" placeholder="Pequeno, Médio, Grande, Enorme">
      </div>

      <div class="form-row">
        <label>Velocidade:</label>
        <input type="text" name="velocidade" placeholder="Deslocamento (ex: 9m, voo 18m)">
      </div>

      <div class="form-row">
        <label>Peso e Altura:</label>
        <input type="text" name="peso_altura" placeholder="Ex: 120kg / 2,3m">
      </div>

      <div class="form-row">
        <label>Aparência:</label>
        <textarea name="aparencia" placeholder="Descreva a aparência física da criatura"></textarea>
      </div>

      <div class="form-row">
        <label>Presença Ambiental:</label>
        <textarea name="presenca_ambiental" placeholder="Como o ambiente muda com a presença dela"></textarea>
      </div>

      <div class="form-row">
        <label>Localização Preferida:</label>
        <input type="text" name="localizacao_preferida" placeholder="Onde costuma ser encontrada">
      </div>
    </li>

    <!-- ATRIBUTOS -->
    <li class="form-section">
      <h4>Atributos</h4>

      <div class="atributos-row">
        <div class="atributo"><label>FOR</label><span>=</span><input type="number" name="for"></div>
        <div class="atributo"><label>DES</label><span>=</span><input type="number" name="des"></div>
        <div class="atributo"><label>CON</label><span>=</span><input type="number" name="con"></div>
        <div class="atributo"><label>INT</label><span>=</span><input type="number" name="int"></div>
        <div class="atributo"><label>SAB</label><span>=</span><input type="number" name="sab"></div>
        <div class="atributo"><label>CAR</label><span>=</span><input type="number" name="car"></div>
      </div>
    </li>

    <!-- MECÂNICAS GERAIS -->
    <li class="form-section">
      <h4>Mecânicas Gerais</h4>

      <div class="form-row">
        <label>Iniciativa:</label>
        <input type="text" name="iniciativa" placeholder="Modificador de iniciativa (ex: +3)">
      </div>

      <div class="form-row">
        <label>Sentidos:</label>
        <textarea name="sentidos" placeholder="Visão no escuro, tremorsense, percepção às cegas"></textarea>
      </div>

      <div class="form-row">
        <label>Percepção Passiva:</label>
        <input type="text" name="percepcao_passiva" placeholder="Valor de percepção passiva">
      </div>

      <div class="form-row">
        <label>Idiomas:</label>
        <input type="text" name="idiomas" placeholder="Idiomas que compreende ou fala">
      </div>

      <div class="form-row">
        <label>Forma de Comunicação:</label>
        <textarea name="forma_comunicacao" placeholder="Fala, telepatia, gestos, sinais"></textarea>
      </div>
    </li>

    <!-- RESISTÊNCIAS -->
    <li class="form-section">
      <h4>Resistências</h4>

      <div class="form-row">
        <label>Resistências:</label>
        <textarea name="resistencias" placeholder="Tipos de dano reduzidos"></textarea>
      </div>

      <div class="form-row">
        <label>Imunidades:</label>
        <textarea name="imunidades" placeholder="Danos ou condições ignoradas"></textarea>
      </div>

      <div class="form-row">
        <label>Vulnerabilidades:</label>
        <textarea name="vulnerabilidades" placeholder="Danos que causam efeito ampliado"></textarea>
      </div>

      <div class="form-row">
        <label>Testes de Resistência:</label>
        <input type="text" name="testes_resistencia" placeholder="Ex: FOR +5, CON +4">
      </div>

      <div class="form-row">
        <label>Perícias:</label>
        <textarea name="pericias" placeholder="Ex: Furtividade +6, Percepção +4"></textarea>
      </div>
    </li>

    <!-- COMPORTAMENTO E LORE -->
    <li class="form-section">
      <h4>Comportamento e Lore</h4>

      <div class="form-row">
        <label>Origem:</label>
        <textarea name="origem" placeholder="Defina de onde vem a criatura (criação arcana, evolução natural, plano externo...)"></textarea>
      </div>

      <div class="form-row">
        <label>Motivações:</label>
        <textarea name="motivacoes" placeholder="O que move a criatura? Sobrevivência, dominação, vingança..."></textarea>
      </div>

      <div class="form-row">
        <label>Hábito Social:</label>
        <textarea name="habito_social" placeholder="Solitária, em bandos, hierarquia rígida"></textarea>
      </div>

      <div class="form-row">
        <label>Impacto no Mundo:</label>
        <textarea name="impacto_mundo" placeholder="Como a existência dela afeta o cenário"></textarea>
      </div>
    </li>

    <!-- AÇÕES -->
    <li class="form-section">
      <h4>Ações</h4>

      <div class="form-row">
        <label>Ataques Comuns:</label>
        <textarea name="ataques_comuns" placeholder="Descreva os ataques básicos da criatura.
Ex: Mordida. +6 para acertar, alcance 1,5 m, 1 alvo. Dano: 2d6 + 4 perfurante."></textarea>
      </div>

      <div class="form-row">
        <label>Ações Especiais:</label>
        <textarea name="acoes_especiais" placeholder="Habilidades especiais que não são ataques comuns.
Ex: Uivo Aterrador (Recarga 5–6): criaturas a até 9m fazem teste de SAB CD 13 ou ficam amedrontadas."></textarea>
      </div>

      <div class="form-row">
        <label>Ações Lendárias:</label>
        <textarea name="acoes_lendarias" placeholder="Ações usadas fora do turno normal (se aplicável).
Ex: Movimento Sombrio: move-se até metade do deslocamento sem provocar ataques de oportunidade."></textarea>
      </div>
    </li>

    <!-- LORE -->
    <li class="form-section">
      <h4>Comportamento e Lore</h4>

      <div class="form-row">
        <label>Origem:</label>
        <textarea name="origem" placeholder="Defina de onde vem a criatura.
Ex: Criada por rituais druidas antigos para proteger florestas corrompidas."></textarea>
      </div>

      <div class="form-row">
        <label>Motivações:</label>
        <textarea name="motivacoes" placeholder="O que impulsiona suas ações?
Ex: Defender seu território, caçar por instinto ou servir a um mestre sombrio."></textarea>
      </div>

      <div class="form-row">
        <label>Hábito Social:</label>
        <textarea name="habito_social" placeholder="Como a criatura se comporta socialmente.
Ex: Solitária, vive em bandos, segue uma hierarquia alfa."></textarea>
      </div>

      <div class="form-row">
        <label>Impacto no Mundo:</label>
        <textarea name="impacto_mundo" placeholder="Consequências da existência da criatura no cenário.
Ex: Vilas abandonadas, rotas comerciais bloqueadas, lendas de terror locais."></textarea>
      </div>
    </li>

    <!-- RECOMPENSAS -->
    <li class="form-section">
      <h4>Recompensas</h4>

      <div class="form-row">
        <label>Tesouro:</label>
        <textarea name="tesouro" placeholder="Itens, ouro ou artefatos obtidos ao derrotar a criatura.
Ex: 120 PO, presas encantadas, amuleto antigo."></textarea>
      </div>

      <div class="form-row">
        <label>Conhecimento Obtido:</label>
        <textarea name="conhecimento_obtido" placeholder="Informações valiosas descobertas.
Ex: Fraqueza a fogo, localização do covil, rituais antigos."></textarea>
      </div>

      <div class="form-row">
        <label>Benefícios Temporários:</label>
        <textarea name="beneficios_temporarios" placeholder="Bônus concedidos aos jogadores.
Ex: Vantagem em testes de SAB por 24h, resistência a frio temporária."></textarea>
      </div>
    </li>

    <!-- NOTAS -->
    <li class="form-section">
      <h4>Notas Finais</h4>

      <div class="form-row">
        <label>Notas Opcionais:</label>
        <textarea name="notas_opcionais" placeholder="Observações gerais do mestre.
Ex: Pode fugir se ficar com menos de 30% de PV."></textarea>
      </div>

      <div class="form-row">
        <label>Evolução:</label>
        <textarea name="evolucao" placeholder="Possíveis variações ou evolução da criatura.
Ex: Após consumir magia suficiente, torna-se uma versão CR 5."></textarea>
      </div>

      <div class="form-row">
        <label>Impacto no Ambiente:</label>
        <textarea name="impacto_ambiente" placeholder="Efeitos físicos ou mágicos no local.
Ex: Vegetação morta, névoa constante, distorções mágicas."></textarea>
      </div>
    </li>

  </ul>
</aside>

</form>
<script src="{{ asset('js/formulario/imagem-toggle.js') }}"></script>
)
equipamento.painel-form-create.blade.php
(
    <link rel="stylesheet" href="{{ asset('css/formulario/painel_formulario_create.css') }}">

<form action="{{ route('equipamentos.store') }}" method="POST" enctype="multipart/form-data">
  @csrf

  <aside class="panel panel-form">
    <h3 class="form-title">REGISTRAR NOVO EQUIPAMENTO</h3>

  <ul class="form-sections">

    <!-- IDENTIFICAÇÃO -->
    <li class="form-section">
      <h4>Identificação</h4>

      <!-- IMAGEM DA CRIATURA -->
      <div class="form-row image-selector">
        <label>Imagem da Criatura:</label>

        <div class="image-options">
          <label>
            <input type="radio" name="tipo_imagem" value="upload" checked>
            Imagem Física (Upload)
          </label>

          <label>
            <input type="radio" name="tipo_imagem" value="link">
            Imagem por Link
          </label>
        </div>
      </div>

      <!-- UPLOAD DE IMAGEM -->
      <div class="form-row image-upload" id="imagem-upload">
        <label>Enviar Imagem:</label>
        <input type="file" name="imagem_upload" accept="image/*">
      </div>

      <!-- LINK DE IMAGEM -->
      <div class="form-row image-link hidden" id="imagem-link">
        <label>Link da Imagem:</label>
        <input type="url" name="imagem_link" placeholder="https://exemplo.com/imagem.png">
      </div>

      <div class="form-row">
        <label>Nome:</label>
        <input type="text" name="nome" required placeholder="Ex: Espada da Lua Negra">
      </div>

      <div class="form-row">
        <label>Categoria:</label>
        <input type="text" name="categoria" placeholder="Arma, Armadura, Acessório">
      </div>

      <div class="form-row">
        <label>Tipo de Uso:</label>
        <input type="text" name="tipo_uso" placeholder="Uma mão, Duas mãos, Vestível">
      </div>

      <div class="form-row">
        <label>Classe Necessária:</label>
        <input type="text" name="classe_necessaria" placeholder="Guerreiro, Mago, Livre">
      </div>

      <div class="form-row">
        <label>Raridade:</label>
        <input type="text" name="raridade" placeholder="Comum, Raro, Épico, Lendário">
      </div>

      <div class="form-row">
        <label>Nível Recomendado:</label>
        <input type="number" name="nivel_recomendado" placeholder="Ex: 5">
      </div>

      <div class="form-row">
        <label>Tier de Campanha:</label>
        <input type="text" name="tier_campanha" placeholder="Inicial, Médio, Avançado, Final">
      </div>
    </li>

    <!-- REQUISITOS E ATRIBUTOS -->
    <li class="form-section">
      <h4>Requisitos e Atributos</h4>

      <div class="form-row">
        <label>Requisitos:</label>
        <textarea name="requisitos" placeholder="Atributos, nível, feitos ou eventos narrativos"></textarea>
      </div>

      <div class="form-row">
        <label>Bônus:</label>
        <textarea name="bonus" placeholder="Sempre descreva condição, limite ou contexto"></textarea>
      </div>

      <div class="form-row">
        <label>Condição para Ativar Bônus:</label>
        <textarea name="condicao_bonus" placeholder="Ex: Somente à noite, quando ferido, contra mortos-vivos"></textarea>
      </div>

      <div class="form-row">
        <label>Limite de Uso do Bônus:</label>
        <input type="text" name="limite_bonus" placeholder="Ex: 1x por turno, 3x por descanso">
      </div>

      <div class="form-row">
        <label>Peso:</label>
        <input type="number" step="0.1" name="peso" placeholder="Ex: 3.5">
      </div>
    </li>

    <!-- ESTADO DO ITEM -->
    <li class="form-section">
      <h4>Estado do Item</h4>

      <div class="form-row">
        <label>Estado Atual:</label>
        <input type="text" name="estado_item" placeholder="Intacto, Danificado, Instável, Selado">
      </div>

      <div class="form-row">
        <label>Durabilidade Máxima:</label>
        <input type="number" name="durabilidade_max" placeholder="Ex: 40">
      </div>

      <div class="form-row">
        <label>Durabilidade Atual:</label>
        <input type="number" name="durabilidade_atual" placeholder="Ex: 32">
      </div>

      <div class="form-row">
        <label>Consequência ao Quebrar:</label>
        <textarea name="consequencia_quebra" placeholder="Perde poderes, explode, corrompe o portador"></textarea>
      </div>
    </li>

    <!-- HABILIDADES -->
    <li class="form-section">
      <h4>Habilidades</h4>

      <div class="form-row">
        <label>Habilidades Passivas:</label>
        <textarea name="habilidades_passivas"></textarea>
      </div>

      <div class="form-row">
        <label>Habilidades Ativas:</label>
        <textarea name="habilidades_ativas"></textarea>
      </div>

      <div class="form-row">
        <label>Custo de Ativação:</label>
        <textarea name="custo_ativacao" placeholder="Mana, vida, exaustão, sacrifício"></textarea>
      </div>

      <div class="form-row">
        <label>Recarga / Limite:</label>
        <input type="text" name="recarga" placeholder="Ex: 1x por descanso longo">
      </div>

      <div class="form-row">
        <label>Ação em Combate:</label>
        <input type="text" name="acao_combate" placeholder="Ação, Ação Bônus ou Reação">
      </div>

      <div class="form-row">
        <label>Afinidade Elemental:</label>
        <input type="text" name="afinidade_elemental">
      </div>

      <div class="form-row">
        <label>Encantamentos:</label>
        <textarea name="encantamentos"></textarea>
      </div>
    </li>

    <!-- RISCO E CUSTO NARRATIVO -->
    <li class="form-section">
      <h4>Riscos e Custos</h4>

      <div class="form-row">
        <label>Efeitos Colaterais:</label>
        <textarea name="efeitos_colaterais" placeholder="Corrupção, dor, instabilidade"></textarea>
      </div>

      <div class="form-row">
        <label>Atenção Indesejada:</label>
        <textarea name="atencao_indesejada" placeholder="Cultos, entidades, caçadores"></textarea>
      </div>

      <div class="form-row">
        <label>Preço Narrativo:</label>
        <textarea name="preco_narrativo" placeholder="O que o portador perde ao usar este item?"></textarea>
      </div>
    </li>

    <!-- INTERAÇÃO COM O PERSONAGEM -->
    <li class="form-section">
      <h4>Vínculo com o Portador</h4>

      <div class="form-row">
        <label>O Item Escolhe o Portador?</label>
        <input type="text" name="escolha_portador" placeholder="Sim, Não, Parcialmente">
      </div>

      <div class="form-row">
        <label>Reação a Emoções ou Ações:</label>
        <textarea name="reacao_emocional" placeholder="Fica mais forte com ódio, enfraquece com medo"></textarea>
      </div>

      <div class="form-row">
        <label>Progressão com o Personagem:</label>
        <textarea name="progressao" placeholder="Desbloqueia poderes conforme escolhas"></textarea>
      </div>
    </li>

    <!-- HISTÓRIA E ORIGEM -->
    <li class="form-section">
      <h4>História e Origem</h4>

      <div class="form-row">
        <label>História:</label>
        <textarea name="historia"></textarea>
      </div>

      <div class="form-row">
        <label>Local de Origem:</label>
        <input type="text" name="local_origem">
      </div>

      <div class="form-row">
        <label>Curiosidades:</label>
        <textarea name="curiosidades"></textarea>
      </div>

      <div class="form-row">
        <label>Conexões:</label>
        <textarea name="conexoes"></textarea>
      </div>
    </li>

    <!-- ECONOMIA E EVOLUÇÃO -->
    <li class="form-section">
      <h4>Economia e Evolução</h4>

      <div class="form-row">
        <label>Preço:</label>
        <input type="number" name="preco">
      </div>

      <div class="form-row">
        <label>Restrição de Uso:</label>
        <textarea name="restricao_uso"></textarea>
      </div>

      <div class="form-row">
        <label>Evoluções:</label>
        <textarea name="evolucoes" placeholder="Gatilhos, limites e consequências"></textarea>
      </div>
    </li>

  </ul>
</aside>

</form>

)
habilidade.painel-form-create.blade.php
(
    <link rel="stylesheet" href="{{ asset('css/formulario/painel_formulario_create.css') }}">

<form action="{{ route('habilidades.store') }}" method="POST" enctype="multipart/form-data">
  @csrf

  <aside class="panel panel-form">
    <h3 class="form-title">REGISTRAR HABILIDADE</h3>

  <ul class="form-sections">

    <!-- IDENTIFICAÇÃO -->
    <li class="form-section">
      <h4>Identificação</h4>

      <!-- IMAGEM DA CRIATURA -->
      <div class="form-row image-selector">
        <label>Imagem da Criatura:</label>

        <div class="image-options">
          <label>
            <input type="radio" name="tipo_imagem" value="upload" checked>
            Imagem Física (Upload)
          </label>

          <label>
            <input type="radio" name="tipo_imagem" value="link">
            Imagem por Link
          </label>
        </div>
      </div>

      <!-- UPLOAD DE IMAGEM -->
      <div class="form-row image-upload" id="imagem-upload">
        <label>Enviar Imagem:</label>
        <input type="file" name="imagem_upload" accept="image/*">
      </div>

      <!-- LINK DE IMAGEM -->
      <div class="form-row image-link hidden" id="imagem-link">
        <label>Link da Imagem:</label>
        <input type="url" name="imagem_link" placeholder="https://exemplo.com/imagem.png">
      </div>

        <div class="form-row">
          <label>Nome:</label>
          <input type="text" name="nome" placeholder="Nome da habilidade" required>
        </div>

        <div class="form-row">
          <label>Tipo:</label>
          <input type="text" name="tipo" placeholder="Passiva, Ativa, Mágica...">
        </div>

        <div class="form-row">
          <label>Classe Usuário:</label>
          <input type="text" name="classe_usuario" placeholder="Guerreiro, Mago...">
        </div>

        <div class="form-row">
          <label>Nível Necessário:</label>
          <input type="number" name="nivel_necessario" min="0">
        </div>
      </li>

      <!-- EFEITOS -->
      <li class="form-section">
        <h4>Efeitos</h4>

        <div class="form-row">
          <label>Descrição:</label>
          <textarea name="descricao" placeholder="Descrição completa da habilidade" required></textarea>
        </div>

        <div class="form-row">
          <label>Dano ou Benefício:</label>
          <input type="text" name="dano_beneficio" placeholder="Ex: 2d6, +5 CA, Cura 10">
        </div>

        <div class="form-row">
          <label>Área de Ação:</label>
          <input type="text" name="area_acao" placeholder="Alvo único, cone, área...">
        </div>

        <div class="form-row">
          <label>Duração:</label>
          <input type="text" name="duracao" placeholder="Instantâneo, 1 turno, 1 minuto...">
        </div>
      </li>

      <!-- DETALHES AVANÇADOS -->
      <li class="form-section">
        <h4>Detalhes Avançados</h4>

        <div class="form-row">
          <label>Condições de Ativação:</label>
          <textarea name="condicoes_ativacao" placeholder="Requisitos para ativar a habilidade"></textarea>
        </div>

        <div class="form-row">
          <label>Interações:</label>
          <textarea name="interacoes" placeholder="Combos, sinergias, reações"></textarea>
        </div>

        <div class="form-row">
          <label>Aprimoramentos:</label>
          <textarea name="aprimoramentos" placeholder="Evoluções em níveis mais altos"></textarea>
        </div>

        <div class="form-row">
          <label>Restrições:</label>
          <textarea name="restricoes" placeholder="Limitações de uso"></textarea>
        </div>
      </li>

      <!-- RISCOS E CONSEQUÊNCIAS -->
      <li class="form-section">
        <h4>Riscos e Consequências</h4>

        <div class="form-row">
          <label>Custo Adicional:</label>
          <input type="text" name="custo_adicional" placeholder="Mana, vida, exaustão...">
        </div>

        <div class="form-row">
          <label>Falha:</label>
          <textarea name="falha" placeholder="O que acontece em caso de falha"></textarea>
        </div>

        <div class="form-row">
          <label>Contraindicações:</label>
          <textarea name="contraindicacoes" placeholder="Situações onde não pode ser usada"></textarea>
        </div>
      </li>

    </ul>
  </aside>

</form>

)
magia.painel-form-create.blade.php
(
    <link rel="stylesheet" href="{{ asset('css/formulario/painel_formulario_create.css') }}">

<form action="{{ route('magias.store') }}" method="POST" enctype="multipart/form-data">
  @csrf

  <aside class="panel panel-form">
    <h3 class="form-title">REGISTRAR MAGIA</h3>

  <ul class="form-sections">

    <!-- IDENTIFICAÇÃO -->
    <li class="form-section">
      <h4>Identificação</h4>

      <!-- IMAGEM DA CRIATURA -->
      <div class="form-row image-selector">
        <label>Imagem da Criatura:</label>

        <div class="image-options">
          <label>
            <input type="radio" name="tipo_imagem" value="upload" checked>
            Imagem Física (Upload)
          </label>

          <label>
            <input type="radio" name="tipo_imagem" value="link">
            Imagem por Link
          </label>
        </div>
      </div>

      <!-- UPLOAD DE IMAGEM -->
      <div class="form-row image-upload" id="imagem-upload">
        <label>Enviar Imagem:</label>
        <input type="file" name="imagem_upload" accept="image/*">
      </div>

      <!-- LINK DE IMAGEM -->
      <div class="form-row image-link hidden" id="imagem-link">
        <label>Link da Imagem:</label>
        <input type="url" name="imagem_link" placeholder="https://exemplo.com/imagem.png">
      </div>

      <div class="form-row">
        <label>Nome da Magia:</label>
        <input type="text" name="nome" required>
      </div>

      <div class="form-row">
        <label>Escola:</label>
        <input type="text" name="escola" placeholder="Evocação, Ilusão, Necromancia...">
      </div>

      <div class="form-row">
        <label>Nível:</label>
        <input type="number" name="nivel" min="0" max="9">
      </div>

      <div class="form-row">
        <label>Classe Usuária:</label>
        <input type="text" name="classe_usuario">
      </div>

      <div class="form-row">
        <label>Origem da Magia:</label>
        <select name="origem_magia">
          <option>Arcana</option>
          <option>Divina</option>
          <option>Natural</option>
          <option>Antiga</option>
          <option>Proibida</option>
          <option>Caótica</option>
        </select>
      </div>

      <div class="form-row">
        <label>Escala Narrativa:</label>
        <select name="escala_magia">
          <option>Comum</option>
          <option>Rara</option>
          <option>Proibida</option>
          <option>Perdida</option>
          <option>Lendária</option>
        </select>
      </div>
    </li>

    <!-- CONJURAÇÃO -->
    <li class="form-section">
      <h4>Conjuração</h4>

      <div class="form-row">
        <label>Ação Necessária:</label>
        <select name="acao_conjuracao">
          <option>Ação</option>
          <option>Ação Bônus</option>
          <option>Reação</option>
          <option>Conjuração Prolongada</option>
        </select>
      </div>

      <div class="form-row">
        <label>Custo de Conjuração:</label>
        <input type="text" name="custo_conjuracao" placeholder="Mana, PV, fadiga, corrupção">
      </div>

      <div class="form-row">
        <label>Ritual:</label>
        <select name="ritual">
          <option value="0">Não</option>
          <option value="1">Sim</option>
        </select>
      </div>
    </li>

    <!-- COMPONENTES -->
    <li class="form-section">
      <h4>Componentes</h4>

      <div class="form-row">
        <label>Verbal:</label>
        <select name="verbal">
          <option>Não</option>
          <option>Sim</option>
        </select>
      </div>

      <div class="form-row">
        <label>Somático:</label>
        <select name="somatico">
          <option>Não</option>
          <option>Sim</option>
        </select>
      </div>

      <div class="form-row">
        <label>Material:</label>
        <textarea name="material" placeholder="Descrever material, raridade e se é consumido"></textarea>
      </div>
    </li>

    <!-- EFEITOS -->
    <li class="form-section">
      <h4>Efeitos</h4>

      <div class="form-row">
        <label>Alvo:</label>
        <input type="text" name="alvo">
      </div>

      <div class="form-row">
        <label>Área de Efeito:</label>
        <input type="text" name="area_efeito">
      </div>

      <div class="form-row">
        <label>Duração:</label>
        <input type="text" name="duracao">
      </div>

      <div class="form-row">
        <label>Tipo de Dano / Efeito:</label>
        <input type="text" name="tipo_efeito" placeholder="Fogo, Psíquico, Medo, Controle...">
      </div>

      <div class="form-row">
        <label>Efeito Principal:</label>
        <textarea name="efeito_principal" placeholder="Descrever o efeito base da magia"></textarea>
      </div>
    </li>

    <!-- RESISTÊNCIA E LIMITES -->
    <li class="form-section">
      <h4>Resistências e Limites</h4>

      <div class="form-row">
        <label>Resistência / Teste:</label>
        <textarea name="resistencia"></textarea>
      </div>

      <div class="form-row">
        <label>Limites de Uso:</label>
        <textarea name="limites_uso" placeholder="Por descanso, por cena, por alvo..."></textarea>
      </div>

      <div class="form-row">
        <label>Interrupções:</label>
        <textarea name="interrupcoes" placeholder="O que cancela ou falha parcialmente"></textarea>
      </div>
    </li>

    <!-- RISCOS E CONSEQUÊNCIAS -->
    <li class="form-section">
      <h4>Riscos e Consequências</h4>

      <div class="form-row">
        <label>Falha Crítica:</label>
        <textarea name="falha_critica"></textarea>
      </div>

      <div class="form-row">
        <label>Custo Narrativo:</label>
        <textarea name="custo_narrativo" placeholder="Atenção indesejada, corrupção, marcas..."></textarea>
      </div>

      <div class="form-row">
        <label>Rastro Mágico:</label>
        <textarea name="rastro_magico" placeholder="Detectável? Por quem? Por quanto tempo?"></textarea>
      </div>
    </li>

    <!-- PROGRESSÃO -->
    <li class="form-section">
      <h4>Evolução e Vínculo</h4>

      <div class="form-row">
        <label>Aprimoramento:</label>
        <textarea name="aprimoramento"></textarea>
      </div>

      <div class="form-row">
        <label>Vínculo com o Conjurador:</label>
        <textarea name="vinculo" placeholder="Mudanças no usuário ao longo do tempo"></textarea>
      </div>

      <div class="form-row">
        <label>Variações Regionais:</label>
        <textarea name="variacoes_regionais"></textarea>
      </div>
    </li>

  </ul>
</aside>

</form>

)
personagem.painel-form-create.blade.php
(
    <link rel="stylesheet" href="{{ asset('css/formulario/painel_formulario_create.css') }}">

<form action="{{ route('personagens.store') }}" method="POST" enctype="multipart/form-data">
  @csrf

  <aside class="panel panel-form">
    <h3 class="form-title">REGISTRAR PERSONAGEM</h3>

  <ul class="form-sections">

    <!-- IDENTIFICAÇÃO -->
    <li class="form-section">
      <h4>Identificação</h4>

      <!-- IMAGEM DA CRIATURA -->
      <div class="form-row image-selector">
        <label>Imagem da Criatura:</label>

        <div class="image-options">
          <label>
            <input type="radio" name="tipo_imagem" value="upload" checked>
            Imagem Física (Upload)
          </label>

          <label>
            <input type="radio" name="tipo_imagem" value="link">
            Imagem por Link
          </label>
        </div>
      </div>

      <!-- UPLOAD DE IMAGEM -->
      <div class="form-row image-upload" id="imagem-upload">
        <label>Enviar Imagem:</label>
        <input type="file" name="imagem_upload" accept="image/*">
      </div>

      <!-- LINK DE IMAGEM -->
      <div class="form-row image-link hidden" id="imagem-link">
        <label>Link da Imagem:</label>
        <input type="url" name="imagem_link" placeholder="https://exemplo.com/imagem.png">
      </div>
      
      <div class="form-row">
        <label>Nome:</label>
        <input type="text" name="nome" required>
      </div>

      <div class="form-row">
        <label>Raça:</label>
        <input type="text" name="raca">
      </div>

      <div class="form-row">
        <label>Classe:</label>
        <input type="text" name="classe">
      </div>

      <div class="form-row">
        <label>Subclasse / Arquétipo:</label>
        <input type="text" name="subclasse">
      </div>

      <div class="form-row">
        <label>Nível:</label>
        <input type="number" name="nivel">
      </div>

      <div class="form-row">
        <label>Experiência / Marco:</label>
        <input type="text" name="experiencia">
      </div>

      <div class="form-row">
        <label>Atributo Principal da Classe:</label>
        <input type="text" name="atributo_principal">
      </div>

      <div class="form-row">
        <label>Bônus de Proficiência:</label>
        <input type="number" name="bonus_proficiencia">
      </div>

      <div class="form-row">
        <label>Alinhamento:</label>
        <input type="text" name="alinhamento">
      </div>

      <div class="form-row">
        <label>Origem Cultural / Região:</label>
        <input type="text" name="origem_cultural">
      </div>

      <div class="form-row">
        <label>Título ou Reputação:</label>
        <input type="text" name="titulo_reputacao">
      </div>

      <div class="form-row">
        <label>Idade:</label>
        <input type="number" name="idade">
      </div>

      <div class="form-row">
        <label>Gênero:</label>
        <input type="text" name="genero">
      </div>

      <div class="form-row">
        <label>Altura:</label>
        <input type="text" name="altura">
      </div>

      <div class="form-row">
        <label>Peso:</label>
        <input type="text" name="peso">
      </div>

      <div class="form-row">
        <label>Aparência:</label>
        <textarea name="aparencia"></textarea>
      </div>
    </li>

    <!-- ATRIBUTOS -->
    <li class="form-section">
      <h4>Atributos</h4>

      <div class="atributos-row">
        <div class="atributo"><label>FOR</label><span>=</span><input type="number" name="forca"></div>
        <div class="atributo"><label>DES</label><span>=</span><input type="number" name="destreza"></div>
        <div class="atributo"><label>CON</label><span>=</span><input type="number" name="constituicao"></div>
        <div class="atributo"><label>INT</label><span>=</span><input type="number" name="inteligencia"></div>
        <div class="atributo"><label>SAB</label><span>=</span><input type="number" name="sabedoria"></div>
        <div class="atributo"><label>CAR</label><span>=</span><input type="number" name="carisma"></div>
      </div>

      <div class="form-row">
        <label>Pontos de Vida Máx:</label>
        <input type="number" name="pontos_vida_max">
      </div>

      <div class="form-row">
        <label>Pontos de Vida Atual:</label>
        <input type="number" name="pontos_vida_atual">
      </div>

      <div class="form-row">
        <label>Classe de Armadura:</label>
        <input type="number" name="classe_armadura">
      </div>

      <div class="form-row">
        <label>Iniciativa:</label>
        <input type="number" name="iniciativa">
      </div>

      <div class="form-row">
        <label>Velocidade:</label>
        <input type="text" name="velocidade">
      </div>

      <div class="form-row">
        <label>Condições Atuais:</label>
        <textarea name="condicoes_atuais" placeholder="Exausto, ferido, amaldiçoado..."></textarea>
      </div>
    </li>

    <!-- HABILIDADES E MAGIAS -->
    <li class="form-section">
      <h4>Habilidades e Magias</h4>

      <div class="form-row">
        <label>Habilidades Passivas:</label>
        <textarea name="habilidades_passivas"></textarea>
      </div>

      <div class="form-row">
        <label>Habilidades Ativas:</label>
        <textarea name="habilidades_ativas"></textarea>
      </div>

      <div class="form-row">
        <label>Magias Conhecidas:</label>
        <textarea name="magias_conhecidas"></textarea>
      </div>

      <div class="form-row">
        <label>Magias Preparadas:</label>
        <textarea name="magias_preparadas"></textarea>
      </div>

      <div class="form-row">
        <label>Slots de Magia:</label>
        <textarea name="slots_magia"></textarea>
      </div>

      <div class="form-row">
        <label>Atributo Conjurador:</label>
        <input type="text" name="atributo_conjurador">
      </div>

      <div class="form-row">
        <label>CD de Magia:</label>
        <input type="number" name="cd_magia">
      </div>

      <div class="form-row">
        <label>Recursos por Descanso:</label>
        <textarea name="recursos_descanso"></textarea>
      </div>

      <div class="form-row">
        <label>Magia / Habilidade Assinatura:</label>
        <textarea name="habilidade_assinatura"></textarea>
      </div>

      <div class="form-row">
        <label>Talentos e Proficiências:</label>
        <textarea name="talentos_proficiências"></textarea>
      </div>
    </li>

    <!-- INVENTÁRIO -->
    <li class="form-section">
      <h4>Inventário</h4>

      <div class="form-row">
        <label>Equipamentos Básicos:</label>
        <textarea name="equipamentos_basicos"></textarea>
      </div>

      <div class="form-row">
        <label>Itens Utilizáveis:</label>
        <textarea name="itens_utilizaveis"></textarea>
      </div>

      <div class="form-row">
        <label>Itens-Chave:</label>
        <textarea name="itens_chave"></textarea>
      </div>

      <div class="form-row">
        <label>Itens Amaldiçoados ou Vinculados:</label>
        <textarea name="itens_maldicao"></textarea>
      </div>

      <div class="form-row">
        <label>Moedas:</label>
        <textarea name="moedas" placeholder="PO, PP, PC..."></textarea>
      </div>

      <div class="form-row">
        <label>Peso Atual / Máximo:</label>
        <input type="text" name="peso_carga">
      </div>

      <div class="form-row">
        <label>Recursos:</label>
        <textarea name="recursos"></textarea>
      </div>
    </li>

    <!-- COMBATE -->
    <li class="form-section">
      <h4>Combate</h4>

      <div class="form-row">
        <label>Ação Principal:</label>
        <textarea name="acao_principal"></textarea>
      </div>

      <div class="form-row">
        <label>Ação Bônus:</label>
        <textarea name="acao_bonus"></textarea>
      </div>

      <div class="form-row">
        <label>Reação:</label>
        <textarea name="reacao"></textarea>
      </div>

      <div class="form-row">
        <label>Ataques e Magias:</label>
        <textarea name="ataques_magias"></textarea>
      </div>

      <div class="form-row">
        <label>Tipos de Dano:</label>
        <input type="text" name="tipos_dano">
      </div>

      <div class="form-row">
        <label>Resistências:</label>
        <textarea name="resistencias"></textarea>
      </div>

      <div class="form-row">
        <label>Fraquezas:</label>
        <textarea name="fraquezas"></textarea>
      </div>

      <div class="form-row">
        <label>Testes de Resistência:</label>
        <textarea name="testes_resistencia"></textarea>
      </div>
    </li>

    <!-- PERSONALIDADE E PSICOLOGIA -->
    <li class="form-section">
      <h4>Personalidade e Psicologia</h4>

      <div class="form-row">
        <label>Motivações:</label>
        <textarea name="motivacoes"></textarea>
      </div>

      <div class="form-row">
        <label>Objetivo de Curto Prazo:</label>
        <textarea name="objetivo_curto"></textarea>
      </div>

      <div class="form-row">
        <label>Objetivo de Longo Prazo:</label>
        <textarea name="objetivo_longo"></textarea>
      </div>

      <div class="form-row">
        <label>Crença Limitante:</label>
        <textarea name="crenca_limitante"></textarea>
      </div>

      <div class="form-row">
        <label>Linha Moral (não cruza):</label>
        <textarea name="linha_moral"></textarea>
      </div>

      <div class="form-row">
        <label>Medos e Fraquezas:</label>
        <textarea name="medos_fraquezas"></textarea>
      </div>

      <div class="form-row">
        <label>Traços de Personalidade:</label>
        <textarea name="traços_personalidade"></textarea>
      </div>

      <div class="form-row">
        <label>Ideais:</label>
        <textarea name="ideais"></textarea>
      </div>

      <div class="form-row">
        <label>Vínculos:</label>
        <textarea name="vinculos"></textarea>
      </div>

      <div class="form-row">
        <label>Defeitos:</label>
        <textarea name="defeitos"></textarea>
      </div>
    </li>

    <!-- HISTÓRIA -->
    <li class="form-section">
      <h4>História</h4>

      <div class="form-row">
        <label>Background:</label>
        <textarea name="background"></textarea>
      </div>

      <div class="form-row">
        <label>Eventos Marcantes:</label>
        <textarea name="eventos_marcantes"></textarea>
      </div>

      <div class="form-row">
        <label>Conexões:</label>
        <textarea name="conexoes"></textarea>
      </div>

      <div class="form-row">
        <label>Segredos:</label>
        <textarea name="segredos"></textarea>
      </div>
    </li>

    <!-- NOTAS FINAIS -->
    <li class="form-section">
      <h4>Notas Finais</h4>

      <div class="form-row">
        <label>Frases de Efeito:</label>
        <textarea name="frases_efeito"></textarea>
      </div>
    </li>

  </ul>
</aside>

  <div class="form-actions">
    <button type="submit" class="btn-submit">Salvar Personagem</button>
    <a href="{{ route('biblioteca.home') }}" class="btn-cancel">Cancelar</a>
  </div>
</form>

)
pagina de form create.index.blade.php
(
    @extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/formulario/layout_mestre_formulario_create.css') }}">

<div class="biblioteca-wrapper">

    {{-- PAINEL ESQUERDO --}}
    @include('sidebar.painel-menu')

    {{-- PAINEL CENTRAL (DINÂMICO) --}}
    @include($painelCentral)

    {{-- PAINEL DIREITO COM ABAS --}}
    @include('sidebar.painel-contexto')

</div>
@endsection

)
cenario.painel-form-edit.blade.php
(
    <link rel="stylesheet" href="{{ asset('css/formulario/painel_formulario_edit.css') }}">

<aside class="panel panel-form">
  <h3 class="form-title">REGISTRAR CENÁRIO</h3>

  <ul class="form-sections">


    <!-- IDENTIFICAÇÃO -->
    <li class="form-section">
      <h4>Identificação</h4>

      <!-- IMAGEM DA CRIATURA -->
      <div class="form-row image-selector">
        <label>Imagem da Criatura:</label>

        <div class="image-options">
          <label>
            <input type="radio" name="tipo_imagem" value="upload" checked>
            Imagem Física (Upload)
          </label>

          <label>
            <input type="radio" name="tipo_imagem" value="link">
            Imagem por Link
          </label>
        </div>
      </div>

      <!-- UPLOAD DE IMAGEM -->
      <div class="form-row image-upload" id="imagem-upload">
        <label>Enviar Imagem:</label>
        <input type="file" name="imagem_upload" accept="image/*">
      </div>

      <!-- LINK DE IMAGEM -->
      <div class="form-row image-link hidden" id="imagem-link">
        <label>Link da Imagem:</label>
        <input type="url" name="imagem_link" placeholder="https://exemplo.com/imagem.png">
      </div>

      <div class="form-row">
        <label>Nome:</label>
        <input type="text" name="nome" placeholder="Nome do cenário">
      </div>

      <div class="form-row">
        <label>Tipo:</label>
        <input type="text" name="tipo" placeholder="Cidade, Região, Reino, Masmorra">
      </div>

      <div class="form-row">
        <label>Ambientação:</label>
        <input type="text" name="ambientacao" placeholder="Fantasia medieval, futurista, sombria">
      </div>

      <div class="form-row">
        <label>Período Temporal:</label>
        <input type="text" name="periodo_temporal" placeholder="Era antiga, idade das trevas, pós-guerra">
      </div>
    </li>

    <!-- GEOGRAFIA E AMBIENTE -->
    <li class="form-section">
      <h4>Geografia e Ambiente</h4>

      <div class="form-row">
        <label>Descrição Física:</label>
        <textarea name="descricao_fisica" placeholder="Terreno, relevo, paisagens"></textarea>
      </div>

      <div class="form-row">
        <label>Clima:</label>
        <input type="text" name="clima" placeholder="Frio, tropical, árido">
      </div>

      <div class="form-row">
        <label>Recursos Naturais:</label>
        <textarea name="recursos_naturais" placeholder="Minérios, florestas, rios"></textarea>
      </div>

      <div class="form-row">
        <label>Locais Importantes:</label>
        <textarea name="locais_importantes" placeholder="Cidades, ruínas, templos"></textarea>
      </div>
    </li>

    <!-- POPULAÇÃO E CULTURA -->
    <li class="form-section">
      <h4>População e Cultura</h4>

      <div class="form-row">
        <label>Raças e Espécies:</label>
        <textarea name="racas_especies" placeholder="Humanos, elfos, criaturas nativas"></textarea>
      </div>

      <div class="form-row">
        <label>Sociedade:</label>
        <textarea name="sociedade" placeholder="Estrutura social, castas, governo"></textarea>
      </div>

      <div class="form-row">
        <label>Crenças e Religião:</label>
        <textarea name="crencas_religiao" placeholder="Deuses, cultos, dogmas"></textarea>
      </div>

      <div class="form-row">
        <label>Línguas e Costumes:</label>
        <textarea name="linguas_costumes" placeholder="Idiomas falados e tradições"></textarea>
      </div>
    </li>

    <!-- HISTÓRIA E POLÍTICA -->
    <li class="form-section">
      <h4>História e Política</h4>

      <div class="form-row">
        <label>Eventos Importantes:</label>
        <textarea name="eventos_importantes" placeholder="Guerras, catástrofes, descobertas"></textarea>
      </div>

      <div class="form-row">
        <label>Conflitos Atuais:</label>
        <textarea name="conflitos_atuais" placeholder="Guerras, rebeliões, crises"></textarea>
      </div>

      <div class="form-row">
        <label>Líderes e Personagens:</label>
        <textarea name="lideres_personagens" placeholder="Reis, líderes, NPCs chave"></textarea>
      </div>

      <div class="form-row">
        <label>Alianças e Inimizades:</label>
        <textarea name="aliancas_inimizades" placeholder="Reinos aliados ou inimigos"></textarea>
      </div>
    </li>

    <!-- MAGIA E TECNOLOGIA -->
    <li class="form-section">
      <h4>Magia e Tecnologia</h4>

      <div class="form-row">
        <label>Nível Tecnológico:</label>
        <input type="text" name="nivel_tecnologico" placeholder="Primitivo, medieval, avançado">
      </div>

      <div class="form-row">
        <label>Presença de Magia:</label>
        <input type="text" name="presenca_magia" placeholder="Alta, média, rara, proibida">
      </div>

      <div class="form-row">
        <label>Instituições Mágicas / Científicas:</label>
        <textarea name="instituicoes_magicas_cientificas"></textarea>
      </div>
    </li>

    <!-- AMEAÇAS E DESAFIOS -->
    <li class="form-section">
      <h4>Ameaças e Desafios</h4>

      <div class="form-row">
        <label>Inimigos Comuns:</label>
        <textarea name="inimigos_comuns"></textarea>
      </div>

      <div class="form-row">
        <label>Perigos Naturais:</label>
        <textarea name="perigos_naturais"></textarea>
      </div>

      <div class="form-row">
        <label>Conflitos Internos:</label>
        <textarea name="conflitos_internos"></textarea>
      </div>

      <div class="form-row">
        <label>Mistérios e Segredos:</label>
        <textarea name="misterios_segredos"></textarea>
      </div>
    </li>

    <!-- EXPLORAÇÃO E INTERAÇÃO -->
    <li class="form-section">
      <h4>Exploração e Interação</h4>

      <div class="form-row">
        <label>Locais para Aventuras:</label>
        <textarea name="locais_aventuras"></textarea>
      </div>

      <div class="form-row">
        <label>NPCs Importantes:</label>
        <textarea name="npcs_importantes"></textarea>
      </div>

      <div class="form-row">
        <label>Recursos para Jogadores:</label>
        <textarea name="recursos_jogadores"></textarea>
      </div>

      <div class="form-row">
        <label>Recompensas e Tesouros:</label>
        <textarea name="recompensas_tesouros"></textarea>
      </div>
    </li>

  </ul>
</aside>

)
criatura.painel-form-edit.blade.php
(
    <link rel="stylesheet" href="{{ asset('css/formulario/painel_formulario_edit.css') }}">

<form
  action="{{ route('criaturas.update', $criatura->id) }}"
  method="POST"
>
  @csrf
  @method('PUT')

  <aside class="panel panel-form">
    <h3 class="form-title">EDITAR CRIATURA</h3>

    <ul class="form-sections">


    <!-- IDENTIFICAÇÃO -->
    <li class="form-section">
      <h4>Identificação</h4>

      <!-- IMAGEM DA CRIATURA -->
      <div class="form-row image-selector">
        <label>Imagem da Criatura:</label>

        <div class="image-options">
          <label>
            <input type="radio" name="tipo_imagem" value="upload" checked>
            Imagem Física (Upload)
          </label>

          <label>
            <input type="radio" name="tipo_imagem" value="link">
            Imagem por Link
          </label>
        </div>
      </div>

      <!-- UPLOAD DE IMAGEM -->
      <div class="form-row image-upload" id="imagem-upload">
        <label>Enviar Imagem:</label>
        <input type="file" name="imagem_upload" accept="image/*">
      </div>

      <!-- LINK DE IMAGEM -->
      <div class="form-row image-link hidden" id="imagem-link">
        <label>Link da Imagem:</label>
        <input type="url" name="imagem_link" placeholder="https://exemplo.com/imagem.png">
      </div>

        <div class="form-row">
          <label>Nome:</label>
          <input type="text" name="nome"
            value="{{ old('nome', $criatura->nome) }}">
        </div>

        <div class="form-row">
          <label>Tipo:</label>
          <input type="text" name="tipo"
            value="{{ old('tipo', $criatura->tipo) }}">
        </div>

        <div class="form-row">
          <label>Subtipo:</label>
          <input type="text" name="subtipo"
            value="{{ old('subtipo', $criatura->subtipo) }}">
        </div>

        <div class="form-row">
          <label>Alinhamento:</label>
          <input type="text" name="alinhamento"
            value="{{ old('alinhamento', $criatura->alinhamento) }}">
        </div>

        <div class="form-row">
          <label>Classe de Desafio:</label>
          <input type="text" name="classe_desafio"
            value="{{ old('classe_desafio', $criatura->classe_desafio) }}">
        </div>

        <div class="form-row">
          <label>Categoria de Perigo:</label>
          <input type="text" name="categoria_perigo"
            value="{{ old('categoria_perigo', $criatura->categoria_perigo) }}">
        </div>
      </li>

      <!-- CARACTERÍSTICAS FÍSICAS -->
      <li class="form-section">
        <h4>Características Físicas</h4>

        <div class="form-row">
          <label>Tamanho:</label>
          <input type="text" name="tamanho"
            value="{{ old('tamanho', $criatura->tamanho) }}">
        </div>

        <div class="form-row">
          <label>Velocidade:</label>
          <input type="text" name="velocidade"
            value="{{ old('velocidade', $criatura->velocidade) }}">
        </div>

        <div class="form-row">
          <label>Peso e Altura:</label>
          <input type="text" name="peso_altura"
            value="{{ old('peso_altura', $criatura->peso_altura) }}">
        </div>

        <div class="form-row">
          <label>Aparência:</label>
          <textarea name="aparencia">{{ old('aparencia', $criatura->aparencia) }}</textarea>
        </div>

        <div class="form-row">
          <label>Presença Ambiental:</label>
          <textarea name="presenca_ambiental">{{ old('presenca_ambiental', $criatura->presenca_ambiental) }}</textarea>
        </div>

        <div class="form-row">
          <label>Localização Preferida:</label>
          <input type="text" name="localizacao_preferida"
            value="{{ old('localizacao_preferida', $criatura->localizacao_preferida) }}">
        </div>
      </li>

      <!-- ATRIBUTOS -->
      <li class="form-section">
        <h4>Atributos</h4>

        <div class="atributos-row">
          @foreach (['for','des','con','int','sab','car'] as $attr)
            <div class="atributo">
              <label>{{ strtoupper($attr) }}</label>
              <span>=</span>
              <input type="number" name="{{ $attr }}"
                value="{{ old($attr, $criatura->$attr) }}">
            </div>
          @endforeach
        </div>
      </li>

      <!-- MECÂNICAS -->
      <li class="form-section">
        <h4>Mecânicas Gerais</h4>

        <div class="form-row">
          <label>Iniciativa:</label>
          <input type="text" name="iniciativa"
            value="{{ old('iniciativa', $criatura->iniciativa) }}">
        </div>

        <div class="form-row">
          <label>Sentidos:</label>
          <textarea name="sentidos">{{ old('sentidos', $criatura->sentidos) }}</textarea>
        </div>

        <div class="form-row">
          <label>Percepção Passiva:</label>
          <input type="text" name="percepcao_passiva"
            value="{{ old('percepcao_passiva', $criatura->percepcao_passiva) }}">
        </div>

        <div class="form-row">
          <label>Idiomas:</label>
          <input type="text" name="idiomas"
            value="{{ old('idiomas', $criatura->idiomas) }}">
        </div>

        <div class="form-row">
          <label>Forma de Comunicação:</label>
          <textarea name="forma_comunicacao">{{ old('forma_comunicacao', $criatura->forma_comunicacao) }}</textarea>
        </div>
      </li>

      <!-- RESISTÊNCIAS -->
      <li class="form-section">
        <h4>Resistências</h4>

        @foreach (['resistencias','imunidades','vulnerabilidades','pericias'] as $campo)
          <div class="form-row">
            <label>{{ ucfirst($campo) }}:</label>
            <textarea name="{{ $campo }}">{{ old($campo, $criatura->$campo) }}</textarea>
          </div>
        @endforeach

        <div class="form-row">
          <label>Testes de Resistência:</label>
          <input type="text" name="testes_resistencia"
            value="{{ old('testes_resistencia', $criatura->testes_resistencia) }}">
        </div>
      </li>

      <!-- LORE -->
      <li class="form-section">
        <h4>Comportamento e Lore</h4>

        @foreach (['origem','motivacoes','habito_social','impacto_mundo'] as $campo)
          <div class="form-row">
            <label>{{ ucfirst(str_replace('_',' ', $campo)) }}:</label>
            <textarea name="{{ $campo }}">{{ old($campo, $criatura->$campo) }}</textarea>
          </div>
        @endforeach
      </li>

      <!-- AÇÕES -->
      <li class="form-section">
        <h4>Ações</h4>

        @foreach (['ataques_comuns','acoes_especiais','acoes_lendarias'] as $campo)
          <div class="form-row">
            <label>{{ ucfirst(str_replace('_',' ', $campo)) }}:</label>
            <textarea name="{{ $campo }}">{{ old($campo, $criatura->$campo) }}</textarea>
          </div>
        @endforeach
      </li>

      <!-- RECOMPENSAS -->
      <li class="form-section">
        <h4>Recompensas</h4>

        @foreach (['tesouro','conhecimento_obtido','beneficios_temporarios'] as $campo)
          <div class="form-row">
            <label>{{ ucfirst(str_replace('_',' ', $campo)) }}:</label>
            <textarea name="{{ $campo }}">{{ old($campo, $criatura->$campo) }}</textarea>
          </div>
        @endforeach
      </li>

      <!-- NOTAS -->
      <li class="form-section">
        <h4>Notas Finais</h4>

        @foreach (['notas_opcionais','evolucao','impacto_ambiente'] as $campo)
          <div class="form-row">
            <label>{{ ucfirst(str_replace('_',' ', $campo)) }}:</label>
            <textarea name="{{ $campo }}">{{ old($campo, $criatura->$campo) }}</textarea>
          </div>
        @endforeach
      </li>

    </ul>
  </aside>
</form>

)
equipamento.painel-form-edit.blade.php
(
    <link rel="stylesheet" href="{{ asset('css/formulario/painel_formulario_edit.css') }}">

<aside class="panel panel-form">
  <h3 class="form-title">REGISTRAR NOVO EQUIPAMENTO</h3>

  <ul class="form-sections">


    <!-- IDENTIFICAÇÃO -->
    <li class="form-section">
      <h4>Identificação</h4>

      <!-- IMAGEM DA CRIATURA -->
      <div class="form-row image-selector">
        <label>Imagem da Criatura:</label>

        <div class="image-options">
          <label>
            <input type="radio" name="tipo_imagem" value="upload" checked>
            Imagem Física (Upload)
          </label>

          <label>
            <input type="radio" name="tipo_imagem" value="link">
            Imagem por Link
          </label>
        </div>
      </div>

      <!-- UPLOAD DE IMAGEM -->
      <div class="form-row image-upload" id="imagem-upload">
        <label>Enviar Imagem:</label>
        <input type="file" name="imagem_upload" accept="image/*">
      </div>

      <!-- LINK DE IMAGEM -->
      <div class="form-row image-link hidden" id="imagem-link">
        <label>Link da Imagem:</label>
        <input type="url" name="imagem_link" placeholder="https://exemplo.com/imagem.png">
      </div>

      <div class="form-row">
        <label>Nome:</label>
        <input type="text" name="nome" required placeholder="Ex: Espada da Lua Negra">
      </div>

      <div class="form-row">
        <label>Categoria:</label>
        <input type="text" name="categoria" placeholder="Arma, Armadura, Acessório">
      </div>

      <div class="form-row">
        <label>Tipo de Uso:</label>
        <input type="text" name="tipo_uso" placeholder="Uma mão, Duas mãos, Vestível">
      </div>

      <div class="form-row">
        <label>Classe Necessária:</label>
        <input type="text" name="classe_necessaria" placeholder="Guerreiro, Mago, Livre">
      </div>

      <div class="form-row">
        <label>Raridade:</label>
        <input type="text" name="raridade" placeholder="Comum, Raro, Épico, Lendário">
      </div>

      <div class="form-row">
        <label>Nível Recomendado:</label>
        <input type="number" name="nivel_recomendado" placeholder="Ex: 5">
      </div>

      <div class="form-row">
        <label>Tier de Campanha:</label>
        <input type="text" name="tier_campanha" placeholder="Inicial, Médio, Avançado, Final">
      </div>
    </li>

    <!-- REQUISITOS E ATRIBUTOS -->
    <li class="form-section">
      <h4>Requisitos e Atributos</h4>

      <div class="form-row">
        <label>Requisitos:</label>
        <textarea name="requisitos" placeholder="Atributos, nível, feitos ou eventos narrativos"></textarea>
      </div>

      <div class="form-row">
        <label>Bônus:</label>
        <textarea name="bonus" placeholder="Sempre descreva condição, limite ou contexto"></textarea>
      </div>

      <div class="form-row">
        <label>Condição para Ativar Bônus:</label>
        <textarea name="condicao_bonus" placeholder="Ex: Somente à noite, quando ferido, contra mortos-vivos"></textarea>
      </div>

      <div class="form-row">
        <label>Limite de Uso do Bônus:</label>
        <input type="text" name="limite_bonus" placeholder="Ex: 1x por turno, 3x por descanso">
      </div>

      <div class="form-row">
        <label>Peso:</label>
        <input type="number" step="0.1" name="peso" placeholder="Ex: 3.5">
      </div>
    </li>

    <!-- ESTADO DO ITEM -->
    <li class="form-section">
      <h4>Estado do Item</h4>

      <div class="form-row">
        <label>Estado Atual:</label>
        <input type="text" name="estado_item" placeholder="Intacto, Danificado, Instável, Selado">
      </div>

      <div class="form-row">
        <label>Durabilidade Máxima:</label>
        <input type="number" name="durabilidade_max" placeholder="Ex: 40">
      </div>

      <div class="form-row">
        <label>Durabilidade Atual:</label>
        <input type="number" name="durabilidade_atual" placeholder="Ex: 32">
      </div>

      <div class="form-row">
        <label>Consequência ao Quebrar:</label>
        <textarea name="consequencia_quebra" placeholder="Perde poderes, explode, corrompe o portador"></textarea>
      </div>
    </li>

    <!-- HABILIDADES -->
    <li class="form-section">
      <h4>Habilidades</h4>

      <div class="form-row">
        <label>Habilidades Passivas:</label>
        <textarea name="habilidades_passivas"></textarea>
      </div>

      <div class="form-row">
        <label>Habilidades Ativas:</label>
        <textarea name="habilidades_ativas"></textarea>
      </div>

      <div class="form-row">
        <label>Custo de Ativação:</label>
        <textarea name="custo_ativacao" placeholder="Mana, vida, exaustão, sacrifício"></textarea>
      </div>

      <div class="form-row">
        <label>Recarga / Limite:</label>
        <input type="text" name="recarga" placeholder="Ex: 1x por descanso longo">
      </div>

      <div class="form-row">
        <label>Ação em Combate:</label>
        <input type="text" name="acao_combate" placeholder="Ação, Ação Bônus ou Reação">
      </div>

      <div class="form-row">
        <label>Afinidade Elemental:</label>
        <input type="text" name="afinidade_elemental">
      </div>

      <div class="form-row">
        <label>Encantamentos:</label>
        <textarea name="encantamentos"></textarea>
      </div>
    </li>

    <!-- RISCO E CUSTO NARRATIVO -->
    <li class="form-section">
      <h4>Riscos e Custos</h4>

      <div class="form-row">
        <label>Efeitos Colaterais:</label>
        <textarea name="efeitos_colaterais" placeholder="Corrupção, dor, instabilidade"></textarea>
      </div>

      <div class="form-row">
        <label>Atenção Indesejada:</label>
        <textarea name="atencao_indesejada" placeholder="Cultos, entidades, caçadores"></textarea>
      </div>

      <div class="form-row">
        <label>Preço Narrativo:</label>
        <textarea name="preco_narrativo" placeholder="O que o portador perde ao usar este item?"></textarea>
      </div>
    </li>

    <!-- INTERAÇÃO COM O PERSONAGEM -->
    <li class="form-section">
      <h4>Vínculo com o Portador</h4>

      <div class="form-row">
        <label>O Item Escolhe o Portador?</label>
        <input type="text" name="escolha_portador" placeholder="Sim, Não, Parcialmente">
      </div>

      <div class="form-row">
        <label>Reação a Emoções ou Ações:</label>
        <textarea name="reacao_emocional" placeholder="Fica mais forte com ódio, enfraquece com medo"></textarea>
      </div>

      <div class="form-row">
        <label>Progressão com o Personagem:</label>
        <textarea name="progressao" placeholder="Desbloqueia poderes conforme escolhas"></textarea>
      </div>
    </li>

    <!-- HISTÓRIA E ORIGEM -->
    <li class="form-section">
      <h4>História e Origem</h4>

      <div class="form-row">
        <label>História:</label>
        <textarea name="historia"></textarea>
      </div>

      <div class="form-row">
        <label>Local de Origem:</label>
        <input type="text" name="local_origem">
      </div>

      <div class="form-row">
        <label>Curiosidades:</label>
        <textarea name="curiosidades"></textarea>
      </div>

      <div class="form-row">
        <label>Conexões:</label>
        <textarea name="conexoes"></textarea>
      </div>
    </li>

    <!-- ECONOMIA E EVOLUÇÃO -->
    <li class="form-section">
      <h4>Economia e Evolução</h4>

      <div class="form-row">
        <label>Preço:</label>
        <input type="number" name="preco">
      </div>

      <div class="form-row">
        <label>Restrição de Uso:</label>
        <textarea name="restricao_uso"></textarea>
      </div>

      <div class="form-row">
        <label>Evoluções:</label>
        <textarea name="evolucoes" placeholder="Gatilhos, limites e consequências"></textarea>
      </div>
    </li>

  </ul>
</aside>

)
habilidade.painel-form-edit.blade.php
(
    <link rel="stylesheet" href="{{ asset('css/formulario/painel_formulario_edit.css') }}">

<aside class="panel panel-form">
  <h3 class="form-title">REGISTRAR HABILIDADE</h3>

  <ul class="form-sections">


    <!-- IDENTIFICAÇÃO -->
    <li class="form-section">
      <h4>Identificação</h4>

      <!-- IMAGEM DA CRIATURA -->
      <div class="form-row image-selector">
        <label>Imagem da Criatura:</label>

        <div class="image-options">
          <label>
            <input type="radio" name="tipo_imagem" value="upload" checked>
            Imagem Física (Upload)
          </label>

          <label>
            <input type="radio" name="tipo_imagem" value="link">
            Imagem por Link
          </label>
        </div>
      </div>

      <!-- UPLOAD DE IMAGEM -->
      <div class="form-row image-upload" id="imagem-upload">
        <label>Enviar Imagem:</label>
        <input type="file" name="imagem_upload" accept="image/*">
      </div>

      <!-- LINK DE IMAGEM -->
      <div class="form-row image-link hidden" id="imagem-link">
        <label>Link da Imagem:</label>
        <input type="url" name="imagem_link" placeholder="https://exemplo.com/imagem.png">
      </div>

        <div class="form-row">
          <label>Nome:</label>
          <input type="text" name="nome" placeholder="Nome da habilidade" required>
        </div>

        <div class="form-row">
          <label>Tipo:</label>
          <input type="text" name="tipo" placeholder="Passiva, Ativa, Mágica...">
        </div>

        <div class="form-row">
          <label>Classe Usuário:</label>
          <input type="text" name="classe_usuario" placeholder="Guerreiro, Mago...">
        </div>

        <div class="form-row">
          <label>Nível Necessário:</label>
          <input type="number" name="nivel_necessario" min="0">
        </div>
      </li>

      <!-- EFEITOS -->
      <li class="form-section">
        <h4>Efeitos</h4>

        <div class="form-row">
          <label>Descrição:</label>
          <textarea name="descricao" placeholder="Descrição completa da habilidade" required></textarea>
        </div>

        <div class="form-row">
          <label>Dano ou Benefício:</label>
          <input type="text" name="dano_beneficio" placeholder="Ex: 2d6, +5 CA, Cura 10">
        </div>

        <div class="form-row">
          <label>Área de Ação:</label>
          <input type="text" name="area_acao" placeholder="Alvo único, cone, área...">
        </div>

        <div class="form-row">
          <label>Duração:</label>
          <input type="text" name="duracao" placeholder="Instantâneo, 1 turno, 1 minuto...">
        </div>
      </li>

      <!-- DETALHES AVANÇADOS -->
      <li class="form-section">
        <h4>Detalhes Avançados</h4>

        <div class="form-row">
          <label>Condições de Ativação:</label>
          <textarea name="condicoes_ativacao" placeholder="Requisitos para ativar a habilidade"></textarea>
        </div>

        <div class="form-row">
          <label>Interações:</label>
          <textarea name="interacoes" placeholder="Combos, sinergias, reações"></textarea>
        </div>

        <div class="form-row">
          <label>Aprimoramentos:</label>
          <textarea name="aprimoramentos" placeholder="Evoluções em níveis mais altos"></textarea>
        </div>

        <div class="form-row">
          <label>Restrições:</label>
          <textarea name="restricoes" placeholder="Limitações de uso"></textarea>
        </div>
      </li>

      <!-- RISCOS E CONSEQUÊNCIAS -->
      <li class="form-section">
        <h4>Riscos e Consequências</h4>

        <div class="form-row">
          <label>Custo Adicional:</label>
          <input type="text" name="custo_adicional" placeholder="Mana, vida, exaustão...">
        </div>

        <div class="form-row">
          <label>Falha:</label>
          <textarea name="falha" placeholder="O que acontece em caso de falha"></textarea>
        </div>

        <div class="form-row">
          <label>Contraindicações:</label>
          <textarea name="contraindicacoes" placeholder="Situações onde não pode ser usada"></textarea>
        </div>
      </li>

    </ul>
  </form>
</aside>

)
magia.painel-form-edit.blade.php
(
    <link rel="stylesheet" href="{{ asset('css/formulario/painel_formulario_edit.css') }}">

<aside class="panel panel-form">
  <h3 class="form-title">REGISTRAR MAGIA</h3>

  <ul class="form-sections">


    <!-- IDENTIFICAÇÃO -->
    <li class="form-section">
      <h4>Identificação</h4>

      <!-- IMAGEM DA CRIATURA -->
      <div class="form-row image-selector">
        <label>Imagem da Criatura:</label>

        <div class="image-options">
          <label>
            <input type="radio" name="tipo_imagem" value="upload" checked>
            Imagem Física (Upload)
          </label>

          <label>
            <input type="radio" name="tipo_imagem" value="link">
            Imagem por Link
          </label>
        </div>
      </div>

      <!-- UPLOAD DE IMAGEM -->
      <div class="form-row image-upload" id="imagem-upload">
        <label>Enviar Imagem:</label>
        <input type="file" name="imagem_upload" accept="image/*">
      </div>

      <!-- LINK DE IMAGEM -->
      <div class="form-row image-link hidden" id="imagem-link">
        <label>Link da Imagem:</label>
        <input type="url" name="imagem_link" placeholder="https://exemplo.com/imagem.png">
      </div>

      <div class="form-row">
        <label>Nome da Magia:</label>
        <input type="text" name="nome" required>
      </div>

      <div class="form-row">
        <label>Escola:</label>
        <input type="text" name="escola" placeholder="Evocação, Ilusão, Necromancia...">
      </div>

      <div class="form-row">
        <label>Nível:</label>
        <input type="number" name="nivel" min="0" max="9">
      </div>

      <div class="form-row">
        <label>Classe Usuária:</label>
        <input type="text" name="classe_usuario">
      </div>

      <div class="form-row">
        <label>Origem da Magia:</label>
        <select name="origem_magia">
          <option>Arcana</option>
          <option>Divina</option>
          <option>Natural</option>
          <option>Antiga</option>
          <option>Proibida</option>
          <option>Caótica</option>
        </select>
      </div>

      <div class="form-row">
        <label>Escala Narrativa:</label>
        <select name="escala_magia">
          <option>Comum</option>
          <option>Rara</option>
          <option>Proibida</option>
          <option>Perdida</option>
          <option>Lendária</option>
        </select>
      </div>
    </li>

    <!-- CONJURAÇÃO -->
    <li class="form-section">
      <h4>Conjuração</h4>

      <div class="form-row">
        <label>Ação Necessária:</label>
        <select name="acao_conjuracao">
          <option>Ação</option>
          <option>Ação Bônus</option>
          <option>Reação</option>
          <option>Conjuração Prolongada</option>
        </select>
      </div>

      <div class="form-row">
        <label>Custo de Conjuração:</label>
        <input type="text" name="custo_conjuracao" placeholder="Mana, PV, fadiga, corrupção">
      </div>

      <div class="form-row">
        <label>Ritual:</label>
        <select name="ritual">
          <option value="0">Não</option>
          <option value="1">Sim</option>
        </select>
      </div>
    </li>

    <!-- COMPONENTES -->
    <li class="form-section">
      <h4>Componentes</h4>

      <div class="form-row">
        <label>Verbal:</label>
        <select name="verbal">
          <option>Não</option>
          <option>Sim</option>
        </select>
      </div>

      <div class="form-row">
        <label>Somático:</label>
        <select name="somatico">
          <option>Não</option>
          <option>Sim</option>
        </select>
      </div>

      <div class="form-row">
        <label>Material:</label>
        <textarea name="material" placeholder="Descrever material, raridade e se é consumido"></textarea>
      </div>
    </li>

    <!-- EFEITOS -->
    <li class="form-section">
      <h4>Efeitos</h4>

      <div class="form-row">
        <label>Alvo:</label>
        <input type="text" name="alvo">
      </div>

      <div class="form-row">
        <label>Área de Efeito:</label>
        <input type="text" name="area_efeito">
      </div>

      <div class="form-row">
        <label>Duração:</label>
        <input type="text" name="duracao">
      </div>

      <div class="form-row">
        <label>Tipo de Dano / Efeito:</label>
        <input type="text" name="tipo_efeito" placeholder="Fogo, Psíquico, Medo, Controle...">
      </div>

      <div class="form-row">
        <label>Efeito Principal:</label>
        <textarea name="efeito_principal" placeholder="Descrever o efeito base da magia"></textarea>
      </div>
    </li>

    <!-- RESISTÊNCIA E LIMITES -->
    <li class="form-section">
      <h4>Resistências e Limites</h4>

      <div class="form-row">
        <label>Resistência / Teste:</label>
        <textarea name="resistencia"></textarea>
      </div>

      <div class="form-row">
        <label>Limites de Uso:</label>
        <textarea name="limites_uso" placeholder="Por descanso, por cena, por alvo..."></textarea>
      </div>

      <div class="form-row">
        <label>Interrupções:</label>
        <textarea name="interrupcoes" placeholder="O que cancela ou falha parcialmente"></textarea>
      </div>
    </li>

    <!-- RISCOS E CONSEQUÊNCIAS -->
    <li class="form-section">
      <h4>Riscos e Consequências</h4>

      <div class="form-row">
        <label>Falha Crítica:</label>
        <textarea name="falha_critica"></textarea>
      </div>

      <div class="form-row">
        <label>Custo Narrativo:</label>
        <textarea name="custo_narrativo" placeholder="Atenção indesejada, corrupção, marcas..."></textarea>
      </div>

      <div class="form-row">
        <label>Rastro Mágico:</label>
        <textarea name="rastro_magico" placeholder="Detectável? Por quem? Por quanto tempo?"></textarea>
      </div>
    </li>

    <!-- PROGRESSÃO -->
    <li class="form-section">
      <h4>Evolução e Vínculo</h4>

      <div class="form-row">
        <label>Aprimoramento:</label>
        <textarea name="aprimoramento"></textarea>
      </div>

      <div class="form-row">
        <label>Vínculo com o Conjurador:</label>
        <textarea name="vinculo" placeholder="Mudanças no usuário ao longo do tempo"></textarea>
      </div>

      <div class="form-row">
        <label>Variações Regionais:</label>
        <textarea name="variacoes_regionais"></textarea>
      </div>
    </li>

  </ul>
</aside>

)
personagem.painel-form-edit.blade.php
(
    <link rel="stylesheet" href="{{ asset('css/formulario/painel_formulario_edit.css') }}">

<aside class="panel panel-form">
  <h3 class="form-title">REGISTRAR PERSONAGEM</h3>

  <ul class="form-sections">


    <!-- IDENTIFICAÇÃO -->
    <li class="form-section">
      <h4>Identificação</h4>

      <!-- IMAGEM DA CRIATURA -->
      <div class="form-row image-selector">
        <label>Imagem da Criatura:</label>

        <div class="image-options">
          <label>
            <input type="radio" name="tipo_imagem" value="upload" checked>
            Imagem Física (Upload)
          </label>

          <label>
            <input type="radio" name="tipo_imagem" value="link">
            Imagem por Link
          </label>
        </div>
      </div>

      <!-- UPLOAD DE IMAGEM -->
      <div class="form-row image-upload" id="imagem-upload">
        <label>Enviar Imagem:</label>
        <input type="file" name="imagem_upload" accept="image/*">
      </div>

      <!-- LINK DE IMAGEM -->
      <div class="form-row image-link hidden" id="imagem-link">
        <label>Link da Imagem:</label>
        <input type="url" name="imagem_link" placeholder="https://exemplo.com/imagem.png">
      </div>

      <div class="form-row">
        <label>Nome:</label>
        <input type="text" name="nome" required>
      </div>

      <div class="form-row">
        <label>Raça:</label>
        <input type="text" name="raca">
      </div>

      <div class="form-row">
        <label>Classe:</label>
        <input type="text" name="classe">
      </div>

      <div class="form-row">
        <label>Subclasse / Arquétipo:</label>
        <input type="text" name="subclasse">
      </div>

      <div class="form-row">
        <label>Nível:</label>
        <input type="number" name="nivel">
      </div>

      <div class="form-row">
        <label>Experiência / Marco:</label>
        <input type="text" name="experiencia">
      </div>

      <div class="form-row">
        <label>Atributo Principal da Classe:</label>
        <input type="text" name="atributo_principal">
      </div>

      <div class="form-row">
        <label>Bônus de Proficiência:</label>
        <input type="number" name="bonus_proficiencia">
      </div>

      <div class="form-row">
        <label>Alinhamento:</label>
        <input type="text" name="alinhamento">
      </div>

      <div class="form-row">
        <label>Origem Cultural / Região:</label>
        <input type="text" name="origem_cultural">
      </div>

      <div class="form-row">
        <label>Título ou Reputação:</label>
        <input type="text" name="titulo_reputacao">
      </div>

      <div class="form-row">
        <label>Idade:</label>
        <input type="number" name="idade">
      </div>

      <div class="form-row">
        <label>Gênero:</label>
        <input type="text" name="genero">
      </div>

      <div class="form-row">
        <label>Altura:</label>
        <input type="text" name="altura">
      </div>

      <div class="form-row">
        <label>Peso:</label>
        <input type="text" name="peso">
      </div>

      <div class="form-row">
        <label>Aparência:</label>
        <textarea name="aparencia"></textarea>
      </div>
    </li>

    <!-- ATRIBUTOS -->
    <li class="form-section">
      <h4>Atributos</h4>

      <div class="atributos-row">
        <div class="atributo"><label>FOR</label><span>=</span><input type="number" name="forca"></div>
        <div class="atributo"><label>DES</label><span>=</span><input type="number" name="destreza"></div>
        <div class="atributo"><label>CON</label><span>=</span><input type="number" name="constituicao"></div>
        <div class="atributo"><label>INT</label><span>=</span><input type="number" name="inteligencia"></div>
        <div class="atributo"><label>SAB</label><span>=</span><input type="number" name="sabedoria"></div>
        <div class="atributo"><label>CAR</label><span>=</span><input type="number" name="carisma"></div>
      </div>

      <div class="form-row">
        <label>Pontos de Vida Máx:</label>
        <input type="number" name="pontos_vida_max">
      </div>

      <div class="form-row">
        <label>Pontos de Vida Atual:</label>
        <input type="number" name="pontos_vida_atual">
      </div>

      <div class="form-row">
        <label>Classe de Armadura:</label>
        <input type="number" name="classe_armadura">
      </div>

      <div class="form-row">
        <label>Iniciativa:</label>
        <input type="number" name="iniciativa">
      </div>

      <div class="form-row">
        <label>Velocidade:</label>
        <input type="text" name="velocidade">
      </div>

      <div class="form-row">
        <label>Condições Atuais:</label>
        <textarea name="condicoes_atuais" placeholder="Exausto, ferido, amaldiçoado..."></textarea>
      </div>
    </li>

    <!-- HABILIDADES E MAGIAS -->
    <li class="form-section">
      <h4>Habilidades e Magias</h4>

      <div class="form-row">
        <label>Habilidades Passivas:</label>
        <textarea name="habilidades_passivas"></textarea>
      </div>

      <div class="form-row">
        <label>Habilidades Ativas:</label>
        <textarea name="habilidades_ativas"></textarea>
      </div>

      <div class="form-row">
        <label>Magias Conhecidas:</label>
        <textarea name="magias_conhecidas"></textarea>
      </div>

      <div class="form-row">
        <label>Magias Preparadas:</label>
        <textarea name="magias_preparadas"></textarea>
      </div>

      <div class="form-row">
        <label>Slots de Magia:</label>
        <textarea name="slots_magia"></textarea>
      </div>

      <div class="form-row">
        <label>Atributo Conjurador:</label>
        <input type="text" name="atributo_conjurador">
      </div>

      <div class="form-row">
        <label>CD de Magia:</label>
        <input type="number" name="cd_magia">
      </div>

      <div class="form-row">
        <label>Recursos por Descanso:</label>
        <textarea name="recursos_descanso"></textarea>
      </div>

      <div class="form-row">
        <label>Magia / Habilidade Assinatura:</label>
        <textarea name="habilidade_assinatura"></textarea>
      </div>

      <div class="form-row">
        <label>Talentos e Proficiências:</label>
        <textarea name="talentos_proficiências"></textarea>
      </div>
    </li>

    <!-- INVENTÁRIO -->
    <li class="form-section">
      <h4>Inventário</h4>

      <div class="form-row">
        <label>Equipamentos Básicos:</label>
        <textarea name="equipamentos_basicos"></textarea>
      </div>

      <div class="form-row">
        <label>Itens Utilizáveis:</label>
        <textarea name="itens_utilizaveis"></textarea>
      </div>

      <div class="form-row">
        <label>Itens-Chave:</label>
        <textarea name="itens_chave"></textarea>
      </div>

      <div class="form-row">
        <label>Itens Amaldiçoados ou Vinculados:</label>
        <textarea name="itens_maldicao"></textarea>
      </div>

      <div class="form-row">
        <label>Moedas:</label>
        <textarea name="moedas" placeholder="PO, PP, PC..."></textarea>
      </div>

      <div class="form-row">
        <label>Peso Atual / Máximo:</label>
        <input type="text" name="peso_carga">
      </div>

      <div class="form-row">
        <label>Recursos:</label>
        <textarea name="recursos"></textarea>
      </div>
    </li>

    <!-- COMBATE -->
    <li class="form-section">
      <h4>Combate</h4>

      <div class="form-row">
        <label>Ação Principal:</label>
        <textarea name="acao_principal"></textarea>
      </div>

      <div class="form-row">
        <label>Ação Bônus:</label>
        <textarea name="acao_bonus"></textarea>
      </div>

      <div class="form-row">
        <label>Reação:</label>
        <textarea name="reacao"></textarea>
      </div>

      <div class="form-row">
        <label>Ataques e Magias:</label>
        <textarea name="ataques_magias"></textarea>
      </div>

      <div class="form-row">
        <label>Tipos de Dano:</label>
        <input type="text" name="tipos_dano">
      </div>

      <div class="form-row">
        <label>Resistências:</label>
        <textarea name="resistencias"></textarea>
      </div>

      <div class="form-row">
        <label>Fraquezas:</label>
        <textarea name="fraquezas"></textarea>
      </div>

      <div class="form-row">
        <label>Testes de Resistência:</label>
        <textarea name="testes_resistencia"></textarea>
      </div>
    </li>

    <!-- PERSONALIDADE E PSICOLOGIA -->
    <li class="form-section">
      <h4>Personalidade e Psicologia</h4>

      <div class="form-row">
        <label>Motivações:</label>
        <textarea name="motivacoes"></textarea>
      </div>

      <div class="form-row">
        <label>Objetivo de Curto Prazo:</label>
        <textarea name="objetivo_curto"></textarea>
      </div>

      <div class="form-row">
        <label>Objetivo de Longo Prazo:</label>
        <textarea name="objetivo_longo"></textarea>
      </div>

      <div class="form-row">
        <label>Crença Limitante:</label>
        <textarea name="crenca_limitante"></textarea>
      </div>

      <div class="form-row">
        <label>Linha Moral (não cruza):</label>
        <textarea name="linha_moral"></textarea>
      </div>

      <div class="form-row">
        <label>Medos e Fraquezas:</label>
        <textarea name="medos_fraquezas"></textarea>
      </div>

      <div class="form-row">
        <label>Traços de Personalidade:</label>
        <textarea name="traços_personalidade"></textarea>
      </div>

      <div class="form-row">
        <label>Ideais:</label>
        <textarea name="ideais"></textarea>
      </div>

      <div class="form-row">
        <label>Vínculos:</label>
        <textarea name="vinculos"></textarea>
      </div>

      <div class="form-row">
        <label>Defeitos:</label>
        <textarea name="defeitos"></textarea>
      </div>
    </li>

    <!-- HISTÓRIA -->
    <li class="form-section">
      <h4>História</h4>

      <div class="form-row">
        <label>Background:</label>
        <textarea name="background"></textarea>
      </div>

      <div class="form-row">
        <label>Eventos Marcantes:</label>
        <textarea name="eventos_marcantes"></textarea>
      </div>

      <div class="form-row">
        <label>Conexões:</label>
        <textarea name="conexoes"></textarea>
      </div>

      <div class="form-row">
        <label>Segredos:</label>
        <textarea name="segredos"></textarea>
      </div>
    </li>

    <!-- NOTAS FINAIS -->
    <li class="form-section">
      <h4>Notas Finais</h4>

      <div class="form-row">
        <label>Frases de Efeito:</label>
        <textarea name="frases_efeito"></textarea>
      </div>
    </li>

  </ul>
</aside>

)
pagina de form edit.index.blade.php
(
    @extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/formulario/layout_mestre_formulario_edit.css') }}">

<div class="biblioteca-wrapper">

    {{-- PAINEL ESQUERDO --}}
    @include('sidebar.painel-menu')

    {{-- PAINEL CENTRAL (DINÂMICO) --}}
    @include($painelCentral)

    {{-- PAINEL DIREITO COM ABAS --}}
    @include('sidebar.painel-contexto')


</div>
@endsection

)
cenario.painel-form-list.blade.php
(
    <link rel="stylesheet" href="{{ asset('css/formulario/painel_formulario_list.css') }}">

<aside class="panel panel-list">

  <div class="table-wrapper">
    <table class="excel-table">
      <thead>
        <tr>
          <th data-coluna="nome">Nome</th>
          <th data-coluna="tipo">Tipo</th>
          <th data-coluna="ambientacao">Ambientação</th>
          <th data-coluna="periodo_temporal">Período Temporal</th>
          <th class="col-acoes">Ações</th>
        </tr>
      </thead>

      <tbody>
        @forelse($entidades as $cenario)
          <tr>
            <td data-coluna="nome">{{ $cenario->nome }}</td>
            <td data-coluna="tipo">{{ $cenario->tipo }}</td>
            <td data-coluna="ambientacao">{{ $cenario->ambientacao }}</td>
            <td data-coluna="periodo_temporal">{{ $cenario->periodo_temporal }}</td>

            <td class="acoes">
              <div class="acoes-horizontais">
                <a href="{{ route('biblioteca.show', ['tipo' => 'cenario', 'id' => $cenario->id]) }}" class="btn-acao btn-mostrar">
                  Visualizar
                </a>

                <a href="{{ route('biblioteca.edit', ['tipo' => 'cenario', 'id' => $cenario->id]) }}" class="btn-acao btn-editar">
                  Editar
                </a>

                <form action="{{ route('cenarios.destroy', $cenario->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Tem certeza que deseja excluir este cenário?');">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn-acao btn-excluir">
                    Excluir
                  </button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="5" class="empty">
              Nenhum cenário registrado. <a href="{{ route('biblioteca.create', 'cenario') }}" style="color: #3b82f6; text-decoration: underline;">Criar um agora</a>
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</aside>

)
criatura.painel-form-list.blade.php
(
    <link rel="stylesheet" href="{{ asset('css/formulario/painel_formulario_list.css') }}">

<aside class="panel panel-list">

  <div class="table-wrapper">
    <table class="excel-table">
      <thead>
        <tr>
          <th data-coluna="nome">Nome</th>
          <th data-coluna="tipo">Tipo</th>
          <th data-coluna="subtipo">Subtipo</th>
          <th data-coluna="tamanho">Tamanho</th>
          <th data-coluna="alinhamento">Alinhamento</th>
          <th data-coluna="classe_desafio">Classe de Desafio</th>
          <th data-coluna="categoria_perigo">Categoria Perigo</th>
          <th data-coluna="velocidade">Velocidade</th>
          <th data-coluna="for">FOR</th>
          <th data-coluna="des">DES</th>
          <th class="col-acoes">Ações</th>
        </tr>
      </thead>
      <tbody>
        @forelse($entidades as $criatura)
          <tr>
            <td data-coluna="nome">{{ $criatura->nome }}</td>
            <td data-coluna="tipo">{{ $criatura->tipo }}</td>
            <td data-coluna="subtipo">{{ $criatura->subtipo ?? '-' }}</td>
            <td data-coluna="tamanho">{{ $criatura->tamanho ?? '-' }}</td>
            <td data-coluna="alinhamento">{{ $criatura->alinhamento ?? '-' }}</td>
            <td data-coluna="classe_desafio">{{ $criatura->classe_desafio }}</td>
            <td data-coluna="categoria_perigo">{{ $criatura->categoria_perigo ?? '-' }}</td>
            <td data-coluna="velocidade">{{ $criatura->velocidade ?? '-' }}</td>
            <td data-coluna="for">{{ $criatura->for ?? '-' }}</td>
            <td data-coluna="des">{{ $criatura->des ?? '-' }}</td>
            <td class="acoes">
              <div class="acoes-horizontais">
                <a href="{{ route('biblioteca.show', ['tipo' => 'criatura', 'id' => $criatura->id]) }}" class="btn-acao btn-mostrar">Visualizar</a>
                <a href="{{ route('biblioteca.edit', ['tipo' => 'criatura', 'id' => $criatura->id]) }}" class="btn-acao btn-editar">Editar</a>
                <form action="{{ route('criaturas.destroy', $criatura->id) }}" method="POST" style="display:inline" onsubmit="return confirm('Tem certeza que deseja excluir esta criatura?');">@csrf @method('DELETE') <button type="submit" class="btn-acao btn-excluir">Excluir</button></form>
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="11" class="empty">
              Nenhuma criatura registrada.
              <a href="{{ route('biblioteca.create', 'criatura') }}" class="empty-link">Criar uma agora</a>
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

</aside>

)
equipamento.painel-form-list.blade.php
(
    <link rel="stylesheet" href="{{ asset('css/formulario/painel_formulario_list.css') }}">

<aside class="panel panel-list">

  <div class="table-wrapper">
    <table class="excel-table">
      <thead>
        <tr>
          <th data-coluna="nome">Nome</th>
          <th data-coluna="categoria">Categoria</th>
          <th data-coluna="raridade">Raridade</th>
          <th data-coluna="nivel_recomendado">Nível Recomendado</th>
          <th class="col-acoes">Ações</th>
        </tr>
      </thead>

      <tbody>
        @forelse($entidades as $equipamento)
          <tr>
            <td data-coluna="nome">{{ $equipamento->nome }}</td>
            <td data-coluna="categoria">{{ $equipamento->categoria }}</td>
            <td data-coluna="raridade">{{ $equipamento->raridade }}</td>
            <td data-coluna="nivel_recomendado">{{ $equipamento->nivel_recomendado }}</td>

            <td class="acoes">
              <div class="acoes-horizontais">
                <a href="{{ route('biblioteca.show', ['tipo' => 'equipamento', 'id' => $equipamento->id]) }}" class="btn-acao btn-mostrar">
                  Visualizar
                </a>

                <a href="{{ route('biblioteca.edit', ['tipo' => 'equipamento', 'id' => $equipamento->id]) }}" class="btn-acao btn-editar">
                  Editar
                </a>

                <form action="{{ route('equipamentos.destroy', $equipamento->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Tem certeza que deseja excluir este equipamento?');">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn-acao btn-excluir">
                    Excluir
                  </button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="5" class="empty">
              Nenhum equipamento registrado. <a href="{{ route('biblioteca.create', 'equipamento') }}" style="color: #3b82f6; text-decoration: underline;">Criar um agora</a>
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</aside>

)
habilidade.painel-form-list.blade.php
(
    <link rel="stylesheet" href="{{ asset('css/formulario/painel_formulario_list.css') }}">

<aside class="panel panel-list">

  <div class="table-wrapper">
    <table class="excel-table">
      <thead>
        <tr>
          <th data-coluna="nome">Nome</th>
          <th data-coluna="tipo">Tipo</th>
          <th data-coluna="classe_usuario">Classe Usuária</th>
          <th data-coluna="nivel_necessario">Nível Necessário</th>
          <th class="col-acoes">Ações</th>
        </tr>
      </thead>

      <tbody>
        @forelse($entidades as $habilidade)
          <tr>
            <td data-coluna="nome">{{ $habilidade->nome }}</td>
            <td data-coluna="tipo">{{ $habilidade->tipo }}</td>
            <td data-coluna="classe_usuario">{{ $habilidade->classe_usuario }}</td>
            <td data-coluna="nivel_necessario">{{ $habilidade->nivel_necessario }}</td>

            <td class="acoes">
              <div class="acoes-horizontais">
                <a href="{{ route('biblioteca.show', ['tipo' => 'habilidade', 'id' => $habilidade->id]) }}" class="btn-acao btn-mostrar">
                  Visualizar
                </a>

                <a href="{{ route('biblioteca.edit', ['tipo' => 'habilidade', 'id' => $habilidade->id]) }}" class="btn-acao btn-editar">
                  Editar
                </a>

                <form action="{{ route('habilidades.destroy', $habilidade->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Tem certeza que deseja excluir esta habilidade?');">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn-acao btn-excluir">
                    Excluir
                  </button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="5" class="empty">
              Nenhuma habilidade registrada. <a href="{{ route('biblioteca.create', 'habilidade') }}" style="color: #3b82f6; text-decoration: underline;">Criar uma agora</a>
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</aside>

)
magia.painel-form-list.blade.php
(
    <link rel="stylesheet" href="{{ asset('css/formulario/painel_formulario_list.css') }}">

<aside class="panel panel-list">

  <div class="table-wrapper">
    <table class="excel-table">
      <thead>
        <tr>
          <th data-coluna="nome">Nome</th>
          <th data-coluna="nivel">Nível</th>
          <th data-coluna="escola">Escola</th>
          <th data-coluna="classe_usuario">Classe Usuária</th>
          <th class="col-acoes">Ações</th>
        </tr>
      </thead>

      <tbody>
        @forelse($entidades as $magia)
          <tr>
            <td data-coluna="nome">{{ $magia->nome }}</td>
            <td data-coluna="nivel">{{ $magia->nivel }}</td>
            <td data-coluna="escola">{{ $magia->escola }}</td>
            <td data-coluna="classe_usuario">{{ $magia->classe_usuario }}</td>

            <td class="acoes">
              <div class="acoes-horizontais">
                <a href="{{ route('biblioteca.show', ['tipo' => 'magia', 'id' => $magia->id]) }}" class="btn-acao btn-mostrar">
                  Visualizar
                </a>

                <a href="{{ route('biblioteca.edit', ['tipo' => 'magia', 'id' => $magia->id]) }}" class="btn-acao btn-editar">
                  Editar
                </a>

                <form action="{{ route('magias.destroy', $magia->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Tem certeza que deseja excluir esta magia?');">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn-acao btn-excluir">
                    Excluir
                  </button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="5" class="empty">
              Nenhuma magia registrada. <a href="{{ route('biblioteca.create', 'magia') }}" style="color: #3b82f6; text-decoration: underline;">Criar uma agora</a>
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</aside>

)
personagem.painel-form-list.blade.php
(
    <link rel="stylesheet" href="{{ asset('css/formulario/painel_formulario_list.css') }}">

<aside class="panel panel-list">

  <div class="table-wrapper">
    <table class="excel-table">
      <thead>
        <tr>
          <th data-coluna="nome">Nome</th>
          <th data-coluna="raca">Raça</th>
          <th data-coluna="classe">Classe</th>
          <th data-coluna="nivel">Nível</th>
          <th class="col-acoes">Ações</th>
        </tr>
      </thead>

      <tbody>
        @forelse($entidades as $personagem)
          <tr>
            <td data-coluna="nome">{{ $personagem->nome }}</td>
            <td data-coluna="raca">{{ $personagem->raca }}</td>
            <td data-coluna="classe">{{ $personagem->classe }}</td>
            <td data-coluna="nivel">{{ $personagem->nivel }}</td>

            <td class="acoes">
              <div class="acoes-horizontais">
                <a href="{{ route('biblioteca.show', ['tipo' => 'personagem', 'id' => $personagem->id]) }}" class="btn-acao btn-mostrar">
                  Visualizar
                </a>

                <a href="{{ route('biblioteca.edit', ['tipo' => 'personagem', 'id' => $personagem->id]) }}" class="btn-acao btn-editar">
                  Editar
                </a>

                <form action="{{ route('personagems.destroy', $personagem->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Tem certeza que deseja excluir este personagem?');">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn-acao btn-excluir">
                    Excluir
                  </button>
                </form>
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="5" class="empty">
              Nenhum personagem registrado. <a href="{{ route('biblioteca.create', 'personagem') }}" style="color: #3b82f6; text-decoration: underline;">Criar um agora</a>
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</aside>

)
pagina de form list.index.blade.php
(
    @extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/formulario/layout_mestre_formulario_list.css') }}">

<div class="biblioteca-wrapper">

    {{-- PAINEL ESQUERDO --}}
    @include('sidebar.painel-menu')

    {{-- PAINEL CENTRAL (DINÂMICO) --}}
    @include($painelCentral)

    {{-- PAINEL DIREITO - BESTIÁRIO --}}
    @include('sidebar.painel-bestiario')

</div>
@endsection

)
cenario.painel-form-pdf.blade.php
(
    <link rel="stylesheet" href="{{ asset(path: 'css/formulario/painel_formulario.css') }}">

<aside class="panel panel-form">
  <h3 class="form-title">REGISTRAR CENÁRIO</h3>

  <ul class="form-sections">

    <!-- IDENTIFICAÇÃO -->
    <li class="form-section">
      <h4>Identificação</h4>

      <div class="form-row">
        <label>Nome:</label>
        <input type="text" name="nome" placeholder="Nome do cenário">
      </div>

      <div class="form-row">
        <label>Tipo:</label>
        <input type="text" name="tipo" placeholder="Cidade, Região, Reino, Masmorra">
      </div>

      <div class="form-row">
        <label>Ambientação:</label>
        <input type="text" name="ambientacao" placeholder="Fantasia medieval, futurista, sombria">
      </div>

      <div class="form-row">
        <label>Período Temporal:</label>
        <input type="text" name="periodo_temporal" placeholder="Era antiga, idade das trevas, pós-guerra">
      </div>
    </li>

    <!-- GEOGRAFIA E AMBIENTE -->
    <li class="form-section">
      <h4>Geografia e Ambiente</h4>

      <div class="form-row">
        <label>Descrição Física:</label>
        <textarea name="descricao_fisica" placeholder="Terreno, relevo, paisagens"></textarea>
      </div>

      <div class="form-row">
        <label>Clima:</label>
        <input type="text" name="clima" placeholder="Frio, tropical, árido">
      </div>

      <div class="form-row">
        <label>Recursos Naturais:</label>
        <textarea name="recursos_naturais" placeholder="Minérios, florestas, rios"></textarea>
      </div>

      <div class="form-row">
        <label>Locais Importantes:</label>
        <textarea name="locais_importantes" placeholder="Cidades, ruínas, templos"></textarea>
      </div>
    </li>

    <!-- POPULAÇÃO E CULTURA -->
    <li class="form-section">
      <h4>População e Cultura</h4>

      <div class="form-row">
        <label>Raças e Espécies:</label>
        <textarea name="racas_especies" placeholder="Humanos, elfos, criaturas nativas"></textarea>
      </div>

      <div class="form-row">
        <label>Sociedade:</label>
        <textarea name="sociedade" placeholder="Estrutura social, castas, governo"></textarea>
      </div>

      <div class="form-row">
        <label>Crenças e Religião:</label>
        <textarea name="crencas_religiao" placeholder="Deuses, cultos, dogmas"></textarea>
      </div>

      <div class="form-row">
        <label>Línguas e Costumes:</label>
        <textarea name="linguas_costumes" placeholder="Idiomas falados e tradições"></textarea>
      </div>
    </li>

    <!-- HISTÓRIA E POLÍTICA -->
    <li class="form-section">
      <h4>História e Política</h4>

      <div class="form-row">
        <label>Eventos Importantes:</label>
        <textarea name="eventos_importantes" placeholder="Guerras, catástrofes, descobertas"></textarea>
      </div>

      <div class="form-row">
        <label>Conflitos Atuais:</label>
        <textarea name="conflitos_atuais" placeholder="Guerras, rebeliões, crises"></textarea>
      </div>

      <div class="form-row">
        <label>Líderes e Personagens:</label>
        <textarea name="lideres_personagens" placeholder="Reis, líderes, NPCs chave"></textarea>
      </div>

      <div class="form-row">
        <label>Alianças e Inimizades:</label>
        <textarea name="aliancas_inimizades" placeholder="Reinos aliados ou inimigos"></textarea>
      </div>
    </li>

    <!-- MAGIA E TECNOLOGIA -->
    <li class="form-section">
      <h4>Magia e Tecnologia</h4>

      <div class="form-row">
        <label>Nível Tecnológico:</label>
        <input type="text" name="nivel_tecnologico" placeholder="Primitivo, medieval, avançado">
      </div>

      <div class="form-row">
        <label>Presença de Magia:</label>
        <input type="text" name="presenca_magia" placeholder="Alta, média, rara, proibida">
      </div>

      <div class="form-row">
        <label>Instituições Mágicas / Científicas:</label>
        <textarea name="instituicoes_magicas_cientificas"></textarea>
      </div>
    </li>

    <!-- AMEAÇAS E DESAFIOS -->
    <li class="form-section">
      <h4>Ameaças e Desafios</h4>

      <div class="form-row">
        <label>Inimigos Comuns:</label>
        <textarea name="inimigos_comuns"></textarea>
      </div>

      <div class="form-row">
        <label>Perigos Naturais:</label>
        <textarea name="perigos_naturais"></textarea>
      </div>

      <div class="form-row">
        <label>Conflitos Internos:</label>
        <textarea name="conflitos_internos"></textarea>
      </div>

      <div class="form-row">
        <label>Mistérios e Segredos:</label>
        <textarea name="misterios_segredos"></textarea>
      </div>
    </li>

    <!-- EXPLORAÇÃO E INTERAÇÃO -->
    <li class="form-section">
      <h4>Exploração e Interação</h4>

      <div class="form-row">
        <label>Locais para Aventuras:</label>
        <textarea name="locais_aventuras"></textarea>
      </div>

      <div class="form-row">
        <label>NPCs Importantes:</label>
        <textarea name="npcs_importantes"></textarea>
      </div>

      <div class="form-row">
        <label>Recursos para Jogadores:</label>
        <textarea name="recursos_jogadores"></textarea>
      </div>

      <div class="form-row">
        <label>Recompensas e Tesouros:</label>
        <textarea name="recompensas_tesouros"></textarea>
      </div>
    </li>

  </ul>
</aside>

)
criatura.painel-form-pdf.blade.php
(
    <link rel="stylesheet" href="{{ asset('css/formulario/painel_formulario.css') }}">

<aside class="panel panel-form">
  <h3 class="form-title">REGISTRAR NOVA CRIATURA</h3>

  <ul class="form-sections">

    <!-- IDENTIFICAÇÃO -->
    <li class="form-section">
      <h4>Identificação</h4>

      <div class="form-row">
        <label>Nome:</label>
        <input type="text" name="nome" placeholder="Nome da criatura (ex: Devorador das Brumas)">
      </div>

      <div class="form-row">
        <label>Tipo:</label>
        <input type="text" name="tipo" placeholder="Tipo geral (ex: Monstro, Humanoide, Aberração)">
      </div>

      <div class="form-row">
        <label>Subtipo:</label>
        <input type="text" name="subtipo" placeholder="Subtipo específico (ex: Demoníaco, Anfíbio)">
      </div>

      <div class="form-row">
        <label>Alinhamento:</label>
        <input type="text" name="alinhamento" placeholder="Ex: Caótico Mau, Neutro, Leal Bom">
      </div>

      <div class="form-row">
        <label>Classe de Desafio:</label>
        <input type="text" name="classe_desafio" placeholder="Nível de desafio (ex: ND 5)">
      </div>

      <div class="form-row">
        <label>Categoria de Perigo:</label>
        <input type="text" name="categoria_perigo" placeholder="Baixo, Médio, Alto, Extremo">
      </div>
    </li>

    <!-- CARACTERÍSTICAS FÍSICAS -->
    <li class="form-section">
      <h4>Características Físicas</h4>

      <div class="form-row">
        <label>Tamanho:</label>
        <input type="text" name="tamanho" placeholder="Pequeno, Médio, Grande, Enorme">
      </div>

      <div class="form-row">
        <label>Velocidade:</label>
        <input type="text" name="velocidade" placeholder="Deslocamento (ex: 9m, voo 18m)">
      </div>

      <div class="form-row">
        <label>Peso e Altura:</label>
        <input type="text" name="peso_altura" placeholder="Ex: 120kg / 2,3m">
      </div>

      <div class="form-row">
        <label>Aparência:</label>
        <textarea name="aparencia" placeholder="Descreva a aparência física da criatura"></textarea>
      </div>

      <div class="form-row">
        <label>Presença Ambiental:</label>
        <textarea name="presenca_ambiental" placeholder="Como o ambiente muda com a presença dela"></textarea>
      </div>

      <div class="form-row">
        <label>Localização Preferida:</label>
        <input type="text" name="localizacao_preferida" placeholder="Onde costuma ser encontrada">
      </div>
    </li>

    <!-- ATRIBUTOS -->
    <li class="form-section">
      <h4>Atributos</h4>

      <div class="atributos-row">
        <div class="atributo"><label>FOR</label><span>=</span><input type="number" name="for"></div>
        <div class="atributo"><label>DES</label><span>=</span><input type="number" name="des"></div>
        <div class="atributo"><label>CON</label><span>=</span><input type="number" name="con"></div>
        <div class="atributo"><label>INT</label><span>=</span><input type="number" name="int"></div>
        <div class="atributo"><label>SAB</label><span>=</span><input type="number" name="sab"></div>
        <div class="atributo"><label>CAR</label><span>=</span><input type="number" name="car"></div>
      </div>
    </li>

    <!-- MECÂNICAS GERAIS -->
    <li class="form-section">
      <h4>Mecânicas Gerais</h4>

      <div class="form-row">
        <label>Iniciativa:</label>
        <input type="text" name="iniciativa" placeholder="Modificador de iniciativa (ex: +3)">
      </div>

      <div class="form-row">
        <label>Sentidos:</label>
        <textarea name="sentidos" placeholder="Visão no escuro, tremorsense, percepção às cegas"></textarea>
      </div>

      <div class="form-row">
        <label>Percepção Passiva:</label>
        <input type="text" name="percepcao_passiva" placeholder="Valor de percepção passiva">
      </div>

      <div class="form-row">
        <label>Idiomas:</label>
        <input type="text" name="idiomas" placeholder="Idiomas que compreende ou fala">
      </div>

      <div class="form-row">
        <label>Forma de Comunicação:</label>
        <textarea name="forma_comunicacao" placeholder="Fala, telepatia, gestos, sinais"></textarea>
      </div>
    </li>

    <!-- RESISTÊNCIAS -->
    <li class="form-section">
      <h4>Resistências</h4>

      <div class="form-row">
        <label>Resistências:</label>
        <textarea name="resistencias" placeholder="Tipos de dano reduzidos"></textarea>
      </div>

      <div class="form-row">
        <label>Imunidades:</label>
        <textarea name="imunidades" placeholder="Danos ou condições ignoradas"></textarea>
      </div>

      <div class="form-row">
        <label>Vulnerabilidades:</label>
        <textarea name="vulnerabilidades" placeholder="Danos que causam efeito ampliado"></textarea>
      </div>

      <div class="form-row">
        <label>Testes de Resistência:</label>
        <input type="text" name="testes_resistencia" placeholder="Ex: FOR +5, CON +4">
      </div>

      <div class="form-row">
        <label>Perícias:</label>
        <textarea name="pericias" placeholder="Ex: Furtividade +6, Percepção +4"></textarea>
      </div>
    </li>

    <!-- COMPORTAMENTO E LORE -->
    <li class="form-section">
      <h4>Comportamento e Lore</h4>

      <div class="form-row">
        <label>Origem:</label>
        <textarea name="origem" placeholder="Defina de onde vem a criatura (criação arcana, evolução natural, plano externo...)"></textarea>
      </div>

      <div class="form-row">
        <label>Motivações:</label>
        <textarea name="motivacoes" placeholder="O que move a criatura? Sobrevivência, dominação, vingança..."></textarea>
      </div>

      <div class="form-row">
        <label>Hábito Social:</label>
        <textarea name="habito_social" placeholder="Solitária, em bandos, hierarquia rígida"></textarea>
      </div>

      <div class="form-row">
        <label>Impacto no Mundo:</label>
        <textarea name="impacto_mundo" placeholder="Como a existência dela afeta o cenário"></textarea>
      </div>
    </li>

    <!-- AÇÕES -->
    <li class="form-section">
      <h4>Ações</h4>

      <div class="form-row">
        <label>Ataques Comuns:</label>
        <textarea name="ataques_comuns" placeholder="Descreva os ataques básicos da criatura.
Ex: Mordida. +6 para acertar, alcance 1,5 m, 1 alvo. Dano: 2d6 + 4 perfurante."></textarea>
      </div>

      <div class="form-row">
        <label>Ações Especiais:</label>
        <textarea name="acoes_especiais" placeholder="Habilidades especiais que não são ataques comuns.
Ex: Uivo Aterrador (Recarga 5–6): criaturas a até 9m fazem teste de SAB CD 13 ou ficam amedrontadas."></textarea>
      </div>

      <div class="form-row">
        <label>Ações Lendárias:</label>
        <textarea name="acoes_lendarias" placeholder="Ações usadas fora do turno normal (se aplicável).
Ex: Movimento Sombrio: move-se até metade do deslocamento sem provocar ataques de oportunidade."></textarea>
      </div>
    </li>

    <!-- LORE -->
    <li class="form-section">
      <h4>Comportamento e Lore</h4>

      <div class="form-row">
        <label>Origem:</label>
        <textarea name="origem" placeholder="Defina de onde vem a criatura.
Ex: Criada por rituais druidas antigos para proteger florestas corrompidas."></textarea>
      </div>

      <div class="form-row">
        <label>Motivações:</label>
        <textarea name="motivacoes" placeholder="O que impulsiona suas ações?
Ex: Defender seu território, caçar por instinto ou servir a um mestre sombrio."></textarea>
      </div>

      <div class="form-row">
        <label>Hábito Social:</label>
        <textarea name="habito_social" placeholder="Como a criatura se comporta socialmente.
Ex: Solitária, vive em bandos, segue uma hierarquia alfa."></textarea>
      </div>

      <div class="form-row">
        <label>Impacto no Mundo:</label>
        <textarea name="impacto_mundo" placeholder="Consequências da existência da criatura no cenário.
Ex: Vilas abandonadas, rotas comerciais bloqueadas, lendas de terror locais."></textarea>
      </div>
    </li>

    <!-- RECOMPENSAS -->
    <li class="form-section">
      <h4>Recompensas</h4>

      <div class="form-row">
        <label>Tesouro:</label>
        <textarea name="tesouro" placeholder="Itens, ouro ou artefatos obtidos ao derrotar a criatura.
Ex: 120 PO, presas encantadas, amuleto antigo."></textarea>
      </div>

      <div class="form-row">
        <label>Conhecimento Obtido:</label>
        <textarea name="conhecimento_obtido" placeholder="Informações valiosas descobertas.
Ex: Fraqueza a fogo, localização do covil, rituais antigos."></textarea>
      </div>

      <div class="form-row">
        <label>Benefícios Temporários:</label>
        <textarea name="beneficios_temporarios" placeholder="Bônus concedidos aos jogadores.
Ex: Vantagem em testes de SAB por 24h, resistência a frio temporária."></textarea>
      </div>
    </li>

    <!-- NOTAS -->
    <li class="form-section">
      <h4>Notas Finais</h4>

      <div class="form-row">
        <label>Notas Opcionais:</label>
        <textarea name="notas_opcionais" placeholder="Observações gerais do mestre.
Ex: Pode fugir se ficar com menos de 30% de PV."></textarea>
      </div>

      <div class="form-row">
        <label>Evolução:</label>
        <textarea name="evolucao" placeholder="Possíveis variações ou evolução da criatura.
Ex: Após consumir magia suficiente, torna-se uma versão CR 5."></textarea>
      </div>

      <div class="form-row">
        <label>Impacto no Ambiente:</label>
        <textarea name="impacto_ambiente" placeholder="Efeitos físicos ou mágicos no local.
Ex: Vegetação morta, névoa constante, distorções mágicas."></textarea>
      </div>
    </li>

  </ul>
</aside>
)
equipamento.painel-form-pdf.blade.php
(
    <link rel="stylesheet" href="{{ asset('css/formulario/painel_formulario.css') }}">

<aside class="panel panel-form">
  <h3 class="form-title">REGISTRAR NOVO EQUIPAMENTO</h3>

  <ul class="form-sections">

    <!-- IDENTIFICAÇÃO -->
    <li class="form-section">
      <h4>Identificação</h4>

      <div class="form-row">
        <label>Nome:</label>
        <input type="text" name="nome" required placeholder="Ex: Espada da Lua Negra">
      </div>

      <div class="form-row">
        <label>Categoria:</label>
        <input type="text" name="categoria" placeholder="Arma, Armadura, Acessório">
      </div>

      <div class="form-row">
        <label>Tipo de Uso:</label>
        <input type="text" name="tipo_uso" placeholder="Uma mão, Duas mãos, Vestível">
      </div>

      <div class="form-row">
        <label>Classe Necessária:</label>
        <input type="text" name="classe_necessaria" placeholder="Guerreiro, Mago, Livre">
      </div>

      <div class="form-row">
        <label>Raridade:</label>
        <input type="text" name="raridade" placeholder="Comum, Raro, Épico, Lendário">
      </div>

      <div class="form-row">
        <label>Nível Recomendado:</label>
        <input type="number" name="nivel_recomendado" placeholder="Ex: 5">
      </div>

      <div class="form-row">
        <label>Tier de Campanha:</label>
        <input type="text" name="tier_campanha" placeholder="Inicial, Médio, Avançado, Final">
      </div>
    </li>

    <!-- REQUISITOS E ATRIBUTOS -->
    <li class="form-section">
      <h4>Requisitos e Atributos</h4>

      <div class="form-row">
        <label>Requisitos:</label>
        <textarea name="requisitos" placeholder="Atributos, nível, feitos ou eventos narrativos"></textarea>
      </div>

      <div class="form-row">
        <label>Bônus:</label>
        <textarea name="bonus" placeholder="Sempre descreva condição, limite ou contexto"></textarea>
      </div>

      <div class="form-row">
        <label>Condição para Ativar Bônus:</label>
        <textarea name="condicao_bonus" placeholder="Ex: Somente à noite, quando ferido, contra mortos-vivos"></textarea>
      </div>

      <div class="form-row">
        <label>Limite de Uso do Bônus:</label>
        <input type="text" name="limite_bonus" placeholder="Ex: 1x por turno, 3x por descanso">
      </div>

      <div class="form-row">
        <label>Peso:</label>
        <input type="number" step="0.1" name="peso" placeholder="Ex: 3.5">
      </div>
    </li>

    <!-- ESTADO DO ITEM -->
    <li class="form-section">
      <h4>Estado do Item</h4>

      <div class="form-row">
        <label>Estado Atual:</label>
        <input type="text" name="estado_item" placeholder="Intacto, Danificado, Instável, Selado">
      </div>

      <div class="form-row">
        <label>Durabilidade Máxima:</label>
        <input type="number" name="durabilidade_max" placeholder="Ex: 40">
      </div>

      <div class="form-row">
        <label>Durabilidade Atual:</label>
        <input type="number" name="durabilidade_atual" placeholder="Ex: 32">
      </div>

      <div class="form-row">
        <label>Consequência ao Quebrar:</label>
        <textarea name="consequencia_quebra" placeholder="Perde poderes, explode, corrompe o portador"></textarea>
      </div>
    </li>

    <!-- HABILIDADES -->
    <li class="form-section">
      <h4>Habilidades</h4>

      <div class="form-row">
        <label>Habilidades Passivas:</label>
        <textarea name="habilidades_passivas"></textarea>
      </div>

      <div class="form-row">
        <label>Habilidades Ativas:</label>
        <textarea name="habilidades_ativas"></textarea>
      </div>

      <div class="form-row">
        <label>Custo de Ativação:</label>
        <textarea name="custo_ativacao" placeholder="Mana, vida, exaustão, sacrifício"></textarea>
      </div>

      <div class="form-row">
        <label>Recarga / Limite:</label>
        <input type="text" name="recarga" placeholder="Ex: 1x por descanso longo">
      </div>

      <div class="form-row">
        <label>Ação em Combate:</label>
        <input type="text" name="acao_combate" placeholder="Ação, Ação Bônus ou Reação">
      </div>

      <div class="form-row">
        <label>Afinidade Elemental:</label>
        <input type="text" name="afinidade_elemental">
      </div>

      <div class="form-row">
        <label>Encantamentos:</label>
        <textarea name="encantamentos"></textarea>
      </div>
    </li>

    <!-- RISCO E CUSTO NARRATIVO -->
    <li class="form-section">
      <h4>Riscos e Custos</h4>

      <div class="form-row">
        <label>Efeitos Colaterais:</label>
        <textarea name="efeitos_colaterais" placeholder="Corrupção, dor, instabilidade"></textarea>
      </div>

      <div class="form-row">
        <label>Atenção Indesejada:</label>
        <textarea name="atencao_indesejada" placeholder="Cultos, entidades, caçadores"></textarea>
      </div>

      <div class="form-row">
        <label>Preço Narrativo:</label>
        <textarea name="preco_narrativo" placeholder="O que o portador perde ao usar este item?"></textarea>
      </div>
    </li>

    <!-- INTERAÇÃO COM O PERSONAGEM -->
    <li class="form-section">
      <h4>Vínculo com o Portador</h4>

      <div class="form-row">
        <label>O Item Escolhe o Portador?</label>
        <input type="text" name="escolha_portador" placeholder="Sim, Não, Parcialmente">
      </div>

      <div class="form-row">
        <label>Reação a Emoções ou Ações:</label>
        <textarea name="reacao_emocional" placeholder="Fica mais forte com ódio, enfraquece com medo"></textarea>
      </div>

      <div class="form-row">
        <label>Progressão com o Personagem:</label>
        <textarea name="progressao" placeholder="Desbloqueia poderes conforme escolhas"></textarea>
      </div>
    </li>

    <!-- HISTÓRIA E ORIGEM -->
    <li class="form-section">
      <h4>História e Origem</h4>

      <div class="form-row">
        <label>História:</label>
        <textarea name="historia"></textarea>
      </div>

      <div class="form-row">
        <label>Local de Origem:</label>
        <input type="text" name="local_origem">
      </div>

      <div class="form-row">
        <label>Curiosidades:</label>
        <textarea name="curiosidades"></textarea>
      </div>

      <div class="form-row">
        <label>Conexões:</label>
        <textarea name="conexoes"></textarea>
      </div>
    </li>

    <!-- ECONOMIA E EVOLUÇÃO -->
    <li class="form-section">
      <h4>Economia e Evolução</h4>

      <div class="form-row">
        <label>Preço:</label>
        <input type="number" name="preco">
      </div>

      <div class="form-row">
        <label>Restrição de Uso:</label>
        <textarea name="restricao_uso"></textarea>
      </div>

      <div class="form-row">
        <label>Evoluções:</label>
        <textarea name="evolucoes" placeholder="Gatilhos, limites e consequências"></textarea>
      </div>
    </li>

  </ul>
</aside>

)
habilidade.painel-form-pdf.blade.php
(
    <link rel="stylesheet" href="{{ asset('css/formulario/painel_formulario.css') }}">

<aside class="panel panel-form">
  <h3 class="form-title">REGISTRAR HABILIDADE</h3>

  <ul class="form-sections">

      <!-- IDENTIFICAÇÃO -->
      <li class="form-section">
        <h4>Identificação</h4>

        <div class="form-row">
          <label>Nome:</label>
          <input type="text" name="nome" placeholder="Nome da habilidade" required>
        </div>

        <div class="form-row">
          <label>Tipo:</label>
          <input type="text" name="tipo" placeholder="Passiva, Ativa, Mágica...">
        </div>

        <div class="form-row">
          <label>Classe Usuário:</label>
          <input type="text" name="classe_usuario" placeholder="Guerreiro, Mago...">
        </div>

        <div class="form-row">
          <label>Nível Necessário:</label>
          <input type="number" name="nivel_necessario" min="0">
        </div>
      </li>

      <!-- EFEITOS -->
      <li class="form-section">
        <h4>Efeitos</h4>

        <div class="form-row">
          <label>Descrição:</label>
          <textarea name="descricao" placeholder="Descrição completa da habilidade" required></textarea>
        </div>

        <div class="form-row">
          <label>Dano ou Benefício:</label>
          <input type="text" name="dano_beneficio" placeholder="Ex: 2d6, +5 CA, Cura 10">
        </div>

        <div class="form-row">
          <label>Área de Ação:</label>
          <input type="text" name="area_acao" placeholder="Alvo único, cone, área...">
        </div>

        <div class="form-row">
          <label>Duração:</label>
          <input type="text" name="duracao" placeholder="Instantâneo, 1 turno, 1 minuto...">
        </div>
      </li>

      <!-- DETALHES AVANÇADOS -->
      <li class="form-section">
        <h4>Detalhes Avançados</h4>

        <div class="form-row">
          <label>Condições de Ativação:</label>
          <textarea name="condicoes_ativacao" placeholder="Requisitos para ativar a habilidade"></textarea>
        </div>

        <div class="form-row">
          <label>Interações:</label>
          <textarea name="interacoes" placeholder="Combos, sinergias, reações"></textarea>
        </div>

        <div class="form-row">
          <label>Aprimoramentos:</label>
          <textarea name="aprimoramentos" placeholder="Evoluções em níveis mais altos"></textarea>
        </div>

        <div class="form-row">
          <label>Restrições:</label>
          <textarea name="restricoes" placeholder="Limitações de uso"></textarea>
        </div>
      </li>

      <!-- RISCOS E CONSEQUÊNCIAS -->
      <li class="form-section">
        <h4>Riscos e Consequências</h4>

        <div class="form-row">
          <label>Custo Adicional:</label>
          <input type="text" name="custo_adicional" placeholder="Mana, vida, exaustão...">
        </div>

        <div class="form-row">
          <label>Falha:</label>
          <textarea name="falha" placeholder="O que acontece em caso de falha"></textarea>
        </div>

        <div class="form-row">
          <label>Contraindicações:</label>
          <textarea name="contraindicacoes" placeholder="Situações onde não pode ser usada"></textarea>
        </div>
      </li>

    </ul>
  </form>
</aside>

)
magia.painel-form-pdf.blade.php
(
    <link rel="stylesheet" href="{{ asset('css/formulario/painel_formulario.css') }}">

<aside class="panel panel-form">
  <h3 class="form-title">REGISTRAR MAGIA</h3>

  <ul class="form-sections">

    <!-- IDENTIFICAÇÃO -->
    <li class="form-section">
      <h4>Identificação</h4>

      <div class="form-row">
        <label>Nome da Magia:</label>
        <input type="text" name="nome" required>
      </div>

      <div class="form-row">
        <label>Escola:</label>
        <input type="text" name="escola" placeholder="Evocação, Ilusão, Necromancia...">
      </div>

      <div class="form-row">
        <label>Nível:</label>
        <input type="number" name="nivel" min="0" max="9">
      </div>

      <div class="form-row">
        <label>Classe Usuária:</label>
        <input type="text" name="classe_usuario">
      </div>

      <div class="form-row">
        <label>Origem da Magia:</label>
        <select name="origem_magia">
          <option>Arcana</option>
          <option>Divina</option>
          <option>Natural</option>
          <option>Antiga</option>
          <option>Proibida</option>
          <option>Caótica</option>
        </select>
      </div>

      <div class="form-row">
        <label>Escala Narrativa:</label>
        <select name="escala_magia">
          <option>Comum</option>
          <option>Rara</option>
          <option>Proibida</option>
          <option>Perdida</option>
          <option>Lendária</option>
        </select>
      </div>
    </li>

    <!-- CONJURAÇÃO -->
    <li class="form-section">
      <h4>Conjuração</h4>

      <div class="form-row">
        <label>Ação Necessária:</label>
        <select name="acao_conjuracao">
          <option>Ação</option>
          <option>Ação Bônus</option>
          <option>Reação</option>
          <option>Conjuração Prolongada</option>
        </select>
      </div>

      <div class="form-row">
        <label>Custo de Conjuração:</label>
        <input type="text" name="custo_conjuracao" placeholder="Mana, PV, fadiga, corrupção">
      </div>

      <div class="form-row">
        <label>Ritual:</label>
        <select name="ritual">
          <option value="0">Não</option>
          <option value="1">Sim</option>
        </select>
      </div>
    </li>

    <!-- COMPONENTES -->
    <li class="form-section">
      <h4>Componentes</h4>

      <div class="form-row">
        <label>Verbal:</label>
        <select name="verbal">
          <option>Não</option>
          <option>Sim</option>
        </select>
      </div>

      <div class="form-row">
        <label>Somático:</label>
        <select name="somatico">
          <option>Não</option>
          <option>Sim</option>
        </select>
      </div>

      <div class="form-row">
        <label>Material:</label>
        <textarea name="material" placeholder="Descrever material, raridade e se é consumido"></textarea>
      </div>
    </li>

    <!-- EFEITOS -->
    <li class="form-section">
      <h4>Efeitos</h4>

      <div class="form-row">
        <label>Alvo:</label>
        <input type="text" name="alvo">
      </div>

      <div class="form-row">
        <label>Área de Efeito:</label>
        <input type="text" name="area_efeito">
      </div>

      <div class="form-row">
        <label>Duração:</label>
        <input type="text" name="duracao">
      </div>

      <div class="form-row">
        <label>Tipo de Dano / Efeito:</label>
        <input type="text" name="tipo_efeito" placeholder="Fogo, Psíquico, Medo, Controle...">
      </div>

      <div class="form-row">
        <label>Efeito Principal:</label>
        <textarea name="efeito_principal" placeholder="Descrever o efeito base da magia"></textarea>
      </div>
    </li>

    <!-- RESISTÊNCIA E LIMITES -->
    <li class="form-section">
      <h4>Resistências e Limites</h4>

      <div class="form-row">
        <label>Resistência / Teste:</label>
        <textarea name="resistencia"></textarea>
      </div>

      <div class="form-row">
        <label>Limites de Uso:</label>
        <textarea name="limites_uso" placeholder="Por descanso, por cena, por alvo..."></textarea>
      </div>

      <div class="form-row">
        <label>Interrupções:</label>
        <textarea name="interrupcoes" placeholder="O que cancela ou falha parcialmente"></textarea>
      </div>
    </li>

    <!-- RISCOS E CONSEQUÊNCIAS -->
    <li class="form-section">
      <h4>Riscos e Consequências</h4>

      <div class="form-row">
        <label>Falha Crítica:</label>
        <textarea name="falha_critica"></textarea>
      </div>

      <div class="form-row">
        <label>Custo Narrativo:</label>
        <textarea name="custo_narrativo" placeholder="Atenção indesejada, corrupção, marcas..."></textarea>
      </div>

      <div class="form-row">
        <label>Rastro Mágico:</label>
        <textarea name="rastro_magico" placeholder="Detectável? Por quem? Por quanto tempo?"></textarea>
      </div>
    </li>

    <!-- PROGRESSÃO -->
    <li class="form-section">
      <h4>Evolução e Vínculo</h4>

      <div class="form-row">
        <label>Aprimoramento:</label>
        <textarea name="aprimoramento"></textarea>
      </div>

      <div class="form-row">
        <label>Vínculo com o Conjurador:</label>
        <textarea name="vinculo" placeholder="Mudanças no usuário ao longo do tempo"></textarea>
      </div>

      <div class="form-row">
        <label>Variações Regionais:</label>
        <textarea name="variacoes_regionais"></textarea>
      </div>
    </li>

  </ul>
</aside>

)
personagem.painel-form-pdf.blade.php
(
  <link rel="stylesheet" href="{{ asset('css/formulario/painel_formulario.css') }}">

<aside class="panel panel-form">
  <h3 class="form-title">REGISTRAR PERSONAGEM</h3>

  <ul class="form-sections">

    <!-- IDENTIFICAÇÃO -->
    <li class="form-section">
      <h4>Identificação</h4>

      <div class="form-row">
        <label>Nome:</label>
        <input type="text" name="nome" required>
      </div>

      <div class="form-row">
        <label>Raça:</label>
        <input type="text" name="raca">
      </div>

      <div class="form-row">
        <label>Classe:</label>
        <input type="text" name="classe">
      </div>

      <div class="form-row">
        <label>Subclasse / Arquétipo:</label>
        <input type="text" name="subclasse">
      </div>

      <div class="form-row">
        <label>Nível:</label>
        <input type="number" name="nivel">
      </div>

      <div class="form-row">
        <label>Experiência / Marco:</label>
        <input type="text" name="experiencia">
      </div>

      <div class="form-row">
        <label>Atributo Principal da Classe:</label>
        <input type="text" name="atributo_principal">
      </div>

      <div class="form-row">
        <label>Bônus de Proficiência:</label>
        <input type="number" name="bonus_proficiencia">
      </div>

      <div class="form-row">
        <label>Alinhamento:</label>
        <input type="text" name="alinhamento">
      </div>

      <div class="form-row">
        <label>Origem Cultural / Região:</label>
        <input type="text" name="origem_cultural">
      </div>

      <div class="form-row">
        <label>Título ou Reputação:</label>
        <input type="text" name="titulo_reputacao">
      </div>

      <div class="form-row">
        <label>Idade:</label>
        <input type="number" name="idade">
      </div>

      <div class="form-row">
        <label>Gênero:</label>
        <input type="text" name="genero">
      </div>

      <div class="form-row">
        <label>Altura:</label>
        <input type="text" name="altura">
      </div>

      <div class="form-row">
        <label>Peso:</label>
        <input type="text" name="peso">
      </div>

      <div class="form-row">
        <label>Aparência:</label>
        <textarea name="aparencia"></textarea>
      </div>
    </li>

    <!-- ATRIBUTOS -->
    <li class="form-section">
      <h4>Atributos</h4>

      <div class="atributos-row">
        <div class="atributo"><label>FOR</label><span>=</span><input type="number" name="forca"></div>
        <div class="atributo"><label>DES</label><span>=</span><input type="number" name="destreza"></div>
        <div class="atributo"><label>CON</label><span>=</span><input type="number" name="constituicao"></div>
        <div class="atributo"><label>INT</label><span>=</span><input type="number" name="inteligencia"></div>
        <div class="atributo"><label>SAB</label><span>=</span><input type="number" name="sabedoria"></div>
        <div class="atributo"><label>CAR</label><span>=</span><input type="number" name="carisma"></div>
      </div>

      <div class="form-row">
        <label>Pontos de Vida Máx:</label>
        <input type="number" name="pontos_vida_max">
      </div>

      <div class="form-row">
        <label>Pontos de Vida Atual:</label>
        <input type="number" name="pontos_vida_atual">
      </div>

      <div class="form-row">
        <label>Classe de Armadura:</label>
        <input type="number" name="classe_armadura">
      </div>

      <div class="form-row">
        <label>Iniciativa:</label>
        <input type="number" name="iniciativa">
      </div>

      <div class="form-row">
        <label>Velocidade:</label>
        <input type="text" name="velocidade">
      </div>

      <div class="form-row">
        <label>Condições Atuais:</label>
        <textarea name="condicoes_atuais" placeholder="Exausto, ferido, amaldiçoado..."></textarea>
      </div>
    </li>

    <!-- HABILIDADES E MAGIAS -->
    <li class="form-section">
      <h4>Habilidades e Magias</h4>

      <div class="form-row">
        <label>Habilidades Passivas:</label>
        <textarea name="habilidades_passivas"></textarea>
      </div>

      <div class="form-row">
        <label>Habilidades Ativas:</label>
        <textarea name="habilidades_ativas"></textarea>
      </div>

      <div class="form-row">
        <label>Magias Conhecidas:</label>
        <textarea name="magias_conhecidas"></textarea>
      </div>

      <div class="form-row">
        <label>Magias Preparadas:</label>
        <textarea name="magias_preparadas"></textarea>
      </div>

      <div class="form-row">
        <label>Slots de Magia:</label>
        <textarea name="slots_magia"></textarea>
      </div>

      <div class="form-row">
        <label>Atributo Conjurador:</label>
        <input type="text" name="atributo_conjurador">
      </div>

      <div class="form-row">
        <label>CD de Magia:</label>
        <input type="number" name="cd_magia">
      </div>

      <div class="form-row">
        <label>Recursos por Descanso:</label>
        <textarea name="recursos_descanso"></textarea>
      </div>

      <div class="form-row">
        <label>Magia / Habilidade Assinatura:</label>
        <textarea name="habilidade_assinatura"></textarea>
      </div>

      <div class="form-row">
        <label>Talentos e Proficiências:</label>
        <textarea name="talentos_proficiências"></textarea>
      </div>
    </li>

    <!-- INVENTÁRIO -->
    <li class="form-section">
      <h4>Inventário</h4>

      <div class="form-row">
        <label>Equipamentos Básicos:</label>
        <textarea name="equipamentos_basicos"></textarea>
      </div>

      <div class="form-row">
        <label>Itens Utilizáveis:</label>
        <textarea name="itens_utilizaveis"></textarea>
      </div>

      <div class="form-row">
        <label>Itens-Chave:</label>
        <textarea name="itens_chave"></textarea>
      </div>

      <div class="form-row">
        <label>Itens Amaldiçoados ou Vinculados:</label>
        <textarea name="itens_maldicao"></textarea>
      </div>

      <div class="form-row">
        <label>Moedas:</label>
        <textarea name="moedas" placeholder="PO, PP, PC..."></textarea>
      </div>

      <div class="form-row">
        <label>Peso Atual / Máximo:</label>
        <input type="text" name="peso_carga">
      </div>

      <div class="form-row">
        <label>Recursos:</label>
        <textarea name="recursos"></textarea>
      </div>
    </li>

    <!-- COMBATE -->
    <li class="form-section">
      <h4>Combate</h4>

      <div class="form-row">
        <label>Ação Principal:</label>
        <textarea name="acao_principal"></textarea>
      </div>

      <div class="form-row">
        <label>Ação Bônus:</label>
        <textarea name="acao_bonus"></textarea>
      </div>

      <div class="form-row">
        <label>Reação:</label>
        <textarea name="reacao"></textarea>
      </div>

      <div class="form-row">
        <label>Ataques e Magias:</label>
        <textarea name="ataques_magias"></textarea>
      </div>

      <div class="form-row">
        <label>Tipos de Dano:</label>
        <input type="text" name="tipos_dano">
      </div>

      <div class="form-row">
        <label>Resistências:</label>
        <textarea name="resistencias"></textarea>
      </div>

      <div class="form-row">
        <label>Fraquezas:</label>
        <textarea name="fraquezas"></textarea>
      </div>

      <div class="form-row">
        <label>Testes de Resistência:</label>
        <textarea name="testes_resistencia"></textarea>
      </div>
    </li>

    <!-- PERSONALIDADE E PSICOLOGIA -->
    <li class="form-section">
      <h4>Personalidade e Psicologia</h4>

      <div class="form-row">
        <label>Motivações:</label>
        <textarea name="motivacoes"></textarea>
      </div>

      <div class="form-row">
        <label>Objetivo de Curto Prazo:</label>
        <textarea name="objetivo_curto"></textarea>
      </div>

      <div class="form-row">
        <label>Objetivo de Longo Prazo:</label>
        <textarea name="objetivo_longo"></textarea>
      </div>

      <div class="form-row">
        <label>Crença Limitante:</label>
        <textarea name="crenca_limitante"></textarea>
      </div>

      <div class="form-row">
        <label>Linha Moral (não cruza):</label>
        <textarea name="linha_moral"></textarea>
      </div>

      <div class="form-row">
        <label>Medos e Fraquezas:</label>
        <textarea name="medos_fraquezas"></textarea>
      </div>

      <div class="form-row">
        <label>Traços de Personalidade:</label>
        <textarea name="traços_personalidade"></textarea>
      </div>

      <div class="form-row">
        <label>Ideais:</label>
        <textarea name="ideais"></textarea>
      </div>

      <div class="form-row">
        <label>Vínculos:</label>
        <textarea name="vinculos"></textarea>
      </div>

      <div class="form-row">
        <label>Defeitos:</label>
        <textarea name="defeitos"></textarea>
      </div>
    </li>

    <!-- HISTÓRIA -->
    <li class="form-section">
      <h4>História</h4>

      <div class="form-row">
        <label>Background:</label>
        <textarea name="background"></textarea>
      </div>

      <div class="form-row">
        <label>Eventos Marcantes:</label>
        <textarea name="eventos_marcantes"></textarea>
      </div>

      <div class="form-row">
        <label>Conexões:</label>
        <textarea name="conexoes"></textarea>
      </div>

      <div class="form-row">
        <label>Segredos:</label>
        <textarea name="segredos"></textarea>
      </div>
    </li>

    <!-- NOTAS FINAIS -->
    <li class="form-section">
      <h4>Notas Finais</h4>

      <div class="form-row">
        <label>Frases de Efeito:</label>
        <textarea name="frases_efeito"></textarea>
      </div>
    </li>

  </ul>
</aside>
  
)
pagina de form pdf.index.blade.php
(
    @extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/formulario/layout_formulario.css') }}">

<div class="biblioteca-wrapper">

    {{-- PAINEL ESQUERDO --}}
    @include('pagina de form create.sub paineis.painel-menu')

    {{-- PAINEL CENTRAL (DINÂMICO) --}}
    @include($painelCentral)

    {{-- PAINEL DIREITO --}}
    @include('pagina de form create.sub paineis.painel-reference')

</div>
@endsection

)
cenario.painel-form-show.blade.php
(
    <link rel="stylesheet" href="{{ asset('css/formulario/painel_formulario_show.css') }}">

<aside class="panel panel-show">

  <!-- IMAGEM -->
  <div class="show-image-header">
    <div class="show-image-container">
      @if($cenario->imagem_tipo === 'arquivo' && $cenario->imagem_valor)
        <img src="{{ asset('storage/' . $cenario->imagem_valor) }}" alt="{{ $cenario->nome }}">
      @elseif($cenario->imagem_tipo === 'url' && $cenario->imagem_valor)
        <img src="{{ $cenario->imagem_valor }}" alt="{{ $cenario->nome }}">
      @else
        <div class="show-image-placeholder">
          <span>📷 Nenhuma imagem adicionada</span>
        </div>
      @endif
    </div>
  </div>

  <!-- CABEÇALHO -->
  <div class="show-header">
    <h2 class="entity-title">{{ $cenario->nome }}</h2>
    <p class="entity-subtitle">
      {{ $cenario->tipo }} • {{ $cenario->ambientacao }} • {{ $cenario->periodo_temporal }}
    </p>
  </div>

  <!-- CONTEÚDO -->
  <div class="show-content">
    <ul class="show-sections">

      <!-- INFORMAÇÕES BÁSICAS -->
      <li class="show-section highlight">
        <div><strong>Tipo:</strong> {{ $cenario->tipo }}</div>
        <div><strong>Ambientação:</strong> {{ $cenario->ambientacao }}</div>
        <div><strong>Período Temporal:</strong> {{ $cenario->periodo_temporal }}</div>
      </li>

      <!-- GEOGRAFIA -->
      <li class="show-section">
        <h4>Geografia e Ambiente</h4>
        <p class="text-block"><strong>Descrição Física:</strong> {{ $cenario->descricao_fisica }}</p>
        <p><strong>Clima:</strong> {{ $cenario->clima }}</p>
        <p class="text-block"><strong>Recursos Naturais:</strong> {{ $cenario->recursos_naturais }}</p>
        <p class="text-block"><strong>Locais Importantes:</strong> {{ $cenario->locais_importantes }}</p>
      </li>

      <!-- POPULAÇÃO E CULTURA -->
      <li class="show-section lore">
        <h4>População e Cultura</h4>
        <p class="text-block"><strong>Raças e Espécies:</strong> {{ $cenario->racas_especies }}</p>
        <p class="text-block"><strong>Estrutura Social:</strong> {{ $cenario->sociedade }}</p>
        <p class="text-block"><strong>Crenças e Religião:</strong> {{ $cenario->crencas_religiao }}</p>
        <p class="text-block"><strong>Línguas e Costumes:</strong> {{ $cenario->linguas_costumes }}</p>
      </li>

      <!-- HISTÓRIA -->
      <li class="show-section lore">
        <h4>História e Política</h4>
        <p class="text-block"><strong>Eventos Importantes:</strong> {{ $cenario->eventos_importantes }}</p>
        <p class="text-block"><strong>Conflitos Atuais:</strong> {{ $cenario->conflitos_atuais }}</p>
        <p class="text-block"><strong>Líderes e Personagens-Chave:</strong> {{ $cenario->lideres_personagens }}</p>
        <p class="text-block"><strong>Alianças e Inimizades:</strong> {{ $cenario->aliancas_inimizades }}</p>
      </li>

      <!-- MAGIA E TECNOLOGIA -->
      <li class="show-section">
        <h4>Magia e Tecnologia</h4>
        <p><strong>Nível Tecnológico:</strong> {{ $cenario->nivel_tecnologico }}</p>
        <p><strong>Presença de Magia:</strong> {{ $cenario->presenca_magia }}</p>
        <p class="text-block">{{ $cenario->instituicoes_magicas_cientificas }}</p>
      </li>

      <!-- AMEAÇAS -->
      <li class="show-section danger">
        <h4>Ameaças e Desafios</h4>
        <p class="text-block"><strong>Inimigos Comuns:</strong> {{ $cenario->inimigos_comuns }}</p>
        <p class="text-block"><strong>Perigos Naturais:</strong> {{ $cenario->perigos_naturais }}</p>
        <p class="text-block"><strong>Conflitos Internos:</strong> {{ $cenario->conflitos_internos }}</p>
        <p class="text-block"><strong>Mistérios e Segredos:</strong> {{ $cenario->misterios_segredos }}</p>
      </li>

      <!-- EXPLORAÇÃO -->
      <li class="show-section">
        <h4>Exploração e Interação</h4>
        <p class="text-block"><strong>Locais para Aventuras:</strong> {{ $cenario->locais_aventuras }}</p>
        <p class="text-block"><strong>NPCs Importantes:</strong> {{ $cenario->npcs_importantes }}</p>
        <p class="text-block"><strong>Recursos para Jogadores:</strong> {{ $cenario->recursos_jogadores }}</p>
        <p class="text-block"><strong>Recompensas e Tesouros:</strong> {{ $cenario->recompensas_tesouros }}</p>
      </li>

    </ul>
  </div>

</aside>

)
criatura.painel-form-show.blade.php
(
    <link rel="stylesheet" href="{{ asset('css/formulario/painel_formulario_show.css') }}">

<aside class="panel panel-show">

  <!-- IMAGEM -->
  <div class="show-image-header">
    <div class="show-image-container">
      @if($criatura->imagem_tipo === 'arquivo' && $criatura->imagem_valor)
        <img src="{{ asset('storage/' . $criatura->imagem_valor) }}" alt="{{ $criatura->nome }}">
      @elseif($criatura->imagem_tipo === 'url' && $criatura->imagem_valor)
        <img src="{{ $criatura->imagem_valor }}" alt="{{ $criatura->nome }}">
      @else
        <div class="show-image-placeholder">
          <span>📷 Nenhuma imagem adicionada</span>
        </div>
      @endif
    </div>
  </div>

  <!-- CABEÇALHO -->
  <div class="show-header">
    <h2 class="entity-title">{{ $criatura->nome }}</h2>
    <p class="entity-subtitle">
      {{ $criatura->tipo }} • {{ $criatura->subtipo }} • {{ $criatura->alinhamento }}
    </p>
  </div>

  <!-- CONTEÚDO -->
  <div class="show-content">
    <ul class="show-sections">

      <!-- RESUMO DE AMEAÇA -->
      <li class="show-section highlight">
        <div><strong>Classe de Desafio:</strong> {{ $criatura->classe_desafio }}</div>
        <div><strong>Categoria de Perigo:</strong> {{ $criatura->categoria_perigo }}</div>
        <div><strong>Tamanho:</strong> {{ $criatura->tamanho }}</div>
        <div><strong>Velocidade:</strong> {{ $criatura->velocidade }}</div>
      </li>

      <!-- DESCRIÇÃO VISUAL -->
      <li class="show-section">
        <h4>Aparência</h4>
        <p>{{ $criatura->aparencia }}</p>

        <h4>Presença Ambiental</h4>
        <p>{{ $criatura->presenca_ambiental }}</p>

        <p><strong>Habitat:</strong> {{ $criatura->localizacao_preferida }}</p>
      </li>

      <!-- ATRIBUTOS -->
      <li class="show-section">
        <h4>Atributos</h4>
        <div class="atributos-grid">
          <span>FOR {{ $criatura->for }}</span>
          <span>DES {{ $criatura->des }}</span>
          <span>CON {{ $criatura->con }}</span>
          <span>INT {{ $criatura->int }}</span>
          <span>SAB {{ $criatura->sab }}</span>
          <span>CAR {{ $criatura->car }}</span>
        </div>
      </li>

      <!-- MECÂNICAS -->
      <li class="show-section">
        <h4>Mecânicas Gerais</h4>
        <p><strong>Iniciativa:</strong> {{ $criatura->iniciativa }}</p>
        <p><strong>Sentidos:</strong> {{ $criatura->sentidos }}</p>
        <p><strong>Percepção Passiva:</strong> {{ $criatura->percepcao_passiva }}</p>
        <p><strong>Idiomas:</strong> {{ $criatura->idiomas }}</p>
        <p><strong>Comunicação:</strong> {{ $criatura->forma_comunicacao }}</p>
      </li>

      <!-- DEFESAS -->
      <li class="show-section danger">
        <h4>Defesas e Fraquezas</h4>
        <p><strong>Resistências:</strong> {{ $criatura->resistencias }}</p>
        <p><strong>Imunidades:</strong> {{ $criatura->imunidades }}</p>
        <p><strong>Vulnerabilidades:</strong> {{ $criatura->vulnerabilidades }}</p>
        <p><strong>Testes de Resistência:</strong> {{ $criatura->testes_resistencia }}</p>
        <p><strong>Perícias:</strong> {{ $criatura->pericias }}</p>
      </li>

      <!-- AÇÕES -->
      <li class="show-section combat">
        <h4>Ações</h4>

        <h5>Ataques Comuns</h5>
        <p class="text-block">{{ $criatura->ataques_comuns }}</p>

        <h5>Ações Especiais</h5>
        <p class="text-block">{{ $criatura->acoes_especiais }}</p>

        @if($criatura->acoes_lendarias)
          <h5>Ações Lendárias</h5>
          <p class="text-block">{{ $criatura->acoes_lendarias }}</p>
        @endif
      </li>

      <!-- LORE -->
      <li class="show-section lore">
        <h4>Lore & Comportamento</h4>

        <p><strong>Origem:</strong><br>{{ $criatura->origem }}</p>
        <p><strong>Motivações:</strong><br>{{ $criatura->motivacoes }}</p>
        <p><strong>Hábito Social:</strong><br>{{ $criatura->habito_social }}</p>
        <p><strong>Impacto no Mundo:</strong><br>{{ $criatura->impacto_mundo }}</p>
      </li>

      <!-- RECOMPENSAS -->
      <li class="show-section reward">
        <h4>Recompensas</h4>
        <p><strong>Tesouro:</strong><br>{{ $criatura->tesouro }}</p>
        <p><strong>Conhecimento Obtido:</strong><br>{{ $criatura->conhecimento_obtido }}</p>
        <p><strong>Benefícios Temporários:</strong><br>{{ $criatura->beneficios_temporarios }}</p>
      </li>

      <!-- NOTAS DE MESTRE -->
      <li class="show-section notes">
        <h4>Notas do Mestre</h4>
        <p>{{ $criatura->notas_opcionais }}</p>

        <h5>Evolução</h5>
        <p>{{ $criatura->evolucao }}</p>

        <h5>Impacto no Ambiente</h5>
        <p>{{ $criatura->impacto_ambiente }}</p>
      </li>

    </ul>
  </div>

</aside>

)
equipamento.painel-form-show.blade.php
(
    <link rel="stylesheet" href="{{ asset('css/formulario/painel_formulario_show.css') }}">

<aside class="panel panel-show">

  <!-- IMAGEM -->
  <div class="show-image-header">
    <div class="show-image-container">
      @if($equipamento->imagem_tipo === 'arquivo' && $equipamento->imagem_valor)
        <img src="{{ asset('storage/' . $equipamento->imagem_valor) }}" alt="{{ $equipamento->nome }}">
      @elseif($equipamento->imagem_tipo === 'url' && $equipamento->imagem_valor)
        <img src="{{ $equipamento->imagem_valor }}" alt="{{ $equipamento->nome }}">
      @else
        <div class="show-image-placeholder">
          <span>📷 Nenhuma imagem adicionada</span>
        </div>
      @endif
    </div>
  </div>

  <!-- CABEÇALHO -->
  <div class="show-header">
    <h2 class="entity-title">{{ $equipamento->nome }}</h2>
    <p class="entity-subtitle">
      {{ $equipamento->categoria }} • {{ $equipamento->raridade }} • Tier {{ $equipamento->tier_campanha }}
    </p>
  </div>

  <!-- CONTEÚDO -->
  <div class="show-content">
    <ul class="show-sections">

      <!-- INFORMAÇÕES BÁSICAS -->
      <li class="show-section highlight">
        <div><strong>Tipo de Uso:</strong> {{ $equipamento->tipo_uso }}</div>
        <div><strong>Classe Necessária:</strong> {{ $equipamento->classe_necessaria }}</div>
        <div><strong>Nível Recomendado:</strong> {{ $equipamento->nivel_recomendado }}</div>
        <div><strong>Peso:</strong> {{ $equipamento->peso }} kg</div>
      </li>

      <!-- REQUISITOS -->
      <li class="show-section">
        <h4>Requisitos</h4>
        <p class="text-block">{{ $equipamento->requisitos }}</p>
      </li>

      <!-- BÔNUS E BENEFÍCIOS -->
      <li class="show-section">
        <h4>Bônus e Benefícios</h4>
        <p class="text-block">{{ $equipamento->bonus }}</p>

        <h5>Condição de Ativação</h5>
        <p class="text-block">{{ $equipamento->condicao_bonus }}</p>

        <h5>Limite de Uso</h5>
        <p class="text-block">{{ $equipamento->limite_bonus }}</p>
      </li>

      <!-- ESTADO DO ITEM -->
      <li class="show-section">
        <h4>Estado do Item</h4>
        <p><strong>Estado:</strong> {{ $equipamento->estado_item }}</p>
        <p><strong>Durabilidade:</strong> {{ $equipamento->durabilidade_atual }} / {{ $equipamento->durabilidade_max }}</p>
        <p><strong>Consequência ao Quebrar:</strong> {{ $equipamento->consequencia_quebra }}</p>
      </li>

      <!-- HABILIDADES -->
      <li class="show-section">
        <h4>Habilidades</h4>

        <h5>Habilidades Passivas</h5>
        <p class="text-block">{{ $equipamento->habilidades_passivas }}</p>

        <h5>Habilidades Ativas</h5>
        <p class="text-block">{{ $equipamento->habilidades_ativas }}</p>

        <h5>Custo de Ativação</h5>
        <p class="text-block">{{ $equipamento->custo_ativacao }}</p>

        <p><strong>Recarga:</strong> {{ $equipamento->recarga }}</p>
        <p><strong>Ação em Combate:</strong> {{ $equipamento->acao_combate }}</p>
        <p><strong>Afinidade Elemental:</strong> {{ $equipamento->afinidade_elemental }}</p>
      </li>

      <!-- ENCANTAMENTOS -->
      <li class="show-section">
        <h4>Encantamentos</h4>
        <p class="text-block">{{ $equipamento->encantamentos }}</p>
      </li>

      <!-- RISCOS E CUSTOS -->
      <li class="show-section danger">
        <h4>Riscos e Custos Narrativos</h4>
        <p><strong>Efeitos Colaterais:</strong> {{ $equipamento->efeitos_colaterais }}</p>
        <p><strong>Atenção Indesejada:</strong> {{ $equipamento->atencao_indesejada }}</p>
        <p class="text-block"><strong>Preço Narrativo:</strong> {{ $equipamento->preco_narrativo }}</p>
      </li>

      <!-- VÍNCULO COM O PORTADOR -->
      <li class="show-section lore">
        <h4>Vínculo com o Portador</h4>
        <p><strong>O Item Escolhe o Portador:</strong> {{ $equipamento->escolha_portador }}</p>
        <p class="text-block">{{ $equipamento->reacao_emocional }}</p>
        <p><strong>Progressão:</strong> {{ $equipamento->progressao }}</p>
      </li>

      <!-- HISTÓRIA -->
      <li class="show-section lore">
        <h4>História e Origem</h4>
        <p class="text-block">{{ $equipamento->historia }}</p>
        <p><strong>Local de Origem:</strong> {{ $equipamento->local_origem }}</p>
        <p class="text-block"><strong>Curiosidades:</strong> {{ $equipamento->curiosidades }}</p>
        <p class="text-block"><strong>Conexões:</strong> {{ $equipamento->conexoes }}</p>
      </li>

      <!-- ECONOMIA -->
      <li class="show-section">
        <h4>Economia e Evolução</h4>
        <p><strong>Preço:</strong> {{ $equipamento->preco }} moedas</p>
        <p class="text-block"><strong>Restrição de Uso:</strong> {{ $equipamento->restricao_uso }}</p>
        <p class="text-block"><strong>Evoluções Possíveis:</strong> {{ $equipamento->evolucoes }}</p>
      </li>

    </ul>
  </div>

</aside>

)
habilidade.painel-form-show.blade.php
(
    <link rel="stylesheet" href="{{ asset('css/formulario/painel_formulario_show.css') }}">

<aside class="panel panel-show">

  <!-- IMAGEM -->
  <div class="show-image-header">
    <div class="show-image-container">
      @if($habilidade->imagem_tipo === 'arquivo' && $habilidade->imagem_valor)
        <img src="{{ asset('storage/' . $habilidade->imagem_valor) }}" alt="{{ $habilidade->nome }}">
      @elseif($habilidade->imagem_tipo === 'url' && $habilidade->imagem_valor)
        <img src="{{ $habilidade->imagem_valor }}" alt="{{ $habilidade->nome }}">
      @else
        <div class="show-image-placeholder">
          <span>📷 Nenhuma imagem adicionada</span>
        </div>
      @endif
    </div>
  </div>

  <!-- CABEÇALHO -->
  <div class="show-header">
    <h2 class="entity-title">{{ $habilidade->nome }}</h2>
    <p class="entity-subtitle">
      {{ $habilidade->tipo }} • {{ $habilidade->classe_usuario }} • Nível {{ $habilidade->nivel_necessario }}
    </p>
  </div>

  <!-- CONTEÚDO -->
  <div class="show-content">
    <ul class="show-sections">

      <!-- DESCRIÇÃO -->
      <li class="show-section">
        <h4>Descrição</h4>
        <p class="text-block">{{ $habilidade->descricao }}</p>
      </li>

      <!-- EFEITOS -->
      <li class="show-section combat">
        <h4>Efeitos</h4>
        <p><strong>Dano ou Benefício:</strong> {{ $habilidade->dano_beneficio }}</p>
        <p><strong>Área de Ação:</strong> {{ $habilidade->area_acao }}</p>
        <p><strong>Duração:</strong> {{ $habilidade->duracao }}</p>
      </li>

      <!-- CONDIÇÕES DE ATIVAÇÃO -->
      <li class="show-section">
        <h4>Ativação</h4>
        <p class="text-block">{{ $habilidade->condicoes_ativacao }}</p>
      </li>

      <!-- INTERAÇÕES -->
      <li class="show-section">
        <h4>Interações e Combos</h4>
        <p class="text-block">{{ $habilidade->interacoes }}</p>
      </li>

      <!-- APRIMORAMENTOS -->
      <li class="show-section lore">
        <h4>Aprimoramentos</h4>
        <p class="text-block">{{ $habilidade->aprimoramentos }}</p>
      </li>

      <!-- RESTRIÇÕES -->
      <li class="show-section danger">
        <h4>Restrições</h4>
        <p class="text-block">{{ $habilidade->restricoes }}</p>
      </li>

      <!-- RISCOS E CUSTOS -->
      <li class="show-section danger">
        <h4>Riscos e Consequências</h4>
        <p><strong>Custo Adicional:</strong> {{ $habilidade->custo_adicional }}</p>
        <p class="text-block"><strong>Em Caso de Falha:</strong> {{ $habilidade->falha }}</p>
        <p class="text-block"><strong>Contraindicações:</strong> {{ $habilidade->contraindicacoes }}</p>
      </li>

    </ul>
  </div>

</aside>

)
magia.painel-form-show.blade.php
(
    <link rel="stylesheet" href="{{ asset('css/formulario/painel_formulario_show.css') }}">

<aside class="panel panel-show">

  <!-- IMAGEM -->
  <div class="show-image-header">
    <div class="show-image-container">
      @if($magia->imagem_tipo === 'arquivo' && $magia->imagem_valor)
        <img src="{{ asset('storage/' . $magia->imagem_valor) }}" alt="{{ $magia->nome }}">
      @elseif($magia->imagem_tipo === 'url' && $magia->imagem_valor)
        <img src="{{ $magia->imagem_valor }}" alt="{{ $magia->nome }}">
      @else
        <div class="show-image-placeholder">
          <span>📷 Nenhuma imagem adicionada</span>
        </div>
      @endif
    </div>
  </div>

  <!-- CABEÇALHO -->
  <div class="show-header">
    <h2 class="entity-title">{{ $magia->nome }}</h2>
    <p class="entity-subtitle">
      Nível {{ $magia->nivel }} • {{ $magia->escola }} • {{ $magia->escala_magia }}
    </p>
  </div>

  <!-- CONTEÚDO -->
  <div class="show-content">
    <ul class="show-sections">

      <!-- INFORMAÇÕES BÁSICAS -->
      <li class="show-section highlight">
        <div><strong>Origem:</strong> {{ $magia->origem_magia }}</div>
        <div><strong>Classe Usuária:</strong> {{ $magia->classe_usuario }}</div>
        <div><strong>Ação:</strong> {{ $magia->acao_conjuracao }}</div>
        <div><strong>Ritual:</strong> {{ $magia->ritual ? 'Sim' : 'Não' }}</div>
      </li>

      <!-- CONJURAÇÃO -->
      <li class="show-section">
        <h4>Conjuração</h4>
        <p><strong>Ação Necessária:</strong> {{ $magia->acao_conjuracao }}</p>
        <p><strong>Custo de Conjuração:</strong> {{ $magia->custo_conjuracao }}</p>
        <p><strong>Pode ser Ritual:</strong> {{ $magia->ritual ? 'Sim' : 'Não' }}</p>
      </li>

      <!-- COMPONENTES -->
      <li class="show-section">
        <h4>Componentes</h4>
        <p><strong>Verbal:</strong> {{ $magia->verbal }}</p>
        <p><strong>Somático:</strong> {{ $magia->somatico }}</p>
        <p class="text-block"><strong>Material:</strong> {{ $magia->material }}</p>
      </li>

      <!-- ALVO E ÁREA -->
      <li class="show-section">
        <h4>Alvo e Alcance</h4>
        <p><strong>Alvo:</strong> {{ $magia->alvo }}</p>
        <p><strong>Área de Efeito:</strong> {{ $magia->area_efeito }}</p>
        <p><strong>Duração:</strong> {{ $magia->duracao }}</p>
      </li>

      <!-- EFEITOS -->
      <li class="show-section combat">
        <h4>Efeitos</h4>
        <p><strong>Tipo de Dano/Efeito:</strong> {{ $magia->tipo_efeito }}</p>
        <p class="text-block">{{ $magia->efeito_principal }}</p>
      </li>

      <!-- RESISTÊNCIAS -->
      <li class="show-section danger">
        <h4>Resistências e Limites</h4>
        <p class="text-block"><strong>Teste de Resistência:</strong> {{ $magia->resistencia }}</p>
        <p class="text-block"><strong>Limites de Uso:</strong> {{ $magia->limites_uso }}</p>
        <p class="text-block"><strong>Possíveis Interrupções:</strong> {{ $magia->interrupcoes }}</p>
      </li>

      <!-- RISCOS -->
      <li class="show-section danger">
        <h4>Riscos e Consequências</h4>
        <p class="text-block"><strong>Falha Crítica:</strong> {{ $magia->falha_critica }}</p>
        <p class="text-block"><strong>Custo Narrativo:</strong> {{ $magia->custo_narrativo }}</p>
        <p class="text-block"><strong>Rastro Mágico:</strong> {{ $magia->rastro_magico }}</p>
      </li>

      <!-- PROGRESSÃO -->
      <li class="show-section lore">
        <h4>Evolução e Vínculo</h4>
        <p class="text-block"><strong>Aprimoramento:</strong> {{ $magia->aprimoramento }}</p>
        <p class="text-block"><strong>Vínculo com o Conjurador:</strong> {{ $magia->vinculo }}</p>
        <p class="text-block"><strong>Variações Regionais:</strong> {{ $magia->variacoes_regionais }}</p>
      </li>

    </ul>
  </div>

</aside>

)
personagem.painel-form-show.blade.php
(
    <link rel="stylesheet" href="{{ asset('css/formulario/painel_formulario_show.css') }}">

<aside class="panel panel-show">

  <!-- IMAGEM -->
  <div class="show-image-header">
    <div class="show-image-container">
      @if($personagem->imagem_tipo === 'arquivo' && $personagem->imagem_valor)
        <img src="{{ asset('storage/' . $personagem->imagem_valor) }}" alt="{{ $personagem->nome }}">
      @elseif($personagem->imagem_tipo === 'url' && $personagem->imagem_valor)
        <img src="{{ $personagem->imagem_valor }}" alt="{{ $personagem->nome }}">
      @else
        <div class="show-image-placeholder">
          <span>📷 Nenhuma imagem adicionada</span>
        </div>
      @endif
    </div>
  </div>

  <!-- CABEÇALHO -->
  <div class="show-header">
    <h2 class="entity-title">{{ $personagem->nome }}</h2>
    <p class="entity-subtitle">
      {{ $personagem->raca }} • {{ $personagem->classe }} • Nível {{ $personagem->nivel }}
    </p>
  </div>

  <!-- CONTEÚDO -->
  <div class="show-content">
    <ul class="show-sections">

      <!-- INFORMAÇÕES BÁSICAS -->
      <li class="show-section highlight">
        <div><strong>Alinhamento:</strong> {{ $personagem->alinhamento }}</div>
        <div><strong>Experiência:</strong> {{ $personagem->experiencia }}</div>
        <div><strong>Título:</strong> {{ $personagem->titulo_reputacao }}</div>
        <div><strong>Origem:</strong> {{ $personagem->origem_cultural }}</div>
      </li>

      <!-- CARACTERÍSTICAS FÍSICAS -->
      <li class="show-section">
        <h4>Características Físicas</h4>
        <p><strong>Aparência:</strong> {{ $personagem->aparencia }}</p>
        <p><strong>Idade:</strong> {{ $personagem->idade }} anos • <strong>Gênero:</strong> {{ $personagem->genero }}</p>
        <p><strong>Altura:</strong> {{ $personagem->altura }} • <strong>Peso:</strong> {{ $personagem->peso }}</p>
      </li>

      <!-- ATRIBUTOS -->
      <li class="show-section">
        <h4>Atributos Principais</h4>
        <div class="atributos-grid">
          <span>FOR {{ $personagem->forca }}</span>
          <span>DES {{ $personagem->destreza }}</span>
          <span>CON {{ $personagem->constituicao }}</span>
          <span>INT {{ $personagem->inteligencia }}</span>
          <span>SAB {{ $personagem->sabedoria }}</span>
          <span>CAR {{ $personagem->carisma }}</span>
        </div>
      </li>

      <!-- COMBATE -->
      <li class="show-section combat">
        <h4>Combate</h4>
        <p><strong>CA:</strong> {{ $personagem->classe_armadura }}</p>
        <p><strong>Pontos de Vida:</strong> {{ $personagem->pontos_vida }} / {{ $personagem->vida_maxima }}</p>
        <p><strong>Velocidade:</strong> {{ $personagem->velocidade }}</p>
        <p><strong>Iniciativa:</strong> {{ $personagem->iniciativa }}</p>
      </li>

      <!-- PROFICIÊNCIAS -->
      <li class="show-section">
        <h4>Proficiências e Habilidades</h4>
        <p><strong>Perícias:</strong> {{ $personagem->pericias }}</p>
        <p><strong>Resistências:</strong> {{ $personagem->resistencias }}</p>
        <p><strong>Imunidades:</strong> {{ $personagem->imunidades }}</p>
        <p><strong>Línguas:</strong> {{ $personagem->linguas }}</p>
      </li>

      <!-- HABILIDADES E TALENTOS -->
      <li class="show-section">
        <h4>Habilidades de Classe</h4>
        <p class="text-block">{{ $personagem->habilidades_classe }}</p>

        <h5>Talentos</h5>
        <p class="text-block">{{ $personagem->talentos }}</p>
      </li>

      <!-- MAGIA -->
      @if($personagem->magias)
      <li class="show-section">
        <h4>Magias e Encantamentos</h4>
        <p class="text-block">{{ $personagem->magias }}</p>
      </li>
      @endif

      <!-- INVENTÁRIO -->
      <li class="show-section">
        <h4>Inventário</h4>
        <p class="text-block">{{ $personagem->inventario }}</p>
        <p><strong>Ouro:</strong> {{ $personagem->ouro }} moedas</p>
      </li>

      <!-- PERSONALIDADE -->
      <li class="show-section lore">
        <h4>Personalidade e Psicologia</h4>
        <p><strong>Traços:</strong> {{ $personagem->tracos_personalidade }}</p>
        <p><strong>Ideais:</strong> {{ $personagem->ideais }}</p>
        <p><strong>Ligações:</strong> {{ $personagem->ligacoes }}</p>
        <p><strong>Fraquezas:</strong> {{ $personagem->fraquezas }}</p>
      </li>

      <!-- HISTÓRIA -->
      <li class="show-section lore">
        <h4>História</h4>
        <p class="text-block">{{ $personagem->background }}</p>

        <h5>Motivações</h5>
        <p class="text-block">{{ $personagem->motivacoes }}</p>
      </li>

      <!-- RELACIONAMENTOS -->
      <li class="show-section">
        <h4>Relacionamentos</h4>
        <p class="text-block">{{ $personagem->relacionamentos }}</p>
      </li>

      <!-- NOTAS -->
      <li class="show-section notes">
        <h4>Notas do Mestre</h4>
        <p>{{ $personagem->notas_opcionais }}</p>
      </li>

    </ul>
  </div>

</aside>

)
pagina de form show.index.blade.php
(
  @extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/formulario/layout_mestre_formulario_show.css') }}">

<div class="biblioteca-wrapper">

    {{-- PAINEL ESQUERDO --}}
    @include('sidebar.painel-menu')

    {{-- PAINEL CENTRAL (DINÂMICO) --}}
    @include($painelCentral)

    {{-- PAINEL DIREITO COM ABAS --}}
    @include('sidebar.painel-contexto')

</div>
@endsection
  
)
pagina de info.index.blade.php
(
    <!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Informações - Circuito RPG</title>
  <link rel="stylesheet" href="{{ asset('css/pagina de info/pagina_informacao.css') }}">

<!-- Slick Carousel CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick-theme.min.css">

<!-- Slick Carousel JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js"></script>
</head>
<body>

<!-- Cabeçalho principal -->
<header class="main-header">
  <div class="logo">Circuito RPG</div>

  <!-- Botão Hamburguer -->
  <div class="menu-toggle" id="menu-toggle">☰</div>

  <nav class="main-nav" id="main-nav">
    <a href="#">Início</a>
    <a href="#">Sobre</a>
    <a href="#">Serviços</a>
    <a href="#">Depoimentos</a>

    <!-- Botões -->
    <a href="#" class="nav-btn">Login</a>
    <a href="#" class="nav-btn">Cadastro</a>
    <a href="{{ route('opcoes') }}" class="nav-btn">Ir para Opções</a>
  </nav>
</header>

<!-- Banner principal -->
<section class="hero-banner">
  <div class="hero-overlay">
    <h1>Propriedades Interativas</h1>
    <p>Explore infinitas possibilidades criativas</p>
  </div>
</section>

<!-- Seção "Sobre" -->
<section class="about-section">
  <div class="about-content">
    <!-- Imagem -->
    <div class="about-image">
      <img src="https://i.pinimg.com/736x/cd/a9/94/cda994d127d682eaa102f5c481861b61.jpg" alt="Imagem sobre o projeto">
    </div>

    <!-- Texto -->
    <div class="about-text">
      <h2>Sobre o Projeto</h2>
      <p>
        Este é um sistema privado de RPG, criado em Laravel, que oferece uma plataforma completa para criação, gestão e simulação de campanhas.
        O foco está em oferecer ferramentas práticas para mestres e jogadores, permitindo total controle sobre personagens, criaturas, equipamentos e mais.
      </p>
    </div>
  </div>
</section>

<!-- Funcionalidades -->
<section class="py-5 bg-dark text-white">
  <div class="container text-center">
    <h2 class="mb-4">Funcionalidades Principais</h2>

    <!-- Carrossel de Funcionalidades -->
    <div id="funcionalidadesCarousel" class="carousel-container">
      <div class="carousel">
        <!-- Card 1 -->
        <div class="carousel-item">
          <h5>📋 Criar Fichas</h5>
          <p>Monte fichas completas de criaturas, personagens e magias.</p>
        </div>
        <!-- Card 2 -->
        <div class="carousel-item">
          <h5>📂 Listar Fichas</h5>
          <p>Acesse rapidamente suas criações organizadas em cards.</p>
        </div>
        <!-- Card 3 -->
        <div class="carousel-item">
          <h5>✏️ Editar / Excluir</h5>
          <p>Atualize ou remova informações com facilidade e segurança.</p>
        </div>
        <!-- Card 4 -->
        <div class="carousel-item">
          <h5>📤 Exportar PDF</h5>
          <p>Salve suas fichas em PDF para imprimir ou compartilhar.</p>
        </div>
        <!-- Card 5 -->
        <div class="carousel-item">
          <h5>📚 Biblioteca com Sidebar</h5>
          <p>Uma área separada com navegação exclusiva para organizar suas criações.</p>
        </div>
        <!-- Card 6 -->
        <div class="carousel-item">
          <h5>🎮 Simulação</h5>
          <p>Escolha entre modos solo ou em grupo para simular combates e ações.</p>
        </div>
        <!-- Card 7 -->
        <div class="carousel-item">
          <h5>👤 Gerenciamento de Perfil</h5>
          <p>Controle sua conta, preferências e fichas com total autonomia.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Importação e Exportação -->
<section class="py-5 bg-light text-dark">
  <div class="container text-center">
    <h2 class="mb-4">Importação e Exportação de Dados (Backup em JSON)</h2>

    <!-- Container para o texto e a imagem -->
    <div class="export-container">
      
      <!-- Texto explicativo -->
      <div class="export-text">
        <p>
          O sistema agora utiliza <strong>arquivos JSON</strong> para realizar o backup
          e a restauração completa dos dados, substituindo o antigo processo via Seeder.
        </p>

        <p>
          Com apenas um clique, é possível exportar todos os dados do sistema
          (<strong>criaturas, equipamentos, personagens, cenários, habilidades e magias</strong>)
          em um único arquivo.
        </p>

        <ul class="list-unstyled">
          <li>📌 Arquivo gerado automaticamente pelo sistema</li>
          <li>📅 Inclui data e hora da exportação</li>
          <li>🧩 Contém versão do backup</li>
          <li>💾 Ideal para backup, migração ou compartilhamento</li>
        </ul>

        <p class="mt-3">
          <strong>Exportação:</strong><br>
          Clique no botão <code>📥 Exportar</code> para baixar o arquivo <code>.json</code>.
        </p>

        <p class="mt-3">
          <strong>Importação:</strong><br>
          Clique no botão <code>📤 Importar</code> para selecionar um arquivo JSON do seu computador.
        </p>

        <p class="text-muted mt-2">
          ⚠️ Durante a importação, os dados atuais do banco são substituídos pelos dados do arquivo.
        </p>
      </div>

      <!-- Imagem -->
      <div class="export-image">
        <img
          src="https://i.pinimg.com/736x/57/67/10/5767104b0f365433411df189e3e212a0.jpg"
          alt="Backup e restauração de dados em JSON"
        >
      </div>

    </div>
  </div>
</section>

<!-- Tecnologias -->
<section class="py-5 bg-dark text-white text-center">
  <div class="container">
    <h2 class="mb-4">Tecnologias Utilizadas</h2>
    <ul class="list-unstyled">
      <li class="tech-item"><span class="tech-icon">✔️</span> Laravel</li>
      <li class="tech-item"><span class="tech-icon">✔️</span> XAMPP</li>
      <li class="tech-item"><span class="tech-icon">✔️</span> MySQL</li>
      <li class="tech-item"><span class="tech-icon">✔️</span> Bootstrap</li>
    </ul>
  </div>
</section>

<!-- Status -->
<section class="py-5 bg-light text-dark text-center">
  <div class="container">
    <h2 class="mb-4">Status do Projeto</h2>
    <p>Todos os módulos estão com o CRUD completo e suporte à exportação PDF e Seeder.</p>
    <ul class="list-unstyled">
      <li>✅ Criaturas</li>
      <li>✅ Equipamentos</li>
      <li>✅ Personagens</li>
      <li>✅ Magias</li>
      <li>✅ Habilidades</li>
      <li>✅ Cenários</li>
    </ul>
  </div>
</section>

<!-- Rodapé -->
<footer class="text-center py-3 bg-dark text-white">
  <p class="mb-0">© {{ date('Y') }} Circuito RPG — Todos os direitos reservados.</p>
</footer>

<script src="{{ asset('js/pagina_informacao.js') }}"></script>

</body>
</html>

)
pagina de modosimulador.index.blade.php
(
    <!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Escolha o Modo</title>
  <link rel="stylesheet" href="{{ asset('css/pagina de modosimulador/pagina_modosimulador.css') }}">

</head>

<body>

  <h1>RPG Master</h1>
  <h2>Escolha seu modo de simulação</h2>
  <p class="descricao">
    Você pode testar o simulador sozinho, com controle total, ou entrar no modo multiplayer com amigos.
  </p>

  <div class="container">
    <!-- Card Modo Mestre -->
    <div class="card" onclick="window.location.href='{{ route('simulador.mestre') }}'">
      <div class="icon">🎭</div>
      <h3>Modo Mestre</h3>
      <p>Controle total da campanha com todos os poderes do mestre.</p>
      <ul>
        <li>Controle total dos NPCs</li>
        <li>Gerenciamento de cenário</li>
        <li>Narrativa completa</li>
      </ul>
    </div>

    <!-- Card Modo Solo -->
    <div class="card" onclick="window.location.href='{{ route('simulador', ['modo' => 'solo']) }}'">
      <div class="icon">👤</div>
      <h3>Modo Solo</h3>
      <p>Ideal para testes rápidos, criaturas e mecânicas.</p>
      <ul>
        <li>Controle total</li>
        <li>Testes de balanceamento</li>
        <li>Experimentação livre</li>
      </ul>
    </div>

    <!-- Card Modo Grupo -->
    <div class="card">
      <div class="icon">👥</div>
      <h3>Modo Grupo</h3>
      <p>Jogue com amigos em tempo real, com chat e sincronização.</p>
      <ul>
        <li>Multiplayer em tempo real</li>
        <li>Chat compartilhado</li>
        <li>Sincronização automática</li>
      </ul>

      <!-- Seleção de cargo -->
      <label for="role">Escolha seu cargo:</label>
      <select id="role" name="role" onchange="redirectGrupo()">
        <option value="" selected disabled>Selecione</option>
        <option value="mestre">Mestre</option>
        <option value="jogador">Jogador</option>
      </select>
    </div>
  </div>

  <footer>
    Selecione o modo de simulação e comece sua aventura!
  </footer>

  <script>
    function redirectGrupo() {
      const role = document.getElementById("role").value;
      if (role) {
        window.location.href = `{{ route('simulador') }}?modo=grupo&role=${role}`;
      }
    }
  </script>

</body>

</html>
)
pagina de opcoes.index.blade.php
(
    <!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Opções - Circuito RPG</title>
  <link rel="stylesheet" href="{{ asset('css/pagina de opçoes/pagina_opcoes.css') }}">
</head>
<body>
  <!-- Barra de navegação -->
  <header class="navbar">
    <div class="logo">Circuito RPG</div>
    <div class="user-info">
      <span>Bem-vindo, Aventureiro!</span>
      <i class="icon-user"></i>
    </div>
  </header>

  <!-- Conteúdo principal -->
  <main class="container">
    <h1>Escolha Sua Jornada</h1>
    <p class="subtitle">Explore mundos infinitos, gerencie suas criações ou mergulhe em simulações épicas</p>

    <section class="cards">
      <!-- Biblioteca -->
      <a href="{{ route('biblioteca.home') }}" class="card biblioteca">
        <div class="card-icon">
          <img src="https://i.pinimg.com/736x/be/6c/f9/be6cf9127c84df68806ac6670a127897.jpg" alt="Biblioteca">
        </div>
        <h2>Biblioteca</h2>
        <p>Crie, visualize, edite e organize todas as suas fichas. Personagens, criaturas, equipamentos e muito mais.</p>
      </a>

      <!-- Simulação -->
      <a href="{{ url('simulador') }}" class="card simulacao">
        <div class="card-icon">
          <img src="https://i.pinimg.com/736x/f4/0d/e1/f40de1fcf937ed1c34830bb7b44fdecb.jpg" alt="Simulação">
        </div>
        <h2>Simulador</h2>
        <p>Entre em ação! Modo solo ou em grupo com ferramentas completas para suas sessões de RPG.</p>
      </a>

      <!-- Perfil -->
      <a href="{{ url('perfil') }}" class="card perfil">
        <div class="card-icon">
          <img src="https://i.pinimg.com/736x/99/47/dc/9947dcbb44dd4c6e9ade123c30929004.jpg" alt="Perfil">
        </div>
        <h2>Perfil</h2>
        <p>Gerencie sua conta, visualize suas estatísticas e personalize sua experiência no Circuito RPG.</p>
      </a>
    </section>
  </main>
</body>
</html>

)
pagina de perfil.index.blade.php
(
    <!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Circuito RPG - Perfil</title>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/pagina de perfil/pagina_perfil.css') }}">
</head>

<body>
  <div class="container">
    <header>
      <div class="back-link"><a href="/opcoes">Voltar às Opções</a></div>
      <div class="profile-icon">👤</div>
      <h1>FrostSalazar</h1>
      <p>Aventureiro Veterano</p>
    </header>

    <!-- NAV -->
    <nav>
      <a href="#" class="active" data-section="info">Informações Pessoais</a>
      <a href="#" data-section="stats">Estatísticas</a>
      <a href="#" data-section="config">Configurações</a>
    </nav>

    <!-- SEÇÃO: INFORMAÇÕES PESSOAIS -->
    <div id="info" class="section active">
      <h2>Informações Pessoais</h2>
      <label for="username">Nome de Usuário</label>
      <input type="text" id="username" value="FrostSalazar">

      <label for="email">Email</label>
      <input type="email" id="email" value="frost@circuitorp.com">

      <label for="bio">Biografia</label>
      <textarea id="bio">Mestre de RPG apaixonado por criar aventuras épicas e histórias inesquecíveis.</textarea>
      <div class="character-count">78 / 500 caracteres</div>

      <div class="buttons">
        <button class="save">Salvar Alterações</button>
        <button class="cancel">Cancelar</button>
      </div>
    </div>

    <!-- SEÇÃO: ESTATÍSTICAS -->
    <div id="stats" class="section">
      <h2>Estatísticas</h2>
      <div class="stats">
        <p>Última modificação em ficha: <strong>15/08/2025</strong></p>
        <p>Última adição de ficha: <strong>10/08/2025</strong></p>
        <p>Total de fichas criadas: <strong>47</strong></p>
        <p>Fichas de criaturas: <strong>12</strong></p>
        <p>Fichas de personagens: <strong>8</strong></p>
        <p>Fichas de equipamentos: <strong>6</strong></p>
        <p>Fichas de habilidades: <strong>7</strong></p>
        <p>Fichas de magias: <strong>5</strong></p>
        <p>Fichas de cenários: <strong>9</strong></p>
      </div>
    </div>

    <!-- SEÇÃO: CONFIGURAÇÕES -->
    <div id="config" class="section">
      <h2>Configurações</h2>
      <label for="name">Nome</label>
      <input type="text" id="name" value="Frost Salazar">

      <label for="nickname">Nickname</label>
      <input type="text" id="nickname" value="Frost">

      <label for="emailConfig">Email</label>
      <input type="email" id="emailConfig" value="frost@circuitorp.com">

      <label for="password">Nova Senha</label>
      <input type="password" id="password">

      <label for="confirmPassword">Confirmar Senha</label>
      <input type="password" id="confirmPassword">

      <label for="phone">Telefone</label>
      <input type="text" id="phone" value="(11) 99999-9999">

      <div class="buttons">
        <button class="save">Salvar Alterações</button>
        <button class="cancel">Cancelar</button>
      </div>
    </div>
  </div>

  <!-- JS PARA TROCAR AS SEÇÕES -->
  <script>
    const navLinks = document.querySelectorAll("nav a");
    const sections = document.querySelectorAll(".section");
    navLinks.forEach(link => {
      link.addEventListener("click", (e) => {
        e.preventDefault();
        // Remove a classe "active" de todos os botões
        navLinks.forEach(item => item.classList.remove("active"));
        link.classList.add("active");
        // Esconde todas as seções
        sections.forEach(section => section.classList.remove("active"));
        // Mostra a seção correspondente
        const target = link.getAttribute("data-section");
        document.getElementById(target).classList.add("active");
      });
    });
  </script>
</body>

</html>
)
card-ficha.blade.php
(
    @props([
    'id',
    'nivel',
    'elemento',
    'nome',
    'tipo',
    'imagem',
    'lore'
])

<a class="chat-card" href="{{ url('/ficha/'.$id) }}" target="_blank">

    <!-- Topo -->
    <div class="chat-card__top">
        <div class="level">Nv {{ $nivel }}</div>
        <div class="element">{{ $elemento }}</div>
    </div>

    <!-- Header -->
    <div class="chat-card__header">
        <h1 class="name">{{ $nome }}</h1>
        <span class="type">{{ $tipo }}</span>
    </div>

    <!-- Arte -->
    <figure class="chat-card__art">
        <img src="{{ $imagem }}"
             alt="Arte de {{ $nome }}"
             onerror="this.src='https://picsum.photos/600/400?random=1'">
    </figure>

    <!-- Lore -->
    <p class="lore">
        {{ $lore }}
    </p>

    <div class="shine" aria-hidden="true"></div>
</a>

)
_abas.blade.php
(
    <!-- ===================================================== -->
<!-- 🔹 ABAS DO PAINEL DE INTERAÇÃO - Frost RPG System -->
<!-- ===================================================== -->
<div class="tabs">
    <button class="tab active" data-target="aba-chat">
        💬 <span>Chat</span>
    </button>

    <button class="tab" data-target="aba-fichas">
        📜 <span>Fichas</span>
    </button>

    <button class="tab" data-target="aba-musicas">
        🎵 <span>Música</span>
    </button>

    <button class="tab" data-target="aba-mapas">
        🗺️ <span>Mapas</span>
    </button>

    <button class="tab" data-target="aba-config">
        ⚙️ <span>Config</span>
    </button>
</div>
<link rel="stylesheet" href="{{ asset('css/pagina%20de%20simulador/components/chat-message-card.css') }}">

)
_chat.blade.php
(
    <!-- ===================================================== -->
<!-- 💬 ABA DE CHAT — Frost RPG System                     -->
<!-- ===================================================== -->
<link rel="stylesheet" href="{{ asset('css/pagina%20de%20simulador/modules/aba-chat.css') }}">

<div class="tab-content chat-window" id="aba-chat">

    <div class="chat-messages" id="chatMessages">

        @php
            use App\Http\Controllers\AbaChatController;
            $chatController = new AbaChatController();
            $messages = $chatController->carregar();
        @endphp

        @forelse ($messages as $msg)

            {{-- TEXTO --}}
            @if ($msg->type === 'text')
                <div class="message">
                    <div class="avatar" style="background:#3b82f6;">
                        {{ strtoupper(substr($msg->author_name, 0, 2)) }}
                    </div>

                    <div class="bubble {{ $msg->role }}">
                        <div class="name">{{ $msg->author_name }}</div>
                        <div class="text">{{ $msg->content }}</div>
                        <div class="time">{{ $msg->created_at->format('H:i') }}</div>
                    </div>
                </div>
            @endif

            {{-- DADOS --}}
            @if ($msg->type === 'dice')
                <div class="message dice-roll">
                    <div class="bubble dice">
                        <div class="name">🎲 Rolagem de Dados</div>
                        <div class="text">{!! $msg->content !!}</div>
                        <div class="time">{{ $msg->created_at->format('H:i') }}</div>
                    </div>
                </div>
            @endif

            {{-- FICHA --}}
            @if ($msg->type === 'ficha')
                <div class="message">
                    <div class="avatar" style="background:#6366f1;">📄</div>

                    <div class="bubble player">
                        <div class="name">{{ $msg->author_name }}</div>
                        <div class="text">
                            <img src="{{ asset($msg->image_path) }}"
                                 style="max-width:160px;border-radius:10px;">
                        </div>
                        <div class="time">{{ $msg->created_at->format('H:i') }}</div>
                    </div>
                </div>
            @endif

            {{-- IMAGEM --}}
            @if ($msg->type === 'image')
                <div class="message">
                    <div class="avatar" style="background:#0ea5e9;">🖼️</div>

                    <div class="bubble player">
                        <div class="name">{{ $msg->author_name }}</div>
                        <div class="text">
                            <img src="{{ asset($msg->image_path) }}"
                                 style="max-width:220px;border-radius:12px;">
                        </div>
                        <div class="time">{{ $msg->created_at->format('H:i') }}</div>
                    </div>
                </div>
            @endif

        @empty
            <div class="message dice-roll">
                <div class="bubble dice">
                    <div class="text">Nenhuma mensagem ainda.</div>
                </div>
            </div>
        @endforelse

    </div>

    {{-- INPUT — NÃO ALTERADO --}}
    <div class="chat-input">
        <form id="chatForm" onsubmit="return false;">
            <div class="input-row">
                <input type="text" placeholder="Digite sua mensagem..." id="chatInput" autocomplete="off">
                <button type="button" class="send-btn" id="sendBtn">➤</button>
            </div>
            <div class="icons">
                <button type="button" title="Rolagem de Dados">🎲</button>
                <button type="button" title="Enviar Ficha">📄</button>
                <button type="button" title="Enviar Imagem">🖼️</button>
            </div>
        </form>
    </div>

</div>

)
_config.blade.php
(
    <!-- ===================================================== -->
<!-- ⚙️ ABA DE CONFIGURAÇÕES — Frost RPG System            -->
<!-- ===================================================== -->
<link rel="stylesheet" href="{{ asset('css/pagina%20de%20simulador/modules/aba-config.css') }}">

<div class="tab-content config-tab" id="aba-config">
  <div class="config-container">

    <!-- Cabeçalho -->
    <div class="config-header">
      <h2><i class="fa-solid fa-gear"></i> Configurações</h2>
    </div>

    <!-- Tabs de Conta / Servidor -->
    <div class="config-tabs">
      <button class="config-tab-btn active" data-target="conta">Conta</button>
      <button class="config-tab-btn" data-target="servidor">Servidor</button>
    </div>

    <!-- ==================== SEÇÃO CONTA ==================== -->
    <div class="config-section active" id="config-conta">

      <!-- Perfil do Usuário -->
      <div class="config-card">
        <h3><span>Perfil</span></h3>
        <div class="config-card-content">
          <div class="user-info">
            <img src="https://i.pinimg.com/236x/14/99/d0/1499d08563ba0a94a1de657738e87d75.jpg" alt="Avatar" class="user-avatar">
            <div class="user-details">
              <strong>King Dreemun</strong>
              <span>Mestre</span>
            </div>
            <button class="edit-btn">Editar</button>
          </div>
        </div>
      </div>

      <!-- Segurança da Conta -->
      <div class="config-card">
        <h3><span>Segurança</span></h3>
        <div class="config-card-content">
          <div class="account-actions">
            <button class="btn-secondary"><i class="fa-solid fa-key"></i> Alterar Senha</button>
            <button class="btn-secondary"><i class="fa-solid fa-shield"></i> Autenticação 2FA</button>
            <button class="btn-secondary"><i class="fa-solid fa-history"></i> Histórico de Acesso</button>
            <button class="btn-danger"><i class="fa-solid fa-sign-out-alt"></i> Sair da Conta</button>
          </div>
        </div>
      </div>

      <!-- Preferências -->
      <div class="config-card">
        <h3><span>Preferências</span></h3>
        <div class="config-card-content">
          <ul style="list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 6px;">
            <li style="display: flex; justify-content: space-between; align-items: center; padding: 6px 0; color: #f3f4f6; font-size: 0.8rem;">
              <span>Notificações</span>
              <input type="checkbox" checked style="accent-color: #38bdf8; cursor: pointer;">
            </li>
            <li style="display: flex; justify-content: space-between; align-items: center; padding: 6px 0; color: #f3f4f6; font-size: 0.8rem;">
              <span>Sons</span>
              <input type="checkbox" checked style="accent-color: #38bdf8; cursor: pointer;">
            </li>
            <li style="display: flex; justify-content: space-between; align-items: center; padding: 6px 0; color: #f3f4f6; font-size: 0.8rem;">
              <span>Dark Mode</span>
              <input type="checkbox" checked style="accent-color: #38bdf8; cursor: pointer;">
            </li>
            <li style="display: flex; justify-content: space-between; align-items: center; padding: 6px 0; color: #f3f4f6; font-size: 0.8rem;">
              <span>Tema Automático</span>
              <input type="checkbox" style="accent-color: #38bdf8; cursor: pointer;">
            </li>
          </ul>
        </div>
      </div>

      <!-- Plano e Assinatura -->
      <div class="config-card">
        <h3><span>Assinatura</span></h3>
        <div class="config-card-content" style="display: flex; flex-direction: column; gap: 8px;">
          <div style="background: rgba(56,189,248,0.1); border: 1px solid rgba(56,189,248,0.3); border-radius: 6px; padding: 10px; text-align: center;">
            <strong style="color: #38bdf8; font-size: 0.9rem;">Plano Premium</strong>
            <p style="color: #94a3b8; font-size: 0.75rem; margin: 4px 0 0;">Ativo até 15/12/2025</p>
          </div>
          <button class="btn-primary"><i class="fa-solid fa-credit-card"></i> Gerenciar Pagamento</button>
        </div>
      </div>
    </div>

    <!-- ==================== SEÇÃO SERVIDOR ==================== -->
    <div class="config-section" id="config-servidor">

      <!-- Informações do Servidor -->
      <div class="config-card">
        <h3><span>Informações</span></h3>
        <div class="config-card-content" style="display: flex; flex-direction: column; gap: 8px;">
          <div style="display: flex; justify-content: space-between; align-items: center; padding: 6px 0; border-bottom: 1px solid rgba(56,189,248,0.1);">
            <span style="color: #94a3b8; font-size: 0.8rem;">Versão:</span>
            <strong style="color: #38bdf8; font-size: 0.85rem;">2.1.4</strong>
          </div>
          <div style="display: flex; justify-content: space-between; align-items: center; padding: 6px 0; border-bottom: 1px solid rgba(56,189,248,0.1);">
            <span style="color: #94a3b8; font-size: 0.8rem;">Status:</span>
            <strong style="color: #10b981; font-size: 0.85rem;"><span class="status online"></span> Online</strong>
          </div>
          <div style="display: flex; justify-content: space-between; align-items: center; padding: 6px 0;">
            <span style="color: #94a3b8; font-size: 0.8rem;">Última Atualização:</span>
            <strong style="color: #38bdf8; font-size: 0.85rem;">15/12/2024</strong>
          </div>
        </div>
      </div>

      <!-- Jogadores Conectados -->
      <div class="config-card">
        <h3><span>Jogadores (4 Online)</span></h3>
        <div class="config-card-content">
          <ul class="players-list">
            <li>
              <img src="https://i.pinimg.com/236x/14/99/d0/1499d08563ba0a94a1de657738e87d75.jpg" alt="Jogador">
              <span>
                <strong style="display: block;">Frost Salazar</strong>
                <small>Jogador • 2h atrás</small>
              </span>
              <span class="status online"></span>
            </li>
            <li>
              <img src="https://i.pinimg.com/236x/14/99/d0/1499d08563ba0a94a1de657738e87d75.jpg" alt="Jogador">
              <span>
                <strong style="display: block;">Sofia Forest</strong>
                <small>Jogador • Agora</small>
              </span>
              <span class="status online"></span>
            </li>
            <li>
              <img src="https://i.pinimg.com/236x/14/99/d0/1499d08563ba0a94a1de657738e87d75.jpg" alt="Jogador">
              <span>
                <strong style="display: block;">Kyle Abson</strong>
                <small>Jogador • 5min atrás</small>
              </span>
              <span class="status online"></span>
            </li>
            <li>
              <img src="https://i.pinimg.com/236x/14/99/d0/1499d08563ba0a94a1de657738e87d75.jpg" alt="Jogador">
              <span>
                <strong style="display: block;">Victor Jasper</strong>
                <small>Jogador • 30min atrás</small>
              </span>
              <span class="status online"></span>
            </li>
          </ul>
        </div>
      </div>

      <!-- Backup e Exportação -->
      <div class="config-card">
        <h3><span>Backup</span></h3>
        <div class="config-card-content">
          <div class="backup-buttons">
            <button class="btn-primary"><i class="fa-solid fa-download"></i> Exportar Campanha</button>
            <button class="btn-success"><i class="fa-solid fa-upload"></i> Importar Campanha</button>
          </div>
        </div>
      </div>

      <!-- Manutenção -->
      <div class="config-card">
        <h3><span>Manutenção</span></h3>
        <div class="config-card-content">
          <ul style="list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 6px;">
            <li style="display: flex; justify-content: space-between; align-items: center; padding: 6px 0; color: #f3f4f6; font-size: 0.8rem;">
              <span>Cache do Servidor</span>
              <button style="background: rgba(56,189,248,0.15); border: 1px solid rgba(56,189,248,0.3); color: #38bdf8; padding: 4px 10px; border-radius: 4px; cursor: pointer; font-size: 0.7rem; font-weight: 500; transition: all 0.25s ease;">Limpar</button>
            </li>
            <li style="display: flex; justify-content: space-between; align-items: center; padding: 6px 0; color: #f3f4f6; font-size: 0.8rem;">
              <span>Banco de Dados</span>
              <button style="background: rgba(56,189,248,0.15); border: 1px solid rgba(56,189,248,0.3); color: #38bdf8; padding: 4px 10px; border-radius: 4px; cursor: pointer; font-size: 0.7rem; font-weight: 500; transition: all 0.25s ease;">Otimizar</button>
            </li>
            <li style="display: flex; justify-content: space-between; align-items: center; padding: 6px 0; color: #f3f4f6; font-size: 0.8rem;">
              <span>Verificar Integridade</span>
              <button style="background: rgba(56,189,248,0.15); border: 1px solid rgba(56,189,248,0.3); color: #38bdf8; padding: 4px 10px; border-radius: 4px; cursor: pointer; font-size: 0.7rem; font-weight: 500; transition: all 0.25s ease;">Verificar</button>
            </li>
          </ul>
        </div>
      </div>
    </div>

    <!-- Rodapé -->
    <div class="config-footer">
      <span><i class="fa-solid fa-circle-check"></i> Sistema Sincronizado</span>
    </div>

  </div>
</div>

)
_fichas.blade.php
(
    <!-- ===================================================== -->
<!-- 📜 ABA DE FICHAS DE PERSONAGENS — Frost RPG System    -->
<!-- ===================================================== -->
<link rel="stylesheet" href="{{ asset('css/pagina%20de%20simulador/modules/aba-ficha.css') }}">

<div class="tab-content fichas-aba" id="aba-fichas">

  <!-- ========================= -->
  <!-- 🧭 CABEÇALHO              -->
  <!-- ========================= -->
  <div class="fichas-header">
    <h2><i class="fa-solid fa-user-shield"></i> Fichas de Personagem</h2>
  </div>

  <!-- ========================= -->
  <!-- 🎯 FILTROS DE FICHAS       -->
  <!-- ========================= -->
  <div class="fichas-filtros">
    <button class="filtro active" data-filter="em-uso">
      <i class="fa-solid fa-swords"></i> Em Uso
    </button>
    <button class="filtro" data-filter="usuario">
      <i class="fa-solid fa-users"></i> Usuário
    </button>
    <button class="filtro" data-filter="manual">
      <i class="fa-solid fa-scroll"></i> Manual
    </button>
  </div>

  <!-- ========================= -->
  <!-- 📝 DESCRIÇÃO DA ABA ATIVA   -->
  <!-- ========================= -->
  <div class="fichas-description active" id="fichas-description">
    <strong>Em Uso:</strong> Personagens atualmente sendo utilizados na campanha.
  </div>

  <!-- ========================= -->
  <!-- 🔍 BARRA DE BUSCA          -->
  <!-- ========================= -->
  <div class="fichas-search-bar">
    <input type="text" id="fichas-search" placeholder="Buscar por nome..." />
    <button class="fichas-clear-search" id="fichas-clear" style="display: none;">✕ Limpar</button>
  </div>











  <!-- ========================= -->
  <!-- 🧾 LISTA DE FICHAS         -->
  <!-- ========================= -->
  <div class="lista-fichas">

    <!-- ===== GRUPO: JOGADORES ===== -->
    <div class="fichas-group" id="fichas-group-jogadores" data-group="jogadores">
      <div class="fichas-group-header">
        👥 Jogadores
      </div>

      <!-- Ficha 1 -->
      <div class="card-ficha em-uso" data-type="em-uso" data-group="jogadores" data-name="thorin forjaferro">
        <div class="ficha-avatar">
          <img src="https://i.pinimg.com/736x/a8/ce/0a/a8ce0a901a64777caa15477ebf40e6b2.jpg" alt="Thorin Forjaferro">
        </div>

        <div class="ficha-info">
          <div class="ficha-nome">Thorin Forjaferro</div>
          <div class="ficha-desc">Guerreira • Nível 5</div>
        </div>

        <div class="ficha-status-led"></div>

        <div class="ficha-acoes">
          <button class="btn-ver">
            <i class="fa-solid fa-eye"></i> Ver
          </button>
          <button class="btn-edit">
            <i class="fa-solid fa-pen"></i>
          </button>
        </div>
      </div>

      <!-- Ficha 2 -->
      <div class="card-ficha em-uso" data-type="em-uso" data-group="jogadores" data-name="lyralei luaverde">
        <div class="ficha-avatar">
          <img src="https://i.pinimg.com/736x/14/0a/bc/140abc5cd7bf0dbe0ce2dcbe08759f3e.jpg" alt="Lyralei Luaverde">
        </div>

        <div class="ficha-info">
          <div class="ficha-nome">Lyralei Luaverde</div>
          <div class="ficha-desc">Mago • Nível 4</div>
        </div>

        <div class="ficha-status-led"></div>

        <div class="ficha-acoes">
          <button class="btn-ver"><i class="fa-solid fa-eye"></i> Ver</button>
          <button class="btn-edit"><i class="fa-solid fa-pen"></i></button>
        </div>
      </div>

      <!-- Ficha 3 -->
      <div class="card-ficha em-uso" data-type="em-uso" data-group="jogadores" data-name="pip dedosligeiros">
        <div class="ficha-avatar">
          <img src="https://i.pinimg.com/736x/ba/95/eb/ba95ebf882ca9ee0219e1b581fbfc27f.jpg" alt="Pip Dedosligeiros">
        </div>

        <div class="ficha-info">
          <div class="ficha-nome">Pip Dedosligeiros</div>
          <div class="ficha-desc">Ladino • Nível 4</div>
        </div>

        <div class="ficha-status-led"></div>

        <div class="ficha-acoes">
          <button class="btn-ver"><i class="fa-solid fa-eye"></i> Ver</button>
          <button class="btn-edit"><i class="fa-solid fa-pen"></i></button>
        </div>
      </div>
    </div>

    <!-- ===== GRUPO: NPCS ===== -->
    <div class="fichas-group empty" id="fichas-group-npcs" data-group="npcs">
      <div class="fichas-group-header">
        🤖 NPCs
      </div>
    </div>

    <!-- ===== GRUPO: MONSTROS ===== -->
    <div class="fichas-group" id="fichas-group-monstros" data-group="monstros">
      <div class="fichas-group-header">
        👹 Monstros
      </div>

      <!-- Ficha 4 -->
      <div class="card-ficha manual" data-type="manual" data-group="monstros" data-name="orc guerreiro">
        <div class="ficha-avatar">
          <img src="https://i.pinimg.com/736x/87/ce/84/87ce8483cfeecd9c5365fdb75c2ff816.jpg" alt="Orc Guerreiro">
        </div>

        <div class="ficha-info">
          <div class="ficha-nome">Orc Guerreiro</div>
          <div class="ficha-desc">Monstro • ND 1/2</div>
        </div>

        <div class="ficha-status-led inactive"></div>

        <div class="ficha-acoes">
          <button class="btn-ver"><i class="fa-solid fa-eye"></i> Ver</button>
          <button class="btn-edit"><i class="fa-solid fa-pen"></i></button>
        </div>
      </div>
    </div>

    <!-- ===== GRUPO: ALIADOS ===== -->
    <div class="fichas-group" id="fichas-group-aliados" data-group="aliados">
      <div class="fichas-group-header">
        🗡️ Aliados
      </div>

      <!-- Ficha 5 -->
      <div class="card-ficha usuario" data-type="usuario" data-group="aliados" data-name="sung jinwoo">
        <div class="ficha-avatar">
          <img src="https://static.wikia.nocookie.net/solo-leveling/images/8/8b/Jinwoo4.jpg" alt="Sung Jinwoo">
        </div>

        <div class="ficha-info">
          <div class="ficha-nome">Sung Jinwoo</div>
          <div class="ficha-desc">Monarch of Shadows</div>
        </div>

        <div class="ficha-status-led"></div>

        <div class="ficha-acoes">
          <button class="btn-ver"><i class="fa-solid fa-eye"></i> Ver</button>
          <button class="btn-edit"><i class="fa-solid fa-pen"></i></button>
        </div>
      </div>

      <!-- Ficha - Rias Gremory -->
      <div class="card-ficha usuario" data-type="usuario" data-group="aliados" data-name="rias gremory">
        <div class="ficha-avatar">
          <img src="https://i1.sndcdn.com/artworks-XyTWJGhBuUiyZ8pf-9M2Pgw-t500x500.jpg" alt="Rias Gremory">
        </div>

        <div class="ficha-info">
          <div class="ficha-nome">Rias Gremory</div>
          <div class="ficha-desc">Princesa dos Demônios • Clan Gremory</div>
        </div>

        <div class="ficha-status-led"></div>

        <div class="ficha-acoes">
          <button class="btn-ver"><i class="fa-solid fa-eye"></i> Ver</button>
          <button class="btn-edit"><i class="fa-solid fa-pen"></i></button>
        </div>
      </div>

      <!-- Ficha - Ren Yamashiro -->
      <div class="card-ficha usuario" data-type="usuario" data-group="aliados" data-name="ren yamashiro">
        <div class="ficha-avatar">
          <img src="https://cdn.polyspeak.ai/speakmaster/7950a2f7736ef45ebf7ab915e5f80c4d.webp" alt="Ren Yamashiro">
        </div>

        <div class="ficha-info">
          <div class="ficha-nome">Ren Yamashiro</div>
          <div class="ficha-desc">Espadachim Errante • Lâmina do Crepúsculo</div>
        </div>

        <div class="ficha-status-led"></div>

        <div class="ficha-acoes">
          <button class="btn-ver"><i class="fa-solid fa-eye"></i> Ver</button>
          <button class="btn-edit"><i class="fa-solid fa-pen"></i></button>
        </div>
      </div>

      <!-- Ficha - Kurumi Tokisaki -->
      <div class="card-ficha usuario" data-type="usuario" data-group="aliados" data-name="kurumi tokisaki">
        <div class="ficha-avatar">
          <img src="https://i.pinimg.com/736x/cf/8a/61/cf8a61e3acfd3811892b36d5bf193cc7.jpg" alt="Kurumi Tokisaki">
        </div>

        <div class="ficha-info">
          <div class="ficha-nome">Kurumi Tokisaki</div>
          <div class="ficha-desc">Espírito do Tempo • Nightmare</div>
        </div>

        <div class="ficha-status-led"></div>

        <div class="ficha-acoes">
          <button class="btn-ver"><i class="fa-solid fa-eye"></i> Ver</button>
          <button class="btn-edit"><i class="fa-solid fa-pen"></i></button>
        </div>
      </div>

      <!-- Ficha - Carlotta -->
      <div class="card-ficha usuario" data-type="usuario" data-group="aliados" data-name="carlotta">
        <div class="ficha-avatar">
          <img src="https://i.pinimg.com/736x/8a/87/0f/8a870fe462166b414e13e12086c3aced.jpg" alt="Carlotta">
        </div>

        <div class="ficha-info">
          <div class="ficha-nome">Carlotta</div>
          <div class="ficha-desc">Arcanista Imperial • Voz do Éter</div>
        </div>

        <div class="ficha-status-led"></div>

        <div class="ficha-acoes">
          <button class="btn-ver"><i class="fa-solid fa-eye"></i> Ver</button>
          <button class="btn-edit"><i class="fa-solid fa-pen"></i></button>
        </div>
      </div>

    </div>

  </div>

  <!-- ========================= -->
  <!-- 📊 RODAPÉ DE RESUMO        -->
  <!-- ========================= -->
  <div class="fichas-footer">
    <span class="jogadores">3 Jogadores</span> •
    <span class="monstros">2 Monstros</span> •
    <span class="total">5 Fichas no Total</span>
  </div>

</div>
)
_mapas.blade.php
(
    <!-- ===================================================== -->
<!-- 🗺️ ABA DE MAPAS — Frost RPG System -->
<!-- ===================================================== -->
<link rel="stylesheet" href="{{ asset('css/pagina%20de%20simulador/modules/aba-mapa.css') }}">

<div class="tab-content mapas-tab" id="aba-mapas">
  <div class="mapas-container">

    <!-- Cabeçalho -->
    <div class="mapas-header">
      <h2><i class="fa-solid fa-draw-polygon"></i> Controles do Mapa</h2>
      <button class="import-map-btn" title="Importar novo mapa">
        <i class="fa-solid fa-upload"></i> Importar
      </button>
    </div>

    <!-- Alternador de seções -->
    <div class="mapas-tabs">
      <button class="mapas-tab-btn active" data-target="controles">Controles</button>
      <button class="mapas-tab-btn" data-target="configuracoes">Configurações</button>
      <button class="mapas-tab-btn" data-target="totems">Totems</button>
    </div>

    <!-- ==================== SEÇÃO CONTROLES ==================== -->
    <div class="mapas-section active" id="mapas-controles">

      <!-- Mapa Atual -->
      <div class="map-section-card">
        <h3><span>Mapa Atual</span></h3>
        <div class="map-section-card-content">
          <div class="map-current">
            <img src="https://i.pinimg.com/236x/14/99/d0/1499d08563ba0a94a1de657738e87d75.jpg" alt="Mapa Atual">
            <div>
              <strong>Câmara Antiga</strong>
              <p>1200x800 • Grid 30px</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Camadas -->
      <div class="map-section-card">
        <h3><span>Camadas</span></h3>
        <div class="map-section-card-content">
          <ul class="map-layers">
            <li><span><i class="fa-solid fa-layer-group"></i> Terreno Base</span> <input type="checkbox" checked></li>
            <li><span><i class="fa-solid fa-box"></i> Objetos</span> <input type="checkbox" checked></li>
            <li><span><i class="fa-solid fa-cloud"></i> Névoa de Guerra</span> <input type="checkbox"></li>
            <li><span><i class="fa-solid fa-border-all"></i> Grid</span> <input type="checkbox" checked data-control="grid-toggle" onchange="window.toggleMapGrid && window.toggleMapGrid()"></li>
            <li><span><i class="fa-solid fa-user-group"></i> Tokens</span> <input type="checkbox" checked></li>
          </ul>
        </div>
      </div>

      <!-- Iluminação -->
      <div class="map-section-card">
        <h3><span>Iluminação</span></h3>
        <div class="map-section-card-content">
          <ul class="map-lights">
            <li><span><i class="fa-solid fa-sun"></i> Luz do Dia</span> <input type="checkbox" checked></li>
            <li><span><i class="fa-solid fa-fire"></i> Tocha</span> <input type="checkbox"></li>
            <li><span><i class="fa-solid fa-moon"></i> Escuridão</span> <input type="checkbox"></li>
            <li><span><i class="fa-solid fa-lightbulb"></i> Luz de Vela</span> <input type="checkbox"></li>
          </ul>
        </div>
      </div>

      <!-- Ferramentas -->
      <div class="map-section-card">
        <h3><span>Ferramentas</span></h3>
        <div class="map-section-card-content">
          <div class="tools-grid">
            <button><i class="fa-solid fa-arrow-pointer"></i> Selecionar</button>
            <button><i class="fa-solid fa-pen"></i> Desenhar</button>
            <button><i class="fa-solid fa-eraser"></i> Apagar</button>
            <button><i class="fa-solid fa-ruler"></i> Medir</button>
            <button><i class="fa-solid fa-user-plus"></i> Add Token</button>
            <button><i class="fa-solid fa-cloud-moon"></i> Névoa</button>
          </div>
        </div>
      </div>
    </div>

    <!-- ==================== SEÇÃO CONFIGURAÇÕES ==================== -->
    <div class="mapas-section" id="mapas-configuracoes">

      <!-- Interface -->
      <div class="map-section-card">
        <h3><span>Interface</span></h3>
        <div class="map-section-card-content">
          <label>Tamanho do Grid:</label>
          <select>
            <option>20px</option>
            <option selected>30px</option>
            <option>40px</option>
          </select>

          <label>Cor do Grid:</label>
          <div class="color-options">
            <span class="color-swatch blue" title="Azul"></span>
            <span class="color-swatch gray" title="Cinza"></span>
            <span class="color-swatch white" title="Branco"></span>
          </div>

          <label>Zoom:</label>
          <div class="zoom-controls">
            <button class="zoom-btn">−</button>
            <span>100%</span>
            <button class="zoom-btn">+</button>
          </div>
        </div>
      </div>

      <!-- Sessão -->
      <div class="map-section-card">
        <h3><span>Sessão</span></h3>
        <div class="map-section-card-content">
          <ul>
            <li><span>Som Ambiente</span> <input type="checkbox" checked></li>
            <li><span>Rolagens Automáticas</span> <input type="checkbox"></li>
            <li><span>Notificações</span> <input type="checkbox" checked></li>
            <li><span>Snap to Grid</span> <input type="checkbox"></li>
            <li><span>Mostrar Coordenadas</span> <input type="checkbox"></li>
          </ul>
        </div>
      </div>

      <!-- Visibilidade -->
      <div class="map-section-card">
        <h3><span>Visibilidade</span></h3>
        <div class="map-section-card-content">
          <ul>
            <li><span>Visão dos Jogadores</span> <input type="checkbox" checked></li>
            <li><span>Linha de Visão</span> <input type="checkbox"></li>
            <li><span>Alcance de Movimento</span> <input type="checkbox" checked></li>
          </ul>
        </div>
      </div>

      <!-- Dados -->
      <div class="map-section-card">
        <h3><span>Dados</span></h3>
        <div class="map-section-card-content">
          <ul>
            <li><span>Animação de Rolagem</span> <input type="checkbox"></li>
            <li><span>Som dos Dados</span> <input type="checkbox" checked></li>
            <li><span>Rolagens Públicas</span> <input type="checkbox"></li>
          </ul>
        </div>
      </div>
    </div>

    <!-- ==================== SEÇÃO TOTEMS (NOVO) ==================== -->
    <div class="mapas-section" id="mapas-totems">

      <!-- Formato dos Totems -->
      <div class="map-section-card">
        <h3><span>Formato</span></h3>
        <div class="map-section-card-content">
          <label>Estilo:</label>
          <select>
            <option selected>Circular</option>
            <option>Quadrado</option>
            <option>Hexágono</option>
            <option>Estrela</option>
          </select>

          <label>Borda:</label>
          <select>
            <option selected>Dupla Anel</option>
            <option>Simples</option>
            <option>Sem Borda</option>
            <option>Neon</option>
          </select>
        </div>
      </div>

      <!-- Tamanho dos Totems -->
      <div class="map-section-card">
        <h3><span>Tamanho</span></h3>
        <div class="map-section-card-content">
          <label>Tamanho dos Totems:</label>
          <select>
            <option>Pequeno (80px)</option>
            <option selected>Médio (140px)</option>
            <option>Grande (180px)</option>
            <option>Gigante (220px)</option>
          </select>

          <ul style="margin-top: 12px;">
            <li><span>Redimensionar Automaticamente</span> <input type="checkbox" checked></li>
            <li><span>Escalar com Zoom</span> <input type="checkbox" checked></li>
          </ul>
        </div>
      </div>

      <!-- Cores dos Totems -->
      <div class="map-section-card">
        <h3><span>Cores</span></h3>
        <div class="map-section-card-content">
          <label>Jogadores:</label>
          <div class="color-options">
            <span class="color-swatch" style="background: #10b981;" title="Verde"></span>
            <span class="color-swatch" style="background: #3b82f6;" title="Azul"></span>
            <span class="color-swatch" style="background: #8b5cf6;" title="Roxo"></span>
            <span class="color-swatch" style="background: #f59e0b;" title="Laranja"></span>
          </div>

          <label style="margin-top: 12px;">Inimigos:</label>
          <div class="color-options">
            <span class="color-swatch" style="background: #ef4444;" title="Vermelho"></span>
            <span class="color-swatch" style="background: #dc2626;" title="Vermelho Escuro"></span>
            <span class="color-swatch" style="background: #7f1d1d;" title="Vinho"></span>
          </div>

          <label style="margin-top: 12px;">Neutros:</label>
          <div class="color-options">
            <span class="color-swatch" style="background: #64748b;" title="Cinza"></span>
            <span class="color-swatch" style="background: #78716c;" title="Bege"></span>
            <span class="color-swatch" style="background: #e2e8f0;" title="Claro"></span>
          </div>
        </div>
      </div>

      <!-- Efeitos dos Totems -->
      <div class="map-section-card">
        <h3><span>Efeitos</span></h3>
        <div class="map-section-card-content">
          <ul>
            <li><span>Glow/Brilho</span> <input type="checkbox" checked></li>
            <li><span>Sombra Dinâmica</span> <input type="checkbox" checked></li>
            <li><span>Animação ao Ativo</span> <input type="checkbox" checked></li>
            <li><span>Mostrar Nível</span> <input type="checkbox" checked></li>
            <li><span>Indicador de HP</span> <input type="checkbox" checked></li>
          </ul>
        </div>
      </div>
    </div>

    <!-- Rodapé -->
    <div class="mapas-footer">
      <span><i class="fa-solid fa-circle-check"></i> Mapa Carregado</span>
      <span>Grid: 30x40</span>
      <span>Zoom: 100%</span>
    </div>

  </div>
</div>

)
_musicas.blade.php
(
    <!-- ===================================================== -->
<!-- 🎵 ABA DE MÚSICAS — Frost RPG System                   -->
<!-- ===================================================== -->
<link rel="stylesheet" href="{{ asset('css/pagina%20de%20simulador/modules/aba-music.css') }}">

<div class="tab-content musica-tab" id="aba-musicas">
    <!-- Música Atual -->
    <div class="current-music">
        <div class="cover-frame">
            <img src="https://i.redd.it/vr2tnfgqaeif1.jpeg" class="cover" alt="Capa da Música">
        </div>

        <h2 class="music-title">Nome da Música</h2>
        <p class="music-artist">Artista</p>

        <div class="controls">
            <button class="ctrl-btn" type="button" title="Anterior" aria-label="Anterior">
                ⏮
            </button>
            <button class="ctrl-btn play" type="button" title="Play/Pause" aria-label="Play/Pause">
                ▶
            </button>
            <button class="ctrl-btn" type="button" title="Próxima" aria-label="Próxima">
                ⏭
            </button>
        </div>

        <button class="import-btn" type="button">
            📤 Importar Música
        </button>
    </div>

    <!-- Lista de Músicas -->
    <div class="music-list">
        <h3 class="list-title">Biblioteca</h3>

        <ul>
            <li>
                <span>
                    <strong>Dragons Rising</strong>
                    <p>Arkanix</p>
                </span>
                <button class="play-icon" type="button" title="Reproduzir" aria-label="Reproduzir">
                    ▶
                </button>
            </li>

            <li>
                <span>
                    <strong>Frozen Flames</strong>
                    <p>Luminor</p>
                </span>
                <button class="play-icon" type="button" title="Reproduzir" aria-label="Reproduzir">
                    ▶
                </button>
            </li>

            <li>
                <span>
                    <strong>Golden Breath</strong>
                    <p>Mythrial</p>
                </span>
                <button class="play-icon" type="button" title="Reproduzir" aria-label="Reproduzir">
                    ▶
                </button>
            </li>

            <li>
                <span>
                    <strong>Storm's Requiem</strong>
                    <p>Celestius</p>
                </span>
                <button class="play-icon" type="button" title="Reproduzir" aria-label="Reproduzir">
                    ▶
                </button>
            </li>

            <li>
                <span>
                    <strong>Shadow Dance</strong>
                    <p>Nocturna</p>
                </span>
                <button class="play-icon" type="button" title="Reproduzir" aria-label="Reproduzir">
                    ▶
                </button>
            </li>
        </ul>
    </div>
</div>

)
_timeline.blade.php
(
    <!-- =============================== -->
<!-- ⏳ REGISTRO TEMPORAL DE AÇÕES -->
<!-- =============================== -->

<div class="timeline-toggle" id="timelineToggle" title="Registro de Ações">
    🕰️
</div>

<div class="timeline-panel" id="timelinePanel">

    <div class="timeline-header">
        <span>⏳ Registro Temporal</span>
        <button id="timelineClose">✕</button>
    </div>

    <div class="timeline-content" id="timelineContent">
        <!-- Eventos serão inseridos via JS -->
    </div>

</div>

)
Totens.blade.php
(
    @foreach ($totems ?? [] as $t)
    <div
        class="token {{ $t['type'] }}"
        data-id="{{ $t['id'] }}"
        data-name="{{ $t['name'] }}"
        data-draggable="{{ isset($t['movable']) && !$t['movable'] ? '0' : '1' }}"
        role="button"
        aria-label="{{ $t['name'] }}"
        data-x="{{ $t['x'] }}"
        data-y="{{ $t['y'] }}"
        style="
            top: calc(({{ $t['y'] }} - 0.5) * var(--cell-size));
            left: calc(({{ $t['x'] }} - 0.5) * var(--cell-size));
            border-color: {{ $t['border'] }};
        "
    >
        <img
            src="{{ asset('images/' . $t['image']) }}"
            alt="{{ $t['name'] }}"
            draggable="false"
        >
    </div>
@endforeach

)
CardAvatar.blade.php
(
    {{-- Popup de informações do Avatar --}}
<div class="player-info" id="playerInfo" role="dialog" aria-hidden="true" aria-labelledby="playerName">

    {{-- O HEADER AGORA É O HANDLER --}}
    <div class="info-header" id="dragHandle">
      <img src="https://i.pinimg.com/736x/fc/46/bf/fc46bf9e6787067c3cfd08d0bbca831a.jpg" alt="João Silva">
      <div>
        <h3 id="playerName">João Silva</h3>
        <p><span class="online-dot" aria-hidden="true"></span> Online • Jogador</p>
      </div>

      <button class="close-info" id="closeInfo" aria-label="Fechar">✖</button>
    </div>

    <div class="info-body">
      <p><strong>Personagem:</strong> Aragorn - Guerreiro Nível 5</p>

      <div class="stats-summary">
        <div class="stat hp"><strong>HP</strong><span>85/100</span></div>
        <div class="stat ca"><strong>CA</strong><span>18</span></div>
        <div class="stat nivel"><strong>Nível</strong><span>5</span></div>
      </div>

      <div class="attributes">
        <div><strong>STR</strong><span>16 (+3)</span></div>
        <div><strong>DEX</strong><span>13 (+1)</span></div>
        <div><strong>CON</strong><span>14 (+2)</span></div>
        <div><strong>INT</strong><span>12 (+1)</span></div>
        <div><strong>WIS</strong><span>15 (+2)</span></div>
        <div><strong>CHA</strong><span>10 (0)</span></div>
      </div>

      <div class="info-actions">
        <a href="{{ route('perfil') }}" class="perfil-btn" id="openFicha">👤 Ficha</a>

        @if(Route::has('logout'))
        <form id="logoutForm" method="POST" action="{{ route('logout') }}" style="display:none;">
          @csrf
        </form>
        <button class="sair-btn" id="logoutBtn">🚪 Sair</button>
        @else
        <button class="sair-btn" id="logoutBtn">🚪 Sair</button>
        @endif
      </div>
    </div>
</div>

{{-- CSS mínimo --}}
<style>
    .player-info { display:none; }
    .player-info.active { display:block; }

    /* Indica que o header é arrastável */
    #dragHandle {
        cursor: grab;
        user-select: none;
    }

    #dragHandle:active {
        cursor: grabbing;
    }
</style>

{{-- JS --}}
<script>
document.addEventListener("DOMContentLoaded", () => {
    const card = document.getElementById("playerInfo");
    const handle = document.getElementById("dragHandle");

    let isDragging = false;
    let offsetX = 0;
    let offsetY = 0;

    const startDrag = (e) => {
        isDragging = true;
        const rect = card.getBoundingClientRect();

        const clientX = e.touches ? e.touches[0].clientX : e.clientX;
        const clientY = e.touches ? e.touches[0].clientY : e.clientY;

        offsetX = clientX - rect.left;
        offsetY = clientY - rect.top;
    };

    const duringDrag = (e) => {
        if (!isDragging) return;

        const clientX = e.touches ? e.touches[0].clientX : e.clientX;
        const clientY = e.touches ? e.touches[0].clientY : e.clientY;

        let newX = clientX - offsetX;
        let newY = clientY - offsetY;

        const maxX = window.innerWidth - card.offsetWidth;
        const maxY = window.innerHeight - card.offsetHeight;

        card.style.left = Math.max(0, Math.min(newX, maxX)) + "px";
        card.style.top = Math.max(0, Math.min(newY, maxY)) + "px";
        card.style.position = "fixed";
        card.style.bottom = "auto";
    };

    const stopDrag = () => {
        isDragging = false;
    };

    handle.addEventListener("mousedown", startDrag);
    window.addEventListener("mousemove", duringDrag);
    window.addEventListener("mouseup", stopDrag);

    handle.addEventListener("touchstart", startDrag);
    window.addEventListener("touchmove", duringDrag, { passive: false });
    window.addEventListener("touchend", stopDrag);
});
</script>

)
Ficha.blade.php
(
    <!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Ficha — Grimório Arcano Premium</title>

  <!-- Tipografia refinada -->
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap" rel="stylesheet">

  <!-- CSS principal -->
  <link rel="stylesheet" href="{{ asset('css/pages/character-sheet.css') }}">

  <!-- Chart.js -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <!-- Assets (mantido) -->
  <script>
    window.__ASSETS = {
      slotLocked: "{{ asset('img/slot_locked.png') }}",
      slotAvailable: "{{ asset('img/slot_available.png') }}",
      spellsBase: "{{ asset('img/spells/') }}"
    };
  </script>

</head>

<body>

  <div class="scale-wrapper">
    <div class="scale-content">
      <div class="layout">

        <!-- LEFT PANEL -->
        <aside class="panel left">

          <div class="title">Identidade</div>

          <div class="avatar">
            <img src="{{ $personagem->avatar_url ?? 'https://i.pinimg.com/736x/2b/8e/26/2b8e26f11887ff53dc7e91c41924a411.jpg' }}" alt="Avatar" />
          </div>

          <div class="id-table">
            <div><strong>Nome</strong><span>{{ $personagem->nome ?? 'Ashlynn' }}</span></div>
            <div><strong>Raça</strong><span>{{ $personagem->raca ?? 'Elfa' }}</span></div>
            <div><strong>Classe</strong><span>{{ $personagem->classe ?? 'Feiticeira' }}</span></div>
            <div><strong>Nível</strong><span>{{ $personagem->nivel ?? '11' }}</span></div>
            <div><strong>XP</strong><span>{{ $personagem->xp ?? '12.068 / 15.000' }}</span></div>
            <div><strong>Tendência</strong><span>{{ $personagem->tendencia ?? 'Neutra Boa' }}</span></div>
            <div><strong>Antecedente</strong><span>{{ $personagem->antecedente ?? 'Sábia' }}</span></div>
          </div>

          <div class="title" style="margin-top:12px">Atributos</div>

          <div class="attr-grid">
            <div class="attr"><div class="lbl">FOR</div><div class="v">{{ $personagem->forca ?? '10' }}</div><div class="m">{{ $personagem->forca_mod ?? '+0' }}</div></div>
            <div class="attr"><div class="lbl">DES</div><div class="v">{{ $personagem->destreza ?? '14' }}</div><div class="m">{{ $personagem->destreza_mod ?? '+2' }}</div></div>
            <div class="attr"><div class="lbl">CON</div><div class="v">{{ $personagem->constituicao ?? '16' }}</div><div class="m">{{ $personagem->constituicao_mod ?? '+3' }}</div></div>
            <div class="attr"><div class="lbl">INT</div><div class="v">{{ $personagem->inteligencia ?? '12' }}</div><div class="m">{{ $personagem->inteligencia_mod ?? '+1' }}</div></div>
            <div class="attr"><div class="lbl">SAB</div><div class="v">{{ $personagem->sabedoria ?? '15' }}</div><div class="m">{{ $personagem->sabedoria_mod ?? '+2' }}</div></div>
            <div class="attr"><div class="lbl">CAR</div><div class="v">{{ $personagem->carisma ?? '18' }}</div><div class="m">{{ $personagem->carisma_mod ?? '+4' }}</div></div>
          </div>

        </aside>

        <!-- CENTER PANEL -->
        <main class="panel center">

          <!-- Abas -->
          <div class="tabs">
            <button class="tab active" data-tab="tab-combate">Combate</button>
            <button class="tab" data-tab="tab-pericias">Perícias</button>
            <button class="tab" data-tab="tab-magias">Magias</button>
            <button class="tab" data-tab="tab-inventario">Inventário</button>
          </div>

          <!-- ===================== COMBATE ===================== -->
          <section id="tab-combate" class="tab-panel">

            <div class="title">Gráfico de Atributos</div>
            <div class="chart-wrapper">
              <canvas id="radarChart"></canvas>
            </div>

            <div class="title" style="margin-top:10px">Combate</div>

            <div class="combat-grid">
              <div class="combat-box">CA<div class="big">{{ $personagem->ca ?? '16' }}</div></div>
              <div class="combat-box">Iniciativa<div class="big">{{ $personagem->iniciativa ?? '+2' }}</div></div>
              <div class="combat-box">Desloc.<div class="big">{{ $personagem->deslocamento ?? '9m' }}</div></div>
              <div class="combat-box">HP Atual<div class="big">{{ $personagem->hp_atual ?? '68' }}</div></div>
              <div class="combat-box">HP Máx.<div class="big">{{ $personagem->hp_maximo ?? '74' }}</div></div>
              <div class="combat-box">Dados Vida<div class="big">{{ $personagem->dados_vida ?? '11d6' }}</div></div>
              <div class="combat-box">PV Temp.<div class="big">{{ $personagem->pv_temporario ?? '8' }}</div></div>
              <div class="combat-box">Proficiência<div class="big">{{ $personagem->proficiencia ?? '+4' }}</div></div>
              <div class="combat-box">Percepção<div class="big">{{ $personagem->percepcao ?? '14' }}</div></div>
            </div>

          </section>

          <!-- ===================== PERÍCIAS ===================== -->
          <section id="tab-pericias" class="tab-panel" style="display:none">

            <div class="title">Perícias</div>

            <!-- GRID DE PERÍCIAS: cards claros, responsivos -->
            <div class="skills-grid" id="skills-grid">
              
              @forelse($pericias ?? [] as $pericia)
                <div class="skill-card {{ $pericia['proficiente'] ? 'proficient' : '' }}">
                  <div class="skill-left">
                    <div class="skill-name">{{ $pericia['nome'] }}</div>
                    <div class="skill-attr">({{ $pericia['atributo'] }})</div>
                  </div>
                  <div class="skill-right">{{ $pericia['valor'] }} {{ $pericia['proficiente'] ? '★' : '' }}</div>
                </div>
              @empty
                <!-- Perícias padrão se não houver dados -->
                <div class="skill-card">
                  <div class="skill-left">
                    <div class="skill-name">Acrobacia</div>
                    <div class="skill-attr">(DEX)</div>
                  </div>
                  <div class="skill-right">+2</div>
                </div>

                <div class="skill-card proficient">
                  <div class="skill-left">
                    <div class="skill-name">Arcanismo</div>
                    <div class="skill-attr">(INT)</div>
                  </div>
                  <div class="skill-right">+5 ★</div>
                </div>

                <div class="skill-card">
                  <div class="skill-left">
                    <div class="skill-name">Atletismo</div>
                    <div class="skill-attr">(STR)</div>
                  </div>
                  <div class="skill-right">+0</div>
                </div>

                <div class="skill-card">
                  <div class="skill-left">
                    <div class="skill-name">Enganação</div>
                    <div class="skill-attr">(CHA)</div>
                  </div>
                  <div class="skill-right">+7</div>
                </div>

                <div class="skill-card">
                  <div class="skill-left">
                    <div class="skill-name">História</div>
                    <div class="skill-attr">(INT)</div>
                  </div>
                  <div class="skill-right">+1</div>
                </div>

                <div class="skill-card proficient">
                  <div class="skill-left">
                    <div class="skill-name">Investigação</div>
                    <div class="skill-attr">(INT)</div>
                  </div>
                  <div class="skill-right">+1 ★</div>
                </div>

                <div class="skill-card">
                  <div class="skill-left">
                    <div class="skill-name">Medicina</div>
                    <div class="skill-attr">(WIS)</div>
                  </div>
                  <div class="skill-right">+2</div>
                </div>

                <div class="skill-card">
                  <div class="skill-left">
                    <div class="skill-name">Natureza</div>
                    <div class="skill-attr">(INT)</div>
                  </div>
                  <div class="skill-right">+1</div>
                </div>

                <div class="skill-card proficient">
                  <div class="skill-left">
                    <div class="skill-name">Percepção</div>
                    <div class="skill-attr">(WIS)</div>
                  </div>
                  <div class="skill-right">+4 ★</div>
                </div>

                <div class="skill-card">
                  <div class="skill-left">
                    <div class="skill-name">Persuasão</div>
                    <div class="skill-attr">(CHA)</div>
                  </div>
                  <div class="skill-right">+6</div>
                </div>

                <div class="skill-card">
                  <div class="skill-left">
                    <div class="skill-name">Sobrevivência</div>
                    <div class="skill-attr">(WIS)</div>
                  </div>
                  <div class="skill-right">+2</div>
                </div>
              @endforelse

            </div>

            <!-- ============================
                 ESPECIALIZAÇÕES (renderizadas via JS)
                 ============================ -->
            <div class="title" style="margin-top:18px;">Especializações</div>
            <div id="spec-grid" class="spec-grid">
              <!-- preenchido dinamicamente -->
            </div>

          </section>

          <!-- ===================== MAGIAS ===================== -->
          <section id="tab-magias" class="tab-panel" style="display:none">

            <div class="title">Espaços de Magia</div>
            <div class="spell-slots"></div>

            <div class="title" style="margin-top:12px;">Magias Conhecidas</div>
            <div class="spell-list"></div>

          </section>

          <!-- ================= POPUP ARCANO MINIMALISTA ================= -->

          <div class="spell-backdrop" id="spell-backdrop"></div>

          <div class="spell-popup" id="spell-popup" role="dialog" aria-hidden="true">

            <div class="popup-header" id="popup-drag">
              <span class="popup-title" id="detail-name">Título</span>
              <button class="popup-close" id="popup-close-btn">✕</button>
            </div>

            <div class="popup-body">

              <img id="detail-thumb" class="popup-thumb" src="" alt="Miniatura">

              <div class="popup-meta">
                <span id="detail-level"></span>
                <span id="detail-school"></span>
                <span id="detail-concentration"></span>
              </div>

              <div class="popup-info"><strong>Tempo de Conjuração:</strong> <span id="detail-cast"></span></div>
              <div class="popup-info"><strong>Alcance:</strong> <span id="detail-range"></span></div>
              <div class="popup-info"><strong>Duração:</strong> <span id="detail-duration"></span></div>
              <div class="popup-info"><strong>Componentes:</strong> <span id="detail-components"></span></div>

              <div class="popup-info">
                <strong>Descrição:</strong>
                <p id="detail-description"></p>
              </div>

            </div>
          </div>

            <!-- ===================== INVENTÁRIO ===================== -->
            <section id="tab-inventario" class="tab-panel" style="display:none">

              <div class="panel-title">INVENTORY</div>

              <!-- ============================================================
                 SEÇÃO DE EQUIPADOS
              ============================================================ -->
              <div class="equipped-section">
                  <h3 class="section-title">EQUIPPED</h3>

                  <div class="equipped-grid">

                    @forelse($equipados ?? [] as $item)
                      <div class="item-card equipped-item"
                        data-name="{{ $item['nome'] }}"
                        data-type="{{ $item['tipo'] }}"
                        data-attack="{{ $item['ataque'] ?? '' }}"
                        data-magic="{{ $item['magia'] ?? '0' }}"
                        data-effect-name="{{ $item['efeito_nome'] ?? '' }}"
                        data-effect-desc="{{ $item['efeito_desc'] ?? '' }}"
                        data-weight="{{ $item['peso'] ?? '' }}"
                        data-equipped="true"
                        data-str="{{ $item['str'] ?? '' }}"
                        data-level="{{ $item['level'] ?? '' }}"
                      >
                        <span class="marker equipped">E</span>
                        <img src="{{ $item['imagem'] }}" alt="{{ $item['nome'] }}">
                      </div>
                    @empty
                      <!-- Itens padrão se não houver dados -->
                      <!-- ESPADA -->
                      <div class="item-card equipped-item"
                        data-name="Espada Longa"
                        data-type="Weapon"
                        data-attack="+4"
                        data-magic="0"
                        data-effect-name="Golpe Estendido"
                        data-effect-desc="Aumenta o alcance de ataque em 5 pés"
                        data-weight="3 lbs"
                        data-equipped="true"
                        data-str="12"
                        data-level="2"
                      >
                        <span class="marker equipped">E</span>
                        <img src="https://i.pinimg.com/736x/d6/51/ed/d651ed3dd879a6161a93e5d50bcfb287.jpg" alt="Espada Longa">
                      </div>

                      <!-- CORDA -->
                      <div class="item-card equipped-item"
                        data-name="Corda de Explorador"
                        data-type="Tool"
                        data-effect-name="Escalada Segura"
                        data-effect-desc="30 metros de corda reforçada para escalada e amarração"
                        data-weight="10 lbs"
                        data-equipped="true"
                      >
                        <span class="marker equipped">E</span>
                        <img src="https://i.pinimg.com/736x/18/82/81/188281d0a1dbeb9a4e216036f60b2764.jpg" alt="Corda">
                      </div>

                      <div class="slot-empty">EMPTY</div>
                      <div class="slot-empty">EMPTY</div>
                    @endforelse

                  </div>
                </div>

                <!-- ============================================================
                   SEÇÃO INVENTORY ITEMS
                ============================================================ -->
                <div class="inventory-section">
                  <h3 class="section-title">INVENTORY ITEMS</h3>

                  <div class="grid">

                    @forelse($inventario ?? [] as $item)
                      <div class="item-card"
                        data-name="{{ $item['nome'] }}"
                        data-type="{{ $item['tipo'] }}"
                        data-magic="{{ $item['magia'] ?? '' }}"
                        data-effect-name="{{ $item['efeito_nome'] ?? '' }}"
                        data-effect-desc="{{ $item['efeito_desc'] ?? '' }}"
                        data-weight="{{ $item['peso'] ?? '' }}"
                        data-str="{{ $item['str'] ?? '' }}"
                        data-dex="{{ $item['dex'] ?? '' }}"
                        data-level="{{ $item['level'] ?? '' }}"
                        data-desc="{{ $item['descricao'] ?? '' }}"
                      >
                        @if($item['quantidade'] > 1)
                          <span class="qty">x{{ $item['quantidade'] }}</span>
                        @endif
                        <img src="{{ $item['imagem'] }}" alt="{{ $item['nome'] }}">
                      </div>
                    @empty
                      <!-- Itens padrão se não houver dados -->
                      <!-- POÇÃO COM CONSUMO -->
                      <div class="item-card"
                        data-name="Poção de Cura"
                        data-type="Consumable"
                        data-effect-name="Regeneração Rápida"
                        data-effect-desc="Restaura 2d4+2 pontos de vida imediatamente"
                        data-weight="0.5 lbs"
                        data-str="0"
                        data-level="1"
                        data-desc="Uma poção vermelha que brilha levemente"
                      >
                        <span class="qty">x9</span>
                        <img src="https://i.pinimg.com/736x/f3/43/d1/f343d1da6dcceb483aba6c848a2a7c71.jpg" alt="Poção de Cura">
                      </div>

                      <!-- ESFERA -->
                      <div class="item-card"
                        data-name="Esfera Arcana"
                        data-type="Artifact"
                        data-magic="+2"
                        data-effect-name="Amplificação Mágica"
                        data-effect-desc="Aumenta o dano de feitiços em 25% e reduz custo de mana em 10%"
                        data-weight="1.2 lbs"
                        data-dex="10"
                        data-level="3"
                        data-desc="Uma esfera translúcida com energia arcana pulsante"
                      >
                        <span class="qty">x2</span>
                        <img src="https://i.pinimg.com/736x/55/ef/ab/55efabf078ac39fdb8bdc4b2395cefa3.jpg" alt="Esfera Arcana">
                      </div>

                      <!-- LIVRO -->
                      <div class="item-card"
                        data-name="Livro Antigo"
                        data-type="Tome"
                        data-magic="+1"
                        data-effect-name="Sabedoria Antiga"
                        data-effect-desc="Concede +1 em testes de Conhecimento Arcano"
                        data-weight="1 lb"
                        data-desc="Um livro envelhecido com páginas frágeis repletas de runas arcanas"
                      >
                        <span class="qty">x6</span>
                        <img src="https://i.pinimg.com/736x/ea/08/1c/ea081cf2e0f2c8a2b3678b4a26e15f04.jpg" alt="Livro Antigo">
                      </div>

                      <!-- MACHADO -->
                      <div class="item-card"
                        data-name="Machado de Batalha"
                        data-type="Weapon"
                        data-attack="+3"
                        data-effect-name="Golpe Desarmante"
                        data-effect-desc="Causa dano adicional a inimigos não-humanoides"
                        data-weight="6 lbs"
                        data-str="14"
                        data-level="3"
                        data-desc="Um machado de aço pesado com lâmina afiada e manchada de antigas batalhas"
                      >
                        <img src="https://i.pinimg.com/736x/8b/1b/28/8b1b28f25771375d8ec9b9ac3778eb0c.jpg" alt="Machado de Batalha">
                      </div>

                      <!-- ANEL -->
                      <div class="item-card"
                        data-name="Anel Rúnico"
                        data-type="Accessory"
                        data-magic="+1"
                        data-effect="Proteção Arcana"
                        data-weight="0.1 lb"
                        data-dex="8"
                      >
                        <span class="qty">x3</span>
                        <img src="https://i.pinimg.com/736x/fb/e9/44/fbe9444e04fdd59f2008f5f0782fc2f9.jpg" alt="Anel Rúnico">
                      </div>

                      <!-- ADAGA -->
                      <div class="item-card"
                        data-name="Adaga Fina"
                        data-type="Weapon"
                        data-attack="+4"
                        data-effect="Golpe Furtivo"
                        data-weight="1 lb"
                        data-dex="12"
                      >
                        <img src="https://i.pinimg.com/1200x/83/95/6f/83956f9cf3e0362e5b8d11a6cb4d463e.jpg" alt="Adaga Fina">
                      </div>
                    @endforelse

                  </div>
                </div>

                <div class="footer-info">
                  <span class="filter">ALL</span>
                  <span class="filter">WEAPONS</span>
                  <span class="weight">{{ $peso_total ?? '25.7' }} / 100 LBS</span>
                </div>

              <!-- ============================================================
                 PAINEL DE DETALHES PREMIUM (template - será clonado para o painel direito)
              ============================================================ -->
              <template id="inventory-details-template">
                <div class="details-panel">
                  
                  <!-- Item Image com Aura -->
                  <div class="item-showcase">
                    <div class="showcase-aura"></div>
                    <img id="item-image" src="https://i.pinimg.com/736x/f3/43/d1/f343d1da6dcceb483aba6c848a2a7c71.jpg" alt="item">
                  </div>

                  <!-- Conteúdo com Scroll -->
                  <div class="details-content">
                    
                    <!-- Título e Tipo -->
                    <div class="item-header">
                      <h2 id="item-name">Selecione um item</h2>
                      <div class="item-type" id="item-type">—</div>
                    </div>

                    <!-- Descrição Principal -->
                    <div class="section">
                      <div class="section-title">Descrição</div>
                      <p class="item-desc" id="item-desc">Clique em um item para ver seus detalhes...</p>
                    </div>

                    <!-- Stats Básicos -->
                    <div class="section">
                      <div class="section-title">Propriedades</div>
                      <div class="properties-grid" id="item-stats">
                        <div class="property">
                          <span class="prop-label">Tipo</span>
                          <span class="prop-value">—</span>
                        </div>
                        <div class="property">
                          <span class="prop-label">Peso</span>
                          <span class="prop-value">—</span>
                        </div>
                      </div>
                    </div>

                    <!-- Efeito Especial -->
                    <div class="section" id="effect-section" style="display:none;">
                      <div class="section-title">Efeito Especial</div>
                      <div class="effect-box">
                        <p class="effect-name" id="effect-name">—</p>
                        <p class="effect-desc" id="effect-desc">—</p>
                      </div>
                    </div>

                    <!-- Pré-requisitos -->
                    <div class="section" id="req-section" style="display:none;">
                      <div class="section-title">Pré-Requisitos</div>
                      <div class="requirements" id="item-reqs">
                        <div class="req-item">STR: —</div>
                        <div class="req-item">DEX: —</div>
                        <div class="req-item">Nível: —</div>
                      </div>
                    </div>

                    <!-- Botões de Ação -->
                    <div class="action-buttons">
                      <button id="equip-btn" disabled>Equipar</button>
                      <button id="consume-btn" disabled>Consumir Item</button>
                    </div>

                  </div>

                </div>
              </template>

            </section>

        </main>

        <!-- RIGHT PANEL -->
        <aside class="panel right">

          <div class="title">Traços & Características</div>
          <textarea placeholder="Traços raciais, habilidades de classe, feats...">{{ $personagem->tracos ?? '' }}</textarea>

          <div class="title" style="margin-top:10px">Anotações</div>
          <textarea placeholder="Personalidade, Ideais, Vínculos, Fraquezas...">{{ $personagem->anotacoes ?? '' }}</textarea>

          <div class="title" style="margin-top:10px">Recursos</div>
          <div class="box">🎇 Pontos de Feitiçaria: <strong>{{ $personagem->pontos_feiticaria ?? '6' }}</strong></div>
          <div class="box">🔥 Metamagia: {{ $personagem->metamagia ?? 'Potencializar / Distorcer' }}</div>

        </aside>

      </div>
    </div>
  </div>

  <!-- JS externo principal (mantido) -->
  <script src="{{ asset('js/pagina%20de%20simulador/ficha.js') }}"></script>

  <!--
    Script pequeno e independente para as Especializações:
    - Sem JSON externo
    - Lê os cards de perícia já presentes no HTML
    - Renderiza "Desbloqueado" ou "Requer: ..." em spec-grid
    - Executa após o pagina.js para garantir que o restante já tenha inicializado
  -->
  <script>
    (function () {
      // util: extrai +X de um texto como "+5 ★" ou "+2"
      function getSkillValue(text) {
        const match = String(text).match(/(-?\d+)/);
        return match ? parseInt(match[1], 10) : 0;
      }

      // Lê cards de perícia do DOM e monta um mapa { "acrobacia": 2, ... }
      function readSkillsFromDOM() {
        const map = {};
        const container = document.querySelector("#tab-pericias .skills-grid");
        if (!container) return map;

        const cards = container.querySelectorAll(".skill-card");
        cards.forEach(card => {
          const nameEl = card.querySelector(".skill-name");
          const valEl = card.querySelector(".skill-right");
          if (!nameEl || !valEl) return;

          const key = nameEl.textContent.trim().toLowerCase();
          const val = getSkillValue(valEl.textContent);
          map[key] = val;
        });

        return map;
      }

      // Lista fixa de especializações e seus requisitos (sem JSON externo)
      // Cada entrada tem: nome, icone, req (array de nomes exatos como aparecem nos .skill-name) e min (valor mínimo da soma)
      const SPEC_LIST = [
        { name: "Negociador", icon: "🎭", req: ["enganação", "persuasão"], min: 10 },
        { name: "Investigador", icon: "🕵️‍♂️", req: ["investigação", "percepção"], min: 10 },
        { name: "Erudito Arcano", icon: "📚", req: ["arcanismo", "história"], min: 10 },
        { name: "Rastreador", icon: "🐾", req: ["sobrevivência", "natureza"], min: 10 },
        // exemplo adicional: maior requisito
        { name: "Mago Pesquisador", icon: "🔮", req: ["arcanismo", "investigação"], min: 12 }
      ];

      // Renderiza os cards de especialização
      function renderSpecializations() {
        const target = document.getElementById("spec-grid");
        if (!target) return;

        const skills = readSkillsFromDOM();
        target.innerHTML = ""; // limpa

        SPEC_LIST.forEach(spec => {
          let total = 0;
          const missing = [];

          spec.req.forEach(r => {
            const val = skills[r.toLowerCase()] || 0;
            total += val;
            if (!(r.toLowerCase() in skills)) missing.push(r);
          });

          const unlocked = total >= spec.min;

          const card = document.createElement("div");
          card.className = "spec-card " + (unlocked ? "unlocked" : "locked");
          card.innerHTML = `
            <div class="spec-icon">${spec.icon}</div>
            <div class="spec-content">
              <div class="spec-name">${spec.name}</div>
              <div class="spec-req">${unlocked ? "Desbloqueado" : `Requer: ${spec.req.join(" + ")} ≥ ${spec.min}`}</div>
            </div>
          `;

          target.appendChild(card);
        });
      }

      // Observador: se os valores das perícias mudarem dinamicamente, re-renderiza
      function attachMutationWatch() {
        const container = document.querySelector("#tab-pericias .skills-grid");
        if (!container) return;

        const obs = new MutationObserver(() => {
          renderSpecializations();
        });

        obs.observe(container, { childList: true, subtree: true, characterData: true });
      }

      // Inicialização segura após DOMContentLoaded e após pagina.js carregar
      document.addEventListener("DOMContentLoaded", () => {
        // delay leve para garantir scripts externos inicializados
        setTimeout(() => {
          renderSpecializations();
          attachMutationWatch();
        }, 60);
      });

      // Exponha função útil para debug/uso manual: window.updateSpecs()
      window.updateSpecs = renderSpecializations;
    })();
  </script>

</body>
</html>
)
Iniciativa.blade.php
(
    <aside class="painel-Iniciativa initiative-panel">

  <!-- 🔙 Botão de Voltar -->
  <link rel="stylesheet" href="{{ asset('css/pagina%20de%20simulador/panels/Painel-Iniciativa.css') }}">
  <link rel="stylesheet" href="{{ asset('css/pagina%20de%20simulador/components/user-avatar-card.css') }}">

  <div class="initiative-header">
    <button class="back-btn" title="Voltar">
      <i class="fa-solid fa-arrow-left"></i>
    </button>
  </div>

  <h2>Ordem de Iniciativa</h2>

  <!-- ================= TOP BAR ================= -->
  <div class="panel-top">
    <button class="btn-icon" aria-label="Voltar">←</button>

    <div class="chronometer">
      <button class="btn-icon" id="playPause">▶</button>
      <span id="time">00:00</span>
    </div>

    <button class="btn-icon" aria-label="Avançar">→</button>
  </div>

  <!-- ================= ENTIDADE ATIVA ================= -->
  <div class="active-entity" aria-label="Entidade ativa">
    <div class="entity-card">

      <!-- IMAGEM PRINCIPAL -->
      <div class="entity-image">
        <img src="https://i.pinimg.com/736x/e0/e5/26/e0e5268c4ba0777cb81875e8325dca9c.jpg" alt="Frost">
      </div>

      <!-- INFORMAÇÕES -->
      <div class="entity-info">

        <!-- NOME -->
        <div class="entity-name-box">
          <span class="entity-name">Frost</span>
        </div>

        <!-- VIDA -->
        <div class="bar-group">
          <span class="bar-label">Vida</span>
          <div class="bar life">
            <div class="fill" style="width: 80%"></div>
          </div>
        </div>

        <!-- ESTAMINA -->
        <div class="bar-group">
          <span class="bar-label">Estamina</span>
          <div class="bar stamina">
            <div class="fill" style="width: 55%"></div>
          </div>
        </div>

        <!-- STATUS / EFEITOS -->
        <div class="status-container">
          <span class="status freeze" data-desc="O jogador está congelado. Não pode agir e sofre redução de velocidade por 2 turnos.">
            ❄ Congelado
          </span>

          <span class="status buff" data-desc="A defesa do jogador está aumentada em 20% por 3 turnos.">
            🛡 Defesa ↑
          </span>
        </div>

      </div>
    </div>
  </div>

  <!-- ================= ORDEM DE INICIATIVA ================= -->
  <div class="initiative" aria-label="Ordem de iniciativa">
    <div class="initiative-track">

      <div class="init-icon active" data-entity="frost" title="Frost">
        <img src="https://i.pinimg.com/736x/e0/e5/26/e0e5268c4ba0777cb81875e8325dca9c.jpg" alt="Frost">
      </div>

      <div class="init-icon" data-entity="henrique" title="Henrique">
        <img src="https://i.pinimg.com/736x/f3/87/73/f38773d79af3886e8322b9bf3c317a6d.jpg" alt="Henrique">
      </div>

      <div class="init-icon" data-entity="dragao" title="Dragão de Fogo">
        <img src="https://i.pinimg.com/736x/35/ed/2f/35ed2f5b09fcf9696bad5a888011ff3c.jpg" alt="Dragão de Fogo">
      </div>

      <div class="init-icon" data-entity="orc" title="Orc de Guerra">
        <img src="https://i.pinimg.com/736x/22/86/a1/2286a1c89eede57333538376274c96c0.jpg" alt="Orc de Guerra">
      </div>

    </div>
  </div>

  <!-- ================= AÇÕES ================= -->
  <div class="action-container">

    <!-- CATEGORIAS -->
    <div class="actions-vertical" aria-label="Categorias de ação">
      <button class="category-btn" data-category="attack">Ataque 🔥</button>
      <button class="category-btn" data-category="magic">Magia ✨</button>
      <button class="category-btn" data-category="defense">Defesa 🛡</button>
      <button class="category-btn" data-category="item">Item 🧪</button>
    </div>

    <!-- OPÇÕES -->
    <div id="options-panel" class="options-list-panel" aria-label="Ações disponíveis">
      <!-- JS injeta aqui -->
    </div>

  </div>

  <!-- Alternador de Tema -->
  <div class="theme-toggle">
    <span>🌙</span>
    <label class="switch">
      <input type="checkbox" id="themeSwitch">
      <span class="slider"></span>
    </label>
    <span>☀️</span>
  </div>

  {{-- Avatar trigger --}}
  <div class="player-avatar" id="playerAvatar" role="button" aria-label="Abrir menu do jogador" tabindex="0">
    <img src="https://i.pinimg.com/736x/fc/46/bf/fc46bf9e6787067c3cfd08d0bbca831a.jpg" alt="João Silva">
    <span class="status-dot"></span>
  </div>

  {{-- Importar Card Avatar com Popup de informações --}}
  @include('pagina de simulador.includes.CardAvatar')

  {{-- Script (coloque antes do </body> ou no fim do template) --}}
  <script>
    (function() {
      const avatar = document.getElementById('playerAvatar');
      const popup = document.getElementById('playerInfo');
      const closeBtn = document.getElementById('closeInfo');
      const logoutBtn = document.getElementById('logoutBtn');
      const logoutForm = document.getElementById('logoutForm'); // pode ser null se rota não existir
      if (!avatar || !popup) {
        console.warn('playerAvatar ou playerInfo não encontrados.');
        return;
      }
      // Toggle do popup — também seta aria-hidden
      function togglePopup(force) {
        const isActive = popup.classList.contains('active');
        const shouldOpen = (typeof force === 'boolean') ? force : !isActive;
        popup.classList.toggle('active', shouldOpen);
        popup.setAttribute('aria-hidden', !shouldOpen);
        if (shouldOpen) {
          // foco acessível
          closeBtn?.focus();
          document.body.style.overflow = 'hidden';
        } else {
          document.body.style.overflow = '';
        }
      }
      // Abre/fecha ao clicar no avatar
      avatar.addEventListener('click', (e) => {
        e.stopPropagation();
        togglePopup();
      });
      // Permitir abrir com Enter/Space quando em foco
      avatar.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' || e.key === ' ') {
          e.preventDefault();
          togglePopup(true);
        }
      });
      // Fecha com o X
      closeBtn?.addEventListener('click', (e) => {
        e.stopPropagation();
        togglePopup(false);
      });
      // Fecha clicando fora do popup
      document.addEventListener('click', (e) => {
        if (!popup.contains(e.target) && !avatar.contains(e.target)) {
          togglePopup(false);
        }
      });
      // Fecha com ESC
      document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') togglePopup(false);
      });
      // Logout: se houver form (rota existe) envia POST; senão, fallback (ex: alert ou redirect manual)
      logoutBtn?.addEventListener('click', (e) => {
        e.stopPropagation();
        // Se existir form de logout -> submit (mais seguro para Laravel)
        if (logoutForm) {
          logoutForm.submit();
          return;
        }
        // fallback: aqui não usamos route('logout') para evitar erro; faça redirect manual para sua rota de logout
        // ex: window.location.href = '/logout'; // se sua rota GET existir
        // Por enquanto mostro exemplo:
        togglePopup(false);
        alert('Rota de logout não encontrada. Configure uma rota POST nomeada "logout" em web.php se desejar logout funcional.');
      });
      // Ajustes de z-index
      popup.style.zIndex = 1000;
      avatar.style.zIndex = 1100;
    })();
  </script>

</aside>
{{-- Scripts --}}
<script src="{{ asset('js/pagina%20de%20simulador/iniciativa.js') }}"></script>

)
Interacoes.blade.php
(
    <div class="painel-Interacoes interaction-panel">
    <link rel="stylesheet" href="{{ asset('css/pagina%20de%20simulador/panels/Painel-Interação.css') }}">
    
    {{-- Importa as abas superiores --}}
    @include('pagina de simulador.includes.Interacoes._abas')

    {{-- Conteúdos das abas --}}
    <div class="tab-content" id="aba-chat">
        @include('pagina de simulador.includes.Interacoes._chat')
    </div>

    <div class="tab-content" id="aba-fichas" style="display:none;">
        @include('pagina de simulador.includes.Interacoes._fichas')
    </div>

    <div class="tab-content" id="aba-musicas" style="display:none;">
        @include('pagina de simulador.includes.Interacoes._musicas')
    </div>

    <div class="tab-content" id="aba-mapas" style="display:none;">
        @include('pagina de simulador.includes.Interacoes._mapas')
    </div>

    <div class="tab-content" id="aba-config" style="display:none;">
        @include('pagina de simulador.includes.Interacoes._config')
    </div>
</div>

{{-- Scripts --}}
<script src="{{ asset('js/pagina%20de%20simulador/interacoes.js') }}"></script>

<script src="{{ asset('js/pagina%20de%20simulador/modules/aba_chat.js') }}"></script>
<script src="{{ asset('js/pagina%20de%20simulador/modules/aba_fichas.js') }}"></script>
<script src="{{ asset('js/pagina%20de%20simulador/modules/aba_musicas.js') }}"></script>
<script src="{{ asset('js/pagina%20de%20simulador/modules/aba_mapas.js') }}"></script>
<script src="{{ asset('js/pagina%20de%20simulador/modules/aba_config.js') }}"></script>
)
Map.blade.php
(
    <div class="painel-mapa">
    <link rel="stylesheet" href="{{ asset('css/pagina%20de%20simulador/panels/Painel-Mapa.css') }}">
    
    <div class="map-area" id="map-area">

        <div class="vtt" style="--cell-size: {{ $gridSize ?? 50 }}px;">
            <div class="map">

                <!-- MAPA -->
                <img
                    src="{{ asset('images/map.jpg') }}"
                    class="map-image"
                    alt="Mapa"
                    draggable="false"
                >

                <!-- GRID -->
                <div class="grid" aria-hidden="true"></div>

                <!-- DESTAQUE -->
                <div class="cell-highlight" aria-hidden="true"></div>

                <!-- TOTENS -->
                @include('pagina de simulador.includes.Totens.Totens')

                {{-- TIMELINE --}}
                @include('pagina de simulador.includes.mapa._timeline')

            </div>
        </div>

    </div>
</div>

)

pagina de simulador.index.blade.php
(
@extends('layouts.simulador')

@section('body-class', 'rpg-container')

@section('content')

    {{-- Painel de iniciativa --}}
    @include('pagina de simulador.includes.Iniciativa')

    {{-- MAPA (contém o include dos totens internamente) --}}
    @include('pagina de simulador.mapa.Map')

    {{-- Painel de interações / ações --}}
    @include('pagina de simulador.includes.Interacoes')

@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/pagina%20de%20simulador/layout_mestre_simulador.css') }}">
@endpush

@push('scripts')
    <script type="module" src="{{ asset('js/pagina%20de%20simulador/mapa/mapa.js') }}"></script>
@endpush
)




painel-acoes.blade.php
(
    <link rel="stylesheet" href="{{ asset('css/formulario/painel_acoes_simples.css') }}">

<nav class="acoes-panel">
    {{-- BOTÕES COMUNS --}}
    <a href="{{ route('biblioteca.home') }}" class="acao-btn">
        <span class="acao-btn-icon">⬅</span>
        <span class="acao-btn-text">Voltar ao Menu</span>
    </a>
    
    <a href="{{ route('biblioteca.lista', $tipoAtual ?? 'criatura') }}" class="acao-btn">
        <span class="acao-btn-icon">📄</span>
        <span class="acao-btn-text">Voltar à Lista</span>
    </a>
    @if (request()->routeIs('biblioteca.create'))
        <hr class="acoes-divisor">
        <button type="submit" form="form-criar-{{ $tipoAtual }}" class="acao-btn acao-create">
            <span class="acao-btn-icon">💾</span>
            <span class="acao-btn-text">Salvar {{ ucfirst($tipoAtual) }}</span>
        </button>

    {{-- CASO: EDITAR --}}
    @elseif (request()->routeIs('biblioteca.edit'))
        @php
            $entityInstance = $$tipoAtual ?? null;
            $entityId = $entityInstance?->id ?? 0;
            $destroyRoute = $tipoAtual . 's.destroy';
        @endphp
        
        <a href="{{ route('biblioteca.show', [$tipoAtual, $entityId]) }}" class="acao-btn">
            <span class="acao-btn-icon">👁</span>
            <span class="acao-btn-text">Visualizar</span>
        </a>

        <hr class="acoes-divisor">

        <button type="submit" form="form-editar-{{ $tipoAtual }}" class="acao-btn acao-update">
            <span class="acao-btn-icon">✅</span>
            <span class="acao-btn-text">Atualizar</span>
        </button>

        <form action="{{ route($destroyRoute, $entityId) }}" method="POST" style="display:contents;">
            @csrf
            @method('DELETE')
            <button type="submit" class="acao-btn acao-excluir" onclick="return confirm('Tem certeza que deseja excluir?')">
                <span class="acao-btn-icon">🗑</span>
                <span class="acao-btn-text">Excluir</span>
            </button>
        </form>

    {{-- CASO: VISUALIZAR --}}
    @elseif (request()->routeIs('biblioteca.show'))
        @php
            $entityInstance = $$tipoAtual ?? null;
            $entityId = $entityInstance?->id ?? 0;
            $destroyRoute = $tipoAtual . 's.destroy';
        @endphp
        
        <form action="{{ route('biblioteca.edit', [$tipoAtual, $entityId]) }}" method="GET" style="display:contents;">
            <button type="submit" class="acao-btn acao-update">
                <span class="acao-btn-icon">✏</span>
                <span class="acao-btn-text">Editar</span>
            </button>
        </form>

        <hr class="acoes-divisor">

        <form action="{{ route($destroyRoute, $entityId) }}" method="POST" style="display:contents;" onsubmit="return confirm('Tem certeza que deseja excluir?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="acao-btn acao-excluir">
                <span class="acao-btn-icon">🗑</span>
                <span class="acao-btn-text">Excluir</span>
            </button>
        </form>

    {{-- CASO: LISTAGEM --}}
    @elseif (request()->routeIs('biblioteca.lista'))
        <a href="{{ route('biblioteca.create', $tipoAtual ?? 'criatura') }}" class="acao-btn acao-create">
            <span class="acao-btn-icon">➕</span>
            <span class="acao-btn-text">Novo {{ ucfirst($tipoAtual) }}</span>
        </a>
    @endif
</nav>

)
painel-bestiario.blade.php
(
    <link rel="stylesheet" href="{{ asset('css/formulario/painel_bestiario.css') }}">
<link rel="stylesheet" href="{{ asset('css/formulario/painel_bestiario_extras.css') }}">

{{-- ================= SIDEBAR DIREITA ================= --}}
<aside class="panel sidebar-direita">

    {{-- HEADER --}}
    <div class="bestiario-header">
        <div class="bestiario-title">
            <h3 class="section-title">📜 Bestiário</h3>

            {{-- BOTÃO CONFIG --}}
            <button
                type="button"
                class="btn-config"
                id="toggleConfig"
                title="Configurar visualização"
            >
                ⚙️
            </button>
        </div>

        <span class="text-muted">Biblioteca de Criaturas</span>
    </div>

    {{-- ESTATÍSTICAS --}}
    <div class="bestiario-stats panel">
        <p><strong>Total:</strong> {{ $totalCriaturas ?? 0 }}</p>
        <p><strong>CR Máx:</strong> {{ $crMax ?? '-' }}</p>
    </div>

    {{-- FILTROS --}}
    <form method="GET" class="bestiario-filtros panel">
        <h4 class="section-title">🔍 Filtros</h4>

        <div class="form-group">
            <input
                type="text"
                name="search"
                placeholder="Buscar por nome"
                value="{{ request('search') }}"
            >
        </div>

        <div class="form-group">
            <select name="tipo">
                <option value="">Tipo</option>
                @foreach ($tipos ?? [] as $tipo)
                    <option value="{{ $tipo }}" @selected(request('tipo') == $tipo)>
                        {{ $tipo }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <select name="classe_desafio">
                <option value="">Classe de Desafio</option>
                @foreach ($crs ?? [] as $cr)
                    <option value="{{ $cr }}" @selected(request('classe_desafio') == $cr)>
                        CR {{ $cr }}
                    </option>
                @endforeach
            </select>
        </div>

        <button class="btn btn-primary" type="submit">
            Aplicar
        </button>

        <p class="card-desc">
            {{ $criaturasExibidas ?? 0 }} / {{ $totalCriaturas ?? 0 }} criaturas
        </p>
    </form>

</aside>

{{-- ================= OVERLAY + MODAL CONFIG ================= --}}
<div class="config-overlay hidden" id="configOverlay">

    <div class="config-modal panel" id="configModal">

        {{-- HEADER MODAL --}}
        <div class="config-modal-header">
            <div class="config-modal-left">
                <h4 class="section-title">⚙️ Visualização da Lista</h4>
                <button
                    type="button"
                    class="btn-uncheck"
                    id="uncheckAll"
                    title="Desmarcar todos"
                >
                    Desmarcar todos
                </button>
            </div>

            <div class="config-modal-right">
                <button
                    type="button"
                    class="config-close"
                    id="closeConfig"
                    title="Fechar"
                >
                    ✖
                </button>
            </div>
        </div>

        <div class="config-panel">
            @php
                $tipoAtual = $tipo ?? request('tipo') ?? 'criatura';
                $modelClass = 'App\\Models\\' . \Illuminate\Support\Str::studly($tipoAtual);
                $fillable = [];
                if (class_exists($modelClass)) {
                    $instance = new $modelClass;
                    if (method_exists($instance, 'getFillable')) {
                        $fillable = $instance->getFillable();
                    }
                }
                $exclude = ['imagem_tipo', 'imagem_valor', 'tipo_imagem', 'imagem'];
                $fillable = array_values(array_filter($fillable, fn($f) => !in_array($f, $exclude)));
            @endphp

            @if(!empty($fillable))
                <div class="config-filters-container">
                    <div class="filters-header">
                        <h5 class="config-filters-title">⚙️ Seleção de Campos</h5>
                        <span class="filter-count">(5/5)</span>
                    </div>
                    <div class="config-filters-list">
                        @foreach($fillable as $col)
                            @php
                                $label = ucwords(str_replace('_', ' ', $col));
                                $id = 'col_' . $tipoAtual . '_' . $col;
                            @endphp
                            <label class="config-filter-item">
                                <span class="filter-label">{{ $label }}</span>
                                <input type="checkbox" id="{{ $id }}" class="toggle-coluna" data-coluna="{{ $col }}" checked>
                                <span class="custom-check"></span>
                            </label>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

{{-- ================= SCRIPT ================= --}}
<script>
document.addEventListener("DOMContentLoaded", () => {

    const openBtn   = document.getElementById("toggleConfig");
    const overlay   = document.getElementById("configOverlay");
    const modal     = document.getElementById("configModal");
    const panel     = document.querySelector('.config-panel');
    const closeBtn  = document.getElementById("closeConfig");
    const checkboxes = document.querySelectorAll(".toggle-coluna");
    const uncheckBtn = document.getElementById('uncheckAll');

    const MAX_FILTROS = 5;

    /* Sincronizar coluna - mostra/esconde todas as células com data-coluna */
    function syncColumnVisibility(coluna, isVisible) {
        document
            .querySelectorAll(`[data-coluna="${coluna}"]`)
            .forEach(el => {
                el.style.display = isVisible ? "" : "none";
            });
        localStorage.setItem(`coluna_${coluna}`, isVisible ? "true" : "false");
    }

    // Desmarcar todas - remove todas as seleções e oculta colunas
    if (uncheckBtn) {
        uncheckBtn.addEventListener('click', () => {
            checkboxes.forEach(cb => {
                if (cb.checked) {
                    cb.checked = false;
                    const coluna = cb.dataset.coluna;
                    syncColumnVisibility(coluna, false);
                }
                localStorage.setItem(`coluna_${cb.dataset.coluna}`, "false");
            });
            updateFilterCount();
            showNotification('Todas as seleções foram removidas.');
        });
    }

    openBtn.addEventListener("click", () => {
        overlay.classList.add("active");
        if (panel) panel.classList.add('active');
    });

    closeBtn.addEventListener("click", closeModal);
    overlay.addEventListener("click", (e) => {
        if (!modal.contains(e.target)) closeModal();
    });

    function closeModal() {
        overlay.classList.remove("active");
        if (panel) panel.classList.remove('active');
    }

    // Inicializar estado das colunas a partir do localStorage
    checkboxes.forEach(cb => {
        const coluna = cb.dataset.coluna;
        const savedState = localStorage.getItem(`coluna_${coluna}`);
        if (savedState !== null) {
            cb.checked = savedState === "true";
        }
        syncColumnVisibility(coluna, cb.checked);
    });

    // Eventos de mudança
    checkboxes.forEach(cb => {
        cb.addEventListener("change", () => {
            const coluna = cb.dataset.coluna;
            const ativos = document.querySelectorAll(".toggle-coluna:checked").length;

            if (cb.checked && ativos > MAX_FILTROS) {
                cb.checked = false;
                showNotification(`Máximo de ${MAX_FILTROS} filtros ativos. Desmarque um para adicionar outro.`);
                return;
            }

            syncColumnVisibility(coluna, cb.checked);
            updateFilterCount();
        });
    });

    function updateFilterCount() {
        const ativos = document.querySelectorAll(".toggle-coluna:checked").length;
        const contador = document.querySelector('.filter-count');
        if (contador) {
            contador.textContent = `(${ativos}/${MAX_FILTROS})`;
            contador.style.color = ativos === MAX_FILTROS ? '#6366f1' : '#a5b4fc';
        }
    }

    function showNotification(msg) {
        const toast = document.createElement('div');
        toast.textContent = msg;
        toast.style.cssText = `
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: #4f46e5;
            color: #fff;
            padding: 12px 18px;
            border-radius: 8px;
            font-size: 13px;
            z-index: 2000;
            box-shadow: 0 4px 12px rgba(0,0,0,0.5);
            animation: slideIn 0.3s ease;
        `;
        document.body.appendChild(toast);
        setTimeout(() => toast.remove(), 3000);
    }

    updateFilterCount();
});

const style = document.createElement('style');
style.textContent = `
    @keyframes slideIn {
        from { transform: translateX(400px); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }
`;
document.head.appendChild(style);

// Estilos adicionais para o cabeçalho do modal e botão 'Desmarcar todos'
const headerStyle = document.createElement('style');
headerStyle.textContent = `
    .config-modal-header { display:flex; align-items:center; justify-content:space-between; gap:12px; }
    .config-modal-left { display:flex; align-items:center; gap:12px; }
    .config-modal-right { margin-left:auto; }
    .btn-uncheck { background: transparent; border: 1px solid rgba(255,255,255,0.06); color: #cbd5e1; padding:6px 10px; border-radius:8px; cursor:pointer; font-size:13px; }
    .btn-uncheck:hover { background: rgba(255,255,255,0.02); border-color: rgba(99,102,241,0.2); color: #e6e9ff; }
    .config-close { background: transparent; border: none; font-size:18px; cursor:pointer; color: #cbd5e1; }
`;
document.head.appendChild(headerStyle);
</script>

)
painel-contexto.blade.php
(
    <link rel="stylesheet" href="{{ asset('css/formulario/painel_contexto.css') }}">

<aside class="panel panel-contexto">

    <div class="contexto-tabs">
        {{-- ABA: MANUAL (mostra apenas em CREATE, EDIT e LIST) --}}
        @if (request()->routeIs('biblioteca.create') || request()->routeIs('biblioteca.edit') || request()->routeIs('biblioteca.lista'))
            <button class="contexto-tab ativo" data-tab="manual" title="📖 Manual de Referência">
                📖 Manual
            </button>
        @endif

        {{-- ABA: AÇÕES (mostra em todas as páginas) --}}
        <button class="contexto-tab @if (!request()->routeIs('biblioteca.create') && !request()->routeIs('biblioteca.edit') && !request()->routeIs('biblioteca.lista')) ativo @endif" data-tab="acoes" title="⚙️ Ações do Registro">
            ⚙️ Ações
        </button>
    </div>

    <div class="contexto-conteudo">

        {{-- ABA: MANUAL --}}
        @if (request()->routeIs('biblioteca.create') || request()->routeIs('biblioteca.edit') || request()->routeIs('biblioteca.lista'))
            <div class="contexto-painel ativo" id="tab-manual">
                @include('sidebar.painel-reference')
            </div>
        @endif

        {{-- ABA: AÇÕES --}}
        <div class="contexto-painel @if (!request()->routeIs('biblioteca.create') && !request()->routeIs('biblioteca.edit') && !request()->routeIs('biblioteca.lista')) ativo @endif" id="tab-acoes">
            @include('sidebar.painel-acoes')
        </div>

    </div>

</aside>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const tabs = document.querySelectorAll('.contexto-tab');
        const panels = document.querySelectorAll('.contexto-painel');

        tabs.forEach(tab => {
            tab.addEventListener('click', () => {
                const target = tab.getAttribute('data-tab');

                tabs.forEach(t => t.classList.remove('ativo'));
                panels.forEach(p => p.classList.remove('ativo'));

                tab.classList.add('ativo');
                document.getElementById('tab-' + target).classList.add('ativo');
            });
        });
    });
</script>

<script src="{{ asset('js/pagina de formulario/painel_reference.js') }}"></script>

)
painel-menu.blade.php
(
    <link rel="stylesheet" href="{{ asset('css/formulario/painel_menu.css') }}">

<aside class="panel panel-menu">
    <div class="menu-header">
        <h3 class="menu-title">Formulários</h3>
        <p class="menu-subtitle">Criação de Entidades</p>
    </div>

    <nav class="menu-lista">
        <a href="{{ route('biblioteca.home') }}" class="menu-link menu-link-back">
            ← Voltar ao Menu
        </a>

        <div class="menu-section">
            <span class="menu-section-title">Menu para Criaçao de Fichas</span>

            <a href="{{ route('biblioteca.create', 'personagem') }}" class="menu-link {{ $tipoAtual === 'personagem' ? 'ativo' : '' }}">Personagens</a>
            <a href="{{ route('biblioteca.create', 'equipamento') }}" class="menu-link {{ $tipoAtual === 'equipamento' ? 'ativo' : '' }}">Equipamentos</a>
            <a href="{{ route('biblioteca.create', 'magia') }}" class="menu-link {{ $tipoAtual === 'magia' ? 'ativo' : '' }}">Magias</a>
            <a href="{{ route('biblioteca.create', 'criatura') }}" class="menu-link {{ $tipoAtual === 'criatura' ? 'ativo' : '' }}">Criaturas</a>
            <a href="{{ route('biblioteca.create', 'habilidade') }}" class="menu-link {{ $tipoAtual === 'habilidade' ? 'ativo' : '' }}">Habilidades</a>
            <a href="{{ route('biblioteca.create', 'cenario') }}" class="menu-link {{ $tipoAtual === 'cenario' ? 'ativo' : '' }}">Cenários</a>
        </div>
    </nav>
</aside>

)
painel-reference.blade.php
(
    <link rel="stylesheet" href="{{ asset('css/formulario/painel_reference.css') }}">

<aside class="reference-panel">

  <!-- ================= FERRAMENTAS ================= -->
  <div class="panel-toolbar">

    <div class="search-box">
      <input type="text" id="searchInput" placeholder="Buscar por nome, tipo, elemento ou CR..." autocomplete="off">
    </div>

    <div class="filters">
      <select id="filterType">
        <option value="">Tipo</option>
        <option value="dragão">Dragão</option>
        <option value="elemental">Elemental</option>
        <option value="demônio">Demônio</option>
        <option value="aberração">Aberração</option>
        <option value="morto-vivo">Morto-vivo</option>
        <option value="besta">Besta</option>
        <option value="humanoide">Humanoide</option>
        <option value="gigante">Gigante</option>
        <option value="celestial">Celestial</option>
        <option value="construto">Construto</option>
        <option value="monstruosidade">Monstruosidade</option>
        <option value="fada">Fada</option>
      </select>

      <select id="filterElement">
        <option value="">Elemento</option>
        <option value="fogo">Fogo</option>
        <option value="gelo">Gelo</option>
        <option value="sombras">Sombras</option>
        <option value="psíquico">Psíquico</option>
        <option value="terra">Terra</option>
        <option value="água">Água</option>
        <option value="veneno">Veneno</option>
        <option value="natureza">Natureza</option>
        <option value="luz sombria">Luz Sombria</option>
        <option value="metal">Metal</option>
        <option value="necromancia">Necromancia</option>
        <option value="nenhum">Nenhum</option>
      </select>

      <select id="filterSize">
        <option value="">Tamanho</option>
        <option value="pequeno">Pequeno</option>
        <option value="médio">Médio</option>
        <option value="grande">Grande</option>
        <option value="enorme">Enorme</option>
      </select>

      <select id="filterCR">
        <option value="">CR</option>
        <option value="1-5">1–5</option>
        <option value="6-10">6–10</option>
        <option value="11-15">11–15</option>
        <option value="16+">16+</option>
      </select>
    </div>
  </div>

  <!-- ================= CONTEÚDO ================= -->
  <div class="panel-content">

    <!-- ================= LISTA ================= -->
    <section id="listView">
      <ul class="creature-list" id="creatureList">
        <!-- Renderizado pelo JavaScript -->
      </ul>
    </section>

    <!-- ================= COMPARAÇÃO ================= -->
    <section class="compare-view" id="compareView">
      <header class="compare-header">
        <button class="back-btn" id="backCompareBtn">← Voltar</button>
        <h3>Comparação Técnica</h3>
      </header>

      <div class="compare-images">
        <img id="compareImgA">
        <img id="compareImgB">
      </div>

      <div class="compare-table" id="compareTable"></div>
    </section>

    <!-- ================= PERFIL ================= -->
    <section class="creature-profile" id="profileView" style="display:none">

      <div class="profile-header">
        <button class="back-btn" id="backBtn">← Voltar</button>

        <div class="profile-actions">
          <button class="icon-btn" id="setBaseBtn" title="Usar criatura como base">📌</button>
          <button class="icon-btn" id="compareBtn" title="Comparar criatura">⚖</button>
        </div>
      </div>

      <!-- ===== CAPA ===== -->
      <div class="creature-cover">
        <img id="cImage">
        <div class="cover-overlay">
          <h3 id="cName"></h3>
          <span id="cType"></span>
          <span class="cr-badge" id="cCR">CR 0</span>
        </div>
      </div>

      <!-- ===== INFO RÁPIDA ===== -->
      <div class="info-grid">
        <div><strong>Elemento</strong><span id="cElement"></span></div>
        <div><strong>Tamanho</strong><span id="cSize"></span></div>
        <div><strong>Alinhamento</strong><span id="cAlign"></span></div>
      </div>

      <!-- ===== CARACTERÍSTICAS FÍSICAS ===== -->
      <div class="block">
        <h4>⚔️ Características Físicas</h4>
        <div class="detail-row"><strong>Velocidade:</strong> <span id="cSpeed"></span></div>
        <div class="detail-row"><strong>Peso/Altura:</strong> <span id="cWeightHeight"></span></div>
        <div class="detail-row"><strong>Aparência:</strong> <span id="cAppearance"></span></div>
        <div class="detail-row compact-hide"><strong>Presença:</strong> <span id="cEnvironment"></span></div>
        <div class="detail-row compact-hide"><strong>Localização Preferida:</strong> <span id="cLocation"></span></div>
      </div>

      <!-- ===== ATRIBUTOS ===== -->
      <div class="block">
        <h4>📊 Atributos</h4>
        <div class="stats-grid" id="cStats"></div>
      </div>

      <!-- ===== MECÂNICAS GERAIS ===== -->
      <div class="block">
        <h4>🔍 Mecânicas Gerais</h4>
        <div class="detail-row"><strong>Iniciativa:</strong> <span id="cInitiative"></span></div>
        <div class="detail-row"><strong>Sentidos:</strong> <span id="cSenses"></span></div>
        <div class="detail-row"><strong>Percepção Passiva:</strong> <span id="cPassivePerception"></span></div>
        <div class="detail-row"><strong>Idiomas:</strong> <span id="cLanguages"></span></div>
        <div class="detail-row"><strong>Comunicação:</strong> <span id="cCommunication"></span></div>
      </div>

      <!-- ===== RESISTÊNCIAS E PERÍCIAS ===== -->
      <div class="block">
        <h4>🛡️ Resistências e Perícias</h4>
        <div class="detail-row"><strong>Resistências:</strong> <span id="cResistances"></span></div>
        <div class="detail-row"><strong>Imunidades:</strong> <span id="cImmunities"></span></div>
        <div class="detail-row"><strong>Vulnerabilidades:</strong> <span id="cVulnerabilities"></span></div>
        <div class="detail-row compact-hide"><strong>Testes de Resistência:</strong> <span id="cSavingThrows"></span></div>
        <div class="detail-row compact-hide"><strong>Perícias:</strong> <span id="cSkills"></span></div>
      </div>

      <!-- ===== COMBATE E STATUS ===== -->
      <div class="block">
        <h4>⚡ Combate e Status</h4>
        <div class="detail-row"><strong>Pontos de Vida:</strong> <span id="cHitPoints"></span></div>
        <div class="detail-row"><strong>Classe de Armadura:</strong> <span id="cArmorClass"></span></div>
        <div class="detail-row"><strong>Reações:</strong> <span id="cReactions"></span></div>
        <div class="detail-row"><strong>Condições Impostas:</strong> <span id="cInflictedConditions"></span></div>
      </div>

      <!-- ===== HABILIDADES ===== -->
      <div class="block">
        <h4>🎯 Habilidades e Ações</h4>
        <ul class="ability-list" id="cAbilities"></ul>
      </div>

      <!-- ===== COMPORTAMENTO E LORE ===== -->
      <div class="block compact-hide">
        <h4>📖 Comportamento e Lore</h4>
        <div class="detail-row"><strong>Origem:</strong> <span id="cOrigin"></span></div>
        <div class="detail-row"><strong>Motivações:</strong> <span id="cMotivations"></span></div>
        <div class="detail-row"><strong>Hábitos Sociais:</strong> <span id="cSocialHabit"></span></div>
        <div class="detail-row"><strong>Impacto no Mundo:</strong> <span id="cWorldImpact"></span></div>
        <div class="lore-text">
          <p id="cLore"></p>
        </div>
      </div>

      <!-- ===== RECOMPENSAS ===== -->
      <div class="block compact-hide">
        <h4>💎 Recompensas</h4>
        <div class="detail-row"><strong>Tesouro:</strong> <span id="cTreasure"></span></div>
        <div class="detail-row"><strong>Conhecimento:</strong> <span id="cKnowledge"></span></div>
        <div class="detail-row"><strong>Benefícios Temporários:</strong> <span id="cTemporaryBenefits"></span></div>
      </div>

      <!-- ===== NOTAS FINAIS ===== -->
      <div class="block compact-hide">
        <h4>📝 Notas Finais</h4>
        <div class="detail-row"><strong>Observações:</strong> <span id="cOptionalNotes"></span></div>
        <div class="detail-row"><strong>Evolução:</strong> <span id="cEvolution"></span></div>
        <div class="detail-row"><strong>Impacto Ambiental:</strong> <span id="cEnvironmentImpact"></span></div>
      </div>

    </section>

  </div>
</aside>

)
console.php
(
    <?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

)
web.php
(
    <?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CriaturaController;
use App\Http\Controllers\EquipamentoController;
use App\Http\Controllers\MagiaController;
use App\Http\Controllers\HabilidadeController;
use App\Http\Controllers\CenarioController;
use App\Http\Controllers\PersonagemController;
use App\Http\Controllers\ExportSeederController;
use App\Http\Controllers\SeederExecController;
use App\Http\Controllers\PaginasController;
use App\Http\Controllers\SimuladorController;
use App\Http\Controllers\PerfilController;
use App\Http\Controllers\BibliotecaController;


// Página inicial = Informações
Route::get('/', [PaginasController::class, 'informacoes'])->name('informacoes');

// Página Opções
Route::get('/opcoes', [PaginasController::class, 'opcoes'])->name('opcoes');

// Biblioteca
Route::get('/biblioteca', [BibliotecaController::class, 'index'])->name('biblioteca.home');

// Rotas de Navegação da Biblioteca
Route::prefix('biblioteca')->name('biblioteca.')->group(function () {
    // Rotas específicas PRIMEIRO (evita captura indevida)
    Route::get('{tipo}/criar', [BibliotecaController::class, 'create'])->name('create');
    Route::get('{tipo}/lista', [BibliotecaController::class, 'lista'])->name('lista');
    Route::get('{tipo}/{id}/editar', [BibliotecaController::class, 'edit'])->name('edit');
    
    // Rotas genéricas POR ÚLTIMO
    Route::get('{tipo}/{id}', [BibliotecaController::class, 'show'])->name('show');
});




// Rotas do simulador
Route::get('/modosimulador', [SimuladorController::class, 'escolherModo'])->name('modosimulador');
Route::get('/simulador', [SimuladorController::class, 'simulador'])->name('simulador');
Route::get('/simulador/mestre', [SimuladorController::class, 'mestre'])->name('simulador.mestre');

// Rotas do perfil
Route::get('/perfil', [PerfilController::class, 'index'])->name('perfil');

// Resources dos Controllers (para store, update, destroy)
Route::resource('criaturas', CriaturaController::class)->except(['show', 'create', 'edit']);
Route::resource('equipamentos', EquipamentoController::class)->except(['show', 'create', 'edit']);
Route::resource('magias', MagiaController::class)->except(['show', 'create', 'edit']);
Route::resource('habilidades', HabilidadeController::class)->except(['show', 'create', 'edit']);
Route::resource('cenarios', CenarioController::class)->except(['show', 'create', 'edit']);
Route::resource('personagens', PersonagemController::class)->except(['show', 'create', 'edit']);

// Rotas de Backup/Histórico
Route::get('/historico/exportar', [ExportSeederController::class, 'exportar'])->name('historico.exportar');
Route::post('/historico/importar', [SeederExecController::class, 'importarSeeder'])->name('historico.importar');

// Rotas legadas (compatibilidade)
Route::post('/criatura/set-base', function (Illuminate\Http\Request $request) {
    session(['criatura_base' => $request->all()]);
    return response()->json(['status' => 'ok']);
});

Route::post('/criatura/clear-base', function () {
    session()->forget('criatura_base');
    return back();
});


// PDFs
Route::get('/criaturas/{criatura}/pdf', [CriaturaController::class, 'exportarPDF'])->name('criaturas.exportar.pdf');
Route::get('/personagens/{personagem}/pdf', [PersonagemController::class, 'exportarPDF'])->name('personagens.exportar.pdf');
Route::get('/magias/{magia}/pdf', [MagiaController::class, 'exportarPDF'])->name('magias.exportar.pdf');
Route::get('/equipamentos/{equipamento}/pdf', [EquipamentoController::class, 'exportarPDF'])->name('equipamentos.exportar.pdf');
Route::get('/habilidades/{habilidade}/pdf', [HabilidadeController::class, 'exportarPDF'])->name('habilidades.exportar.pdf');
Route::get('/cenarios/{cenario}/pdf', [CenarioController::class, 'exportarPDF'])->name('cenarios.exportar.pdf');

)
