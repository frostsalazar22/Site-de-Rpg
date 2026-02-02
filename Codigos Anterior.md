Projeto Anterior/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── CenarioController.php
│   │       ├── Controller.php
│   │       ├── CriaturaController.php
│   │       ├── EquipamentoController.php
│   │       ├── ExportSeederController.php
│   │       ├── HabilidadeController.php
│   │       ├── HomeController.php
│   │       ├── MagiaController.php
│   │       ├── PaginasController.php
│   │       ├── PerfilController.php
│   │       ├── PlayerController.php
│   │       ├── SeederExecController.php
│   │       ├── SidebarDireitaController.php
│   │       └── SimuladorController.php
│   ├── Models/
│   │   ├── Cenario.php
│   │   ├── Criatura.php
│   │   ├── Equipamento.php
│   │   ├── Habilidade.php
│   │   ├── Magia.php
│   │   ├── Player.php
│   │   └── User.php
├── database/
│   ├── migrations/
│   │   ├── 2025_07_01_215017_create_equipamentos_table.php
│   │   ├── 2025_07_01_215035_create_criaturas_table.php
│   │   ├── 2025_07_01_215111_create_players_table.php
│   │   ├── 2025_07_01_221812_create_cenarios_table.php
│   │   ├── 2025_07_01_221838_create_magias_table.php
│   │   ├── 2025_07_01_221915_create_habilidades_table.php
├── public/
│   ├── css/
│   │   ├── buttons.css
│   │   ├── ficha-criatura-pdf.css
│   │   ├── ficha.create.css
│   │   ├── ficha.view.css
│   │   ├── home.css
│   │   ├── pagina_informacao.css
│   │   ├── pagina_login.css
│   │   ├── pagina_modosimulador.css
│   │   ├── pagina_opcoes.css
│   │   ├── pagina_perfil.css
│   │   ├── pagina_simulador.css
│   │   ├── sidebar-botoes.css
│   │   ├── sidebar-home.css
│   ├── js/
│   │   ├── menu.js
│   │   ├── pagina_informacao.js

├── resources/
│   └── views/
│       ├── cenarios/
│       │   ├── create.blade.php
│       │   ├── edit.blade.php
│       │   ├── index.blade.php
│       │   ├── show-pdf.blade.php
│       │   ├── show.blade.php
│       ├── criaturas/
│       │   ├── create.blade.php
│       │   ├── edit.blade.php
│       │   ├── index.blade.php
│       │   ├── show-pdf.blade.php
│       │   ├── show.blade.php
│       ├── equipamentos/
│       │   ├── create.blade.php
│       │   ├── edit.blade.php
│       │   ├── index.blade.php
│       │   ├── show-pdf.blade.php
│       │   ├── show.blade.php
│       ├── habilidades/
│       │   ├── create.blade.php
│       │   ├── edit.blade.php
│       │   ├── index.blade.php
│       │   ├── show-pdf.blade.php
│       │   ├── show.blade.php
│       ├── layouts/
│       │   ├── app.blade.php
│       │   └── informacoes.blade.php
│       ├── magias/
│       │   ├── create.blade.php
│       │   ├── edit.blade.php
│       │   ├── index.blade.php
│       │   ├── show-pdf.blade.php
│       │   ├── show.blade.php
│       ├── perfil/
│       │   ├── index.blade.php
│       ├── players/
│       │   ├── create.blade.php
│       │   ├── edit.blade.php
│       │   ├── index.blade.php
│       │   ├── show-pdf.blade.php
│       │   ├── show.blade.php
│       ├── sidebar/
│       │   ├── entidade.blade.php
│       │   ├── right.blade.php
│       ├── biblioteca.blade.php
│       ├── informacoes.blade.php
│       ├── modosimulador.blade.php
│       ├── opcoes.blade.php
│       ├── simulador.blade.php
└── routes/
    ├── web.php



codigos:
CenarioController.php
(
  <?php

namespace App\Http\Controllers;

use App\Models\Cenario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;
use Spatie\Browsershot\Browsershot;

class CenarioController extends Controller
{
    // Lista todos os cenários
    public function index()
    {
        $cenarios = Cenario::all();
        return view('cenarios.index', compact('cenarios'));
    }

    // Formulário de criação
    public function create()
    {
        return view('cenarios.create');
    }

    // Armazena novo cenário
    public function store(Request $request)
    {
        $data = $request->validate([
            'nome' => 'required|string|max:255',
            'tipo' => 'nullable|string|max:255',
            'ambientacao' => 'nullable|string|max:255',
            'periodo_temporal' => 'nullable|string|max:255',

            'descricao_fisica' => 'nullable|string',
            'clima' => 'nullable|string|max:255',
            'recursos_naturais' => 'nullable|string',
            'locais_importantes' => 'nullable|string',

            'racas_especies' => 'nullable|string',
            'sociedade' => 'nullable|string',
            'crencas_religiao' => 'nullable|string',
            'linguas_costumes' => 'nullable|string',

            'eventos_importantes' => 'nullable|string',
            'conflitos_atuais' => 'nullable|string',
            'lideres_personagens' => 'nullable|string',
            'aliancas_inimizades' => 'nullable|string',

            'nivel_tecnologico' => 'nullable|string|max:255',
            'presenca_magia' => 'nullable|string|max:255',
            'instituicoes_magicas_cientificas' => 'nullable|string',

            'inimigos_comuns' => 'nullable|string',
            'perigos_naturais' => 'nullable|string',
            'conflitos_internos' => 'nullable|string',
            'misterios_segredos' => 'nullable|string',

            'locais_aventuras' => 'nullable|string',
            'npcs_importantes' => 'nullable|string',
            'recursos_jogadores' => 'nullable|string',
            'recompensas_tesouros' => 'nullable|string',
            'imagem' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);

        if ($request->hasFile('imagem')) {
            $data['imagem'] = $request->file('imagem')->store('cenarios', 'public');
        }

        Cenario::create($data);

        return redirect()->route('cenarios.index')->with('success', 'Cenário criado com sucesso!');
    }

    // Exibe detalhes de um cenário
    public function show(Cenario $cenario)
    {
        return view('cenarios.show', compact('cenario'));
    }

    // Formulário de edição
    public function edit(Cenario $cenario)
    {
        return view('cenarios.edit', compact('cenario'));
    }

    // Atualiza o cenário
    public function update(Request $request, Cenario $cenario)
    {
        $data = $request->validate([
            'nome' => 'required|string|max:255',
            'tipo' => 'nullable|string|max:255',
            'ambientacao' => 'nullable|string|max:255',
            'periodo_temporal' => 'nullable|string|max:255',

            'descricao_fisica' => 'nullable|string',
            'clima' => 'nullable|string|max:255',
            'recursos_naturais' => 'nullable|string',
            'locais_importantes' => 'nullable|string',

            'racas_especies' => 'nullable|string',
            'sociedade' => 'nullable|string',
            'crencas_religiao' => 'nullable|string',
            'linguas_costumes' => 'nullable|string',

            'eventos_importantes' => 'nullable|string',
            'conflitos_atuais' => 'nullable|string',
            'lideres_personagens' => 'nullable|string',
            'aliancas_inimizades' => 'nullable|string',

            'nivel_tecnologico' => 'nullable|string|max:255',
            'presenca_magia' => 'nullable|string|max:255',
            'instituicoes_magicas_cientificas' => 'nullable|string',

            'inimigos_comuns' => 'nullable|string',
            'perigos_naturais' => 'nullable|string',
            'conflitos_internos' => 'nullable|string',
            'misterios_segredos' => 'nullable|string',

            'locais_aventuras' => 'nullable|string',
            'npcs_importantes' => 'nullable|string',
            'recursos_jogadores' => 'nullable|string',
            'recompensas_tesouros' => 'nullable|string',
            'imagem' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);

        if ($request->hasFile('imagem')) {
            // Exclui imagem antiga se houver
            if ($cenario->imagem) {
                Storage::disk('public')->delete($cenario->imagem);
            }

            $data['imagem'] = $request->file('imagem')->store('cenarios', 'public');
        }

        $cenario->update($data);

        return redirect()->route('cenarios.show', $cenario)->with('success', 'Cenário atualizado com sucesso!');
    }

    // Exclui o cenário
    public function destroy(Cenario $cenario)
    {
        // Exclui imagem do storage
        if ($cenario->imagem) {
            Storage::disk('public')->delete($cenario->imagem);
        }

        $cenario->delete();

        return redirect()->route('cenarios.index')->with('success', 'Cenário excluído com sucesso!');
    }

    public function exportarPDF(Cenario $cenario)
    {
        $pdf = \PDF::loadView('cenarios.show-pdf', compact('cenario'));
        return $pdf->download('ficha_' . $cenario->nome . '.pdf');
    }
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
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;
use Spatie\Browsershot\Browsershot;

class CriaturaController extends Controller
{
    // Lista todas as criaturas
    public function index()
    {
        $criaturas = Criatura::all();
        return view('criaturas.index', compact('criaturas'));
    }

    // Formulário de criação
    public function create()
    {
        return view('criaturas.create');
    }

    // Salva uma nova criatura
    public function store(Request $request)
    {
        $data = $request->validate([
            'nome' => 'required|string|max:255',
            'tipo' => 'nullable|string|max:255',
            'subtipo' => 'nullable|string|max:255',
            'alinhamento' => 'nullable|string|max:255',
            'classe_desafio' => 'nullable|string|max:255',
            'categoria_perigo' => 'nullable|string|max:255',
            'tamanho' => 'nullable|string|max:255',
            'velocidade' => 'nullable|string|max:255',
            'aparencia' => 'nullable|string',
            'peso_altura' => 'nullable|string|max:255',
            'localizacao_preferida' => 'nullable|string|max:255',
            'presenca_ambiental' => 'nullable|string',
            'for' => 'nullable|integer',
            'des' => 'nullable|integer',
            'con' => 'nullable|integer',
            'int' => 'nullable|integer',
            'sab' => 'nullable|integer',
            'car' => 'nullable|integer',
            'resistencias' => 'nullable|string',
            'imunidades' => 'nullable|string',
            'vulnerabilidades' => 'nullable|string',
            'resistencias_condicionais' => 'nullable|string',
            'pv' => 'nullable|string|max:255',
            'ca' => 'nullable|string|max:255',
            'reacoes' => 'nullable|string',
            'condicoes_infligidas' => 'nullable|string',
            'ataques_comuns' => 'nullable|string',
            'acoes_especiais' => 'nullable|string',
            'acoes_lendarias' => 'nullable|string',
            'origem' => 'nullable|string',
            'motivacoes' => 'nullable|string',
            'habito_social' => 'nullable|string',
            'misterios' => 'nullable|string',
            'rotina' => 'nullable|string',
            'impacto_mundo' => 'nullable|string',
            'descricao_estagios' => 'nullable|string',
            'condicoes_transicao' => 'nullable|string',
            'estagio_1' => 'nullable|string',
            'estagio_2' => 'nullable|string',
            'estagio_3' => 'nullable|string',
            'habilidades_passivas' => 'nullable|string',
            'habilidades_ativas' => 'nullable|string',
            'influencia_jogo' => 'nullable|string',
            'conexoes' => 'nullable|string',
            'detalhes_cinematicos' => 'nullable|string',
            'tesouro' => 'nullable|string',
            'componentes_alquimia' => 'nullable|string',
            'conhecimento' => 'nullable|string',
            'beneficios_temporarios' => 'nullable|string',
            'notas_opcionais' => 'nullable|string',
            'habilidades_variantes' => 'nullable|string',
            'evolucao' => 'nullable|string',
            'impacto_ambiente' => 'nullable|string',
            'imagem' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('imagem')) {
            $data['imagem'] = $request->file('imagem')->store('criaturas', 'public');
        }

        Criatura::create($data);

        return redirect()->route('criaturas.index')->with('success', 'Criatura criada com sucesso!');
    }

    // Exibe os detalhes de uma criatura
    public function show(Criatura $criatura)
    {
        return view('criaturas.show', compact('criatura'));
    }

    // Formulário para editar uma criatura
    public function edit(Criatura $criatura)
    {
        return view('criaturas.edit', compact('criatura'));
    }

    // Atualiza a criatura
    public function update(Request $request, Criatura $criatura)
    {
        $data = $request->validate([
            'nome' => 'required|string|max:255',
            'tipo' => 'nullable|string|max:255',
            'subtipo' => 'nullable|string|max:255',
            'alinhamento' => 'nullable|string|max:255',
            'classe_desafio' => 'nullable|string|max:255',
            'categoria_perigo' => 'nullable|string|max:255',
            'tamanho' => 'nullable|string|max:255',
            'velocidade' => 'nullable|string|max:255',
            'aparencia' => 'nullable|string',
            'peso_altura' => 'nullable|string|max:255',
            'localizacao_preferida' => 'nullable|string|max:255',
            'presenca_ambiental' => 'nullable|string',
            'for' => 'nullable|integer',
            'des' => 'nullable|integer',
            'con' => 'nullable|integer',
            'int' => 'nullable|integer',
            'sab' => 'nullable|integer',
            'car' => 'nullable|integer',
            'resistencias' => 'nullable|string',
            'imunidades' => 'nullable|string',
            'vulnerabilidades' => 'nullable|string',
            'resistencias_condicionais' => 'nullable|string',
            'pv' => 'nullable|string|max:255',
            'ca' => 'nullable|string|max:255',
            'reacoes' => 'nullable|string',
            'condicoes_infligidas' => 'nullable|string',
            'ataques_comuns' => 'nullable|string',
            'acoes_especiais' => 'nullable|string',
            'acoes_lendarias' => 'nullable|string',
            'origem' => 'nullable|string',
            'motivacoes' => 'nullable|string',
            'habito_social' => 'nullable|string',
            'misterios' => 'nullable|string',
            'rotina' => 'nullable|string',
            'impacto_mundo' => 'nullable|string',
            'descricao_estagios' => 'nullable|string',
            'condicoes_transicao' => 'nullable|string',
            'estagio_1' => 'nullable|string',
            'estagio_2' => 'nullable|string',
            'estagio_3' => 'nullable|string',
            'habilidades_passivas' => 'nullable|string',
            'habilidades_ativas' => 'nullable|string',
            'influencia_jogo' => 'nullable|string',
            'conexoes' => 'nullable|string',
            'detalhes_cinematicos' => 'nullable|string',
            'tesouro' => 'nullable|string',
            'componentes_alquimia' => 'nullable|string',
            'conhecimento' => 'nullable|string',
            'beneficios_temporarios' => 'nullable|string',
            'notas_opcionais' => 'nullable|string',
            'habilidades_variantes' => 'nullable|string',
            'evolucao' => 'nullable|string',
            'impacto_ambiente' => 'nullable|string',
            'imagem' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('imagem')) {
            // Remove imagem anterior
            if ($criatura->imagem) {
                Storage::disk('public')->delete($criatura->imagem);
            }

            $data['imagem'] = $request->file('imagem')->store('criaturas', 'public');
        }

        $criatura->update($data);

        return redirect()->route('criaturas.show', $criatura)->with('success', 'Criatura atualizada com sucesso!');
    }

    // Remove a criatura
    public function destroy(Criatura $criatura)
    {
        // Remove imagem do storage se existir
        if ($criatura->imagem) {
            Storage::disk('public')->delete($criatura->imagem);
        }

        $criatura->delete();

        return redirect()->route('criaturas.index')->with('success', 'Criatura excluída!');
    }

    public function exportarPDF(Criatura $criatura)
    {
        $pdf = Pdf::loadView('criaturas.show-pdf', compact('criatura'));
        return $pdf->download('ficha_' . $criatura->nome . '.pdf');
    }

}

)
EquipamentoController.php
(
  <?php

namespace App\Http\Controllers;

use App\Models\Equipamento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;
use Spatie\Browsershot\Browsershot;

class EquipamentoController extends Controller
{
    // Lista todos os equipamentos
    public function index()
    {
        $equipamentos = Equipamento::all();
        return view('equipamentos.index', compact('equipamentos'));
    }

    // Formulário para criar novo equipamento
    public function create()
    {
        return view('equipamentos.create');
    }

    // Armazena novo equipamento
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nome' => 'required|string|max:255',
            'categoria' => 'nullable|string|max:255',
            'tipo_uso' => 'nullable|string|max:255',
            'classe_necessaria' => 'nullable|string|max:255',
            'requisitos' => 'nullable|string',
            'peso' => 'nullable|numeric',
            'local_origem' => 'nullable|string|max:255',
            'bonus' => 'nullable|string',
            'habilidades_passivas' => 'nullable|string',
            'habilidades_ativas' => 'nullable|string',
            'durabilidade' => 'nullable|integer',
            'afinidade_elemental' => 'nullable|string|max:255',
            'encantamentos' => 'nullable|string',
            'historia' => 'nullable|string',
            'curiosidades' => 'nullable|string',
            'conexoes' => 'nullable|string',
            'preco' => 'nullable|integer',
            'raridade' => 'nullable|string|max:255',
            'restricao_uso' => 'nullable|string',
            'evolucoes' => 'nullable|string',
            'imagem' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('imagem')) {
            $validated['imagem'] = $request->file('imagem')->store('equipamentos', 'public');
        }

        Equipamento::create($validated);

        return redirect()->route('equipamentos.index')->with('success', 'Equipamento criado com sucesso!');
    }

    // Exibe detalhes do equipamento
    public function show(Equipamento $equipamento)
    {
        return view('equipamentos.show', compact('equipamento'));
    }

    // Formulário para editar equipamento
    public function edit(Equipamento $equipamento)
    {
        return view('equipamentos.edit', compact('equipamento'));
    }

    // Atualiza o equipamento
    public function update(Request $request, Equipamento $equipamento)
    {
        $validated = $request->validate([
            'nome' => 'required|string|max:255',
            'categoria' => 'nullable|string|max:255',
            'tipo_uso' => 'nullable|string|max:255',
            'classe_necessaria' => 'nullable|string|max:255',
            'requisitos' => 'nullable|string',
            'peso' => 'nullable|numeric',
            'local_origem' => 'nullable|string|max:255',
            'bonus' => 'nullable|string',
            'habilidades_passivas' => 'nullable|string',
            'habilidades_ativas' => 'nullable|string',
            'durabilidade' => 'nullable|integer',
            'afinidade_elemental' => 'nullable|string|max:255',
            'encantamentos' => 'nullable|string',
            'historia' => 'nullable|string',
            'curiosidades' => 'nullable|string',
            'conexoes' => 'nullable|string',
            'preco' => 'nullable|integer',
            'raridade' => 'nullable|string|max:255',
            'restricao_uso' => 'nullable|string',
            'evolucoes' => 'nullable|string',
            'imagem' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('imagem')) {
            $validated['imagem'] = $request->file('imagem')->store('equipamentos', 'public');
        }

        $equipamento->update($validated);

        return redirect()->route('equipamentos.index')->with('success', 'Equipamento atualizado com sucesso!');
    }

    // Excluir equipamento
    public function destroy(Equipamento $equipamento)
    {
        $equipamento->delete();

        return redirect()->route('equipamentos.index')->with('success', 'Equipamento excluído com sucesso!');
    }

    public function exportarPDF(Equipamento $equipamento)
    {
        $pdf = \PDF::loadView('equipamentos.show-pdf', compact('equipamento'));
        return $pdf->download('ficha_' . $equipamento->nome . '.pdf');
    }
}
)
ExportSeederController.php
(
  <?php

namespace App\Http\Controllers;

use App\Models\Criatura;
use App\Models\Equipamento;
use App\Models\Player;
use App\Models\Cenarios;
use App\Models\Habilidades;
use App\Models\Magias;
use Illuminate\Support\Facades\File;

class ExportSeederController extends Controller
{
    public function exportar()
    {
        $criaturas = Criatura::all()->toArray();
        $equipamentos = Equipamento::all()->toArray();
        $players = Player::all()->toArray();
        $cenarios = Cenarios::all()->toArray();
        $habilidades = Habilidades::all()->toArray();
        $magias = Magias::all()->toArray();

        $criaturasData = var_export($criaturas, true);
        $equipamentosData = var_export($equipamentos, true);
        $playersData = var_export($players, true);
        $cenariosData = var_export($cenarios, true);
        $habilidadesData = var_export($habilidades, true);
        $magiasData = var_export($magias, true);

        $seederContent = <<<PHP
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Criatura;
use App\Models\Equipamento;
use App\Models\Player;
use App\Models\Cenarios;
use App\Models\Habilidades;
use App\Models\Magias;

class GuiaRPGSeeder extends Seeder
{
    public function run()
    {
        \$criaturas = {$criaturasData};
        foreach (\$criaturas as \$item) {
            Criatura::create(\$item);
        }

        \$equipamentos = {$equipamentosData};
        foreach (\$equipamentos as \$item) {
            Equipamento::create(\$item);
        }

        \$players = {$playersData};
        foreach (\$players as \$item) {
            Player::create(\$item);
        }

        \$cenarios = {$cenariosData};
        foreach (\$cenarios as \$item) {
            Cenarios::create(\$item);
        }

        \$habilidades = {$habilidadesData};
        foreach (\$habilidades as \$item) {
            Habilidades::create(\$item);
        }

        \$magias = {$magiasData};
        foreach (\$magias as \$item) {
            Magias::create(\$item);
        }
    }
}
PHP;

        File::put(database_path('seeders/GuiaRPGSeeder.php'), $seederContent);

        return redirect()->back()->with('success', 'Seeder único gerado com sucesso em database/seeders/GuiaRPGSeeder.php!');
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
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;
use Spatie\Browsershot\Browsershot;

class HabilidadeController extends Controller
{
    // Lista todas as habilidades
    public function index()
    {
        $habilidades = Habilidade::all();
        return view('habilidades.index', compact('habilidades'));
    }

    // Formulário para criar nova habilidade
    public function create()
    {
        return view('habilidades.create');
    }

    // Armazena nova habilidade
    public function store(Request $request)
    {
        $data = $request->validate([
            'nome' => 'required|string|max:255',
            'tipo' => 'nullable|string|max:255',
            'classe_usuario' => 'nullable|string|max:255',
            'nivel_necessario' => 'nullable|integer|min:0',
            'descricao' => 'required|string',
            'dano_beneficio' => 'nullable|string|max:255',
            'area_acao' => 'nullable|string|max:255',
            'duracao' => 'nullable|string|max:255',
            'condicoes_ativacao' => 'nullable|string',
            'interacoes' => 'nullable|string',
            'aprimoramentos' => 'nullable|string',
            'restricoes' => 'nullable|string',
            'custo_adicional' => 'nullable|string|max:255',
            'falha' => 'nullable|string',
            'contraindicacoes' => 'nullable|string',
            'imagem' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);

        if ($request->hasFile('imagem')) {
            $data['imagem'] = $request->file('imagem')->store('habilidades', 'public');
        }

        Habilidade::create($data);

        return redirect()->route('habilidades.index')->with('success', 'Habilidade criada com sucesso!');
    }

    // Exibe os detalhes de uma habilidade
    public function show(Habilidade $habilidade)
    {
        return view('habilidades.show', compact('habilidade'));
    }

    // Formulário para editar habilidade
    public function edit(Habilidade $habilidade)
    {
        return view('habilidades.edit', compact('habilidade'));
    }

    // Atualiza uma habilidade
    public function update(Request $request, Habilidade $habilidade)
    {
        $data = $request->validate([
            'nome' => 'required|string|max:255',
            'tipo' => 'nullable|string|max:255',
            'classe_usuario' => 'nullable|string|max:255',
            'nivel_necessario' => 'nullable|integer|min:0',
            'descricao' => 'required|string',
            'dano_beneficio' => 'nullable|string|max:255',
            'area_acao' => 'nullable|string|max:255',
            'duracao' => 'nullable|string|max:255',
            'condicoes_ativacao' => 'nullable|string',
            'interacoes' => 'nullable|string',
            'aprimoramentos' => 'nullable|string',
            'restricoes' => 'nullable|string',
            'custo_adicional' => 'nullable|string|max:255',
            'falha' => 'nullable|string',
            'contraindicacoes' => 'nullable|string',
            'imagem' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);

        if ($request->hasFile('imagem')) {
            $validated['imagem'] = $request->file('imagem')->store('habilidades', 'public');
        }

        $habilidade->update($validated);

        return redirect()->route('habilidades.index')->with('success', 'Habilidade atualizada com sucesso!');
    }
    // Remove a criatura
    public function destroy(Habilidade $habilidade)
    {
        $habilidade->delete();

        return redirect()->route('habilidades.index')->with('success', 'Habilidade excluída!');
    }


    public function exportarPDF(Habilidade $habilidade)
    {
        $pdf = \PDF::loadView('habilidades.show-pdf', compact('habilidade'));
        return $pdf->download('ficha_' . $habilidade->nome . '.pdf');
    }
}
)
HomeController.php
(
  <?php

namespace App\Http\Controllers;

use App\Models\Criatura;
use App\Models\Equipamento;
use App\Models\Player;
use App\Models\Magia;       // Singular, não Magias
use App\Models\Habilidade;  // Singular, confirmando com seu model (pode ser Habilidades)
use App\Models\Cenario;     // Singular, confirmando com seu model

class HomeController extends Controller
{
    public function index()
    {
        $criaturas = Criatura::all();
        $equipamentos = Equipamento::all();
        $players = Player::all();
        $magias = Magia::all();            // Singular
        $habilidades = Habilidade::all(); // Singular
        $cenarios = Cenario::all();        // Singular

        return view('biblioteca', compact('criaturas', 'equipamentos', 'players', 'magias', 'habilidades', 'cenarios'));
    }
}

)
MagiaController.php
(
  <?php

namespace App\Http\Controllers;

use App\Models\Magia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;
use Spatie\Browsershot\Browsershot;

class MagiaController extends Controller
{
    // Lista todas as magias
    public function index()
    {
        $magias = Magia::all();
        return view('magias.index', compact('magias'));
    }

    // Formulário para criar uma nova magia
    public function create()
    {
        return view('magias.create');
    }

    // Armazena nova magia no banco
    public function store(Request $request)
    {
        $data = $request->validate([
            'nome' => 'required|string|max:255',
            'escola' => 'required|string|max:255',
            'nivel' => 'required|integer|min:0',
            'classe_usuario' => 'required|string|max:255',
            'verbais' => 'boolean',
            'somaticos' => 'boolean',
            'materiais' => 'nullable|string',
            'area_efeito' => 'nullable|string|max:255',
            'duracao' => 'nullable|string|max:255',
            'descricao' => 'required|string',
            'dano_beneficio' => 'nullable|string|max:255',
            'alvo' => 'nullable|string|max:255',
            'ritual' => 'boolean',
            'resistencia' => 'nullable|string',
            'interrupcoes' => 'nullable|string|max:255',
            'aprimoramento' => 'nullable|string',
            'custo_conjuracao' => 'nullable|string|max:255',
            'falhas_criticas' => 'nullable|string',
            'contraindicacoes' => 'nullable|string',
            'variacoes_regionais' => 'nullable|string',
            'imagem' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);

        if ($request->hasFile('imagem')) {
            $data['imagem'] = $request->file('imagem')->store('magias', 'public');
        }

        Magia::create($data);

        return redirect()->route('magias.index')->with('success', 'Magia criada com sucesso!');
    }

    // Exibe detalhes de uma magia
    public function show(Magia $magia)
    {
        return view('magias.show', compact('magia'));
    }

    // Formulário para editar uma magia
    public function edit(Magia $magia)
    {
        return view('magias.edit', compact('magia'));
    }

    // Atualiza uma magia
    public function update(Request $request, Magia $magia)
    {
        $data = $request->validate([
            'nome' => 'required|string|max:255',
            'escola' => 'required|string|max:255',
            'nivel' => 'required|integer|min:0',
            'classe_usuario' => 'required|string|max:255',
            'verbais' => 'boolean',
            'somaticos' => 'boolean',
            'materiais' => 'nullable|string',
            'area_efeito' => 'nullable|string|max:255',
            'duracao' => 'nullable|string|max:255',
            'descricao' => 'required|string',
            'dano_beneficio' => 'nullable|string|max:255',
            'alvo' => 'nullable|string|max:255',
            'ritual' => 'boolean',
            'resistencia' => 'nullable|string',
            'interrupcoes' => 'nullable|string|max:255',
            'aprimoramento' => 'nullable|string',
            'custo_conjuracao' => 'nullable|string|max:255',
            'falhas_criticas' => 'nullable|string',
            'contraindicacoes' => 'nullable|string',
            'variacoes_regionais' => 'nullable|string',
            'imagem' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048'
        ]);

        if ($request->hasFile('imagem')) {
            // Exclui imagem antiga se houver
            if ($magia->imagem) {
                Storage::disk('public')->delete($magia->imagem);
            }

            $data['imagem'] = $request->file('imagem')->store('magias', 'public');
        }

        $magia->update($data);

        return redirect()->route('magias.show', $magia)->with('success', 'Magia atualizada com sucesso!');
    }

    // Remove uma magia
    public function destroy(Magia $magia)
    {
        // Exclui imagem do storage
        if ($magia->imagem) {
            Storage::disk('public')->delete($magia->imagem);
        }

        $magia->delete();

        return redirect()->route('magias.index')->with('success', 'Magia excluída!');
    }

    
    public function exportarPDF(Magia $magia)
    {
        $pdf = \PDF::loadView('magias.show-pdf', compact('magia'));
        return $pdf->download('ficha_' . $magia->nome . '.pdf');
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
        return view('informacoes');
    }

    public function opcoes()
    {
        return view('opcoes');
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
        return view('perfil.index');
    }
}

)
PlayerController.php
(
  <?php

namespace App\Http\Controllers;

use App\Models\Player;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;
use Spatie\Browsershot\Browsershot;

class PlayerController extends Controller
{
    // Listar todos os players
    public function index()
    {
        $players = Player::paginate(10);
        return view('players.index', compact('players'));
    }

    // Form para criar novo Player
    public function create()
    {
        return view('players.create');
    }

    // Salvar novo Player
    public function store(Request $request)
    {
        $data = $request->validate([
            'nome' => 'required|string|max:255',
            'raca' => 'nullable|string|max:255',
            'classe' => 'nullable|string|max:255',
            'alinhamento' => 'nullable|string|max:255',
            'idade' => 'nullable|integer',
            'genero' => 'nullable|string|max:255',
            'altura' => 'nullable|string|max:255',
            'peso' => 'nullable|string|max:255',
            'aparencia' => 'nullable|string',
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
            'velocidade' => 'nullable|string|max:255',
            'habilidades_passivas' => 'nullable|string',
            'habilidades_ativas' => 'nullable|string',
            'magias_conhecidas' => 'nullable|string',
            'slots_magia' => 'nullable|string',
            'magias_preparadas' => 'nullable|string',
            'talentos_proficiências' => 'nullable|string',
            'equipamentos_basicos' => 'nullable|string',
            'itens_utilizaveis' => 'nullable|string',
            'recursos' => 'nullable|string',
            'motivacoes' => 'nullable|string',
            'medos_fraquezas' => 'nullable|string',
            'traços_personalidade' => 'nullable|string',
            'ideais' => 'nullable|string',
            'vinculos' => 'nullable|string',
            'defeitos' => 'nullable|string',
            'background' => 'nullable|string',
            'eventos_marcantes' => 'nullable|string',
            'conexoes' => 'nullable|string',
            'segredos' => 'nullable|string',
            'ataques_magias' => 'nullable|string',
            'resistencias' => 'nullable|string',
            'fraquezas' => 'nullable|string',
            'testes_resistencia' => 'nullable|string',
            'frases_efeito' => 'nullable|string',
            'imagem' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('imagem')) {
            $data['imagem'] = $request->file('imagem')->store('players', 'public');
        }

        Player::create($data);

        return redirect()->route('players.index')->with('success', 'Player criado com sucesso!');
    }

    public function show(Player $player)
    {
        return view('players.show', compact('player'));
    }

    // Form para editar Player
    public function edit(Player $player)
    {
        return view('players.edit', compact('player'));
    }

    // Atualizar Player
    public function update(Request $request, Player $player)
    {
        $data = $request->validate([
            'nome' => 'required|string|max:255',
            'raca' => 'nullable|string|max:255',
            'classe' => 'nullable|string|max:255',
            'alinhamento' => 'nullable|string|max:255',
            'idade' => 'nullable|integer',
            'genero' => 'nullable|string|max:255',
            'altura' => 'nullable|string|max:255',
            'peso' => 'nullable|string|max:255',
            'aparencia' => 'nullable|string',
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
            'velocidade' => 'nullable|string|max:255',
            'habilidades_passivas' => 'nullable|string',
            'habilidades_ativas' => 'nullable|string',
            'magias_conhecidas' => 'nullable|string',
            'slots_magia' => 'nullable|string',
            'magias_preparadas' => 'nullable|string',
            'talentos_proficiências' => 'nullable|string',
            'equipamentos_basicos' => 'nullable|string',
            'itens_utilizaveis' => 'nullable|string',
            'recursos' => 'nullable|string',
            'motivacoes' => 'nullable|string',
            'medos_fraquezas' => 'nullable|string',
            'traços_personalidade' => 'nullable|string',
            'ideais' => 'nullable|string',
            'vinculos' => 'nullable|string',
            'defeitos' => 'nullable|string',
            'background' => 'nullable|string',
            'eventos_marcantes' => 'nullable|string',
            'conexoes' => 'nullable|string',
            'segredos' => 'nullable|string',
            'ataques_magias' => 'nullable|string',
            'resistencias' => 'nullable|string',
            'fraquezas' => 'nullable|string',
            'testes_resistencia' => 'nullable|string',
            'frases_efeito' => 'nullable|string',
            'imagem' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('imagem')) {
            if ($player->imagem) {
                Storage::disk('public')->delete($player->imagem);
            }

            $data['imagem'] = $request->file('imagem')->store('players', 'public');
        }

        $player->update($data);

        return redirect()->route('players.show', $player)->with('success', 'Player atualizado com sucesso!');
    }

    // Remover Player
    public function destroy(Player $player)
    {
        if ($player->imagem) {
            Storage::disk('public')->delete($player->imagem);
        }

        $player->delete();

        return redirect()->route('players.index')->with('success', 'Player excluído!');
    }



    public function exportarPDF(Player $player)
    {
        $pdf = \PDF::loadView('players.show-pdf', compact('player'));
        return $pdf->download('ficha_' . $player->nome . '.pdf');
    }
}
)
SeederExecController.php
(
  <?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Artisan;

class SeederExecController extends Controller
{
    public function importarSeeder()
    {
        // Executa o seeder unificado
        Artisan::call('db:seed', ['--class' => 'GuiaRPGSeeder']);

        return redirect()->back()->with('success', 'Seeder importado com sucesso!');
    }
}

)
SidebarDireitaController.php
(
  <?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;

class SidebarDireitaController extends Controller
{
    public function carregar()
    {
        $categorias = ['criaturas', 'equipamentos', 'players', 'magias', 'cenarios', 'habilidades'];

        $imagens = [];

        foreach ($categorias as $categoria) {
            $arquivos = Storage::disk('public')->files($categoria);

            $listaFiltrada = collect($arquivos)
                ->filter(fn($arquivo) => preg_match('/\.(png|jpe?g|gif|webp)$/i', $arquivo))
                ->map(fn($arquivo) => [
                    'path' => asset('storage/' . $arquivo),
                    'nome' => basename($arquivo)
                ]);

            if ($listaFiltrada->isNotEmpty()) {
                $imagens[$categoria] = $listaFiltrada;
            }
        }

        return view('biblioteca', compact('imagens'));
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
        return view('modosimulador');
    }

    // Página do simulador com validação
    public function simulador(Request $request)
    {
        $modo = strtolower($request->query('modo', ''));
        $role = strtolower($request->query('role', ''));

        // Validação do modo
        if (!$modo || !in_array($modo, ['solo', 'grupo'])) {
            return redirect()->route('modosimulador')->with('erro', 'Escolha um modo válido.');
        }

        // Se for grupo, exige cargo
        if ($modo === 'grupo' && !$role) {
            return redirect()->route('modosimulador')->with('erro', 'Escolha um cargo.');
        }

        // Passa os dados para a view do simulador
        return view('simulador', compact('modo', 'role'));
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

    protected $fillable = [
        // Identificação
        'nome',
        'tipo',
        'ambientacao',
        'periodo_temporal',

        // Geografia e Ambiente
        'descricao_fisica',
        'clima',
        'recursos_naturais',
        'locais_importantes',

        // População e Cultura
        'racas_especies',
        'sociedade',
        'crencas_religiao',
        'linguas_costumes',

        // História e Política
        'eventos_importantes',
        'conflitos_atuais',
        'lideres_personagens',
        'aliancas_inimizades',

        // Magia e Tecnologia
        'nivel_tecnologico',
        'presenca_magia',
        'instituicoes_magicas_cientificas',

        // Ameaças e Desafios
        'inimigos_comuns',
        'perigos_naturais',
        'conflitos_internos',
        'misterios_segredos',

        // Exploração e Interação
        'locais_aventuras',
        'npcs_importantes',
        'recursos_jogadores',
        'recompensas_tesouros',
        'imagem',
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

    protected $fillable = [
        // Identificação
        'nome', 'tipo', 'subtipo', 'alinhamento', 'classe_desafio', 'categoria_perigo',

        // Características físicas
        'tamanho', 'velocidade', 'aparencia', 'peso_altura', 'localizacao_preferida', 'presenca_ambiental',

        // Atributos
        'for', 'des', 'con', 'int', 'sab', 'car',

        // Resistências
        'resistencias', 'imunidades', 'vulnerabilidades', 'resistencias_condicionais',

        // Estatísticas de combate
        'pv', 'ca', 'reacoes', 'condicoes_infligidas',

        // Ações
        'ataques_comuns', 'acoes_especiais', 'acoes_lendarias',

        // Comportamento e Lore
        'origem', 'motivacoes', 'habito_social', 'misterios', 'rotina', 'impacto_mundo',

        // Estágios
        'descricao_estagios', 'condicoes_transicao', 'estagio_1', 'estagio_2', 'estagio_3',

        // Habilidades
        'habilidades_passivas', 'habilidades_ativas',

        // Interações Narrativas
        'influencia_jogo', 'conexoes', 'detalhes_cinematicos',

        // Recompensas
        'tesouro', 'componentes_alquimia', 'conhecimento', 'beneficios_temporarios',

        // Notas adicionais
        'notas_opcionais', 'habilidades_variantes', 'evolucao', 'impacto_ambiente',

        // Imagem
        'imagem',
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

    protected $fillable = [
        'nome',
        'categoria',
        'tipo_uso',
        'classe_necessaria',
        'requisitos',
        'peso',
        'local_origem',
        'bonus',
        'habilidades_passivas',
        'habilidades_ativas',
        'durabilidade',
        'afinidade_elemental',
        'encantamentos',
        'historia',
        'curiosidades',
        'conexoes',
        'preco',
        'raridade',
        'restricao_uso',
        'evolucoes',
        'imagem',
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

    protected $fillable = [
        // Identificação
        'nome',
        'tipo',
        'classe_usuario',
        'nivel_necessario',

        // Efeitos
        'descricao',
        'dano_beneficio',
        'area_acao',
        'duracao',

        // Detalhes Avançados
        'condicoes_ativacao',
        'interacoes',
        'aprimoramentos',
        'restricoes',

        // Riscos e Consequências
        'custo_adicional',
        'falha',
        'contraindicacoes',

        'imagem',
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

    protected $fillable = [
        'nome',
        'escola',
        'nivel',
        'classe_usuario',
        'verbais',
        'somaticos',
        'materiais',
        'area_efeito',
        'duracao',
        'descricao',
        'dano_beneficio',
        'alvo',
        'ritual',
        'resistencia',
        'interrupcoes',
        'aprimoramento',
        'custo_conjuracao',
        'falhas_criticas',
        'contraindicacoes',
        'variacoes_regionais',
        'imagem',
    ];
}

)
Player.php
(
  <?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Player extends Model
{
    use HasFactory;

    protected $fillable = [
        // 1. Identificação
        'nome', 'raca', 'classe', 'alinhamento', 'idade', 'genero',
        'altura', 'peso', 'aparencia',

        // 2. Atributos
        'forca', 'destreza', 'constituicao', 'inteligencia', 'sabedoria', 'carisma',
        'pontos_vida_max', 'pontos_vida_atual', 'classe_armadura', 'iniciativa', 'velocidade',

        // 3. Habilidades e Poderes
        'habilidades_passivas', 'habilidades_ativas', 'magias_conhecidas', 'slots_magia',
        'magias_preparadas', 'talentos_proficiências',

        // 4. Inventário
        'equipamentos_basicos', 'itens_utilizaveis', 'recursos',

        // 5. Personalidade
        'motivacoes', 'medos_fraquezas', 'traços_personalidade', 'ideais',
        'vinculos', 'defeitos',

        // 6. História
        'background', 'eventos_marcantes', 'conexoes', 'segredos',

        // 7. Estatísticas de Combate
        'ataques_magias', 'resistencias', 'fraquezas', 'testes_resistencia',

        // 8. Notas Adicionais
        'frases_efeito',

        'imagem',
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
2025_07_01_215017_create_equipamentos_table.php
(
  <?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('equipamentos', function (Blueprint $table) {
            $table->id();
            $table->string('nome'); // Nome básico do equipamento
            $table->string('categoria')->nullable();
            $table->string('tipo_uso')->nullable();
            $table->string('classe_necessaria')->nullable();
            $table->text('requisitos')->nullable(); // antes json, agora texto
            $table->float('peso')->nullable();
            $table->string('local_origem')->nullable();
            $table->text('bonus')->nullable(); // antes json, agora texto
            $table->text('habilidades_passivas')->nullable(); // antes json, texto
            $table->text('habilidades_ativas')->nullable(); // antes json, texto
            $table->integer('durabilidade')->nullable();
            $table->string('afinidade_elemental')->nullable();
            $table->text('encantamentos')->nullable(); // antes json, texto
            $table->text('historia')->nullable();
            $table->text('curiosidades')->nullable();
            $table->text('conexoes')->nullable();
            $table->integer('preco')->nullable();
            $table->string('raridade')->nullable();
            $table->text('restricao_uso')->nullable();
            $table->text('evolucoes')->nullable();
            $table->string('imagem')->nullable();
            $table->timestamps();
        });
    }

    public function down()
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

            // Identificação
            $table->string('nome');
            $table->string('tipo')->nullable();
            $table->string('subtipo')->nullable();
            $table->string('alinhamento')->nullable();
            $table->string('classe_desafio')->nullable();
            $table->string('categoria_perigo')->nullable();

            // Características físicas
            $table->string('tamanho')->nullable();
            $table->string('velocidade')->nullable(); // Ex: "Terrestre 9m, Voo 18m"
            $table->text('aparencia')->nullable();
            $table->string('peso_altura')->nullable();
            $table->string('localizacao_preferida')->nullable();
            $table->text('presenca_ambiental')->nullable();

            // Atributos
            $table->integer('for')->nullable();
            $table->integer('des')->nullable();
            $table->integer('con')->nullable();
            $table->integer('int')->nullable();
            $table->integer('sab')->nullable();
            $table->integer('car')->nullable();

            // Resistências
            $table->text('resistencias')->nullable();         // Ex: "Fogo, Veneno"
            $table->text('imunidades')->nullable();           // Ex: "Sono, Controle Mental"
            $table->text('vulnerabilidades')->nullable();     // Ex: "Gelo, Prata"
            $table->text('resistencias_condicionais')->nullable();

            // Estatísticas de combate
            $table->string('pv')->nullable(); // Ex: "8d10+16"
            $table->string('ca')->nullable(); // Ex: "17"
            $table->text('reacoes')->nullable();
            $table->text('condicoes_infligidas')->nullable();

            // Ações
            $table->text('ataques_comuns')->nullable();
            $table->text('acoes_especiais')->nullable();
            $table->text('acoes_lendarias')->nullable();

            // Comportamento e Lore
            $table->text('origem')->nullable();
            $table->text('motivacoes')->nullable();
            $table->text('habito_social')->nullable();
            $table->text('misterios')->nullable();
            $table->text('rotina')->nullable();
            $table->text('impacto_mundo')->nullable();

            // Estágios
            $table->text('descricao_estagios')->nullable();
            $table->text('condicoes_transicao')->nullable();
            $table->text('estagio_1')->nullable();
            $table->text('estagio_2')->nullable();
            $table->text('estagio_3')->nullable();

            // Habilidades
            $table->text('habilidades_passivas')->nullable();
            $table->text('habilidades_ativas')->nullable();

            // Interações Narrativas
            $table->text('influencia_jogo')->nullable();
            $table->text('conexoes')->nullable();
            $table->text('detalhes_cinematicos')->nullable();

            // Recompensas
            $table->text('tesouro')->nullable();
            $table->text('componentes_alquimia')->nullable();
            $table->text('conhecimento')->nullable();
            $table->text('beneficios_temporarios')->nullable();

            // Notas adicionais
            $table->text('notas_opcionais')->nullable();
            $table->text('habilidades_variantes')->nullable();
            $table->text('evolucao')->nullable();
            $table->text('impacto_ambiente')->nullable();

            // Imagem (opcional)
            $table->string('imagem')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('criaturas');
    }
};

)
2025_07_01_215111_create_players_table.php
(
  <?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePlayersTable extends Migration
{
    public function up()
    {
        Schema::create('players', function (Blueprint $table) {
            $table->id();

            // 1. Identificação
            $table->string('nome');
            $table->string('raca')->nullable();
            $table->string('classe')->nullable();
            $table->string('alinhamento')->nullable();
            $table->integer('idade')->nullable();
            $table->string('genero')->nullable();
            $table->string('altura')->nullable();
            $table->string('peso')->nullable();
            $table->text('aparencia')->nullable();

            // 2. Atributos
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

            // 3. Habilidades e Poderes (armazenando JSON como texto)
            $table->text('habilidades_passivas')->nullable();
            $table->text('habilidades_ativas')->nullable();
            $table->text('magias_conhecidas')->nullable();
            $table->text('slots_magia')->nullable();
            $table->text('magias_preparadas')->nullable();
            $table->text('talentos_proficiências')->nullable();

            // 4. Inventário (armazenando JSON como texto)
            $table->text('equipamentos_basicos')->nullable();
            $table->text('itens_utilizaveis')->nullable();
            $table->text('recursos')->nullable();

            // 5. Personalidade
            $table->text('motivacoes')->nullable();
            $table->text('medos_fraquezas')->nullable();
            $table->text('traços_personalidade')->nullable();
            $table->text('ideais')->nullable();
            $table->text('vinculos')->nullable();
            $table->text('defeitos')->nullable();

            // 6. História
            $table->text('background')->nullable();
            $table->text('eventos_marcantes')->nullable();
            $table->text('conexoes')->nullable();
            $table->text('segredos')->nullable();

            // 7. Estatísticas de Combate (armazenando JSON como texto)
            $table->text('ataques_magias')->nullable();
            $table->text('resistencias')->nullable();
            $table->text('fraquezas')->nullable();
            $table->text('testes_resistencia')->nullable();

            // 8. Notas Adicionais
            $table->text('frases_efeito')->nullable();

            $table->string('imagem')->nullable();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('personagens');
    }
}

)
2025_07_01_221812_create_cenarios_table.php
(
  <?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('cenarios', function (Blueprint $table) {
            $table->id();

            // Identificação
            $table->string('nome'); // Ex: Reino de Eldoria
            $table->string('tipo')->nullable(); // Mundo, Região, Cidade, Vila, Dungeon
            $table->string('ambientacao')->nullable(); // Fantasia medieval, Futurista, Apocalíptico
            $table->string('periodo_temporal')->nullable(); // Era atual, Idade Antiga, Futuro distante

            // Geografia e Ambiente
            $table->text('descricao_fisica')->nullable(); // Montanhas, florestas, desertos
            $table->string('clima')->nullable(); // Temperado, tropical, desértico
            $table->text('recursos_naturais')->nullable(); // Minérios, plantas medicinais, água
            $table->text('locais_importantes')->nullable(); // Cidades, fortalezas, ruínas

            // População e Cultura
            $table->text('racas_especies')->nullable(); // Humanos, elfos, anões
            $table->text('sociedade')->nullable(); // Monarquia, clãs, república
            $table->text('crencas_religiao')->nullable(); // Cultos, deuses, tabus
            $table->text('linguas_costumes')->nullable(); // Dialetos, festivais, vestimentas

            // História e Política
            $table->text('eventos_importantes')->nullable(); // Guerras, catástrofes, revoluções
            $table->text('conflitos_atuais')->nullable(); // Rivalidades, invasões, disputas
            $table->text('lideres_personagens')->nullable(); // Reis, generais, heróis
            $table->text('aliancas_inimizades')->nullable(); // Pactos, ódios históricos

            // Magia e Tecnologia
            $table->string('nivel_tecnologico')->nullable(); // Armas de fogo, steampunk, magia
            $table->string('presenca_magia')->nullable(); // Comum, rara, proibida
            $table->text('instituicoes_magicas_cientificas')->nullable(); // Guildas, universidades

            // Ameaças e Desafios
            $table->text('inimigos_comuns')->nullable(); // Bandidos, monstros, exércitos
            $table->text('perigos_naturais')->nullable(); // Terrenos traiçoeiros, tempestades
            $table->text('conflitos_internos')->nullable(); // Corrupção, traições, crises
            $table->text('misterios_segredos')->nullable(); // Ruínas, artefatos, profecias

            // Exploração e Interação
            $table->text('locais_aventuras')->nullable(); // Masmorras, mercados, florestas
            $table->text('npcs_importantes')->nullable(); // Mercadores, informantes, líderes
            $table->text('recursos_jogadores')->nullable(); // Pontos de interesse, mapas
            $table->text('recompensas_tesouros')->nullable(); // Itens raros, artefatos mágicos

            $table->string('imagem')->nullable();
            $table->timestamps();
        });
    }

    public function down()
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
    public function up()
    {
        Schema::create('magias', function (Blueprint $table) {
            $table->id();
            $table->string('nome'); // Nome da Magia
            $table->string('escola'); // Ex.: Evocação, Necromancia
            $table->integer('nivel'); // Ex.: Magia de 3º nível
            $table->string('classe_usuario'); // Ex.: Magos, Clérigos
            $table->boolean('verbais')->default(false); // Se requer palavras mágicas
            $table->boolean('somaticos')->default(false); // Se requer gestos
            $table->text('materiais')->nullable(); // Lista de itens necessários (antes json)
            $table->string('area_efeito')->nullable(); // Ex.: 20 metros de raio
            $table->string('duracao')->nullable(); // Ex.: Instantâneo, 1 minuto
            $table->text('descricao'); // O que a magia faz
            $table->string('dano_beneficio')->nullable(); // Ex.: 6d6 de dano
            $table->string('alvo')->nullable(); // Ex.: Uma criatura
            $table->boolean('ritual')->default(false); // Se pode ser lançado como ritual
            $table->text('resistencia')->nullable(); // Ex.: {"tipo": "Sabedoria", "cd": 15} (antes json)
            $table->string('interrupcoes')->nullable(); // Ex.: Falha com distração
            $table->text('aprimoramento')->nullable(); // Efeitos adicionais ao usar níveis superiores
            $table->string('custo_conjuracao')->nullable(); // Ex.: Sacrifício de PV
            $table->text('falhas_criticas')->nullable(); // O que acontece ao falhar
            $table->text('contraindicacoes')->nullable(); // Ex.: Afeta aliados
            $table->text('variacoes_regionais')->nullable(); // Alterações baseadas no local
            $table->string('imagem')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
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
    public function up()
    {
        Schema::create('habilidades', function (Blueprint $table) {
            $table->id();

            // Identificação
            $table->string('nome'); // Nome da habilidade, ex: Ataque Furtivo
            $table->string('tipo')->nullable(); // Tipo: Passiva, Ativa, Reação
            $table->string('classe_usuario')->nullable(); // Ex: Ladinos, Guerreiros
            $table->integer('nivel_necessario')->nullable(); // Ex: Disponível a partir do nível 5

            // Efeitos
            $table->text('descricao'); // O que a habilidade faz detalhadamente
            $table->string('dano_beneficio')->nullable(); // Ex: 3d6 dano extra, vantagem em testes
            $table->string('area_acao')->nullable(); // Ex: Um alvo, inimigos em 5 metros ao redor
            $table->string('duracao')->nullable(); // Ex: Instantâneo, dura 1 rodada, efeito passivo

            // Detalhes Avançados
            $table->text('condicoes_ativacao')->nullable(); // Ex: Usada uma vez por combate, com descanso
            $table->text('interacoes')->nullable(); // Ex: Combina com furtividade, não com armadura pesada
            $table->text('aprimoramentos')->nullable(); // Ex: Melhorias com níveis, equipamentos ou talentos
            $table->text('restricoes')->nullable(); // Ex: Só fora de combate, requer concentração

            // Riscos e Consequências
            $table->string('custo_adicional')->nullable(); // Ex: Causa exaustão, perda temporária de atributos
            $table->text('falha')->nullable(); // Ex: Perde o turno, alerta inimigos, efeitos adversos
            $table->text('contraindicacoes')->nullable(); // Ex: Não funciona contra certos inimigos ou condições

            $table->string('imagem')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('habilidades');
    }
};
)
buttons.css
(
  .btn {
display: inline-block;
padding: 10px 12px;
border-radius: 6px;
text-decoration: none;
text-align: center;
cursor: pointer;
font-size: 14px;
}

.btn-secondary {
background-color: #ddd;
color: #333;
}

.btn-primary {
background-color: #337ab7;
color: white;
}

.btn-danger {
background-color: #c9302c;
color: white;
}

.btn-outline-dark {
background-color: transparent;
border: 1px solid #333;
color: #333;
}
)
ficha-criatura-pdf.css
(
  body {
  font-family: DejaVu Sans, sans-serif;
  font-size: 9.5px;
  color: #1a1a1a;
  margin: 5px;
}

.ficha-titulo {
  text-align: center;
  font-size: 20px;
  letter-spacing: 1px;
  text-transform: uppercase;
  color: #6c0000;
  border-bottom: 1px dashed #6c0000;
  padding: 0;
  margin: 0 0 4px 0;
  line-height: 1.2;
}

.ficha-section {
  margin-bottom: 4px;
}

.titulo-centralizado {
  font-size: 10px;
  color: #6c0000;
  text-transform: uppercase;
  border-bottom: 1px dashed #6c0000;
  margin-bottom: 2px;
}

.atributos-grid {
  display: flex;
  flex-wrap: wrap;
  gap: 4px;
  margin-top: 4px;
}

.atributos-grid div {
  background-color: #eee;
  border: 1px solid #999;
  padding: 3px;
  flex: 0 1 30%;
  text-align: center;
  font-size: 9px;
}

p {
  margin: 1px 0;
}

img {
  max-width: 100%;
  height: auto;
}

.tabela-atributos {
  border-collapse: collapse;
  text-align: center;
  margin: 5px 0;
  width: 100%;
}

.tabela-atributos th,
.tabela-atributos td {
  padding: 4px 2px;
  font-size: 10px;
  color: #1a1a1a;
}

.tabela-atributos th {
  font-weight: bold;
  border-bottom: 1px solid #999;
  color: #6c0000;
}

.tabela-atributos td {
  font-weight: normal;
  border-bottom: 1px solid #ddd;
}

)
ficha.create.css
(
  /* Container geral */
.ficha-container {
  max-width: 900px;
  margin: 40px auto;
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  color: #333;
  background: #fdfcf8;
  border: 1px solid #ccc;
  border-radius: 8px;
  padding: 30px 40px;
  box-shadow: 0 2px 8px rgba(0,0,0,0.1);
  box-sizing: border-box;
  overflow-wrap: break-word;
}

/* Título da ficha */
.ficha-titulo {
  font-size: 2.4rem;
  font-weight: 700;
  margin-bottom: 30px;
  text-align: center;
  text-transform: uppercase;
  letter-spacing: 2px;
  color: #2c3e50;
}

/* Cada seção com espaçamento e linha inferior */
.ficha-section {
  margin-bottom: 40px;
  border-bottom: 1px solid #ddd;
  padding-bottom: 20px;
}

.ficha-section:last-child {
  border-bottom: none;
  margin-bottom: 0;
  padding-bottom: 0;
}

/* Títulos das seções */
.ficha-section h2,
.titulo-centralizado {
  font-size: 1.4rem;
  font-weight: 700;
  color: #34495e;
  margin-bottom: 25px;
  text-align: center;
  border-bottom: 2px solid #bdc3c7;
  padding-bottom: 5px;
}

/* Cada par label+input é um flex container */
.ficha-section > label,
.ficha-section > input,
.ficha-section > textarea {
  /* removido display inline-block padrão */
  margin-bottom: 0; /* reset margin bottom para o bloco */
}

/* Novo container flex para cada label+input pair */
.ficha-section label {
  display: flex;
  align-items: center;
  margin-bottom: 15px;
  max-width: 100%;
}

/* Dentro do label, o texto fica fixo e o input fica ao lado */
.ficha-section label::before {
  content: attr(data-label);
  flex-shrink: 0;
  width: 220px;
  text-align: right;
  font-weight: 600;
  margin-right: 15px;
  color: #222;
  user-select: none;
}

/* Para inputs e textarea, largura flexível e total */
.ficha-section input[type="text"],
.ficha-section input[type="number"],
.ficha-section input[type="file"],
.ficha-section textarea {
  flex-grow: 1;
  padding: 8px 12px;
  font-size: 1rem;
  border: 1px solid #bbb;
  border-radius: 6px;
  box-sizing: border-box;
  color: #333;
  background-color: #fff;
  min-height: 36px;
  resize: vertical;
  max-width: 100%;
}

/* Textareas maiores */
.ficha-section textarea {
  min-height: 80px;
}

/* Inputs número mais estreitos */
.ficha-section input[type="number"] {
  max-width: 120px;
}

/* Input file largura adaptada */
.ficha-section input[type="file"] {
  max-width: 300px;
}

/* Foco para inputs e textarea */
.ficha-section input[type="text"]:focus,
.ficha-section input[type="number"]:focus,
.ficha-section textarea:focus,
.ficha-section input[type="file"]:focus {
  outline: none;
  border-color: #2980b9;
  box-shadow: 0 0 5px rgba(41, 128, 185, 0.5);
}

/* Botão de submit centralizado e estilizado */
button[type="submit"] {
  display: block;
  margin: 40px auto 0;
  padding: 14px 30px;
  font-size: 1.2rem;
  font-weight: 700;
  color: white;
  background-color: #2980b9;
  border: none;
  border-radius: 8px;
  cursor: pointer;
  transition: background-color 0.3s ease;
}

button[type="submit"]:hover {
  background-color: #1f618d;
}

/* Mensagem de erro alinhada com inputs */
div[style*="color: red"] ul {
  margin-left: 235px; /* alinhado com inputs */
  color: #c0392b;
  font-weight: 600;
  list-style-type: disc;
}

/* Seção de atributos mantém grid */
.ficha-section.atributos .atributos-grid {
  display: grid;
  grid-template-columns: repeat(6, 1fr);
  text-align: center;
  gap: 10px;
  font-weight: 600;
  font-size: 1.1rem;
  color: #2c3e50;
  max-width: 100%;
  box-sizing: border-box;
}

.ficha-section.atributos .atributos-grid div {
  padding-bottom: 4px;
}

.ficha-section.atributos .atributos-grid div strong {
  display: block;
  margin-bottom: 4px;
  font-weight: 700;
}

/* Responsividade */
@media (max-width: 768px) {
  .ficha-container {
    padding: 20px;
    margin: 20px auto;
  }
  .ficha-section label {
    display: block !important;
    width: 100% !important;
    text-align: left !important;
  }
  .ficha-section input[type="text"],
  .ficha-section input[type="number"],
  .ficha-section textarea,
  .ficha-section input[type="file"] {
    width: 100% !important;
    margin-top: 6px;
  }
  div[style*="color: red"] ul {
    margin-left: 0;
  }
  button[type="submit"] {
    width: 100%;
  }
}

)
ficha.view.css
(
  /* Container geral da ficha, centralizado e com largura limitada */
.ficha-container {
  max-width: 900px;
  margin: 40px auto; /* centraliza horizontal com espaço acima/baixo */
  display: flex;
  gap: 30px;
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  color: #333;
}

/* Conteúdo principal da ficha */
.ficha {
  flex: 1;
  background: #fdfcf8;
  border: 1px solid #ccc;
  border-radius: 8px;
  padding: 20px 30px;
  box-shadow: 0 2px 8px rgba(0,0,0,0.1);
  overflow-wrap: break-word;
}

/* Título principal da ficha */
.ficha-titulo {
  font-size: 2.4rem;
  font-weight: 700;
  margin-bottom: 15px;
  text-align: center;
  text-transform: uppercase;
  letter-spacing: 2px;
  color: #2c3e50;
}

/* Imagem da criatura centralizada */
.ficha-img-container {
  text-align: center;
  margin-bottom: 25px;
}

.ficha-img {
  max-width: 280px;
  border-radius: 10px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}

/* Cada seção da ficha com margem e separador */
.ficha-section {
  margin-bottom: 30px;
  border-bottom: 1px solid #ddd;
  padding-bottom: 15px;
}

.ficha-section:last-child {
  border-bottom: none;
  margin-bottom: 0;
  padding-bottom: 0;
}

/* Títulos das seções */
.ficha-section h2 {
  font-size: 1.4rem;
  font-weight: 600;
  color: #34495e;
  margin-bottom: 12px;
  border-bottom: 2px solid #bdc3c7;
  padding-bottom: 5px;
}

/* Parágrafos com espaço */
.ficha-section p {
  margin: 6px 0;
  line-height: 1.5;
}

.titulo-centralizado {
    text-align: center;
    margin-top: 30px;
    margin-bottom: 15px;
    font-weight: 700;
    color: #2c3e50;
}

/* Atributos em coluna vertical e centralizados verticalmente */
.atributos-grid {
  display: grid;
  grid-template-columns: repeat(6, 1fr);
  text-align: center;
  gap: 10px;
  font-weight: 600;
  font-size: 1.1rem;
  color: #2c3e50;
}

.atributos-grid div {
  /* Remova ou comente esta linha */
  /* border-bottom: 2px solid #34495e; */
  padding-bottom: 4px;
}

.atributos-grid div strong {
  display: block;
  margin-bottom: 4px;
  font-weight: 700;
}

/* Responsividade simples */
@media (max-width: 768px) {
  .ficha-container {
    flex-direction: column;
    max-width: 90%;
  }
}

)
home.css
(
      body {
      margin: 0;
      font-family: 'Georgia', serif;
      background: #f0e9dd;
      display: flex;
      height: 100vh;
      overflow: hidden;
      padding-right: 280px; /* largura da sidebar direita */
    }

    .sidebar {
      width: 220px;
      background-color: #3e2c1c;
      color: #fff;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      height: 100vh;
      padding: 20px;
      box-sizing: border-box;
    }

    .sidebar-content {
      display: flex;
      flex-direction: column;
    }

    .author {
      font-size: 12px;
      color: #ccc;
      text-align: center;
      margin-top: 20px;
      border-top: 1px solid #fff3;
      padding-top: 10px;
    }

    .nav-link {
      color: #f0e9dd;
      text-decoration: none;
      margin: 10px 0;
      padding: 8px 12px;
      background-color: #5a3e2d;
      border-radius: 5px;
      transition: 0.3s;
    }

    .nav-link:hover {
      background-color: #8c6344;
    }

    .filter-label {
      margin-top: 20px;
      font-size: 14px;
      font-weight: bold;
    }

    .filter-select,
    .search-input {
      margin-top: 5px;
      padding: 6px;
      border-radius: 5px;
      border: none;
      font-size: 14px;
      width: 100%;
      box-sizing: border-box;
    }

    .main {
      flex: 1;
      padding: 20px;
      overflow-y: auto;
    }

    .title {
      font-size: 28px;
      color: #3e2c1c;
      margin-bottom: 10px;
      text-align: center;
    }

.cards {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
  gap: 20px;
}

  .card {
    position: relative;
    background: #2e2e2e; /* fundo escuro */
    border: 4px solid #8b6f3f; /* dourado escuro */
    border-radius: 10px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.6);
    overflow: hidden;
    text-align: center;
    font-family: 'Georgia', serif;
    color: #fff;
  }

  .card h3 {
    background: #1c1c1c;
    color: #d4af37; /* dourado */
    font-size: 20px;
    padding: 10px 0;
    margin: 0;
    border-bottom: 2px solid #8b6f3f;
  }

  .card img {
    width: 100%;
    height: 240px;
    object-fit: cover;
    border-bottom: 2px solid #8b6f3f;
  }

  .card p {
    padding: 10px;
    font-size: 14px;
    color: #ccc;
  }

  .card:hover {
    transform: scale(1.03);
    box-shadow: 0 6px 16px rgba(0, 0, 0, 0.8);
    transition: transform 0.2s ease;
  }

    @media (max-width: 768px) {
      .sidebar {
        display: none;
      }

      .main {
        padding: 10px;
      }
    }
)
pagina_informacao.css
(
  /* RESET E BASE */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

body {
  background-color: #101820;
  font-family: 'Segoe UI', Tahoma, sans-serif;
  color: #ffffff;
  line-height: 1.6;
  overflow-x: hidden;
}

a {
  color: #fff;
  text-decoration: none;
  transition: color 0.3s ease;
}

.container {
  max-width: 1200px;
  width: 100%;
  margin: 0 auto;
  padding: 1.5rem 1rem;
}

h1, h2, h3, h4 {
  font-weight: 600;
  line-height: 1.3;
}


/* HERO BANNER */
.hero-banner {
  background: url('/imagens/your-banner-image.jpg') center center/cover no-repeat;
  position: relative;
  height: clamp(280px, 40vw, 450px);
  display: flex;
  align-items: center;
  justify-content: center;
  text-align: center;
  padding: 1rem;
}

.hero-overlay {
  background-color: rgba(16, 24, 32, 0.9);
  padding: clamp(1rem, 2.5vw, 2rem) clamp(1.2rem, 3vw, 3rem);
  border-radius: 20px;
  box-shadow: 0 10px 20px rgba(0, 0, 0, 0.5);
  max-width: 900px;
  width: min(90%, 75ch);
}

.hero-overlay h1 {
  font-size: clamp(1.8rem, 4vw, 2.5rem);
  margin-bottom: 1rem;
  font-weight: bold;
}

.hero-overlay p {
  font-size: clamp(1rem, 2vw, 1.3rem);
  color: #ccc;
}


/* CABEÇALHO PRINCIPAL */
.main-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  background-color: #1a242f;
  padding: clamp(0.8rem, 1.5vw, 1.2rem) clamp(1rem, 4vw, 3rem);
  font-family: 'Segoe UI', sans-serif;
  position: sticky;
  top: 0;
  z-index: 100;
  box-shadow: 0 3px 10px rgba(0, 0, 0, 0.3);
}

.logo {
  font-size: clamp(1.5rem, 2.5vw, 2rem);
  font-weight: bold;
  color: #f5e9d2;
}

.main-nav {
  display: flex;
  align-items: center;
  gap: 2rem;
}

.main-nav a {
  color: #f5e9d2;
  font-weight: 600;
  position: relative;
  font-size: clamp(0.9rem, 1.5vw, 1rem);
}

.main-nav a::after {
  content: "";
  display: block;
  width: 0%;
  height: 2px;
  background-color: #ffd67b;
  transition: width 0.3s ease-in-out;
  margin-top: 4px;
}

.main-nav a:hover::after,
.main-nav a:focus::after {
  width: 100%;
}

/* Botões do cabeçalho */
.nav-btn {
  background-color: transparent;
  border: 1px solid #ffd67b;
  color: #ffd67b;
  padding: 0.4rem 0.9rem;
  border-radius: 5px;
  font-size: 0.95rem;
  transition: background-color 0.3s ease, color 0.3s ease;
}

.nav-btn:hover,
.nav-btn:focus {
  background-color: #ffd67b;
  color: #1a242f;
}

/* Botão hamburguer (desktop: escondido) */
.menu-toggle {
  display: none;
  cursor: pointer;
  color: #ffd67b;
  font-size: 2rem;
}

/* Menu responsivo */
@media (max-width: 768px) {
  .main-nav {
    display: none;
    flex-direction: column;
    gap: 1rem;
    position: absolute;
    top: 70px;
    right: 20px;
    background-color: #1a242f;
    padding: 1rem 2rem;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.4);
  }

  .main-nav.active {
    display: flex;
  }

  .menu-toggle {
    display: block;
  }
}


/* SEÇÕES */
section {
  padding: clamp(2rem, 5vw, 4rem) 0;
  border-bottom: 1px solid #1f2a37;
}

.bg-dark {
  background-color: #101820;
}

.bg-light {
  background-color: #1a1f26;
}

section h2 {
  font-size: clamp(1.5rem, 3vw, 2rem);
  margin-bottom: 2rem;
  text-align: center;
}

section p, section li {
  font-size: clamp(1rem, 1.5vw, 1.1rem);
  line-height: 1.7;
  color: #dcdcdc;
}


/* SEÇÃO SOBRE */
.about-section {
  background-color: #1A1F26;
}

.about-content {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 2rem;
  max-width: 1100px;
  margin: 0 auto;
  flex-wrap: wrap;
}

.about-image {
  flex: 1 1 40%;
  min-width: 250px;
}

.about-image img {
  width: 100%;
  height: auto;
  border-radius: 10px;
  object-fit: cover;
}

.about-text {
  flex: 1 1 55%;
  min-width: 250px;
  text-align: left;
}

.about-text h2 {
  font-size: clamp(1.6rem, 2.5vw, 2rem);
  margin-bottom: 1.5rem;
}

/* RESPONSIVIDADE SOBRE */
@media (max-width: 768px) {
  .about-content {
    flex-direction: column;
    text-align: center;
  }

  .about-image,
  .about-text {
    flex: 1 1 100%;
  }
}


/* CARROSSEL */
.carousel-container {
  position: relative;
  margin-top: 2rem;
}

.carousel {
  display: flex;
  justify-content: center;
  align-items: center;
  overflow: hidden;
  width: 100%;
}

.carousel-item {
  background-color: #1f2a37;
  padding: 1.5rem;
  border-radius: 10px;
  text-align: center;
  transition: transform 0.3s ease;
  margin: 0 10px;
  margin-bottom: 20px;
  flex: 0 0 23%;
  box-sizing: border-box;
  max-width: 100%;
}

.carousel-item h5 {
  font-size: clamp(1rem, 1.5vw, 1.2rem);
  margin-bottom: 1rem;
  font-weight: 600;
}

.carousel-item p {
  font-size: clamp(0.9rem, 1.3vw, 1rem);
  line-height: 1.5;
  color: #ddd;
}

@media (max-width: 1024px) {
  .carousel-item {
    flex: 0 0 45%;
  }
}

@media (max-width: 768px) {
  .carousel-item {
    flex: 0 0 80%;
  }
}

@media (max-width: 576px) {
  .carousel-item {
    flex: 0 0 90%;
  }
}


/* EXPORTAÇÃO */
.export-container {
  display: flex;
  justify-content: space-between;
  align-items: center;
  gap: 2rem;
  flex-wrap: wrap;
}

.export-image {
  max-width: 45%;
  text-align: center;
}

.export-image img {
  width: 100%;
  height: auto;
  border-radius: 8px;
}

.export-text {
  max-width: 50%;
  text-align: left;
}

.export-text code {
  display: block;
  font-size: 1.1rem;
  background-color: #e9ecef;
  color: #343a40;
  padding: 0.5rem 1rem;
  border-radius: 5px;
  margin-bottom: 1rem;
  width: fit-content;
}

@media (max-width: 768px) {
  .export-container {
    flex-direction: column;
    text-align: center;
  }

  .export-image,
  .export-text {
    max-width: 90%;
  }
}


/* TECNOLOGIAS */
.tech-item {
  font-size: clamp(1rem, 1.5vw, 1.2rem);
  margin-bottom: 1rem;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 10px;
}

.tech-icon {
  font-size: 1.5rem;
  color: #ffd67b;
}

/* RODAPÉ */
footer {
  background-color: #0d1218;
  color: #aaa;
  text-align: center;
  padding: 1.5rem;
  font-size: 0.9rem;
  margin-top: 3rem;
}


/* ULTRA-WIDE (telas muito grandes >1600px) */
@media (min-width: 1600px) {
  .container,
  .about-content,
  .export-container {
    max-width: 1600px;
    margin: 0 auto;
  }

  section {
    padding-left: clamp(2rem, 6vw, 8rem);
    padding-right: clamp(2rem, 6vw, 8rem);
  }
}

@media (min-width: 2000px) {
  .container,
  .about-content,
  .export-container {
    max-width: 1900px;
  }

  .hero-banner {
    height: clamp(340px, 35vw, 700px);
  }
}

)
pagina_login.css
(
  /* Reset e base */
body {
    margin: 0;
    padding: 0;
    background-color: #101820; /* mesmo fundo da página de informação */
    font-family: 'Segoe UI', Tahoma, sans-serif;
    color: #ffffff;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}

/* Container principal */
.container {
    background-color: #1a242f; /* tom escuro que combina com o header */
    padding: 2rem 2.5rem;
    border-radius: 15px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.6);
    width: 380px;
}

/* Abas Login/Registro */
.tabs {
    display: flex;
    justify-content: space-between;
    margin-bottom: 20px;
}

.tab {
    flex: 1;
    text-align: center;
    padding: 0.8rem;
    cursor: pointer;
    font-weight: bold;
    color: #f5e9d2;
    background: transparent;
    border-bottom: 2px solid transparent;
    transition: all 0.3s ease;
}

.tab.active {
    border-bottom: 2px solid #ffd67b; /* destaque amarelo */
    color: #ffd67b;
}

/* Inputs */
.form-group {
    margin-bottom: 15px;
}

.form-group label {
    font-size: 0.9rem;
    margin-bottom: 5px;
    display: block;
    color: #f5e9d2;
}

.form-group input {
    width: 100%;
    padding: 10px;
    border: 1px solid #2c3a4a;
    border-radius: 8px;
    background-color: #101820;
    color: #fff;
    font-size: 1rem;
    outline: none;
    transition: border-color 0.3s;
}

.form-group input:focus {
    border-color: #ffd67b;
}

/* Botões */
button {
    width: 100%;
    padding: 12px;
    margin-top: 8px;
    border: none;
    border-radius: 8px;
    background: #ffd67b;
    color: #1a242f;
    font-weight: bold;
    font-size: 1rem;
    cursor: pointer;
    transition: background 0.3s;
}

button:hover {
    background: #e6bd60;
}

/* Visitante */
.visitor {
    margin-top: 12px;
    text-align: center;
}

.visitor a {
    color: #ccc;
    font-size: 0.9rem;
    transition: color 0.3s;
}

.visitor a:hover {
    color: #ffd67b;
}

)
pagina_modosimulador.css
(
  /* Reset */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
}

body {
  background: linear-gradient(180deg, #3b1f0f, #5a2d14);
  color: #fff;
  text-align: center;
  min-height: 100vh;
  display: flex;
  flex-direction: column;
  justify-content: center;
  align-items: center;
  padding: 1rem;
}

h1 {
  font-family: "Brush Script MT", cursive;
  font-size: 3rem;
  margin-bottom: 0.5rem;
}

h2 {
  font-weight: normal;
  font-size: 1.2rem;
  margin-bottom: 1rem;
  color: #ffd700;
}

p.descricao {
  max-width: 700px;
  margin: 0 auto 2rem auto;
  font-size: 1rem;
  color: #ffd966;
}

.container {
  display: flex;
  gap: 2rem;
  justify-content: center;
  align-items: stretch;
  flex-wrap: wrap; /* Responsivo */
}

.card {
  background: linear-gradient(180deg, #ffe599, #f9cb9c);
  color: #5a2d14;
  padding: 2rem;
  border-radius: 12px;
  box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
  width: 280px;
  text-align: center;
  border-top: 3px solid #ff9900;
  transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.card:hover {
  transform: translateY(-5px);
  box-shadow: 0 6px 14px rgba(0, 0, 0, 0.4);
}

.card h3 {
  margin: 1rem 0;
  font-size: 1.5rem;
}

.icon {
  font-size: 2.5rem;
  background: #ff9900;
  color: white;
  width: 60px;
  height: 60px;
  display: flex;
  justify-content: center;
  align-items: center;
  border-radius: 50%;
  margin: 0 auto;
}

ul {
  list-style: none;
  margin-top: 1rem;
  text-align: left;
  padding-left: 1rem;
}

ul li {
  margin: 0.4rem 0;
  position: relative;
  padding-left: 1.2rem;
}

ul li::before {
  content: "✔";
  position: absolute;
  left: 0;
  color: green;
  font-weight: bold;
}

footer {
  margin-top: 2rem;
  font-size: 0.9rem;
  color: #ffd966;
}

)
pagina_opcoes.css
(
  /* =========================
   FONTE E RESET
   ========================= */
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@700;800&display=swap');

* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

html, body {
  height: 100%;
}

body {
  font-family: Inter, system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif;
  color: #f5e9d2;
  background-color: #101820;
  -webkit-font-smoothing: antialiased;
  -moz-osx-font-smoothing: grayscale;
}

/* =========================
   NAVBAR
   ========================= */
.navbar {
  height: 64px;
  padding: 0 32px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  background-color: #1a242f;
  box-shadow: 0 1px 0 rgba(0,0,0,.25);
  flex-wrap: wrap;
}

.logo {
  font: 700 20px/1 Poppins, Inter, sans-serif;
  letter-spacing: .2px;
  color: #ffd67b;
}

.user-info {
  display: flex;
  align-items: center;
  gap: 10px;
  color: #f5e9d2;
  font-weight: 600;
  font-size: 14px;
}

.icon-user::before {
  content: "\1F464";
  font-size: 18px;
  opacity: .9;
}

/* Ajuste responsivo navbar */
@media (max-width: 600px) {
  .navbar {
    flex-direction: column;
    height: auto;
    padding: 16px;
    text-align: center;
  }
  .user-info {
    margin-top: 8px;
  }
}

/* =========================
   CONTEÚDO PRINCIPAL
   ========================= */
.container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 48px 24px 64px;
  text-align: center;
}

.container h1 {
  font: 800 clamp(28px, 6vw, 56px)/1.1 Poppins, Inter, sans-serif;
  letter-spacing: -.3px;
  color: #ffd67b;
  text-shadow: 0 6px 22px rgba(0,0,0,.35);
  margin: 18px 0 10px;
}

.subtitle {
  font: 500 clamp(14px, 2vw, 18px)/1.6 Inter, sans-serif;
  color: #f5e9d2;
  opacity: .95;
  max-width: 820px;
  margin: 0 auto 36px;
}

/* =========================
   CARDS (3 OPÇÕES)
   ========================= */
.cards {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
  gap: 24px;
  align-items: stretch;
  margin: 8px auto 56px;
}

.card {
  position: relative;
  overflow: hidden;
  border-radius: 18px;
  min-height: 280px;
  display: flex;
  flex-direction: column;
  justify-content: flex-end;
  align-items: center;
  padding: 34px 26px 28px;
  text-align: center;
  border: 1.5px solid rgba(255,255,255,.08);
  background-color: #1a242f;
  box-shadow: 0 20px 40px rgba(0,0,0,.30);
  isolation: isolate;
  transition: all 0.4s ease;
  cursor: pointer;
}

/* Imagem de fundo do card */
.card .card-icon {
  position: absolute;
  inset: 0;
  z-index: -2;
}

.card .card-icon img {
  position: absolute;
  inset: 0;
  width: 100%;
  height: 100%;
  object-fit: cover;
  aspect-ratio: 4/3;
  filter: saturate(0.9) brightness(0.7);
  transition: filter 0.4s ease, transform 0.4s ease;
}

/* Overlay escuro do card */
.card::after {
  content: "";
  position: absolute;
  inset: 0;
  z-index: -1;
  background: linear-gradient(180deg, rgba(0,0,0,.4), rgba(0,0,0,.6));
  backdrop-filter: blur(2px);
  transition: opacity 0.4s ease;
}

/* halo/borda colorida por tipo */
.card.biblioteca { box-shadow: inset 0 0 0 1px rgba(56,189,248,.35); }
.card.simulacao  { box-shadow: inset 0 0 0 1px rgba(248,113,113,.35); }
.card.perfil     { box-shadow: inset 0 0 0 1px rgba(167,139,250,.35); }

/* ícone circular */
.card::before {
  content: "";
  position: absolute;
  top: 26px;
  left: 50%;
  transform: translateX(-50%);
  width: 68px;
  height: 68px;
  border-radius: 999px;
  display: grid;
  place-items: center;
  box-shadow: inset 0 -2px 0 rgba(0,0,0,.18), 0 8px 18px rgba(0,0,0,.30);
  transition: opacity 0.4s ease;
}

.card.biblioteca::before { background: #16A34A; }
.card.simulacao::before  { background: #EF4444; }
.card.perfil::before     { background: #7C3AED; }

/* glifo do card */
.card.biblioteca > h2::before,
.card.simulacao > h2::before,
.card.perfil > h2::before {
  position: absolute;
  top: 42px;
  left: 50%;
  transform: translateX(-50%);
  font: 900 26px/1 Inter, sans-serif;
  color: #fff;
  transition: opacity 0.4s ease;
}

.card.biblioteca > h2::before { content: "\1F4D6"; }
.card.simulacao  > h2::before { content: "\2694"; }
.card.perfil     > h2::before { content: "\1F464"; }

.card h2 {
  margin-top: 44px;
  font: 800 24px/1.2 Poppins, Inter, sans-serif;
  color: #ffd67b;
  text-shadow: 0 4px 14px rgba(0,0,0,.35);
  margin-bottom: 10px;
  transition: opacity 0.4s ease;
}

.card p {
  font: 500 16px/1.6 Inter, sans-serif;
  color: #f5e9d2;
  opacity: .95;
  text-shadow: 0 2px 10px rgba(0,0,0,.35);
  max-width: 88%;
  transition: opacity 0.4s ease;
}

/* =========================
   HOVER EFEITO PRINCIPAL
   ========================= */
.card:hover .card-icon img {
  filter: saturate(1.2) brightness(1.05);
  transform: scale(1.05);
}

.card:hover h2,
.card:hover h2::before,
.card:hover p,
.card:hover::before {
  opacity: 0;
}

.card:hover::after {
  opacity: 0; /* remove overlay escuro para mostrar imagem nítida */
}

.card:focus {
  outline: 2px solid #ffd67b;
  outline-offset: 4px;
}

/* =========================
   AÇÕES RÁPIDAS
   ========================= */
.acoes h2 {
  font: 800 22px/1.2 Poppins, Inter, sans-serif;
  margin-bottom: 18px;
  color: #ffd67b;
}

.btn-group {
  display: flex;
  gap: 18px;
  justify-content: center;
  flex-wrap: wrap;
}

.btn {
  border: 0;
  cursor: pointer;
  height: 48px;
  padding: 0 22px;
  border-radius: 12px;
  font: 700 14px/48px Inter, sans-serif;
  color: #101820;
  background: #ffd67b;
  box-shadow: 0 10px 22px rgba(0,0,0,.25);
  transition: transform .06s ease, background .2s ease;
}

.btn:hover {
  background: #e6bd60;
}

.btn:active {
  transform: translateY(1px);
}

/* =========================
   RESPONSIVO EXTRA
   ========================= */
@media (max-width: 760px) {
  .container {
    padding-top: 32px;
  }
}
@media (max-width: 600px) {
  .cards {
    grid-template-columns: 1fr;
    padding: 0 16px;
  }
  
  .card {
    padding: 24px 20px;
    min-height: 240px;
  }
  
  .card h2 {
    font-size: 20px;
    margin-top: 32px;
  }
  
  .card p {
    font-size: 14px;
    max-width: 90%;
  }
}

)
pagina_perfil.css
(
  /* ---------- Variáveis de tema ---------- */
:root {
  --bg-1: #0b1022;
  --bg-2: #1a1440;
  --text: #e7ecf5;
  --muted: #9aa5b1;
  --primary: #8b5cf6; /* violeta arcano */
  --secondary: #3b82f6; /* azul elétrico  */
  --danger: #ef4444;

  --card-bg: rgba(255, 255, 255, 0.06);
  --card-brd: rgba(255, 255, 255, 0.12);
  --blur: 10px;
}

/* Tema alternativo: Dark profundo */
[data-theme="dark"] {
  --bg-1: #0b0f19;
  --bg-2: #121826;
  --primary: #7c3aed;
  --secondary: #2563eb;
}

/* Tema alternativo: Light elegante */
[data-theme="light"] {
  --bg-1: #f3f6fb;
  --bg-2: #dde6f8;
  --text: #0f172a;
  --muted: #475569;
  --card-bg: rgba(255, 255, 255, 0.75);
  --card-brd: rgba(15, 23, 42, 0.08);
}

/* ---------- Reset básico ---------- */
* {
  box-sizing: border-box;
}
html,
body {
  height: 100%;
}
body {
  margin: 0;
  font-family: "Roboto", system-ui, -apple-system, Segoe UI, Roboto, sans-serif;
  color: var(--text);
  background: radial-gradient(
      1200px 800px at 20% -10%,
      #1f1557 0%,
      transparent 60%
    ),
    radial-gradient(1000px 600px at 120% 10%, #0f4aa7 0%, transparent 60%),
    linear-gradient(135deg, var(--bg-1), var(--bg-2));
  overflow-x: hidden;
  -webkit-text-size-adjust: 100%;
}

/* ---------- Partículas de fundo (sem JS) ---------- */
body::before,
body::after {
  content: "";
  position: fixed;
  inset: 0;
  pointer-events: none;
  z-index: 0;
}
body::before {
  /* estrelas */
  background: radial-gradient(
        2px 2px at 20% 30%,
        rgba(255, 255, 255, 0.8) 50%,
        transparent 51%
      )
      repeat,
    radial-gradient(
        2px 2px at 70% 60%,
        rgba(255, 255, 255, 0.7) 50%,
        transparent 51%
      )
      repeat,
    radial-gradient(
        1px 1px at 40% 80%,
        rgba(255, 255, 255, 0.6) 50%,
        transparent 51%
      )
      repeat;
  background-size: 350px 350px, 420px 420px, 280px 280px;
  animation: twinkle 12s linear infinite;
  opacity: 0.5;
}
body::after {
  /* névoa/energia */
  background: radial-gradient(
      800px 400px at 50% -10%,
      rgba(139, 92, 246, 0.18),
      transparent 60%
    ),
    radial-gradient(
      800px 400px at 80% 120%,
      rgba(59, 130, 246, 0.12),
      transparent 60%
    );
  filter: blur(10px);
  animation: drift 18s ease-in-out infinite alternate;
}
@keyframes twinkle {
  from {
    transform: translateY(0);
  }
  to {
    transform: translateY(-40px);
  }
}
@keyframes drift {
  from {
    transform: translateY(0) translateX(0);
  }
  to {
    transform: translateY(-25px) translateX(15px);
  }
}

/* ---------- Container premium (glass + glow) ---------- */
.container {
  position: relative;
  z-index: 1;
  max-width: 820px;
  margin: 44px auto;
  padding: 26px;
  background: var(--card-bg);
  border: 1px solid var(--card-brd);
  border-radius: 18px;
  backdrop-filter: blur(var(--blur));
  box-shadow: 0 20px 40px rgba(0, 0, 0, 0.45),
    inset 0 0 0 1px rgba(255, 255, 255, 0.04);
  animation: cardIn 0.7s ease both;
  transform-style: preserve-3d;
}
@keyframes cardIn {
  from {
    opacity: 0;
    transform: translateY(14px) scale(0.98);
  }
  to {
    opacity: 1;
    transform: translateY(0) scale(1);
  }
}

/* Borda rúnica animada (sutil) */
.container::before {
  content: "";
  position: absolute;
  inset: -2px;
  border-radius: 20px;
  padding: 2px;
  background: conic-gradient(
    from 0deg,
    transparent 0 20%,
    rgba(139, 92, 246, 0.7) 21% 24%,
    transparent 25% 45%,
    rgba(59, 130, 246, 0.7) 46% 49%,
    transparent 50% 70%,
    rgba(139, 92, 246, 0.7) 71% 74%,
    transparent 75% 100%
  );
  -webkit-mask: linear-gradient(#000 0 0) content-box, linear-gradient(#000 0 0);
  -webkit-mask-composite: xor;
  mask-composite: exclude;
  animation: rotateRune 8s linear infinite;
  pointer-events: none;
  opacity: 0.6;
}
@keyframes rotateRune {
  to {
    transform: rotate(1turn);
  }
}

/* ---------- Header com 3D tilt ---------- */
header {
  text-align: center;
  padding-bottom: 18px;
  border-bottom: 1.6px dashed rgba(255, 255, 255, 0.14);
  perspective: 800px;
}
.profile-icon {
  margin: 0 auto 10px;
  width: 96px;
  height: 96px;
  border-radius: 50%;
  display: grid;
  place-items: center;
  font-size: 56px;
  color: #fff;
  background: radial-gradient(
      circle at 30% 30%,
      rgba(255, 255, 255, 0.24),
      rgba(255, 255, 255, 0.08) 60%
    ),
    conic-gradient(
      from 210deg,
      var(--secondary),
      var(--primary),
      var(--secondary)
    );
  box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.12),
    0 0 30px rgba(139, 92, 246, 0.7);
  transform: rotateX(8deg) translateZ(10px);
  transition: transform 0.35s ease, box-shadow 0.35s ease;
}
.profile-icon:hover {
  transform: rotateX(0) rotateY(6deg) translateZ(16px) scale(1.03);
  box-shadow: 0 0 0 3px rgba(255, 255, 255, 0.16),
    0 0 44px rgba(139, 92, 246, 0.9);
}
header h1 {
  margin: 6px 0 2px;
  font-size: 28px;
  font-weight: 800;
  letter-spacing: 0.3px;
}
header p {
  color: var(--muted);
  font-size: 14px;
}

/* link de voltar no topo */
.back-link {
  position: absolute;
  right: 22px;
  top: 18px;
  font-size: 12px;
}
.back-link a {
  color: var(--muted);
  text-decoration: none;
}
.back-link a:hover {
  color: #fff;
}

/* ---------- Navegação com indicador ---------- */
nav {
  position: relative;
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 8px;
  margin: 18px 0 6px;
  padding-bottom: 8px;
  border-bottom: 1.6px solid rgba(255, 255, 255, 0.1);
}
nav a {
  position: relative;
  padding: 12px 8px;
  text-align: center;
  color: #cbd5e1;
  text-decoration: none;
  font-weight: 600;
  border-radius: 12px;
  transition: color 0.25s ease, transform 0.2s ease, background 0.25s ease;
  white-space: nowrap;
}
nav a:hover {
  color: #fff;
  background: rgba(255, 255, 255, 0.06);
  transform: translateY(-1px);
}
nav a.active {
  color: #fff;
}
nav a.active::after {
  content: "";
  position: absolute;
  left: 12px;
  right: 12px;
  bottom: -9px;
  height: 3px;
  border-radius: 3px;
  background: linear-gradient(90deg, var(--secondary), var(--primary));
  box-shadow: 0 0 16px rgba(139, 92, 246, 0.9), 0 0 24px rgba(59, 130, 246, 0.7);
}

/* ---------- Seções ---------- */
.section {
  display: none;
  margin-top: 14px;
}
.section.active {
  display: block;
  animation: fadeUp 0.45s ease both;
}
@keyframes fadeUp {
  from {
    opacity: 0;
    transform: translateY(8px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

h2 {
  margin: 8px 0 12px;
  font-size: 18px;
  letter-spacing: 0.2px;
}

/* ---------- Form (inputs com glow) ---------- */
label {
  display: block;
  margin-top: 12px;
  font-weight: 600;
  color: #e6ebf2;
}
input,
textarea,
select {
  width: 100%;
  margin-top: 6px;
  padding: 12px 12px;
  font-size: 16px; /* evita zoom no iOS */
  border-radius: 10px;
  border: 1px solid rgba(255, 255, 255, 0.16);
  background: linear-gradient(
    180deg,
    rgba(255, 255, 255, 0.09),
    rgba(255, 255, 255, 0.06)
  );
  color: var(--text);
  outline: none;
  transition: border-color 0.2s ease, box-shadow 0.2s ease, transform 0.12s ease;
}
input:hover,
textarea:hover,
select:hover {
  border-color: rgba(255, 255, 255, 0.26);
}
input:focus,
textarea:focus,
select:focus {
  border-color: var(--primary);
  box-shadow: 0 0 0 3px color-mix(in srgb, var(--primary) 28%, transparent),
    0 0 18px color-mix(in srgb, var(--primary) 45%, transparent);
  transform: translateY(-1px);
}
textarea {
  height: 96px;
  resize: none;
}
.character-count {
  text-align: right;
  font-size: 12px;
  color: var(--muted);
  margin-top: 6px;
}

/* ---------- Botões ---------- */
.buttons {
  margin-top: 18px;
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 12px;
}
.buttons button {
  position: relative;
  padding: 12px 14px;
  border: 0;
  border-radius: 12px;
  font-weight: 800;
  letter-spacing: 0.3px;
  cursor: pointer;
  color: #fff;
  background-size: 220% 220%;
  transition: transform 0.18s ease, box-shadow 0.25s ease,
    background-position 0.6s ease;
}
.buttons .save {
  background-image: linear-gradient(135deg, var(--secondary), var(--primary));
  box-shadow: 0 10px 22px rgba(59, 130, 246, 0.28),
    0 0 24px rgba(139, 92, 246, 0.45);
}
.buttons .save:hover {
  transform: translateY(-2px);
  background-position: 80% 20%;
  box-shadow: 0 14px 28px rgba(59, 130, 246, 0.34),
    0 0 34px rgba(139, 92, 246, 0.65);
}
.buttons .cancel {
  background-image: linear-gradient(
    135deg,
    rgba(239, 68, 68, 0.95),
    rgba(244, 63, 94, 0.95)
  );
  box-shadow: 0 10px 22px rgba(239, 68, 68, 0.25);
}
.buttons .cancel:hover {
  transform: translateY(-2px);
}

/* ---------- Card de estatísticas ---------- */
.stats {
  background: var(--card-bg);
  border: 1px solid var(--card-brd);
  border-radius: 14px;
  padding: 18px;
  backdrop-filter: blur(calc(var(--blur) - 2px));
  box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.04),
    0 10px 24px rgba(0, 0, 0, 0.35);
}
.stats p {
  margin: 8px 0;
  font-weight: 600;
  color: #d9e1ea;
}
.stats p strong {
  color: #ffffff;
}

/* ---------- Scrollbar custom (webkit) ---------- */
::-webkit-scrollbar {
  width: 10px;
  height: 10px;
}
::-webkit-scrollbar-track {
  background: rgba(255, 255, 255, 0.06);
}
::-webkit-scrollbar-thumb {
  background: linear-gradient(180deg, var(--secondary), var(--primary));
  border-radius: 12px;
}

/* ---------- Parallax opcional ---------- */
.parallax {
  position: relative;
  perspective: 800px;
}
.parallax .layer {
  position: absolute;
  inset: 0;
  transform: translateZ(-40px) scale(1.08);
  opacity: 0.18;
  pointer-events: none;
}

/* ---------- Acessibilidade ---------- */
button:focus-visible,
a:focus-visible,
input:focus-visible,
textarea:focus-visible,
select:focus-visible {
  outline: 2px solid color-mix(in srgb, var(--secondary) 65%, transparent);
  outline-offset: 2px;
}

/* =========================
   RESPONSIVIDADE
   ========================= */

/* Tablets e telas médias */
@media (max-width: 1024px) {
  .container {
    margin: 36px auto;
    padding: 22px;
  }
  header h1 {
    font-size: 26px;
  }
  nav {
    gap: 6px;
  }
}

/* <= 768px: ajusta tipografia, avatar e grade das estatísticas */
@media (max-width: 768px) {
  .container {
    margin: 30px auto;
    padding: 20px;
  }
  .profile-icon {
    width: 88px;
    height: 88px;
    font-size: 50px;
  }
  header h1 {
    font-size: 24px;
  }
  header p {
    font-size: 13px;
  }
  .stats {
    display: grid;
    grid-template-columns: 1fr 1fr;
    column-gap: 16px;
  }
}

/* <= 560px: navegação vira carrossel horizontal, botões em 1 coluna,
   link "voltar" abaixo do título para não sobrepor */
@media (max-width: 560px) {
  .container {
    margin: 22px auto;
    padding: 18px;
    padding-left: max(16px, env(safe-area-inset-left));
    padding-right: max(16px, env(safe-area-inset-right));
  }

  .back-link {
    position: static;
    display: block;
    margin-bottom: 10px;
    text-align: left;
  }

  .profile-icon {
    width: 80px;
    height: 80px;
    font-size: 46px;
  }
  header h1 {
    font-size: 22px;
  }
  header p {
    font-size: 12px;
  }

  /* Tabs como lista rolável horizontal (sem quebrar layout) */
  nav {
    display: flex;
    gap: 10px;
    overflow-x: auto;
    padding-bottom: 10px;
    scrollbar-width: thin;
    -webkit-overflow-scrolling: touch;
    border-bottom: 1.6px solid rgba(255, 255, 255, 0.1);
  }
  nav a {
    flex: 0 0 auto;
    padding: 10px 12px;
    min-width: max-content;
    scroll-snap-align: start;
  }
  nav::-webkit-scrollbar {
    height: 6px;
  }

  .buttons {
    grid-template-columns: 1fr;
  }

  .stats {
    display: block; /* uma coluna para leitura fácil */
  }
}

/* <= 380px: compacta ainda mais */
@media (max-width: 380px) {
  .profile-icon {
    width: 72px;
    height: 72px;
    font-size: 40px;
  }
  header h1 {
    font-size: 20px;
  }
  nav a {
    padding: 9px 10px;
    font-size: 14px;
  }
  input,
  textarea,
  select {
    padding: 11px 12px;
  }
}

/* Reduz animações se o usuário preferir */
@media (prefers-reduced-motion: reduce) {
  * {
    animation: none !important;
    transition: none !important;
  }
}

)
pagina_simulador.css
(
  /* Reset básico */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: Arial, sans-serif;
}

/* Layout principal */
.container {
  display: grid;
  grid-template-columns: 80px 1fr 250px 250px;
  grid-template-rows: 100vh;
}

/* Sidebar esquerda */
.sidebar-left {
  background: #2b2b2b;
  color: white;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  padding: 10px;
}

.sidebar-left button {
  margin: 5px 0;
  padding: 8px;
  background: #444;
  border: none;
  color: white;
  cursor: pointer;
}

.sidebar-left button:hover {
  background: #666;
}

/* Área central do mapa */
.map-area {
  background: #f5f5f5;
  padding: 15px;
  display: flex;
  flex-direction: column;
  align-items: center;
}

.map-placeholder {
  background: #ddd;
  border: 2px dashed #aaa;
  width: 100%;
  height: 90%;
  display: flex;
  justify-content: center;
  align-items: center;
}






/* Sidebar direita (iniciativa e combate) */
.sidebar-right.combat {
  background: #1e2a38;
  color: white;
  padding: 15px;
}

.sidebar-right.combat h3 {
  margin-bottom: 10px;
}

.sidebar-right.combat ul {
  list-style: none;
  margin-bottom: 15px;
}

.sidebar-right.combat li {
  margin: 5px 0;
}

.next-turn {
  display: block;
  margin: 10px 0;
  padding: 8px;
  width: 100%;
  background: purple;
  border: none;
  color: white;
  cursor: pointer;
}

.dice-buttons button {
  margin: 5px;
  padding: 8px;
  border: none;
  background: #333;
  color: white;
  cursor: pointer;
}

.dice-buttons button:hover {
  background: #555;
}

.dice-result {
  margin-top: 10px;
  font-weight: bold;
}

















/* Sidebar direita externa (funções extras) */
/* Sidebar externa */
.sidebar-right.functions {
  background: #f8f8f8;
  display: flex;
  flex-direction: column;
  border-left: 1px solid #ccc;
}

/* Menu de ícones */
.icon-menu {
  display: flex;
  justify-content: space-around;
  background: #ddd;
  padding: 8px;
  border-bottom: 1px solid #bbb;
}

.icon-menu button {
  font-size: 20px;
  background: none;
  border: none;
  cursor: pointer;
  padding: 5px;
}

.icon-menu button:hover {
  transform: scale(1.1);
}

/* Conteúdo das abas */
.tab-content {
  flex: 1;
  padding: 10px;
  overflow-y: auto;
  position: relative;
}

/* Ocultar todas as abas por padrão */
.tab {
  display: none;
  height: 100%;
}

/* Só a aba ativa aparece */
.tab.active {
  display: flex;
  flex-direction: column;
}




















/* Chat */
#chat {
  display: flex;
  flex-direction: column;
  height: 100%;
}

/* Área de mensagens */
.chat-display {
  flex: 1;
  background: #fff;
  border: 1px solid #ccc;
  padding: 8px;
  overflow-y: auto;
  margin-bottom: 10px;
  font-size: 14px;
}

/* Área fixa no rodapé */
.chat-input {
  display: flex;
  flex-direction: column;
  gap: 8px;
  background: #f4f4f4;
  padding: 8px;
  border-top: 1px solid #ccc;
}

/* ===== INPUT COM BOTÕES ===== */
.input-wrapper {
  display: flex;
  align-items: center;
  position: relative;
}

.input-wrapper textarea {
  flex: 1;
  padding: 6px 50px 6px 6px; /* espaço pros botões no canto direito */
  resize: none;
  height: 60px;              /* altura inicial maior */
  transition: height 0.3s ease;
  font-size: 14px;
}

.input-wrapper textarea.expanded {
  height: 120px; /* modo expandido */
}

/* Botões sobre o textarea */
.add-ficha-btn,
.expand-btn {
  position: absolute;
  right: 5px;
  background: none;
  border: none;
  cursor: pointer;
  font-size: 16px;
  padding: 3px;
  color: #333;
  transition: 0.2s;
}

.add-ficha-btn:hover,
.expand-btn:hover {
  color: #0077cc;
}

/* Botão de ficha em cima */
.add-ficha-btn {
  top: 5px;
}

/* Botão de expandir embaixo */
.expand-btn {
  bottom: 5px;
}

/* ===== CONTROLES DO CHAT ===== */
.chat-controls {
  display: flex;
  gap: 5px;
}

.chat-controls select,
.chat-controls button {
  padding: 6px;
  flex: 1;
  font-size: 14px;
}

.send-btn {
  background: #333;
  color: white;
  border: none;
  cursor: pointer;
  transition: 0.2s;
}

.send-btn:hover {
  background: #555;
}























/* Fichas */
.fichas-menu {
  display: flex;
  gap: 5px;
  margin-bottom: 10px;
}

.fichas-display {
  background: #fff;
  border: 1px solid #ccc;
  height: 150px;
  padding: 10px;
}

/* Música */
.music-controls {
  display: flex;
  justify-content: center;
  gap: 10px;
  margin-bottom: 10px;
}

.music-controls button {
  padding: 5px 10px;
}

.music-list {
  list-style: none;
}

.music-list li {
  background: #eee;
  padding: 5px;
  margin-bottom: 5px;
  cursor: pointer;
}

.music-list li:hover {
  background: #ccc;
}

/* Macros */
.dice-buttons button {
  margin: 3px;
  padding: 8px;
  border: none;
  background: #444;
  color: white;
  cursor: pointer;
}

.dice-buttons button:hover {
  background: #666;
}

#macros input, 
#macros select, 
#macros button {
  margin-top: 5px;
  padding: 6px;
  width: 100%;
}

/* Config */
#config button {
  margin-top: 10px;
  padding: 8px;
  background: green;
  color: white;
  border: none;
  cursor: pointer;
}

)
sidebar-botoes.css
(
  .sidebar-direita-box {
all: initial; /* reset geral para evitar heranças de outros estilos */
font-family: sans-serif;
}

.sidebar-direita-box .sidebar-direita {
position: fixed;
top: 60px;
right: 100px;
width: 240px;
background-color: #fdfdfd;
border: 1px solid #ccc;
border-radius: 12px;
padding: 15px;
box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
z-index: 999;
display: flex;
flex-direction: column;
gap: 10px;
overflow: hidden;
}

.sidebar-direita-box .sidebar-direita h3 {
margin: 0 0 15px 0;
font-size: 16px;
text-align: center;
color: #333;
}

.sidebar-direita-box .sidebar-botoes {
display: flex;
flex-direction: column;
gap: 10px;
}

/* Formulário dentro da sidebar */
.sidebar-direita-box .sidebar-direita form {
margin: 0;
padding: 0;
display: flex;
flex-direction: column;
}

/* Botões: links ou dentro de forms */
.sidebar-direita-box .sidebar-btn,
.sidebar-direita-box .sidebar-direita form button.sidebar-btn {
all: unset;
background-color: #007BFF;
color: white;
padding: 8px 12px;
font-size: 13px;
border-radius: 6px;
text-align: center;
transition: all 0.3s ease;
cursor: pointer;
display: block;
width: 100%;
box-sizing: border-box;
}

/* Hover padrão */
.sidebar-direita-box .sidebar-btn:hover,
.sidebar-direita-box .sidebar-direita form button.sidebar-btn:hover {
transform: translateY(-1px);
box-shadow: 0 0 5px rgba(0, 0, 0, 0.2);
}

/* Cores de hover específicas por tipo */
.sidebar-direita-box .btn-menu:hover { background-color: #031264; }
.sidebar-direita-box .btn-lista:hover { background-color: #218838; }
.sidebar-direita-box .btn-visualizar:hover { background-color: #17a2b8; }
.sidebar-direita-box .btn-atualizar:hover { background-color: #fd7e14; }
.sidebar-direita-box .btn-excluir:hover { background-color: #c82333; }
.sidebar-direita-box .btn-pdf:hover { background-color: #6f42c1; }
)


sidebar-home.css
(
  .sidebar-right {
  position: fixed;
  top: 0;
  right: 0;
  height: 100vh;
  width: 280px;
  background-color: #3e2c1c; /* igual à esquerda */
  border-left: 2px solid #2c1b12;
  color: #f0e9dd;
  display: flex;
  flex-direction: column;
  z-index: 999;
  box-shadow: -2px 0 6px rgba(0, 0, 0, 0.4);
}

.sidebar-right .sidebar-icons {
  background: #5a3e2d; /* igual aos botões da esquerda */
  border-bottom: 1px solid #8c6344;
}

.sidebar-right .sidebar-icons button {
  font-size: 20px;
  background: none;
  border: none;
  color: #f0e9dd;
  cursor: pointer;
  transition: color 0.3s ease;
}

.sidebar-right .sidebar-icons button:hover {
  color: #fff;
}

.sidebar-right .sidebar-content {
  padding: 15px;
  background-color: #3e2c1c;
  color: #f0e9dd;
}

@media (max-width: 768px) {
  .sidebar-right {
    display: none;
  }

  body {
    padding-right: 0 !important;
  }
}


/* Chat em modo coluna com input fixo no rodapé */
/* Estilo personalizado para a aba de chat */
.tab.chat-tab {
  display: flex;
  flex-direction: column;
  height: calc(100vh - 50px); /* garante altura total menos ícones do topo */
  padding: 0;
  background-color: #fdfcf8;
  color: #333;
  border-radius: 10px;
  border: 1px solid #ccc;
  overflow: hidden;
}

/* Área de mensagens expansível */
#chat-display {
  height: 750px; /* ou outro valor maior */
  padding: 10px;
  overflow-y: auto;
  font-size: 14px;
  background-color: #fdfcf8;
  border: 1px solid #ccc;
  border-radius: 6px;
  box-sizing: border-box;
}


/* Área de entrada fixa no rodapé */
#chat-input {
  background-color: #f0ece2;
  padding: 10px;
  border-top: 1px solid #ccc;
  display: flex;
  flex-direction: column;
  gap: 6px;
  width: 100%;
  box-sizing: border-box;
}

#chat-input label {
  font-weight: bold;
}

#chat-input select,
#chat-input textarea {
  width: 100%;
  padding: 6px;
  font-size: 14px;
  border-radius: 4px;
  border: 1px solid #bbb;
  box-sizing: border-box;
}

#chat-input textarea {
  resize: none;
}

#chat-input button {
  align-self: flex-end;
  background-color: #5a3e2d;
  color: white;
  border: none;
  padding: 6px 14px;
  border-radius: 4px;
  cursor: pointer;
}

#chat-input button:hover {
  background-color: #764d36;
}

)


menu.js
(
  function filtrar() {
  const filtroTipo = document.getElementById('category-select').value.toLowerCase();
  const buscaTexto = document.getElementById('search-input').value.toLowerCase();

  const cards = document.querySelectorAll('.card');

  cards.forEach(card => {
    const tipo = card.getAttribute('data-type');
    const nome = card.getAttribute('data-name').toLowerCase();

    const correspondeTipo = (filtroTipo === 'todos' || tipo === filtroTipo);
    const correspondeBusca = nome.includes(buscaTexto);

    card.style.display = (correspondeTipo && correspondeBusca) ? 'block' : 'none';
  });
}

// Corrigido: mover esta função para fora
function openTab(tabId) {
  // Remove 'active' de todas as abas
  const tabs = document.querySelectorAll('.sidebar-right .tab');
  tabs.forEach(tab => {
    tab.classList.remove('active');
    tab.style.display = 'none';
  });

  // Adiciona 'active' e mostra a aba correspondente
  const selected = document.getElementById(tabId);
  if (selected) {
    selected.classList.add('active');
    selected.style.display = 'block';
  }

  // Remove 'selected' dos ícones
  const buttons = document.querySelectorAll('.sidebar-icons button');
  buttons.forEach(btn => btn.classList.remove('selected'));

  // Adiciona 'selected' no botão correspondente
  const activeButton = document.querySelector(`.sidebar-icons button[data-tab="${tabId}"]`);
  if (activeButton) activeButton.classList.add('selected');
}


function enviarMensagem() {
  const nickname = document.getElementById('nickname').value;
  const message = document.getElementById('chat-message').value;
  const chatDisplay = document.getElementById('chat-display');

  if (message.trim() === '') return;

  const novaMensagem = document.createElement('p');
  novaMensagem.innerHTML = `<strong>${nickname}:</strong> ${message}`;
  chatDisplay.appendChild(novaMensagem);
  document.getElementById('chat-message').value = '';
  chatDisplay.scrollTop = chatDisplay.scrollHeight;
}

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
    $('#funcionalidadesCarousel .carousel').slick({
      slidesToShow: 4,       // Mostra 4 cards por vez
      slidesToScroll: 1,     // Desliza 1 card por vez
      infinite: true,        // Loop infinito
      speed: 800,            // Velocidade de transição
      autoplay: true,        // Ativa o autoplay
      autoplaySpeed: 3000,   // Intervalo de 3 segundos
      draggable: true,       // Permite arrastar
      centerMode: false,     
      focusOnSelect: true,  
      variableWidth: false,  
      responsive: [
        {
          breakpoint: 1024,  // Tablets
          settings: {
            slidesToShow: 2,
            slidesToScroll: 1
          }
        },
        {
          breakpoint: 768,   // Celulares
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
cenarios.create.blade.php
(
  @extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/ficha.create.css') }}">
<link rel="stylesheet" href="{{ asset('css/sidebar-esquerda.css') }}">

<div class="ficha-wrapper">
  <div class="ficha-container">
    <div class="ficha">
      <h1 class="ficha-titulo">Registrar Novo Cenário</h1>

      @if ($errors->any())
        <div style="color: red; margin-bottom: 20px;">
          <ul>
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form id="form-criar-cenarios" action="{{ route('cenarios.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="ficha-section">
          <h2 class="titulo-centralizado">Identificação</h2>

          <label data-label="Imagem:">
            <input type="file" name="imagem">
          </label>

          <label data-label="Nome:">
            <input type="text" name="nome" required>
          </label>

          <label data-label="Tipo:">
            <input type="text" name="tipo">
          </label>

          <label data-label="Ambientação:">
            <input type="text" name="ambientacao">
          </label>

          <label data-label="Período Temporal:">
            <input type="text" name="periodo_temporal">
          </label>
        </div>

        <div class="ficha-section">
          <h2 class="titulo-centralizado">Geografia e Ambiente</h2>

          <label data-label="Descrição Física:">
            <textarea name="descricao_fisica"></textarea>
          </label>

          <label data-label="Clima:">
            <input type="text" name="clima">
          </label>

          <label data-label="Recursos Naturais:">
            <textarea name="recursos_naturais"></textarea>
          </label>

          <label data-label="Locais Importantes:">
            <textarea name="locais_importantes"></textarea>
          </label>
        </div>

        <div class="ficha-section">
          <h2 class="titulo-centralizado">População e Cultura</h2>

          <label data-label="Raças e Espécies:">
            <textarea name="racas_especies"></textarea>
          </label>

          <label data-label="Sociedade:">
            <textarea name="sociedade"></textarea>
          </label>

          <label data-label="Crenças e Religião:">
            <textarea name="crencas_religiao"></textarea>
          </label>

          <label data-label="Línguas e Costumes:">
            <textarea name="linguas_costumes"></textarea>
          </label>
        </div>

        <div class="ficha-section">
          <h2 class="titulo-centralizado">História e Política</h2>

          <label data-label="Eventos Importantes:">
            <textarea name="eventos_importantes"></textarea>
          </label>

          <label data-label="Conflitos Atuais:">
            <textarea name="conflitos_atuais"></textarea>
          </label>

          <label data-label="Líderes e Personagens:">
            <textarea name="lideres_personagens"></textarea>
          </label>

          <label data-label="Alianças e Inimizades:">
            <textarea name="aliancas_inimizades"></textarea>
          </label>
        </div>

        <div class="ficha-section">
          <h2 class="titulo-centralizado">Magia e Tecnologia</h2>

          <label data-label="Nível Tecnológico:">
            <input type="text" name="nivel_tecnologico">
          </label>

          <label data-label="Presença de Magia:">
            <input type="text" name="presenca_magia">
          </label>

          <label data-label="Instituições Mágicas/Científicas:">
            <textarea name="instituicoes_magicas_cientificas"></textarea>
          </label>
        </div>

        <div class="ficha-section">
          <h2 class="titulo-centralizado">Ameaças e Desafios</h2>

          <label data-label="Inimigos Comuns:">
            <textarea name="inimigos_comuns"></textarea>
          </label>

          <label data-label="Perigos Naturais:">
            <textarea name="perigos_naturais"></textarea>
          </label>

          <label data-label="Conflitos Internos:">
            <textarea name="conflitos_internos"></textarea>
          </label>

          <label data-label="Mistérios e Segredos:">
            <textarea name="misterios_segredos"></textarea>
          </label>
        </div>

        <div class="ficha-section">
          <h2 class="titulo-centralizado">Exploração e Interação</h2>

          <label data-label="Locais para Aventuras:">
            <textarea name="locais_aventuras"></textarea>
          </label>

          <label data-label="NPCs Importantes:">
            <textarea name="npcs_importantes"></textarea>
          </label>

          <label data-label="Recursos para Jogadores:">
            <textarea name="recursos_jogadores"></textarea>
          </label>

          <label data-label="Recompensas e Tesouros:">
            <textarea name="recompensas_tesouros"></textarea>
          </label>
        </div>
      </form>
    </div>
  </div>

  {{-- Sidebar genérica com identificação da entidade --}}
  @include('sidebar.entidade', ['entidade' => 'cenarios', 'objeto' => null])


</div>
@endsection

)
cenarios.edit.blade.php
(
  @extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/ficha.create.css') }}">
<link rel="stylesheet" href="{{ asset('css/sidebar-esquerda.css') }}">

<div class="ficha-wrapper">
  <div class="ficha-container">
    <div class="ficha">
      <h1 class="ficha-titulo">Editar Cenário: {{ $cenario->nome }}</h1>

      @if ($errors->any())
        <div style="color: red; margin-bottom: 20px;">
          <ul>
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form id="form-editar-cenarios" action="{{ route('cenarios.update', $cenario->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="ficha-section">
          <h2 class="titulo-centralizado">Identificação</h2>

          <label data-label="Imagem Atual:">
            @if($cenario->imagem)
              <img src="{{ asset('storage/' . $cenario->imagem) }}" alt="Imagem Atual" style="max-width: 150px; display: block; margin-bottom: 10px;">
            @else
              <p>Sem imagem</p>
            @endif
          </label>

          <label data-label="Nova Imagem (opcional):">
            <input type="file" name="imagem">
          </label>

          <label data-label="Nome:">
            <input type="text" name="nome" value="{{ old('nome', $cenario->nome) }}" required>
          </label>

          <label data-label="Tipo:">
            <input type="text" name="tipo" value="{{ old('tipo', $cenario->tipo) }}">
          </label>

          <label data-label="Ambientação:">
            <input type="text" name="ambientacao" value="{{ old('ambientacao', $cenario->ambientacao) }}">
          </label>

          <label data-label="Período Temporal:">
            <input type="text" name="periodo_temporal" value="{{ old('periodo_temporal', $cenario->periodo_temporal) }}">
          </label>
        </div>

        @foreach ([
          'Geografia e Ambiente' => ['descricao_fisica', 'clima', 'recursos_naturais', 'locais_importantes'],
          'População e Cultura' => ['racas_especies', 'sociedade', 'crencas_religiao', 'linguas_costumes'],
          'História e Política' => ['eventos_importantes', 'conflitos_atuais', 'lideres_personagens', 'aliancas_inimizades'],
          'Magia e Tecnologia' => ['nivel_tecnologico', 'presenca_magia', 'instituicoes_magicas_cientificas'],
          'Ameaças e Desafios' => ['inimigos_comuns', 'perigos_naturais', 'conflitos_internos', 'misterios_segredos'],
          'Exploração e Interação' => ['locais_aventuras', 'npcs_importantes', 'recursos_jogadores', 'recompensas_tesouros']
        ] as $secao => $campos)
          <div class="ficha-section">
            <h2 class="titulo-centralizado">{{ $secao }}</h2>
            @foreach ($campos as $campo)
              <label data-label="{{ ucwords(str_replace('_', ' ', $campo)) }}:">
                @if (in_array($campo, ['clima', 'nivel_tecnologico', 'presenca_magia']))
                  <input type="text" name="{{ $campo }}" value="{{ old($campo, $cenario->$campo) }}">
                @else
                  <textarea name="{{ $campo }}">{{ old($campo, $cenario->$campo) }}</textarea>
                @endif
              </label>
            @endforeach
          </div>
        @endforeach
      </form>
    </div>
  </div>

  {{-- Botões laterais dinâmicos --}}
  @include('sidebar.entidade', ['entidade' => 'cenarios', 'objeto' => $cenario])
</div>
@endsection

)
cenarios.index.blade.php
(
  @extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Lista de Cenários</h1>

        @if(session('success'))
            <div style="color: green;">{{ session('success') }}</div>
        @endif

        <a href="{{ route('cenarios.create') }}" style="display: inline-block; margin-bottom: 15px;">Cadastrar Novo Cenário</a>

        <table border="1" cellpadding="8" cellspacing="0" style="width: 100%; margin-top: 10px;">
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>Tipo</th>
                    <th>Ambientação</th>
                    <th>Período Temporal</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($cenarios as $cenario)
                    <tr>
                        <td>{{ $cenario->nome }}</td>
                        <td>{{ $cenario->tipo ?? '-' }}</td>
                        <td>{{ $cenario->ambientacao ?? '-' }}</td>
                        <td>{{ $cenario->periodo_temporal ?? '-' }}</td>
                        <td>
                            <a href="{{ route('cenarios.show', $cenario->id) }}">Ver</a> |
                            <a href="{{ route('cenarios.edit', $cenario->id) }}">Editar</a> |
                            <form action="{{ route('cenarios.destroy', $cenario->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Confirma a exclusão deste cenário?')">Excluir</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center;">Nenhum cenário cadastrado.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection

)
cenarios.show-pdf.blade.php
(
  <!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Ficha do Cenário - {{ $cenario->nome }}</title>
  <link rel="stylesheet" href="{{ public_path('css/ficha-cenario-pdf.css') }}">
</head>
<body>
  <h1 class="ficha-titulo">{{ $cenario->nome }}</h1>

  <div class="page-wrapper">
    <table width="100%" cellspacing="0" cellpadding="5">
      <tr>
        {{-- COLUNA ESQUERDA --}}
        <td style="width: 49%; vertical-align: top;">
          <div class="ficha-section">
            <h2>Identificação</h2>
            <p><strong>Tipo:</strong> {{ $cenario->tipo ?? '-' }}</p>
            <p><strong>Ambientação:</strong> {{ $cenario->ambientacao ?? '-' }}</p>
            <p><strong>Período Temporal:</strong> {{ $cenario->periodo_temporal ?? '-' }}</p>
          </div>

          <div class="ficha-section">
            <h2>Geografia e Ambiente</h2>
            <p><strong>Descrição Física:</strong> {!! nl2br(e($cenario->descricao_fisica)) !!}</p>
            <p><strong>Clima:</strong> {{ $cenario->clima ?? '-' }}</p>
            <p><strong>Recursos Naturais:</strong> {!! nl2br(e($cenario->recursos_naturais)) !!}</p>
            <p><strong>Locais Importantes:</strong> {!! nl2br(e($cenario->locais_importantes)) !!}</p>
          </div>

          <div class="ficha-section">
            <h2>População e Cultura</h2>
            <p><strong>Raças/Espécies:</strong> {!! nl2br(e($cenario->racas_especies)) !!}</p>
            <p><strong>Sociedade:</strong> {!! nl2br(e($cenario->sociedade)) !!}</p>
            <p><strong>Crenças e Religião:</strong> {!! nl2br(e($cenario->crencas_religiao)) !!}</p>
            <p><strong>Línguas e Costumes:</strong> {!! nl2br(e($cenario->linguas_costumes)) !!}</p>
          </div>
        </td>

        {{-- COLUNA DIREITA --}}
        <td style="width: 49%; vertical-align: top;">
          @if($cenario->imagem)
          <div style="text-align: center; margin-bottom: 10px;">
            <img src="{{ public_path('storage/' . $cenario->imagem) }}" alt="Imagem do cenário" style="max-width: 100%; max-height: 240px;">
          </div>
          @endif

          <div class="ficha-section">
            <h2>História e Política</h2>
            <p><strong>Eventos Importantes:</strong> {!! nl2br(e($cenario->eventos_importantes)) !!}</p>
            <p><strong>Conflitos Atuais:</strong> {!! nl2br(e($cenario->conflitos_atuais)) !!}</p>
            <p><strong>Líderes e Personagens:</strong> {!! nl2br(e($cenario->lideres_personagens)) !!}</p>
            <p><strong>Alianças e Inimizades:</strong> {!! nl2br(e($cenario->aliancas_inimizades)) !!}</p>
          </div>

          <div class="ficha-section">
            <h2>Magia e Tecnologia</h2>
            <p><strong>Nível Tecnológico:</strong> {{ $cenario->nivel_tecnologico ?? '-' }}</p>
            <p><strong>Presença de Magia:</strong> {{ $cenario->presenca_magia ?? '-' }}</p>
            <p><strong>Instituições Mágicas e Científicas:</strong> {!! nl2br(e($cenario->instituicoes_magicas_cientificas)) !!}</p>
          </div>

          <div class="ficha-section">
            <h2>Ameaças e Desafios</h2>
            <p><strong>Inimigos Comuns:</strong> {!! nl2br(e($cenario->inimigos_comuns)) !!}</p>
            <p><strong>Perigos Naturais:</strong> {!! nl2br(e($cenario->perigos_naturais)) !!}</p>
            <p><strong>Conflitos Internos:</strong> {!! nl2br(e($cenario->conflitos_internos)) !!}</p>
            <p><strong>Mistérios e Segredos:</strong> {!! nl2br(e($cenario->misterios_segredos)) !!}</p>
          </div>

          <div class="ficha-section">
            <h2>Exploração e Interação</h2>
            <p><strong>Locais de Aventuras:</strong> {!! nl2br(e($cenario->locais_aventuras)) !!}</p>
            <p><strong>NPCs Importantes:</strong> {!! nl2br(e($cenario->npcs_importantes)) !!}</p>
            <p><strong>Recursos para Jogadores:</strong> {!! nl2br(e($cenario->recursos_jogadores)) !!}</p>
            <p><strong>Recompensas e Tesouros:</strong> {!! nl2br(e($cenario->recompensas_tesouros)) !!}</p>
          </div>
        </td>
      </tr>
    </table>
  </div>
</body>
</html>

)
cenarios.show.blade.php
(
  @extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/ficha.view.css') }}">
<link rel="stylesheet" href="{{ asset('css/sidebar-esquerda.css') }}">

<div class="ficha-container">
    <div class="ficha">
        <h1 class="ficha-titulo">{{ $cenario->nome }}</h1>

        @if($cenario->imagem)
        <div class="ficha-img-container">
            <img src="{{ asset('storage/' . $cenario->imagem) }}" alt="{{ $cenario->nome }}" class="ficha-img">
        </div>
        @endif

        <div class="ficha-section">
            <h2 class="titulo-centralizado">Identificação</h2>
            <p><strong>Tipo:</strong> {{ $cenario->tipo ?? '-' }}</p>
            <p><strong>Ambientação:</strong> {{ $cenario->ambientacao ?? '-' }}</p>
            <p><strong>Período Temporal:</strong> {{ $cenario->periodo_temporal ?? '-' }}</p>
        </div>

        <div class="ficha-section">
            <h2 class="titulo-centralizado">Geografia e Ambiente</h2>
            <p><strong>Descrição Física:</strong> {!! nl2br(e($cenario->descricao_fisica)) !!}</p>
            <p><strong>Clima:</strong> {{ $cenario->clima ?? '-' }}</p>
            <p><strong>Recursos Naturais:</strong> {!! nl2br(e($cenario->recursos_naturais)) !!}</p>
            <p><strong>Locais Importantes:</strong> {!! nl2br(e($cenario->locais_importantes)) !!}</p>
        </div>

        <div class="ficha-section">
            <h2 class="titulo-centralizado">População e Cultura</h2>
            <p><strong>Raças/Espécies:</strong> {!! nl2br(e($cenario->racas_especies)) !!}</p>
            <p><strong>Sociedade:</strong> {!! nl2br(e($cenario->sociedade)) !!}</p>
            <p><strong>Crenças e Religião:</strong> {!! nl2br(e($cenario->crencas_religiao)) !!}</p>
            <p><strong>Línguas e Costumes:</strong> {!! nl2br(e($cenario->linguas_costumes)) !!}</p>
        </div>

        <div class="ficha-section">
            <h2 class="titulo-centralizado">História e Política</h2>
            <p><strong>Eventos Importantes:</strong> {!! nl2br(e($cenario->eventos_importantes)) !!}</p>
            <p><strong>Conflitos Atuais:</strong> {!! nl2br(e($cenario->conflitos_atuais)) !!}</p>
            <p><strong>Líderes e Personagens:</strong> {!! nl2br(e($cenario->lideres_personagens)) !!}</p>
            <p><strong>Alianças e Inimizades:</strong> {!! nl2br(e($cenario->aliancas_inimizades)) !!}</p>
        </div>

        <div class="ficha-section">
            <h2 class="titulo-centralizado">Magia e Tecnologia</h2>
            <p><strong>Nível Tecnológico:</strong> {{ $cenario->nivel_tecnologico ?? '-' }}</p>
            <p><strong>Presença de Magia:</strong> {{ $cenario->presenca_magia ?? '-' }}</p>
            <p><strong>Instituições Mágicas e Científicas:</strong> {!! nl2br(e($cenario->instituicoes_magicas_cientificas)) !!}</p>
        </div>

        <div class="ficha-section">
            <h2 class="titulo-centralizado">Ameaças e Desafios</h2>
            <p><strong>Inimigos Comuns:</strong> {!! nl2br(e($cenario->inimigos_comuns)) !!}</p>
            <p><strong>Perigos Naturais:</strong> {!! nl2br(e($cenario->perigos_naturais)) !!}</p>
            <p><strong>Conflitos Internos:</strong> {!! nl2br(e($cenario->conflitos_internos)) !!}</p>
            <p><strong>Mistérios e Segredos:</strong> {!! nl2br(e($cenario->misterios_segredos)) !!}</p>
        </div>

        <div class="ficha-section">
            <h2 class="titulo-centralizado">Exploração e Interação</h2>
            <p><strong>Locais de Aventuras:</strong> {!! nl2br(e($cenario->locais_aventuras)) !!}</p>
            <p><strong>NPCs Importantes:</strong> {!! nl2br(e($cenario->npcs_importantes)) !!}</p>
            <p><strong>Recursos para Jogadores:</strong> {!! nl2br(e($cenario->recursos_jogadores)) !!}</p>
            <p><strong>Recompensas e Tesouros:</strong> {!! nl2br(e($cenario->recompensas_tesouros)) !!}</p>
        </div>
    </div>

@include('sidebar.entidade', ['entidade' => 'cenarios', 'objeto' => $cenario])

</div>
@endsection

)
criaturas.create.blade.php
(
  @extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/ficha.create.css') }}">
<link rel="stylesheet" href="{{ asset('css/sidebar-esquerda.css') }}">

<div class="ficha-wrapper">
  <div class="ficha-container">
    <div class="ficha">
      <h1 class="ficha-titulo">Registrar Nova Criatura</h1>

      @if ($errors->any())
        <div style="color: red; margin-bottom: 20px;">
          <ul>
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form id="form-criar-criatura" action="{{ route('criaturas.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="ficha-section">
          <h2 class="titulo-centralizado">Identificação</h2>

          <label data-label="Imagem:">
            <input type="file" name="imagem">
          </label>

          <label data-label="Nome:">
            <input type="text" name="nome" required>
          </label>

          <label data-label="Tipo:">
            <input type="text" name="tipo">
          </label>

          <label data-label="Subtipo:">
            <input type="text" name="subtipo">
          </label>

          <label data-label="Alinhamento:">
            <input type="text" name="alinhamento">
          </label>

          <label data-label="Classe de Desafio:">
            <input type="text" name="classe_desafio">
          </label>

          <label data-label="Categoria de Perigo:">
            <input type="text" name="categoria_perigo">
          </label>
        </div>

        <div class="ficha-section">
          <h2 class="titulo-centralizado">Características Físicas</h2>

          <label data-label="Tamanho:">
            <input type="text" name="tamanho">
          </label>

          <label data-label="Velocidade:">
            <input type="text" name="velocidade">
          </label>

          <label data-label="Aparência:">
            <textarea name="aparencia"></textarea>
          </label>

          <label data-label="Peso e Altura:">
            <input type="text" name="peso_altura">
          </label>

          <label data-label="Localização Preferida:">
            <input type="text" name="localizacao_preferida">
          </label>

          <label data-label="Presença Ambiental:">
            <textarea name="presenca_ambiental"></textarea>
          </label>
        </div>

        <div class="ficha-section atributos">
          <h2 class="titulo-centralizado">Atributos</h2>
          <div class="atributos-grid">
            @foreach (['for', 'des', 'con', 'int', 'sab', 'car'] as $atributo)
              <div>
                <label>{{ strtoupper($atributo) }}:</label>
                <input type="number" name="{{ $atributo }}">
              </div>
            @endforeach
          </div>
        </div>

        <div class="ficha-section">
          <h2 class="titulo-centralizado">Resistências</h2>

          <label data-label="Resistências:">
            <textarea name="resistencias" placeholder="Ex: Fogo, Veneno"></textarea>
          </label>

          <label data-label="Imunidades:">
            <textarea name="imunidades" placeholder="Ex: Sono, Controle Mental"></textarea>
          </label>

          <label data-label="Vulnerabilidades:">
            <textarea name="vulnerabilidades" placeholder="Ex: Gelo, Prata"></textarea>
          </label>

          <label data-label="Resistências Condicionais:">
            <textarea name="resistencias_condicionais"></textarea>
          </label>

          <label data-label="Descrição:">
            <textarea name="descricao"></textarea>
          </label>
        </div>

        <div class="ficha-section">
          <h2 class="titulo-centralizado">Estatísticas de Combate</h2>

          <label data-label="PV:">
            <input type="text" name="pv" placeholder="Ex: 8d10+16">
          </label>

          <label data-label="CA:">
            <input type="text" name="ca" placeholder="Classe de Armadura">
          </label>

          <label data-label="Reações:">
            <textarea name="reacoes"></textarea>
          </label>

          <label data-label="Condições Infligidas:">
            <textarea name="condicoes_infligidas"></textarea>
          </label>
        </div>

        <div class="ficha-section">
          <h2 class="titulo-centralizado">Ações</h2>

          <label data-label="Ataques Comuns:">
            <textarea name="ataques_comuns"></textarea>
          </label>

          <label data-label="Ações Especiais:">
            <textarea name="acoes_especiais"></textarea>
          </label>

          <label data-label="Ações Lendárias:">
            <textarea name="acoes_lendarias"></textarea>
          </label>
        </div>

        <div class="ficha-section">
          <h2 class="titulo-centralizado">Comportamento e Lore</h2>

          <label data-label="Origem:">
            <textarea name="origem"></textarea>
          </label>

          <label data-label="Motivações:">
            <textarea name="motivacoes"></textarea>
          </label>

          <label data-label="Hábito Social:">
            <textarea name="habito_social"></textarea>
          </label>

          <label data-label="Mistérios:">
            <textarea name="misterios"></textarea>
          </label>

          <label data-label="Rotina:">
            <textarea name="rotina"></textarea>
          </label>

          <label data-label="Impacto no Mundo:">
            <textarea name="impacto_mundo"></textarea>
          </label>
        </div>

        <div class="ficha-section">
          <h2 class="titulo-centralizado">Estágios</h2>

          <label data-label="Descrição Estágios:">
            <textarea name="descricao_estagios"></textarea>
          </label>

          <label data-label="Condições de Transição:">
            <textarea name="condicoes_transicao"></textarea>
          </label>

          <label data-label="Estágio 1:">
            <textarea name="estagio_1"></textarea>
          </label>

          <label data-label="Estágio 2:">
            <textarea name="estagio_2"></textarea>
          </label>

          <label data-label="Estágio 3:">
            <textarea name="estagio_3"></textarea>
          </label>
        </div>

        <div class="ficha-section">
          <h2 class="titulo-centralizado">Habilidades</h2>

          <label data-label="Habilidades Passivas:">
            <textarea name="habilidades_passivas"></textarea>
          </label>

          <label data-label="Habilidades Ativas:">
            <textarea name="habilidades_ativas"></textarea>
          </label>
        </div>

        <div class="ficha-section">
          <h2 class="titulo-centralizado">Interações Narrativas</h2>

          <label data-label="Influência no Jogo:">
            <textarea name="influencia_jogo"></textarea>
          </label>

          <label data-label="Conexões:">
            <textarea name="conexoes"></textarea>
          </label>

          <label data-label="Detalhes Cinemáticos:">
            <textarea name="detalhes_cinematicos"></textarea>
          </label>
        </div>

        <div class="ficha-section">
          <h2 class="titulo-centralizado">Recompensas</h2>

          <label data-label="Tesouro:">
            <textarea name="tesouro"></textarea>
          </label>

          <label data-label="Componentes de Alquimia:">
            <textarea name="componentes_alquimia"></textarea>
          </label>

          <label data-label="Conhecimento:">
            <textarea name="conhecimento"></textarea>
          </label>

          <label data-label="Benefícios Temporários:">
            <textarea name="beneficios_temporarios"></textarea>
          </label>
        </div>

        <div class="ficha-section">
          <h2 class="titulo-centralizado">Notas Finais</h2>

          <label data-label="Notas Opcionais:">
            <textarea name="notas_opcionais"></textarea>
          </label>

          <label data-label="Habilidades Variantes:">
            <textarea name="habilidades_variantes"></textarea>
          </label>

          <label data-label="Evolução:">
            <textarea name="evolucao"></textarea>
          </label>

          <label data-label="Impacto no Ambiente:">
            <textarea name="impacto_ambiente"></textarea>
          </label>
        </div>
      </form>
    </div>
  </div>



    <div class="sidebar-direita">
    <h3>Ações</h3>

    <a href="{{ url('/') }}" class="sidebar-btn btn-menu">Voltar ao Menu</a>

    <a href="{{ route('criaturas.index') }}" class="sidebar-btn btn-lista">Voltar à Lista</a>

    <button type="submit" form="form-criar-criatura" class="sidebar-btn btn-atualizar">Salvar Criatura</button>
    </div>


  {{-- Sidebar genérica com identificação da entidade --}}
@include('sidebar.entidade', ['entidade' => 'criaturas', 'objeto' => null])



</div>
@endsection
)
criaturas.edit.blade.php
(
  @extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/ficha.create.css') }}">
<link rel="stylesheet" href="{{ asset('css/sidebar-esquerda.css') }}">

<div class="ficha-wrapper">
  <div class="ficha-container">
    <div class="ficha">
      <h1 class="ficha-titulo">Editar Criatura: {{ $criatura->nome }}</h1>

      @if ($errors->any())
        <div style="color: red; margin-bottom: 20px;">
          <ul>
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form id="form-editar-criatura" action="{{ route('criaturas.update', $criatura->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="ficha-section">
          <h2 class="titulo-centralizado">Identificação</h2>

          <label data-label="Imagem Atual:">
            @if($criatura->imagem)
              <img src="{{ asset('storage/' . $criatura->imagem) }}" alt="Imagem Atual" style="max-width: 150px; display: block; margin-bottom: 10px;">
            @else
              <p>Sem imagem</p>
            @endif
          </label>

          <label data-label="Nova Imagem (opcional):">
            <input type="file" name="imagem">
          </label>

          <label data-label="Nome:">
            <input type="text" name="nome" value="{{ old('nome', $criatura->nome) }}" required>
          </label>

          <label data-label="Tipo:">
            <input type="text" name="tipo" value="{{ old('tipo', $criatura->tipo) }}">
          </label>

          <label data-label="Subtipo:">
            <input type="text" name="subtipo" value="{{ old('subtipo', $criatura->subtipo) }}">
          </label>

          <label data-label="Alinhamento:">
            <input type="text" name="alinhamento" value="{{ old('alinhamento', $criatura->alinhamento) }}">
          </label>

          <label data-label="Classe de Desafio:">
            <input type="text" name="classe_desafio" value="{{ old('classe_desafio', $criatura->classe_desafio) }}">
          </label>

          <label data-label="Categoria de Perigo:">
            <input type="text" name="categoria_perigo" value="{{ old('categoria_perigo', $criatura->categoria_perigo) }}">
          </label>
        </div>

        <div class="ficha-section">
          <h2 class="titulo-centralizado">Características Físicas</h2>

          <label data-label="Tamanho:">
            <input type="text" name="tamanho" value="{{ old('tamanho', $criatura->tamanho) }}">
          </label>

          <label data-label="Velocidade:">
            <input type="text" name="velocidade" value="{{ old('velocidade', $criatura->velocidade) }}">
          </label>

          <label data-label="Aparência:">
            <textarea name="aparencia">{{ old('aparencia', $criatura->aparencia) }}</textarea>
          </label>

          <label data-label="Peso e Altura:">
            <input type="text" name="peso_altura" value="{{ old('peso_altura', $criatura->peso_altura) }}">
          </label>

          <label data-label="Localização Preferida:">
            <input type="text" name="localizacao_preferida" value="{{ old('localizacao_preferida', $criatura->localizacao_preferida) }}">
          </label>

          <label data-label="Presença Ambiental:">
            <textarea name="presenca_ambiental">{{ old('presenca_ambiental', $criatura->presenca_ambiental) }}</textarea>
          </label>
        </div>

        <div class="ficha-section atributos">
          <h2 class="titulo-centralizado">Atributos</h2>
          <div class="atributos-grid">
            @foreach (['for', 'des', 'con', 'int', 'sab', 'car'] as $atributo)
              <div>
                <label>{{ strtoupper($atributo) }}:</label>
                <input type="number" name="{{ $atributo }}" value="{{ old($atributo, $criatura->$atributo) }}">
              </div>
            @endforeach
          </div>
        </div>

        <div class="ficha-section">
          <h2 class="titulo-centralizado">Resistências</h2>

          <label data-label="Resistências:">
            <textarea name="resistencias" placeholder="Ex: Fogo, Veneno">{{ old('resistencias', $criatura->resistencias) }}</textarea>
          </label>

          <label data-label="Imunidades:">
            <textarea name="imunidades" placeholder="Ex: Sono, Controle Mental">{{ old('imunidades', $criatura->imunidades) }}</textarea>
          </label>

          <label data-label="Vulnerabilidades:">
            <textarea name="vulnerabilidades" placeholder="Ex: Gelo, Prata">{{ old('vulnerabilidades', $criatura->vulnerabilidades) }}</textarea>
          </label>

          <label data-label="Resistências Condicionais:">
            <textarea name="resistencias_condicionais">{{ old('resistencias_condicionais', $criatura->resistencias_condicionais) }}</textarea>
          </label>

          <label data-label="Descrição:">
            <textarea name="descricao">{{ old('descricao', $criatura->descricao) }}</textarea>
          </label>
        </div>

        <div class="ficha-section">
          <h2 class="titulo-centralizado">Estatísticas de Combate</h2>

          <label data-label="PV:">
            <input type="text" name="pv" placeholder="Ex: 8d10+16" value="{{ old('pv', $criatura->pv) }}">
          </label>

          <label data-label="CA:">
            <input type="text" name="ca" placeholder="Classe de Armadura" value="{{ old('ca', $criatura->ca) }}">
          </label>

          <label data-label="Reações:">
            <textarea name="reacoes">{{ old('reacoes', $criatura->reacoes) }}</textarea>
          </label>

          <label data-label="Condições Infligidas:">
            <textarea name="condicoes_infligidas">{{ old('condicoes_infligidas', $criatura->condicoes_infligidas) }}</textarea>
          </label>
        </div>

        <div class="ficha-section">
          <h2 class="titulo-centralizado">Ações</h2>

          <label data-label="Ataques Comuns:">
            <textarea name="ataques_comuns">{{ old('ataques_comuns', $criatura->ataques_comuns) }}</textarea>
          </label>

          <label data-label="Ações Especiais:">
            <textarea name="acoes_especiais">{{ old('acoes_especiais', $criatura->acoes_especiais) }}</textarea>
          </label>

          <label data-label="Ações Lendárias:">
            <textarea name="acoes_lendarias">{{ old('acoes_lendarias', $criatura->acoes_lendarias) }}</textarea>
          </label>
        </div>

        <div class="ficha-section">
          <h2 class="titulo-centralizado">Comportamento e Lore</h2>

          <label data-label="Origem:">
            <textarea name="origem">{{ old('origem', $criatura->origem) }}</textarea>
          </label>

          <label data-label="Motivações:">
            <textarea name="motivacoes">{{ old('motivacoes', $criatura->motivacoes) }}</textarea>
          </label>

          <label data-label="Hábito Social:">
            <textarea name="habito_social">{{ old('habito_social', $criatura->habito_social) }}</textarea>
          </label>

          <label data-label="Mistérios:">
            <textarea name="misterios">{{ old('misterios', $criatura->misterios) }}</textarea>
          </label>

          <label data-label="Rotina:">
            <textarea name="rotina">{{ old('rotina', $criatura->rotina) }}</textarea>
          </label>

          <label data-label="Impacto no Mundo:">
            <textarea name="impacto_mundo">{{ old('impacto_mundo', $criatura->impacto_mundo) }}</textarea>
          </label>
        </div>

        <div class="ficha-section">
          <h2 class="titulo-centralizado">Estágios</h2>

          <label data-label="Descrição Estágios:">
            <textarea name="descricao_estagios">{{ old('descricao_estagios', $criatura->descricao_estagios) }}</textarea>
          </label>

          <label data-label="Condições de Transição:">
            <textarea name="condicoes_transicao">{{ old('condicoes_transicao', $criatura->condicoes_transicao) }}</textarea>
          </label>

          <label data-label="Estágio 1:">
            <textarea name="estagio_1">{{ old('estagio_1', $criatura->estagio_1) }}</textarea>
          </label>

          <label data-label="Estágio 2:">
            <textarea name="estagio_2">{{ old('estagio_2', $criatura->estagio_2) }}</textarea>
          </label>

          <label data-label="Estágio 3:">
            <textarea name="estagio_3">{{ old('estagio_3', $criatura->estagio_3) }}</textarea>
          </label>
        </div>

        <div class="ficha-section">
          <h2 class="titulo-centralizado">Habilidades</h2>

          <label data-label="Habilidades Passivas:">
            <textarea name="habilidades_passivas">{{ old('habilidades_passivas', $criatura->habilidades_passivas) }}</textarea>
          </label>

          <label data-label="Habilidades Ativas:">
            <textarea name="habilidades_ativas">{{ old('habilidades_ativas', $criatura->habilidades_ativas) }}</textarea>
          </label>
        </div>

        <div class="ficha-section">
          <h2 class="titulo-centralizado">Interações Narrativas</h2>

          <label data-label="Influência no Jogo:">
            <textarea name="influencia_jogo">{{ old('influencia_jogo', $criatura->influencia_jogo) }}</textarea>
          </label>

          <label data-label="Conexões:">
            <textarea name="conexoes">{{ old('conexoes', $criatura->conexoes) }}</textarea>
          </label>

          <label data-label="Detalhes Cinemáticos:">
            <textarea name="detalhes_cinematicos">{{ old('detalhes_cinematicos', $criatura->detalhes_cinematicos) }}</textarea>
          </label>
        </div>

        <div class="ficha-section">
          <h2 class="titulo-centralizado">Recompensas</h2>

          <label data-label="Tesouro:">
            <textarea name="tesouro">{{ old('tesouro', $criatura->tesouro) }}</textarea>
          </label>

          <label data-label="Componentes de Alquimia:">
            <textarea name="componentes_alquimia">{{ old('componentes_alquimia', $criatura->componentes_alquimia) }}</textarea>
          </label>

          <label data-label="Conhecimento:">
            <textarea name="conhecimento">{{ old('conhecimento', $criatura->conhecimento) }}</textarea>
          </label>

          <label data-label="Benefícios Temporários:">
            <textarea name="beneficios_temporarios">{{ old('beneficios_temporarios', $criatura->beneficios_temporarios) }}</textarea>
          </label>
        </div>

        <div class="ficha-section">
          <h2 class="titulo-centralizado">Notas Finais</h2>

          <label data-label="Notas Opcionais:">
            <textarea name="notas_opcionais">{{ old('notas_opcionais', $criatura->notas_opcionais) }}</textarea>
          </label>

          <label data-label="Habilidades Variantes:">
            <textarea name="habilidades_variantes">{{ old('habilidades_variantes', $criatura->habilidades_variantes) }}</textarea>
          </label>

          <label data-label="Evolução:">
            <textarea name="evolucao">{{ old('evolucao', $criatura->evolucao) }}</textarea>
          </label>

          <label data-label="Impacto no Ambiente:">
            <textarea name="impacto_ambiente">{{ old('impacto_ambiente', $criatura->impacto_ambiente) }}</textarea>
          </label>
        </div>
      </form>
    </div>
  </div>

@include('sidebar.entidade', ['entidade' => 'criaturas', 'objeto' => $criatura])

</div>
@endsection
)
criaturas.index.blade.php
(
  @extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Lista de Criaturas</h1>

        @if(session('success'))
            <div style="color: green;">{{ session('success') }}</div>
        @endif

        <a href="{{ route('criaturas.create') }}">Cadastrar Nova Criatura</a>

        <table border="1" cellpadding="8" cellspacing="0" style="width: 100%; margin-top: 20px;">
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>Tipo</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($criaturas as $criatura)
                    <tr>
                        <td>{{ $criatura->nome }}</td>
                        <td>{{ $criatura->tipo }}</td>
                        <td>
                            <a href="{{ route('criaturas.show', $criatura->id) }}">Ver</a> |
                            <a href="{{ route('criaturas.edit', $criatura->id) }}">Editar</a> |
                            <form action="{{ route('criaturas.destroy', $criatura->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Confirma a exclusão?')">Excluir</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                @if($criaturas->isEmpty())
                    <tr><td colspan="3" style="text-align: center;">Nenhuma criatura cadastrada.</td></tr>
                @endif
            </tbody>
        </table>
    </div>
@endsection

)
criaturas.show-pdf.blade.php
(
  <!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Ficha da Criatura - {{ $criatura->nome }}</title>
    <link rel="stylesheet" href="{{ public_path('css/ficha-criatura-pdf.css') }}">
</head>

<body>
    <h1 class="ficha-titulo">{{ $criatura->nome }}</h1>
    <div class="page-wrapper">
        <table width="100%" cellspacing="0" cellpadding="5">
            <tr>
                <!-- COLUNA ESQUERDA -->
                <td style="width: 49%; vertical-align: top;">
                    <div class="ficha-section">
                        <h2 class="titulo-centralizado">Lore</h2>
                        <p><strong>Origem:</strong> {!! nl2br(e($criatura->origem)) !!}</p>
                        <p><strong>Motivações:</strong> {!! nl2br(e($criatura->motivacoes)) !!}</p>
                        <p><strong>Hábito Social:</strong> {!! nl2br(e($criatura->habito_social)) !!}</p>
                        <p><strong>Mistérios:</strong> {!! nl2br(e($criatura->misterios)) !!}</p>
                        <p><strong>Rotina:</strong> {!! nl2br(e($criatura->rotina)) !!}</p>
                        <p><strong>Impacto no Mundo:</strong> {!! nl2br(e($criatura->impacto_mundo)) !!}</p>
                    </div>

                    <div class="ficha-section">
                        <h2 class="titulo-centralizado">Estágios</h2>
                        <p><strong>Descrição:</strong> {!! nl2br(e($criatura->descricao_estagios)) !!}</p>
                        <p><strong>Condições:</strong> {!! nl2br(e($criatura->condicoes_transicao)) !!}</p>
                        <p><strong>Estágio 1:</strong> {!! nl2br(e($criatura->estagio_1)) !!}</p>
                        <p><strong>Estágio 2:</strong> {!! nl2br(e($criatura->estagio_2)) !!}</p>
                        <p><strong>Estágio 3:</strong> {!! nl2br(e($criatura->estagio_3)) !!}</p>
                    </div>

                    <div class="ficha-section">
                        <h2 class="titulo-centralizado">Interações</h2>
                        <p><strong>Influência:</strong> {!! nl2br(e($criatura->influencia_jogo)) !!}</p>
                        <p><strong>Conexões:</strong> {!! nl2br(e($criatura->conexoes)) !!}</p>
                        <p><strong>Cinemáticos:</strong> {!! nl2br(e($criatura->detalhes_cinematicos)) !!}</p>
                    </div>

                    <div class="ficha-section">
                        <h2 class="titulo-centralizado">Recompensas</h2>
                        <p><strong>Tesouro:</strong> {!! nl2br(e($criatura->tesouro)) !!}</p>
                        <p><strong>Alquimia:</strong> {!! nl2br(e($criatura->componentes_alquimia)) !!}</p>
                        <p><strong>Conhecimento:</strong> {!! nl2br(e($criatura->conhecimento)) !!}</p>
                        <p><strong>Benefícios:</strong> {!! nl2br(e($criatura->beneficios_temporarios)) !!}</p>
                    </div>

                    <div class="ficha-section">
                        <h2 class="titulo-centralizado">Notas</h2>
                        <p><strong>Notas:</strong> {!! nl2br(e($criatura->notas_opcionais)) !!}</p>
                        <p><strong>Variantes:</strong> {!! nl2br(e($criatura->habilidades_variantes)) !!}</p>
                        <p><strong>Evolução:</strong> {!! nl2br(e($criatura->evolucao)) !!}</p>
                        <p><strong>Impacto Ambiental:</strong> {!! nl2br(e($criatura->impacto_ambiente)) !!}</p>
                    </div>
                </td>

                <!-- COLUNA DIREITA -->
                <td style="width: 49%; vertical-align: top;">
                    @if($criatura->imagem)
                        <div class="imagem-criatura">
                            <img src="{{ public_path('storage/' . $criatura->imagem) }}" alt="Imagem da criatura">
                        </div>
                    @endif

                    <div class="ficha-section">
                        <h2 class="titulo-centralizado">Identificação</h2>
                        <p><strong>Tipo:</strong> {{ $criatura->tipo }}</p>
                        <p><strong>Subtipo:</strong> {{ $criatura->subtipo }}</p>
                        <p><strong>Alinhamento:</strong> {{ $criatura->alinhamento }}</p>
                        <p><strong>Classe de Desafio:</strong> {{ $criatura->classe_desafio }}</p>
                        <p><strong>Categoria de Perigo:</strong> {{ $criatura->categoria_perigo }}</p>
                    </div>

                    <div class="ficha-section">
                        <h2 class="titulo-centralizado">Características</h2>
                        <p><strong>Tamanho:</strong> {{ $criatura->tamanho }}</p>
                        <p><strong>Velocidade:</strong> {{ $criatura->velocidade }}</p>
                        <p><strong>Aparência:</strong> {!! nl2br(e($criatura->aparencia)) !!}</p>
                        <p><strong>Peso e Altura:</strong> {{ $criatura->peso_altura }}</p>
                        <p><strong>Localização:</strong> {{ $criatura->localizacao_preferida }}</p>
                        <p><strong>Presença:</strong> {!! nl2br(e($criatura->presenca_ambiental)) !!}</p>
                    </div>

                    <div class="ficha-section">
                        <h2 class="titulo-centralizado">Atributos</h2>
                        <table class="tabela-atributos" width="100%">
                            <tr>
                                <th>FOR:</th>
                                <th>DES:</th>
                                <th>CON:</th>
                                <th>INT:</th>
                                <th>SAB:</th>
                                <th>CAR:</th>
                            </tr>
                            <tr>
                                <td>{{ $criatura->for }}</td>
                                <td>{{ $criatura->des }}</td>
                                <td>{{ $criatura->con }}</td>
                                <td>{{ $criatura->int }}</td>
                                <td>{{ $criatura->sab }}</td>
                                <td>{{ $criatura->car }}</td>
                            </tr>
                        </table>
                    </div>

                    <div class="ficha-section">
                        <h2 class="titulo-centralizado">Resistências</h2>
                        <p><strong>Resistências:</strong> {!! nl2br(e($criatura->resistencias)) !!}</p>
                        <p><strong>Imunidades:</strong> {!! nl2br(e($criatura->imunidades)) !!}</p>
                        <p><strong>Vulnerabilidades:</strong> {!! nl2br(e($criatura->vulnerabilidades)) !!}</p>
                        <p><strong>Condicionais:</strong> {!! nl2br(e($criatura->resistencias_condicionais)) !!}</p>
                    </div>

                    <div class="ficha-section">
                        <h2 class="titulo-centralizado">Combate</h2>
                        <p><strong>PV:</strong> {{ $criatura->pv }}</p>
                        <p><strong>CA:</strong> {{ $criatura->ca }}</p>
                        <p><strong>Reações:</strong> {!! nl2br(e($criatura->reacoes)) !!}</p>
                        <p><strong>Condições:</strong> {!! nl2br(e($criatura->condicoes_infligidas)) !!}</p>
                    </div>

                    <div class="ficha-section">
                        <h2 class="titulo-centralizado">Ações</h2>
                        <p><strong>Comuns:</strong> {!! nl2br(e($criatura->ataques_comuns)) !!}</p>
                        <p><strong>Especiais:</strong> {!! nl2br(e($criatura->acoes_especiais)) !!}</p>
                        <p><strong>Lendárias:</strong> {!! nl2br(e($criatura->acoes_lendarias)) !!}</p>
                    </div>

                    <div class="ficha-section">
                        <h2 class="titulo-centralizado">Habilidades</h2>
                        <p><strong>Passivas:</strong> {!! nl2br(e($criatura->habilidades_passivas)) !!}</p>
                        <p><strong>Ativas:</strong> {!! nl2br(e($criatura->habilidades_ativas)) !!}</p>
                    </div>
                </td>
            </tr>
        </table>
    </div>
</body>


</html>

)
criaturas.show.blade.php
(
  @extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/ficha.view.css') }}">
<link rel="stylesheet" href="{{ asset('css/sidebar-esquerda.css') }}">

<div class="ficha-container">
    <div class="ficha">
        <h1 class="ficha-titulo">{{ $criatura->nome }}</h1>

        @if($criatura->imagem)
        <div class="ficha-img-container">
            <img src="{{ asset('storage/' . $criatura->imagem) }}" alt="{{ $criatura->nome }}" class="ficha-img">
        </div>
        @endif

        <div class="ficha-section">
            <h2 class="titulo-centralizado">Identificação</h2>
            <p><strong>Tipo:</strong> {{ $criatura->tipo }}</p>
            <p><strong>Subtipo:</strong> {{ $criatura->subtipo }}</p>
            <p><strong>Alinhamento:</strong> {{ $criatura->alinhamento }}</p>
            <p><strong>Classe de Desafio:</strong> {{ $criatura->classe_desafio }}</p>
            <p><strong>Categoria de Perigo:</strong> {{ $criatura->categoria_perigo }}</p>
        </div>

        <div class="ficha-section">
            <h2 class="titulo-centralizado">Características Físicas</h2>
            <p><strong>Tamanho:</strong> {{ $criatura->tamanho }}</p>
            <p><strong>Velocidade:</strong> {{ $criatura->velocidade }}</p>
            <p><strong>Aparência:</strong> {!! nl2br(e($criatura->aparencia)) !!}</p>
            <p><strong>Peso e Altura:</strong> {{ $criatura->peso_altura }}</p>
            <p><strong>Localização Preferida:</strong> {{ $criatura->localizacao_preferida }}</p>
            <p><strong>Presença Ambiental:</strong> {!! nl2br(e($criatura->presenca_ambiental)) !!}</p>
        </div>

        <div class="ficha-section atributos">
        <h2 class="titulo-centralizado">Atributos</h2>
        <div class="atributos-grid">
            <div><strong>FOR:</strong><br>{{ $criatura->for }}</div>
            <div><strong>DES:</strong><br>{{ $criatura->des }}</div>
            <div><strong>CON:</strong><br>{{ $criatura->con }}</div>
            <div><strong>INT:</strong><br>{{ $criatura->int }}</div>
            <div><strong>SAB:</strong><br>{{ $criatura->sab }}</div>
            <div><strong>CAR:</strong><br>{{ $criatura->car }}</div>
        </div>
        </div>



        <div class="ficha-section">
            <h2 class="titulo-centralizado">Resistências</h2>
            <p><strong>Resistências:</strong> {!! nl2br(e($criatura->resistencias)) !!}</p>
            <p><strong>Imunidades:</strong> {!! nl2br(e($criatura->imunidades)) !!}</p>
            <p><strong>Vulnerabilidades:</strong> {!! nl2br(e($criatura->vulnerabilidades)) !!}</p>
            <p><strong>Condicionais:</strong> {!! nl2br(e($criatura->resistencias_condicionais)) !!}</p>
        </div>

        <div class="ficha-section">
            <h2 class="titulo-centralizado">Combate</h2>
            <p><strong>PV:</strong> {{ $criatura->pv }}</p>
            <p><strong>CA:</strong> {{ $criatura->ca }}</p>
            <p><strong>Reações:</strong> {!! nl2br(e($criatura->reacoes)) !!}</p>
            <p><strong>Condições Infligidas:</strong> {!! nl2br(e($criatura->condicoes_infligidas)) !!}</p>
        </div>

        <div class="ficha-section">
            <h2 class="titulo-centralizado">Ações</h2>
            <p><strong>Comuns:</strong> {!! nl2br(e($criatura->ataques_comuns)) !!}</p>
            <p><strong>Especiais:</strong> {!! nl2br(e($criatura->acoes_especiais)) !!}</p>
            <p><strong>Lendárias:</strong> {!! nl2br(e($criatura->acoes_lendarias)) !!}</p>
        </div>

        <div class="ficha-section">
            <h2 class="titulo-centralizado">Lore</h2>
            <p><strong>Origem:</strong> {!! nl2br(e($criatura->origem)) !!}</p>
            <p><strong>Motivações:</strong> {!! nl2br(e($criatura->motivacoes)) !!}</p>
            <p><strong>Hábito Social:</strong> {!! nl2br(e($criatura->habito_social)) !!}</p>
            <p><strong>Mistérios:</strong> {!! nl2br(e($criatura->misterios)) !!}</p>
            <p><strong>Rotina:</strong> {!! nl2br(e($criatura->rotina)) !!}</p>
            <p><strong>Impacto no Mundo:</strong> {!! nl2br(e($criatura->impacto_mundo)) !!}</p>
        </div>

        <div class="ficha-section">
            <h2 class="titulo-centralizado">Estágios</h2>
            <p><strong>Descrição:</strong> {!! nl2br(e($criatura->descricao_estagios)) !!}</p>
            <p><strong>Condições:</strong> {!! nl2br(e($criatura->condicoes_transicao)) !!}</p>
            <p><strong>Estágio 1:</strong> {!! nl2br(e($criatura->estagio_1)) !!}</p>
            <p><strong>Estágio 2:</strong> {!! nl2br(e($criatura->estagio_2)) !!}</p>
            <p><strong>Estágio 3:</strong> {!! nl2br(e($criatura->estagio_3)) !!}</p>
        </div>

        <div class="ficha-section">
            <h2 class="titulo-centralizado">Habilidades</h2>
            <p><strong>Passivas:</strong> {!! nl2br(e($criatura->habilidades_passivas)) !!}</p>
            <p><strong>Ativas:</strong> {!! nl2br(e($criatura->habilidades_ativas)) !!}</p>
        </div>

        <div class="ficha-section">
            <h2 class="titulo-centralizado">Interações Narrativas</h2>
            <p><strong>Influência:</strong> {!! nl2br(e($criatura->influencia_jogo)) !!}</p>
            <p><strong>Conexões:</strong> {!! nl2br(e($criatura->conexoes)) !!}</p>
            <p><strong>Cinemáticos:</strong> {!! nl2br(e($criatura->detalhes_cinematicos)) !!}</p>
        </div>

        <div class="ficha-section">
            <h2 class="titulo-centralizado">Recompensas</h2>
            <p><strong>Tesouro:</strong> {!! nl2br(e($criatura->tesouro)) !!}</p>
            <p><strong>Alquimia:</strong> {!! nl2br(e($criatura->componentes_alquimia)) !!}</p>
            <p><strong>Conhecimento:</strong> {!! nl2br(e($criatura->conhecimento)) !!}</p>
            <p><strong>Benefícios:</strong> {!! nl2br(e($criatura->beneficios_temporarios)) !!}</p>
        </div>

        <div class="ficha-section">
            <h2 class="titulo-centralizado">Notas Finais</h2>
            <p><strong>Notas:</strong> {!! nl2br(e($criatura->notas_opcionais)) !!}</p>
            <p><strong>Variantes:</strong> {!! nl2br(e($criatura->habilidades_variantes)) !!}</p>
            <p><strong>Evolução:</strong> {!! nl2br(e($criatura->evolucao)) !!}</p>
            <p><strong>Impacto Ambiental:</strong> {!! nl2br(e($criatura->impacto_ambiente)) !!}</p>
        </div>
    </div>

@include('sidebar.entidade', ['entidade' => 'criaturas', 'objeto' => $criatura])

</div>
@endsection


)
equipamentos.create.blade.php
(
  @extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/ficha.create.css') }}">
<link rel="stylesheet" href="{{ asset('css/sidebar-esquerda.css') }}">

<div class="ficha-wrapper">
  <div class="ficha-container">
    <div class="ficha">
      <h1 class="ficha-titulo">Registrar Novo Equipamento</h1>

      @if ($errors->any())
        <div style="color: red; margin-bottom: 20px;">
          <ul>
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form form="form-criar-equipamento" action="{{ route('equipamentos.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="ficha-section">
          <h2 class="titulo-centralizado">Informações Básicas</h2>

          <label data-label="Imagem:">
            <input type="file" name="imagem">
          </label>

          <label data-label="Nome:">
            <input type="text" name="nome" required>
          </label>

          <label data-label="Categoria:">
            <input type="text" name="categoria">
          </label>

          <label data-label="Tipo de Uso:">
            <input type="text" name="tipo_uso">
          </label>

          <label data-label="Classe Necessária:">
            <input type="text" name="classe_necessaria">
          </label>

          <label data-label="Requisitos:">
            <textarea name="requisitos" placeholder="Ex: Força 14, Nível 5"></textarea>
          </label>

          <label data-label="Peso:">
            <input type="number" step="0.1" name="peso">
          </label>

          <label data-label="Local de Origem:">
            <input type="text" name="local_origem">
          </label>

          <label data-label="Bônus:">
            <textarea name="bonus" placeholder="Ex: +2 Ataque, +1 Defesa"></textarea>
          </label>
        </div>

        <div class="ficha-section">
          <h2 class="titulo-centralizado">Habilidades</h2>

          <label data-label="Habilidades Passivas:">
            <textarea name="habilidades_passivas"></textarea>
          </label>

          <label data-label="Habilidades Ativas:">
            <textarea name="habilidades_ativas"></textarea>
          </label>

          <label data-label="Durabilidade:">
            <input type="number" name="durabilidade">
          </label>

          <label data-label="Afinidade Elemental:">
            <input type="text" name="afinidade_elemental">
          </label>

          <label data-label="Encantamentos:">
            <textarea name="encantamentos"></textarea>
          </label>
        </div>

        <div class="ficha-section">
          <h2 class="titulo-centralizado">História e Conexões</h2>

          <label data-label="História:">
            <textarea name="historia"></textarea>
          </label>

          <label data-label="Curiosidades:">
            <textarea name="curiosidades"></textarea>
          </label>

          <label data-label="Conexões:">
            <textarea name="conexoes"></textarea>
          </label>
        </div>

        <div class="ficha-section">
          <h2 class="titulo-centralizado">Outros Detalhes</h2>

          <label data-label="Preço:">
            <input type="number" name="preco">
          </label>

          <label data-label="Raridade:">
            <input type="text" name="raridade" placeholder="Comum, Raro, Lendário...">
          </label>

          <label data-label="Restrição de Uso:">
            <textarea name="restricao_uso"></textarea>
          </label>

          <label data-label="Evoluções:">
            <textarea name="evolucoes"></textarea>
          </label>
        </div>

        <br>
        <button type="submit" class="btn btn-primary">Salvar Equipamento</button>
      </form>
    </div>
  </div>



@include('sidebar.entidade', ['entidade' => 'equipamentos', 'objeto' => null])


</div>
@endsection

)
equipamentos.edit.blade.php
(
  @extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/ficha.create.css') }}">
<link rel="stylesheet" href="{{ asset('css/sidebar-esquerda.css') }}">

<div class="ficha-wrapper">
  <div class="ficha-container">
    <div class="ficha">
      <h1 class="ficha-titulo">Editar Equipamento: {{ $equipamento->nome }}</h1>

      @if ($errors->any())
        <div style="color: red; margin-bottom: 20px;">
          <ul>
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form id="form-editar-equipamento" action="{{ route('equipamentos.update', $equipamento->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="ficha-section">
          <h2 class="titulo-centralizado">Imagem</h2>

          <label data-label="Imagem Atual:">
            @if($equipamento->imagem)
              <img src="{{ asset('storage/' . $equipamento->imagem) }}" alt="Imagem Atual" style="max-width: 150px; display: block; margin-bottom: 10px;">
            @else
              <p>Sem imagem</p>
            @endif
          </label>

          <label data-label="Nova Imagem (opcional):">
            <input type="file" name="imagem">
          </label>
        </div>

        <div class="ficha-section">
          <h2 class="titulo-centralizado">Informações Básicas</h2>

          <label data-label="Nome:">
            <input type="text" name="nome" value="{{ old('nome', $equipamento->nome) }}" required>
          </label>

          <label data-label="Categoria:">
            <input type="text" name="categoria" value="{{ old('categoria', $equipamento->categoria) }}">
          </label>

          <label data-label="Tipo de Uso:">
            <input type="text" name="tipo_uso" value="{{ old('tipo_uso', $equipamento->tipo_uso) }}">
          </label>

          <label data-label="Classe Necessária:">
            <input type="text" name="classe_necessaria" value="{{ old('classe_necessaria', $equipamento->classe_necessaria) }}">
          </label>

          <label data-label="Requisitos:">
            <textarea name="requisitos">{{ old('requisitos', $equipamento->requisitos) }}</textarea>
          </label>

          <label data-label="Peso:">
            <input type="number" step="0.1" name="peso" value="{{ old('peso', $equipamento->peso) }}">
          </label>

          <label data-label="Local de Origem:">
            <input type="text" name="local_origem" value="{{ old('local_origem', $equipamento->local_origem) }}">
          </label>

          <label data-label="Bônus:">
            <textarea name="bonus">{{ old('bonus', $equipamento->bonus) }}</textarea>
          </label>
        </div>

        <div class="ficha-section">
          <h2 class="titulo-centralizado">Habilidades</h2>

          <label data-label="Habilidades Passivas:">
            <textarea name="habilidades_passivas">{{ old('habilidades_passivas', $equipamento->habilidades_passivas) }}</textarea>
          </label>

          <label data-label="Habilidades Ativas:">
            <textarea name="habilidades_ativas">{{ old('habilidades_ativas', $equipamento->habilidades_ativas) }}</textarea>
          </label>

          <label data-label="Durabilidade:">
            <input type="number" name="durabilidade" value="{{ old('durabilidade', $equipamento->durabilidade) }}">
          </label>

          <label data-label="Afinidade Elemental:">
            <input type="text" name="afinidade_elemental" value="{{ old('afinidade_elemental', $equipamento->afinidade_elemental) }}">
          </label>

          <label data-label="Encantamentos:">
            <textarea name="encantamentos">{{ old('encantamentos', $equipamento->encantamentos) }}</textarea>
          </label>
        </div>

        <div class="ficha-section">
          <h2 class="titulo-centralizado">História e Conexões</h2>

          <label data-label="História:">
            <textarea name="historia">{{ old('historia', $equipamento->historia) }}</textarea>
          </label>

          <label data-label="Curiosidades:">
            <textarea name="curiosidades">{{ old('curiosidades', $equipamento->curiosidades) }}</textarea>
          </label>

          <label data-label="Conexões:">
            <textarea name="conexoes">{{ old('conexoes', $equipamento->conexoes) }}</textarea>
          </label>
        </div>

        <div class="ficha-section">
          <h2 class="titulo-centralizado">Outros Detalhes</h2>

          <label data-label="Preço:">
            <input type="number" name="preco" value="{{ old('preco', $equipamento->preco) }}">
          </label>

          <label data-label="Raridade:">
            <input type="text" name="raridade" value="{{ old('raridade', $equipamento->raridade) }}">
          </label>

          <label data-label="Restrição de Uso:">
            <textarea name="restricao_uso">{{ old('restricao_uso', $equipamento->restricao_uso) }}</textarea>
          </label>

          <label data-label="Evoluções:">
            <textarea name="evolucoes">{{ old('evolucoes', $equipamento->evolucoes) }}</textarea>
          </label>
        </div>
      </form>
    </div>
  </div>

    <div class="sidebar-direita">
    <h3>Ações</h3>

    <a href="{{ url('/') }}" class="sidebar-btn btn-menu">Voltar ao Menu</a>

    <a href="{{ route('equipamentos.index') }}" class="sidebar-btn btn-lista">Voltar à Lista</a>

    <a href="{{ route('equipamentos.show', $equipamento->id) }}" class="sidebar-btn btn-visualizar">Visualizar Equipamento</a>

    <form action="{{ route('equipamentos.destroy', $equipamento->id) }}" method="POST" onsubmit="return confirm('Tem certeza que deseja excluir este equipamento?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="sidebar-btn btn-excluir">Excluir Equipamento</button>
    </form>

    <button type="submit" form="form-editar-equipamento" class="sidebar-btn btn-atualizar">Atualizar Equipamento</button>

  </div>

@include('sidebar.entidade', ['entidade' => 'equipamentos', 'objeto' => $equipamento])

</div>
@endsection

)
equipamentos.index.blade.php
(
  @extends('layouts.app')

@section('content')
<div class="container">
    <h1>Lista de Equipamentos</h1>

    @if(session('success'))
        <div style="color: green;">{{ session('success') }}</div>
    @endif

    <a href="{{ route('equipamentos.create') }}">Cadastrar Novo Equipamento</a>

    <table border="1" cellpadding="8" cellspacing="0" style="width: 100%; margin-top: 20px;">
        <thead>
            <tr>
                <th>Nome</th>
                <th>Categoria</th>
                <th>Tipo de Uso</th>
                <th>Raridade</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($equipamentos as $equipamento)
                <tr>
                    <td>{{ $equipamento->nome }}</td>
                    <td>{{ $equipamento->categoria ?? '-' }}</td>
                    <td>{{ $equipamento->tipo_uso ?? '-' }}</td>
                    <td>{{ $equipamento->raridade ?? '-' }}</td>
                    <td>
                        <a href="{{ route('equipamentos.show', $equipamento->id) }}">Ver</a> |
                        <a href="{{ route('equipamentos.edit', $equipamento->id) }}">Editar</a> |
                        <form action="{{ route('equipamentos.destroy', $equipamento->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Confirma a exclusão?')">Excluir</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" style="text-align: center;">Nenhum equipamento cadastrado.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

)
equipamentos.show-pdf.blade.php
(
  <!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Ficha do Equipamento - {{ $equipamento->nome }}</title>
  <link rel="stylesheet" href="{{ public_path('css/ficha-equipamento-pdf.css') }}">
</head>

<body>
  <h1 class="ficha-titulo">{{ $equipamento->nome }}</h1>
  <div class="page-wrapper">
    <table width="100%" cellspacing="0" cellpadding="5">
      <tr>
        {{-- COLUNA ESQUERDA --}}
        <td style="width: 49%; vertical-align: top;">
          <div class="ficha-section">
            <h2>Informações Básicas</h2>
            <p><strong>Categoria:</strong> {{ $equipamento->categoria ?? '-' }}</p>
            <p><strong>Tipo de Uso:</strong> {{ $equipamento->tipo_uso ?? '-' }}</p>
            <p><strong>Classe Necessária:</strong> {{ $equipamento->classe_necessaria ?? '-' }}</p>
            <p><strong>Requisitos:</strong> {!! nl2br(e($equipamento->requisitos)) ?? '-' !!}</p>
            <p><strong>Raridade:</strong> {{ $equipamento->raridade ?? '-' }}</p>
            <p><strong>Restrição de Uso:</strong> {!! nl2br(e($equipamento->restricao_uso)) ?? '-' !!}</p>
            <p><strong>Evoluções:</strong> {!! nl2br(e($equipamento->evolucoes)) ?? '-' !!}</p>
            <p><strong>Peso:</strong> {{ $equipamento->peso ?? '-' }}</p>
            <p><strong>Local de Origem:</strong> {{ $equipamento->local_origem ?? '-' }}</p>
          </div>

          <div class="ficha-section">
            <h2>História e Conexões</h2>
            <p><strong>História:</strong> {!! nl2br(e($equipamento->historia)) ?? '-' !!}</p>
            <p><strong>Curiosidades:</strong> {!! nl2br(e($equipamento->curiosidades)) ?? '-' !!}</p>
            <p><strong>Conexões:</strong> {!! nl2br(e($equipamento->conexoes)) ?? '-' !!}</p>
          </div>

          <div class="ficha-section">
            <h2>Detalhes Finais</h2>
            <p><strong>Preço:</strong> {{ $equipamento->preco ?? '-' }}</p>
          </div>
        </td>

        {{-- COLUNA DIREITA --}}
        <td style="width: 49%; vertical-align: top;">
          @if($equipamento->imagem)
          <div class="imagem-equipamento" style="text-align: center; margin-bottom: 10px;">
            <img src="{{ public_path('storage/' . $equipamento->imagem) }}" alt="Imagem do equipamento" style="max-width: 100%; max-height: 220px;">
          </div>
          @endif

          <div class="ficha-section">
            <h2>Bônus e Habilidades</h2>
            <p><strong>Bônus:</strong> {!! nl2br(e($equipamento->bonus)) ?? '-' !!}</p>
            <p><strong>Habilidades Passivas:</strong> {!! nl2br(e($equipamento->habilidades_passivas)) ?? '-' !!}</p>
            <p><strong>Habilidades Ativas:</strong> {!! nl2br(e($equipamento->habilidades_ativas)) ?? '-' !!}</p>
            <p><strong>Durabilidade:</strong> {{ $equipamento->durabilidade ?? '-' }}</p>
            <p><strong>Afinidade Elemental:</strong> {{ $equipamento->afinidade_elemental ?? '-' }}</p>
            <p><strong>Encantamentos:</strong> {!! nl2br(e($equipamento->encantamentos)) ?? '-' !!}</p>
          </div>
        </td>
      </tr>
    </table>
  </div>
</body>
</html>

)
equipamentos.show.blade.php
(
  @extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/ficha.view.css') }}">
<link rel="stylesheet" href="{{ asset('css/sidebar-esquerda.css') }}">

<div class="ficha-container">
    <div class="ficha">
        <h1 class="ficha-titulo">{{ $equipamento->nome }}</h1>

        @if($equipamento->imagem)
        <div class="ficha-img-container">
            <img src="{{ asset('storage/' . $equipamento->imagem) }}" alt="{{ $equipamento->nome }}" class="ficha-img">
        </div>
        @endif

        <div class="ficha-section">
            <h2 class="titulo-centralizado">Informações Básicas</h2>
            <p><strong>Categoria:</strong> {{ $equipamento->categoria ?? '-' }}</p>
            <p><strong>Tipo de Uso:</strong> {{ $equipamento->tipo_uso ?? '-' }}</p>
            <p><strong>Classe Necessária:</strong> {{ $equipamento->classe_necessaria ?? '-' }}</p>
            <p><strong>Requisitos:</strong> {!! nl2br(e($equipamento->requisitos)) ?? '-' !!}</p>
            <p><strong>Raridade:</strong> {{ $equipamento->raridade ?? '-' }}</p>
            <p><strong>Restrição de Uso:</strong> {!! nl2br(e($equipamento->restricao_uso)) ?? '-' !!}</p>
            <p><strong>Evoluções:</strong> {!! nl2br(e($equipamento->evolucoes)) ?? '-' !!}</p>
            <p><strong>Peso:</strong> {{ $equipamento->peso ?? '-' }}</p>
            <p><strong>Local de Origem:</strong> {{ $equipamento->local_origem ?? '-' }}</p>
        </div>

        <div class="ficha-section">
            <h2 class="titulo-centralizado">Bônus e Habilidades</h2>
            <p><strong>Bônus:</strong> {!! nl2br(e($equipamento->bonus)) ?? '-' !!}</p>
            <p><strong>Habilidades Passivas:</strong> {!! nl2br(e($equipamento->habilidades_passivas)) ?? '-' !!}</p>
            <p><strong>Habilidades Ativas:</strong> {!! nl2br(e($equipamento->habilidades_ativas)) ?? '-' !!}</p>
            <p><strong>Durabilidade:</strong> {{ $equipamento->durabilidade ?? '-' }}</p>
            <p><strong>Afinidade Elemental:</strong> {{ $equipamento->afinidade_elemental ?? '-' }}</p>
            <p><strong>Encantamentos:</strong> {!! nl2br(e($equipamento->encantamentos)) ?? '-' !!}</p>
        </div>

        <div class="ficha-section">
            <h2 class="titulo-centralizado">História e Conexões</h2>
            <p><strong>História:</strong> {!! nl2br(e($equipamento->historia)) ?? '-' !!}</p>
            <p><strong>Curiosidades:</strong> {!! nl2br(e($equipamento->curiosidades)) ?? '-' !!}</p>
            <p><strong>Conexões:</strong> {!! nl2br(e($equipamento->conexoes)) ?? '-' !!}</p>
        </div>

        <div class="ficha-section">
            <h2 class="titulo-centralizado">Detalhes Finais</h2>
            <p><strong>Preço:</strong> {{ $equipamento->preco ?? '-' }}</p>
        </div>
    </div>


@include('sidebar.entidade', ['entidade' => 'equipamentos', 'objeto' => $equipamento])


</div>
@endsection

)
habilidades.create.blade.php
(
  @extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/ficha.create.css') }}">
<link rel="stylesheet" href="{{ asset('css/sidebar-esquerda.css') }}">

<div class="ficha-wrapper">
  <div class="ficha-container">
    <div class="ficha">
      <h1 class="ficha-titulo">Registrar Nova Habilidade</h1>

      @if ($errors->any())
        <div style="color: red; margin-bottom: 20px;">
          <ul>
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form id="form-criar-habilidade" action="{{ route('habilidades.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="ficha-section">
          <h2 class="titulo-centralizado">Identificação</h2>

          <label data-label="Imagem:">
            <input type="file" name="imagem">
          </label>

          <label data-label="Nome:">
            <input type="text" name="nome" required value="{{ old('nome') }}">
          </label>

          <label data-label="Tipo:">
            <input type="text" name="tipo" value="{{ old('tipo') }}">
          </label>

          <label data-label="Classe Usuário:">
            <input type="text" name="classe_usuario" value="{{ old('classe_usuario') }}">
          </label>

          <label data-label="Nível Necessário:">
            <input type="number" name="nivel_necessario" value="{{ old('nivel_necessario') }}">
          </label>
        </div>

        <div class="ficha-section">
          <h2 class="titulo-centralizado">Efeitos</h2>

          <label data-label="Descrição:">
            <textarea name="descricao" required>{{ old('descricao') }}</textarea>
          </label>

          <label data-label="Dano ou Benefício:">
            <input type="text" name="dano_beneficio" value="{{ old('dano_beneficio') }}">
          </label>

          <label data-label="Área de Ação:">
            <input type="text" name="area_acao" value="{{ old('area_acao') }}">
          </label>

          <label data-label="Duração:">
            <input type="text" name="duracao" value="{{ old('duracao') }}">
          </label>
        </div>

        <div class="ficha-section">
          <h2 class="titulo-centralizado">Detalhes Avançados</h2>

          <label data-label="Condições de Ativação:">
            <textarea name="condicoes_ativacao">{{ old('condicoes_ativacao') }}</textarea>
          </label>

          <label data-label="Interações:">
            <textarea name="interacoes">{{ old('interacoes') }}</textarea>
          </label>

          <label data-label="Aprimoramentos:">
            <textarea name="aprimoramentos">{{ old('aprimoramentos') }}</textarea>
          </label>

          <label data-label="Restrições:">
            <textarea name="restricoes">{{ old('restricoes') }}</textarea>
          </label>
        </div>

        <div class="ficha-section">
          <h2 class="titulo-centralizado">Riscos e Consequências</h2>

          <label data-label="Custo Adicional:">
            <input type="text" name="custo_adicional" value="{{ old('custo_adicional') }}">
          </label>

          <label data-label="Falha:">
            <textarea name="falha">{{ old('falha') }}</textarea>
          </label>

          <label data-label="Contraindicações:">
            <textarea name="contraindicacoes">{{ old('contraindicacoes') }}</textarea>
          </label>
        </div>
      </form>
    </div>
  </div>

@include('sidebar.entidade', ['entidade' => 'habilidades', 'objeto' => null])



</div>
@endsection

)
habilidades.edit.blade.php
(
  @extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/ficha.create.css') }}">
<link rel="stylesheet" href="{{ asset('css/sidebar-esquerda.css') }}">

<div class="ficha-wrapper">
  <div class="ficha-container">
    <div class="ficha">
      <h1 class="ficha-titulo">Editar Habilidade: {{ $habilidade->nome }}</h1>

      @if ($errors->any())
        <div style="color: red; margin-bottom: 20px;">
          <ul>
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form id="form-editar-habilidade" action="{{ route('habilidades.update', $habilidade->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="ficha-section">
          <h2 class="titulo-centralizado">Identificação</h2>

          <label data-label="Imagem:">
            <input type="file" name="imagem">
            @if($habilidade->imagem)
              <br>
              <img src="{{ asset('storage/' . $habilidade->imagem) }}" alt="Imagem da habilidade" style="max-width: 150px; margin-top: 8px;">
            @endif
          </label>

          <label data-label="Nome:">
            <input type="text" name="nome" value="{{ old('nome', $habilidade->nome) }}" required>
          </label>

          <label data-label="Tipo:">
            <input type="text" name="tipo" value="{{ old('tipo', $habilidade->tipo) }}">
          </label>

          <label data-label="Classe Usuário:">
            <input type="text" name="classe_usuario" value="{{ old('classe_usuario', $habilidade->classe_usuario) }}">
          </label>

          <label data-label="Nível Necessário:">
            <input type="number" name="nivel_necessario" value="{{ old('nivel_necessario', $habilidade->nivel_necessario) }}">
          </label>
        </div>

        <div class="ficha-section">
          <h2 class="titulo-centralizado">Efeitos</h2>

          <label data-label="Descrição:">
            <textarea name="descricao" required>{{ old('descricao', $habilidade->descricao) }}</textarea>
          </label>

          <label data-label="Dano ou Benefício:">
            <input type="text" name="dano_beneficio" value="{{ old('dano_beneficio', $habilidade->dano_beneficio) }}">
          </label>

          <label data-label="Área de Ação:">
            <input type="text" name="area_acao" value="{{ old('area_acao', $habilidade->area_acao) }}">
          </label>

          <label data-label="Duração:">
            <input type="text" name="duracao" value="{{ old('duracao', $habilidade->duracao) }}">
          </label>
        </div>

        <div class="ficha-section">
          <h2 class="titulo-centralizado">Detalhes Avançados</h2>

          <label data-label="Condições de Ativação:">
            <textarea name="condicoes_ativacao">{{ old('condicoes_ativacao', $habilidade->condicoes_ativacao) }}</textarea>
          </label>

          <label data-label="Interações:">
            <textarea name="interacoes">{{ old('interacoes', $habilidade->interacoes) }}</textarea>
          </label>

          <label data-label="Aprimoramentos:">
            <textarea name="aprimoramentos">{{ old('aprimoramentos', $habilidade->aprimoramentos) }}</textarea>
          </label>

          <label data-label="Restrições:">
            <textarea name="restricoes">{{ old('restricoes', $habilidade->restricoes) }}</textarea>
          </label>
        </div>

        <div class="ficha-section">
          <h2 class="titulo-centralizado">Riscos e Consequências</h2>

          <label data-label="Custo Adicional:">
            <input type="text" name="custo_adicional" value="{{ old('custo_adicional', $habilidade->custo_adicional) }}">
          </label>

          <label data-label="Falha:">
            <textarea name="falha">{{ old('falha', $habilidade->falha) }}</textarea>
          </label>

          <label data-label="Contraindicações:">
            <textarea name="contraindicacoes">{{ old('contraindicacoes', $habilidade->contraindicacoes) }}</textarea>
          </label>
        </div>

      </form>
    </div>
  </div>



@include('sidebar.entidade', ['entidade' => 'habilidades', 'objeto' => $habilidade])

</div>
@endsection

)
habilidades.index.blade.php
(
  @extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Lista de Habilidades</h1>

        @if(session('success'))
            <div style="color: green;">{{ session('success') }}</div>
        @endif

        <a href="{{ route('habilidades.create') }}">Cadastrar Nova Habilidade</a>

        <table border="1" cellpadding="8" cellspacing="0" style="width: 100%; margin-top: 20px;">
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>Tipo</th>
                    <th>Classe Usuário</th>
                    <th>Nível Necessário</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($habilidades as $habilidade)
                    <tr>
                        <td>{{ $habilidade->nome }}</td>
                        <td>{{ $habilidade->tipo ?? '-' }}</td>
                        <td>{{ $habilidade->classe_usuario ?? '-' }}</td>
                        <td>{{ $habilidade->nivel_necessario ?? '-' }}</td>
                        <td>
                            <a href="{{ route('habilidades.show', $habilidade->id) }}">Ver</a> |
                            <a href="{{ route('habilidades.edit', $habilidade->id) }}">Editar</a> |
                            <form action="{{ route('habilidades.destroy', $habilidade->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Confirma a exclusão?')">Excluir</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                @if($habilidades->isEmpty())
                    <tr><td colspan="5" style="text-align: center;">Nenhuma habilidade cadastrada.</td></tr>
                @endif
            </tbody>
        </table>
    </div>
@endsection

)
habilidades.show-pdf.blade.php
(
  <!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Ficha da Habilidade - {{ $habilidade->nome }}</title>
    <link rel="stylesheet" href="{{ public_path('css/ficha-habilidade-pdf.css') }}">
</head>

<body>
    <h1 class="ficha-titulo">{{ $habilidade->nome }}</h1>
    <div class="page-wrapper">
        <table width="100%" cellspacing="0" cellpadding="5">
            <tr>
                {{-- COLUNA ESQUERDA --}}
                <td style="width: 49%; vertical-align: top;">
                    <div class="ficha-section">
                        <h2 class="titulo-centralizado">Identificação</h2>
                        <p><strong>Tipo:</strong> {{ $habilidade->tipo ?? '-' }}</p>
                        <p><strong>Classe Usuário:</strong> {{ $habilidade->classe_usuario ?? '-' }}</p>
                        <p><strong>Nível Necessário:</strong> {{ $habilidade->nivel_necessario ?? '-' }}</p>
                    </div>

                    <div class="ficha-section">
                        <h2 class="titulo-centralizado">Efeitos</h2>
                        <p><strong>Descrição:</strong> {!! nl2br(e($habilidade->descricao)) ?? '-' !!}</p>
                        <p><strong>Dano ou Benefício:</strong> {{ $habilidade->dano_beneficio ?? '-' }}</p>
                        <p><strong>Área de Ação:</strong> {{ $habilidade->area_acao ?? '-' }}</p>
                        <p><strong>Duração:</strong> {{ $habilidade->duracao ?? '-' }}</p>
                    </div>
                </td>

                {{-- COLUNA DIREITA --}}
                <td style="width: 49%; vertical-align: top;">
                    @if($habilidade->imagem)
                    <div class="imagem-habilidade" style="text-align: center; margin-bottom: 10px;">
                        <img src="{{ public_path('storage/' . $habilidade->imagem) }}" alt="Imagem da habilidade" style="max-width: 100%; max-height: 220px;">
                    </div>
                    @endif

                    <div class="ficha-section">
                        <h2 class="titulo-centralizado">Detalhes Avançados</h2>
                        <p><strong>Condições de Ativação:</strong> {!! nl2br(e($habilidade->condicoes_ativacao)) ?? '-' !!}</p>
                        <p><strong>Interações:</strong> {!! nl2br(e($habilidade->interacoes)) ?? '-' !!}</p>
                        <p><strong>Aprimoramentos:</strong> {!! nl2br(e($habilidade->aprimoramentos)) ?? '-' !!}</p>
                        <p><strong>Restrições:</strong> {!! nl2br(e($habilidade->restricoes)) ?? '-' !!}</p>
                    </div>

                    <div class="ficha-section">
                        <h2 class="titulo-centralizado">Riscos e Consequências</h2>
                        <p><strong>Custo Adicional:</strong> {{ $habilidade->custo_adicional ?? '-' }}</p>
                        <p><strong>Falha:</strong> {!! nl2br(e($habilidade->falha)) ?? '-' !!}</p>
                        <p><strong>Contraindicações:</strong> {!! nl2br(e($habilidade->contraindicacoes)) ?? '-' !!}</p>
                    </div>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>

)
habilidades.show.blade.php
(
  @extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/ficha.view.css') }}">
<link rel="stylesheet" href="{{ asset('css/sidebar-esquerda.css') }}">

<div class="ficha-container">
    <div class="ficha">
        <h1 class="ficha-titulo">{{ $habilidade->nome }}</h1>

        @if($habilidade->imagem)
        <div class="ficha-img-container">
            <img src="{{ asset('storage/' . $habilidade->imagem) }}" alt="{{ $habilidade->nome }}" class="ficha-img">
        </div>
        @endif

        <div class="ficha-section">
            <h2 class="titulo-centralizado">Identificação</h2>
            <p><strong>Tipo:</strong> {{ $habilidade->tipo ?? '-' }}</p>
            <p><strong>Classe Usuário:</strong> {{ $habilidade->classe_usuario ?? '-' }}</p>
            <p><strong>Nível Necessário:</strong> {{ $habilidade->nivel_necessario ?? '-' }}</p>
        </div>

        <div class="ficha-section">
            <h2 class="titulo-centralizado">Efeitos</h2>
            <p><strong>Descrição:</strong> {!! nl2br(e($habilidade->descricao)) !!}</p>
            <p><strong>Dano ou Benefício:</strong> {{ $habilidade->dano_beneficio ?? '-' }}</p>
            <p><strong>Área de Ação:</strong> {{ $habilidade->area_acao ?? '-' }}</p>
            <p><strong>Duração:</strong> {{ $habilidade->duracao ?? '-' }}</p>
        </div>

        <div class="ficha-section">
            <h2 class="titulo-centralizado">Detalhes Avançados</h2>
            <p><strong>Condições de Ativação:</strong> {!! nl2br(e($habilidade->condicoes_ativacao)) ?? '-' !!}</p>
            <p><strong>Interações:</strong> {!! nl2br(e($habilidade->interacoes)) ?? '-' !!}</p>
            <p><strong>Aprimoramentos:</strong> {!! nl2br(e($habilidade->aprimoramentos)) ?? '-' !!}</p>
            <p><strong>Restrições:</strong> {!! nl2br(e($habilidade->restricoes)) ?? '-' !!}</p>
        </div>

        <div class="ficha-section">
            <h2 class="titulo-centralizado">Riscos e Consequências</h2>
            <p><strong>Custo Adicional:</strong> {{ $habilidade->custo_adicional ?? '-' }}</p>
            <p><strong>Falha:</strong> {!! nl2br(e($habilidade->falha)) ?? '-' !!}</p>
            <p><strong>Contraindicações:</strong> {!! nl2br(e($habilidade->contraindicacoes)) ?? '-' !!}</p>
        </div>
    </div>

@include('sidebar.entidade', ['entidade' => 'habilidades', 'objeto' => $habilidade])

</div>
@endsection

)
app.blade.php
(
  <!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Guia RPG - @yield('title')</title>
    <style>
        /* Coloque aqui seu CSS base (pode copiar do seu home) */
        body {
            margin: 0;
            font-family: 'Georgia', serif;
            background: #f0e9dd;
            display: flex;
            height: 100vh;
            overflow: hidden;
        }

        .sidebar {
            width: 220px;
            background-color: #3e2c1c;
            color: #fff;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            height: 100vh;
            padding: 20px;
            box-sizing: border-box;
        }

        .sidebar-content {
            display: flex;
            flex-direction: column;
        }

        .author {
            font-size: 12px;
            color: #ccc;
            text-align: center;
            margin-top: 20px;
            border-top: 1px solid #fff3;
            padding-top: 10px;
        }

        .nav-link {
            color: #f0e9dd;
            text-decoration: none;
            margin: 10px 0;
            padding: 8px 12px;
            background-color: #5a3e2d;
            border-radius: 5px;
            transition: 0.3s;
        }

        .nav-link:hover {
            background-color: #8c6344;
        }

        .main {
            flex: 1;
            padding: 20px;
            overflow-y: auto;
        }

        .title {
            font-size: 28px;
            color: #3e2c1c;
            margin-bottom: 10px;
            text-align: center;
        }

        /* Outros estilos que quiser */
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-content">
            <h2>Guia RPG</h2>
            <a href="{{ route('players.index') }}" class="nav-link">Personagem</a>
            <a href="{{ route('equipamentos.index') }}" class="nav-link">Equipamentos</a>
            <a href="{{ route('magias.index') }}" class="nav-link">Magias</a>
            <a href="{{ route('criaturas.index') }}" class="nav-link">Criaturas</a>
            <a href="{{ route('habilidades.index') }}" class="nav-link">Habilidades</a>
            <a href="{{ route('cenarios.index') }}" class="nav-link">Cenário</a>

            <!-- Adicione outras opções aqui -->
        </div>
        <div class="author">
            Autor: <strong>Frost Salazar</strong>
        </div>
    </div>

    <div class="main">
        <h1 class="title">@yield('title')</h1>
        @yield('content')
    </div>
</body>
</html>

)
informacoes.blade.php
(
  <!-- resources/views/layouts/basic.blade.php -->

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Página')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <div class="container">
        @yield('content')
    </div>
</body>
</html>

)
magias.create.blade.php
(
  @extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/ficha.create.css') }}">
<link rel="stylesheet" href="{{ asset('css/sidebar-esquerda.css') }}">

<div class="ficha-wrapper">
  <div class="ficha-container">
    <div class="ficha">
      <h1 class="ficha-titulo">Registrar Nova Magia</h1>

      @if ($errors->any())
        <div style="color: red; margin-bottom: 20px;">
          <ul>
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form id="form-criar-magia" action="{{ route('magias.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="ficha-section">
          <h2 class="titulo-centralizado">Identificação</h2>

          <label data-label="Imagem:">
            <input type="file" name="imagem">
          </label>

          <label data-label="Nome:">
            <input type="text" name="nome" required>
          </label>

          <label data-label="Escola:">
            <input type="text" name="escola" required>
          </label>

          <label data-label="Nível:">
            <input type="number" name="nivel" min="0" max="9" required>
          </label>

          <label data-label="Classe Usuário:">
            <input type="text" name="classe_usuario" required>
          </label>

          <label data-label="Verbal (Requer palavras mágicas):">
            <select name="verbais" required>
              <option value="0">Não</option>
              <option value="1">Sim</option>
            </select>
          </label>

          <label data-label="Somático (Requer gestos):">
            <select name="somaticos" required>
              <option value="0">Não</option>
              <option value="1">Sim</option>
            </select>
          </label>

          <label data-label="Materiais (Itens necessários):">
            <textarea name="materiais" placeholder="Ex: Penas de corvo, pó de fada"></textarea>
          </label>
        </div>

        <div class="ficha-section">
          <h2 class="titulo-centralizado">Efeitos</h2>

          <label data-label="Área de Efeito:">
            <input type="text" name="area_efeito" placeholder="Ex: 20 metros de raio">
          </label>

          <label data-label="Duração:">
            <input type="text" name="duracao" placeholder="Ex: Instantâneo, 1 minuto">
          </label>

          <label data-label="Descrição:">
            <textarea name="descricao" required></textarea>
          </label>

          <label data-label="Dano ou Benefício:">
            <input type="text" name="dano_beneficio" placeholder="Ex: 6d6 de dano">
          </label>

          <label data-label="Alvo:">
            <input type="text" name="alvo" placeholder="Ex: Uma criatura">
          </label>
        </div>

        <div class="ficha-section">
          <h2 class="titulo-centralizado">Características Especiais</h2>

          <label data-label="Ritual (Pode ser lançado como ritual):">
            <select name="ritual" required>
              <option value="0">Não</option>
              <option value="1">Sim</option>
            </select>
          </label>

          <label data-label="Resistência:">
            <textarea name="resistencia" placeholder="Ex: Sabedoria CD 15"></textarea>
          </label>

          <label data-label="Interrupções:">
            <input type="text" name="interrupcoes" placeholder="Ex: Falha com distração">
          </label>

          <label data-label="Aprimoramento (Níveis superiores):">
            <textarea name="aprimoramento"></textarea>
          </label>

          <label data-label="Custo de Conjuração:">
            <input type="text" name="custo_conjuracao" placeholder="Ex: Sacrifício de PV">
          </label>
        </div>

        <div class="ficha-section">
          <h2 class="titulo-centralizado">Falhas e Contraindicações</h2>

          <label data-label="Falhas Críticas:">
            <textarea name="falhas_criticas"></textarea>
          </label>

          <label data-label="Contraindicações:">
            <textarea name="contraindicacoes"></textarea>
          </label>

          <label data-label="Variações Regionais:">
            <textarea name="variacoes_regionais"></textarea>
          </label>
        </div>
      </form>
    </div>
  </div>

  <div class="sidebar-direita">
    <h3>Ações</h3>

    <a href="{{ url('/') }}" class="sidebar-btn btn-menu">Voltar ao Menu</a>

    <a href="{{ route('magias.index') }}" class="sidebar-btn btn-lista">Voltar à Lista</a>

    <button type="submit" form="form-criar-magia" class="sidebar-btn btn-atualizar">Salvar Magia</button>
  </div>


@include('sidebar.entidade', ['entidade' => 'magias', 'objeto' => null])

  
</div>
@endsection

)
magias.edit.blade.php
(
  @extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/ficha.create.css') }}">
<link rel="stylesheet" href="{{ asset('css/sidebar-esquerda.css') }}">

<div class="ficha-wrapper">
  <div class="ficha-container">
    <div class="ficha">
      <h1 class="ficha-titulo">Editar Magia: {{ $magia->nome }}</h1>

      @if ($errors->any())
        <div style="color: red; margin-bottom: 20px;">
          <ul>
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form id="form-editar-magia" action="{{ route('magias.update', $magia->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="ficha-section">
          <h2 class="titulo-centralizado">Identificação</h2>

          <label data-label="Imagem Atual:">
            @if($magia->imagem)
              <img src="{{ asset('storage/' . $magia->imagem) }}" alt="Imagem Atual" style="max-width: 150px; display: block; margin-bottom: 10px;">
            @else
              <p>Sem imagem</p>
            @endif
          </label>

          <label data-label="Nova Imagem (opcional):">
            <input type="file" name="imagem">
          </label>

          <label data-label="Nome:">
            <input type="text" name="nome" value="{{ old('nome', $magia->nome) }}" required>
          </label>

          <label data-label="Escola:">
            <input type="text" name="escola" value="{{ old('escola', $magia->escola) }}" required>
          </label>

          <label data-label="Nível:">
            <input type="number" name="nivel" min="0" max="9" value="{{ old('nivel', $magia->nivel) }}" required>
          </label>

          <label data-label="Classe Usuário:">
            <input type="text" name="classe_usuario" value="{{ old('classe_usuario', $magia->classe_usuario) }}" required>
          </label>

          <label data-label="Verbal (Requer palavras mágicas):">
            <select name="verbais" required>
              <option value="0" @if(old('verbais', $magia->verbais) == 0) selected @endif>Não</option>
              <option value="1" @if(old('verbais', $magia->verbais) == 1) selected @endif>Sim</option>
            </select>
          </label>

          <label data-label="Somático (Requer gestos):">
            <select name="somaticos" required>
              <option value="0" @if(old('somaticos', $magia->somaticos) == 0) selected @endif>Não</option>
              <option value="1" @if(old('somaticos', $magia->somaticos) == 1) selected @endif>Sim</option>
            </select>
          </label>

          <label data-label="Materiais (Itens necessários):">
            <textarea name="materiais" placeholder="Ex: Penas de corvo, pó de fada">{{ old('materiais', $magia->materiais) }}</textarea>
          </label>
        </div>

        <div class="ficha-section">
          <h2 class="titulo-centralizado">Efeitos</h2>

          <label data-label="Área de Efeito:">
            <input type="text" name="area_efeito" value="{{ old('area_efeito', $magia->area_efeito) }}" placeholder="Ex: 20 metros de raio">
          </label>

          <label data-label="Duração:">
            <input type="text" name="duracao" value="{{ old('duracao', $magia->duracao) }}" placeholder="Ex: Instantâneo, 1 minuto">
          </label>

          <label data-label="Descrição:">
            <textarea name="descricao" required>{{ old('descricao', $magia->descricao) }}</textarea>
          </label>

          <label data-label="Dano ou Benefício:">
            <input type="text" name="dano_beneficio" value="{{ old('dano_beneficio', $magia->dano_beneficio) }}" placeholder="Ex: 6d6 de dano">
          </label>

          <label data-label="Alvo:">
            <input type="text" name="alvo" value="{{ old('alvo', $magia->alvo) }}" placeholder="Ex: Uma criatura">
          </label>
        </div>

        <div class="ficha-section">
          <h2 class="titulo-centralizado">Características Especiais</h2>

          <label data-label="Ritual (Pode ser lançado como ritual):">
            <select name="ritual" required>
              <option value="0" @if(old('ritual', $magia->ritual) == 0) selected @endif>Não</option>
              <option value="1" @if(old('ritual', $magia->ritual) == 1) selected @endif>Sim</option>
            </select>
          </label>

          <label data-label="Resistência:">
            <textarea name="resistencia" placeholder="Ex: Sabedoria CD 15">{{ old('resistencia', $magia->resistencia) }}</textarea>
          </label>

          <label data-label="Interrupções:">
            <input type="text" name="interrupcoes" value="{{ old('interrupcoes', $magia->interrupcoes) }}" placeholder="Ex: Falha com distração">
          </label>

          <label data-label="Aprimoramento (Níveis superiores):">
            <textarea name="aprimoramento">{{ old('aprimoramento', $magia->aprimoramento) }}</textarea>
          </label>

          <label data-label="Custo de Conjuração:">
            <input type="text" name="custo_conjuracao" value="{{ old('custo_conjuracao', $magia->custo_conjuracao) }}" placeholder="Ex: Sacrifício de PV">
          </label>
        </div>

        <div class="ficha-section">
          <h2 class="titulo-centralizado">Falhas e Contraindicações</h2>

          <label data-label="Falhas Críticas:">
            <textarea name="falhas_criticas">{{ old('falhas_criticas', $magia->falhas_criticas) }}</textarea>
          </label>

          <label data-label="Contraindicações:">
            <textarea name="contraindicacoes">{{ old('contraindicacoes', $magia->contraindicacoes) }}</textarea>
          </label>

          <label data-label="Variações Regionais:">
            <textarea name="variacoes_regionais">{{ old('variacoes_regionais', $magia->variacoes_regionais) }}</textarea>
          </label>
        </div>
      </form>
    </div>
  </div>


@include('sidebar.entidade', ['entidade' => 'magias', 'objeto' => $magia])


</div>
@endsection

)
magias.index.blade.php
(
  @extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Lista de Magias</h1>

        @if(session('success'))
            <div style="color: green;">{{ session('success') }}</div>
        @endif

        <a href="{{ route('magias.create') }}">Cadastrar Nova Magia</a>

        <table border="1" cellpadding="8" cellspacing="0" style="width: 100%; margin-top: 20px;">
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>Escola</th>
                    <th>Nível</th>
                    <th>Classe Usuário</th>
                    <th>Verbal</th>
                    <th>Somático</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($magias as $magia)
                    <tr>
                        <td>{{ $magia->nome }}</td>
                        <td>{{ $magia->escola }}</td>
                        <td>{{ $magia->nivel }}</td>
                        <td>{{ $magia->classe_usuario }}</td>
                        <td>{{ $magia->verbais ? 'Sim' : 'Não' }}</td>
                        <td>{{ $magia->somaticos ? 'Sim' : 'Não' }}</td>
                        <td>
                            <a href="{{ route('magias.show', $magia->id) }}">Ver</a> |
                            <a href="{{ route('magias.edit', $magia->id) }}">Editar</a> |
                            <form action="{{ route('magias.destroy', $magia->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Confirma a exclusão?')">Excluir</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                      <td colspan="7" style="text-align: center;">Nenhuma magia cadastrada.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection

)
magias.show-pdf.blade.php
(
  <!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Ficha da Magia - {{ $magia->nome }}</title>
    <link rel="stylesheet" href="{{ public_path('css/ficha-magia-pdf.css') }}">
</head>

<body>
    <h1 class="ficha-titulo">{{ $magia->nome }}</h1>
    <div class="page-wrapper">
        <table width="100%" cellspacing="0" cellpadding="5">
            <tr>
                {{-- COLUNA ESQUERDA --}}
                <td style="width: 49%; vertical-align: top;">

                    <div class="ficha-section">
                        <h2 class="titulo-centralizado">Identificação</h2>
                        <p><strong>Escola:</strong> {{ $magia->escola }}</p>
                        <p><strong>Nível:</strong> {{ $magia->nivel }}</p>
                        <p><strong>Classe Usuário:</strong> {{ $magia->classe_usuario }}</p>
                        <p><strong>Verbal:</strong> {{ $magia->verbais ? 'Sim' : 'Não' }}</p>
                        <p><strong>Somático:</strong> {{ $magia->somaticos ? 'Sim' : 'Não' }}</p>
                        <p><strong>Ritual:</strong> {{ $magia->ritual ? 'Sim' : 'Não' }}</p>
                        <p><strong>Materiais:</strong><br> {!! nl2br(e($magia->materiais ?: 'Nenhum')) !!}</p>
                    </div>

                    <div class="ficha-section">
                        <h2 class="titulo-centralizado">Detalhes da Magia</h2>
                        <p><strong>Área de Efeito:</strong> {{ $magia->area_efeito ?: 'Não informado' }}</p>
                        <p><strong>Duração:</strong> {{ $magia->duracao ?: 'Não informado' }}</p>
                        <p><strong>Descrição:</strong><br> {!! nl2br(e($magia->descricao)) !!}</p>
                        <p><strong>Dano ou Benefício:</strong> {{ $magia->dano_beneficio ?: 'Não informado' }}</p>
                        <p><strong>Alvo:</strong> {{ $magia->alvo ?: 'Não informado' }}</p>
                    </div>
                </td>

                {{-- COLUNA DIREITA --}}
                <td style="width: 49%; vertical-align: top;">
                    @if($magia->imagem)
                    <div class="imagem-magia" style="text-align: center; margin-bottom: 10px;">
                        <img src="{{ public_path('storage/' . $magia->imagem) }}" alt="Imagem da magia" style="max-width: 100%; max-height: 220px;">
                    </div>
                    @endif

                    <div class="ficha-section">
                        <h2 class="titulo-centralizado">Características Especiais</h2>
                        <p><strong>Resistência:</strong><br> {!! nl2br(e($magia->resistencia ?: 'Nenhuma')) !!}</p>
                        <p><strong>Interrupções:</strong> {{ $magia->interrupcoes ?: 'Nenhuma' }}</p>
                        <p><strong>Aprimoramento:</strong><br> {!! nl2br(e($magia->aprimoramento ?: 'Nenhum')) !!}</p>
                        <p><strong>Custo de Conjuração:</strong> {{ $magia->custo_conjuracao ?: 'Nenhum' }}</p>
                    </div>

                    <div class="ficha-section">
                        <h2 class="titulo-centralizado">Falhas e Contraindicações</h2>
                        <p><strong>Falhas Críticas:</strong><br> {!! nl2br(e($magia->falhas_criticas ?: 'Nenhuma')) !!}</p>
                        <p><strong>Contraindicações:</strong><br> {!! nl2br(e($magia->contraindicacoes ?: 'Nenhuma')) !!}</p>
                        <p><strong>Variações Regionais:</strong><br> {!! nl2br(e($magia->variacoes_regionais ?: 'Nenhuma')) !!}</p>
                    </div>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>

)
magias.show.blade.php
(
  @extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/ficha.view.css') }}">
<link rel="stylesheet" href="{{ asset('css/sidebar-esquerda.css') }}">

<div class="ficha-container">
    <div class="ficha">
        <h1 class="ficha-titulo">{{ $magia->nome }}</h1>

        @if($magia->imagem)
        <div class="ficha-img-container">
            <img src="{{ asset('storage/' . $magia->imagem) }}" alt="{{ $magia->nome }}" class="ficha-img">
        </div>
        @endif

        <div class="ficha-section">
            <h2 class="titulo-centralizado">Identificação</h2>
            <p><strong>Escola:</strong> {{ $magia->escola }}</p>
            <p><strong>Nível:</strong> {{ $magia->nivel }}</p>
            <p><strong>Classe Usuário:</strong> {{ $magia->classe_usuario }}</p>
            <p><strong>Verbal:</strong> {{ $magia->verbais ? 'Sim' : 'Não' }}</p>
            <p><strong>Somático:</strong> {{ $magia->somaticos ? 'Sim' : 'Não' }}</p>
            <p><strong>Ritual:</strong> {{ $magia->ritual ? 'Sim' : 'Não' }}</p>
            <p><strong>Materiais:</strong><br> {!! nl2br(e($magia->materiais ?: 'Nenhum')) !!}</p>
        </div>

        <div class="ficha-section">
            <h2 class="titulo-centralizado">Detalhes da Magia</h2>
            <p><strong>Área de Efeito:</strong> {{ $magia->area_efeito ?: 'Não informado' }}</p>
            <p><strong>Duração:</strong> {{ $magia->duracao ?: 'Não informado' }}</p>
            <p><strong>Descrição:</strong><br> {!! nl2br(e($magia->descricao)) !!}</p>
            <p><strong>Dano ou Benefício:</strong> {{ $magia->dano_beneficio ?: 'Não informado' }}</p>
            <p><strong>Alvo:</strong> {{ $magia->alvo ?: 'Não informado' }}</p>
        </div>

        <div class="ficha-section">
            <h2 class="titulo-centralizado">Características Especiais</h2>
            <p><strong>Resistência:</strong><br> {!! nl2br(e($magia->resistencia ?: 'Nenhuma')) !!}</p>
            <p><strong>Interrupções:</strong> {{ $magia->interrupcoes ?: 'Nenhuma' }}</p>
            <p><strong>Aprimoramento:</strong><br> {!! nl2br(e($magia->aprimoramento ?: 'Nenhum')) !!}</p>
            <p><strong>Custo de Conjuração:</strong> {{ $magia->custo_conjuracao ?: 'Nenhum' }}</p>
        </div>

        <div class="ficha-section">
            <h2 class="titulo-centralizado">Falhas e Contraindicações</h2>
            <p><strong>Falhas Críticas:</strong><br> {!! nl2br(e($magia->falhas_criticas ?: 'Nenhuma')) !!}</p>
            <p><strong>Contraindicações:</strong><br> {!! nl2br(e($magia->contraindicacoes ?: 'Nenhuma')) !!}</p>
            <p><strong>Variações Regionais:</strong><br> {!! nl2br(e($magia->variacoes_regionais ?: 'Nenhuma')) !!}</p>
        </div>
    </div>

@include('sidebar.entidade', ['entidade' => 'magias', 'objeto' => $magia])

</div>
@endsection

)
perfil.index.blade.php
(
  <!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Circuito RPG - Perfil</title>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/pagina_perfil.css') }}">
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
players.create.blade.php
(
  @extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/ficha.create.css') }}">
<link rel="stylesheet" href="{{ asset('css/sidebar-esquerda.css') }}">

<div class="ficha-wrapper">
  <div class="ficha-container">
    <div class="ficha">
      <h1 class="ficha-titulo">Registrar Novo Player</h1>

      @if ($errors->any())
        <div style="color: red; margin-bottom: 20px;">
          <ul>
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form id="form-criar-player" action="{{ route('players.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- Identificação --}}
        <div class="ficha-section">
          <h2 class="titulo-centralizado">Identificação</h2>

          <label data-label="Imagem:">
            <input type="file" name="imagem">
          </label>

          <label data-label="Nome:">
            <input type="text" name="nome" required>
          </label>

          <label data-label="Raça:">
            <input type="text" name="raca">
          </label>

          <label data-label="Classe:">
            <input type="text" name="classe">
          </label>

          <label data-label="Alinhamento:">
            <input type="text" name="alinhamento">
          </label>

          <label data-label="Idade:">
            <input type="number" name="idade">
          </label>

          <label data-label="Gênero:">
            <input type="text" name="genero">
          </label>

          <label data-label="Altura:">
            <input type="text" name="altura">
          </label>

          <label data-label="Peso:">
            <input type="text" name="peso">
          </label>

          <label data-label="Aparência:">
            <textarea name="aparencia"></textarea>
          </label>
        </div>

        {{-- Atributos --}}
        <div class="ficha-section atributos">
          <h2 class="titulo-centralizado">Atributos</h2>
          <div class="atributos-grid">
            @foreach (['forca', 'destreza', 'constituicao', 'inteligencia', 'sabedoria', 'carisma'] as $atributo)
              <div>
                <label>{{ strtoupper($atributo) }}:</label>
                <input type="number" name="{{ $atributo }}">
              </div>
            @endforeach
          </div>

          <label data-label="Pontos de Vida (Máx):">
            <input type="number" name="pontos_vida_max">
          </label>

          <label data-label="Pontos de Vida (Atual):">
            <input type="number" name="pontos_vida_atual">
          </label>

          <label data-label="Classe de Armadura:">
            <input type="number" name="classe_armadura">
          </label>

          <label data-label="Iniciativa:">
            <input type="number" name="iniciativa">
          </label>

          <label data-label="Velocidade:">
            <input type="text" name="velocidade">
          </label>
        </div>

        {{-- Habilidades e Magias --}}
        <div class="ficha-section">
          <h2 class="titulo-centralizado">Habilidades e Magias</h2>

          <label data-label="Habilidades Passivas:">
            <textarea name="habilidades_passivas"></textarea>
          </label>

          <label data-label="Habilidades Ativas:">
            <textarea name="habilidades_ativas"></textarea>
          </label>

          <label data-label="Magias Conhecidas:">
            <textarea name="magias_conhecidas"></textarea>
          </label>

          <label data-label="Slots de Magia:">
            <textarea name="slots_magia"></textarea>
          </label>

          <label data-label="Magias Preparadas:">
            <textarea name="magias_preparadas"></textarea>
          </label>

          <label data-label="Talentos e Proficiências:">
            <textarea name="talentos_proficiências"></textarea>
          </label>
        </div>

        {{-- Inventário --}}
        <div class="ficha-section">
          <h2 class="titulo-centralizado">Inventário</h2>

          <label data-label="Equipamentos Básicos:">
            <textarea name="equipamentos_basicos"></textarea>
          </label>

          <label data-label="Itens Utilizáveis:">
            <textarea name="itens_utilizaveis"></textarea>
          </label>

          <label data-label="Recursos:">
            <textarea name="recursos"></textarea>
          </label>
        </div>

        {{-- Personalidade --}}
        <div class="ficha-section">
          <h2 class="titulo-centralizado">Personalidade</h2>

          <label data-label="Motivações:">
            <textarea name="motivacoes"></textarea>
          </label>

          <label data-label="Medos e Fraquezas:">
            <textarea name="medos_fraquezas"></textarea>
          </label>

          <label data-label="Traços de Personalidade:">
            <textarea name="traços_personalidade"></textarea>
          </label>

          <label data-label="Ideais:">
            <textarea name="ideais"></textarea>
          </label>

          <label data-label="Vínculos:">
            <textarea name="vinculos"></textarea>
          </label>

          <label data-label="Defeitos:">
            <textarea name="defeitos"></textarea>
          </label>
        </div>

        {{-- História --}}
        <div class="ficha-section">
          <h2 class="titulo-centralizado">História</h2>

          <label data-label="Background:">
            <textarea name="background"></textarea>
          </label>

          <label data-label="Eventos Marcantes:">
            <textarea name="eventos_marcantes"></textarea>
          </label>

          <label data-label="Conexões:">
            <textarea name="conexoes"></textarea>
          </label>

          <label data-label="Segredos:">
            <textarea name="segredos"></textarea>
          </label>
        </div>

        {{-- Combate --}}
        <div class="ficha-section">
          <h2 class="titulo-centralizado">Estatísticas de Combate</h2>

          <label data-label="Ataques e Magias:">
            <textarea name="ataques_magias"></textarea>
          </label>

          <label data-label="Resistências:">
            <textarea name="resistencias"></textarea>
          </label>

          <label data-label="Fraquezas:">
            <textarea name="fraquezas"></textarea>
          </label>

          <label data-label="Testes de Resistência:">
            <textarea name="testes_resistencia"></textarea>
          </label>
        </div>

        {{-- Notas Finais --}}
        <div class="ficha-section">
          <h2 class="titulo-centralizado">Notas Finais</h2>

          <label data-label="Frases de Efeito:">
            <textarea name="frases_efeito"></textarea>
          </label>
        </div>
      </form>
    </div>
  </div>

  <div class="sidebar-direita">
    <h3>Ações</h3>

    <a href="{{ url('/') }}" class="sidebar-btn btn-menu">Voltar ao Menu</a>

    <a href="{{ route('players.index') }}" class="sidebar-btn btn-lista">Voltar à Lista</a>

    <button type="submit" form="form-criar-player" class="sidebar-btn btn-atualizar">Salvar Player</button>
  </div>


@include('sidebar.entidade', ['entidade' => 'players', 'objeto' => null])



</div>
@endsection

)
players.edit.blade.php
(
  @extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/ficha.create.css') }}">
<link rel="stylesheet" href="{{ asset('css/sidebar-esquerda.css') }}">

<div class="ficha-wrapper">
  <div class="ficha-container">
    <div class="ficha">
      <h1 class="ficha-titulo">Editar Player: {{ $player->nome }}</h1>

      @if ($errors->any())
        <div style="color: red; margin-bottom: 20px;">
          <ul>
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form id="form-editar-player" action="{{ route('players.update', $player->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="ficha-section">
          <h2 class="titulo-centralizado">Imagem</h2>

          <label data-label="Imagem Atual:">
            @if($player->imagem)
              <img src="{{ asset('storage/' . $player->imagem) }}" alt="Imagem Atual" style="max-width: 150px; display: block; margin-bottom: 10px;">
            @else
              <p>Sem imagem</p>
            @endif
          </label>

          <label data-label="Nova Imagem (opcional):">
            <input type="file" name="imagem">
          </label>
        </div>

        <div class="ficha-section">
          <h2 class="titulo-centralizado">Identificação</h2>

          @foreach ([
            'nome', 'raca', 'classe', 'alinhamento', 'idade', 'genero',
            'altura', 'peso', 'aparencia'
          ] as $campo)
            <label data-label="{{ ucfirst(str_replace('_', ' ', $campo)) }}:">
              @if($campo === 'aparencia')
                <textarea name="{{ $campo }}">{{ old($campo, $player->$campo) }}</textarea>
              @else
                <input type="{{ $campo === 'idade' ? 'number' : 'text' }}" name="{{ $campo }}" value="{{ old($campo, $player->$campo) }}">
              @endif
            </label>
          @endforeach
        </div>

        <div class="ficha-section atributos">
          <h2 class="titulo-centralizado">Atributos</h2>
          <div class="atributos-grid">
            @foreach ([
              'forca', 'destreza', 'constituicao',
              'inteligencia', 'sabedoria', 'carisma'
            ] as $atributo)
              <div>
                <label>{{ ucfirst($atributo) }}:</label>
                <input type="number" name="{{ $atributo }}" value="{{ old($atributo, $player->$atributo) }}">
              </div>
            @endforeach
          </div>

          @foreach ([
            'pontos_vida_max', 'pontos_vida_atual',
            'classe_armadura', 'iniciativa', 'velocidade'
          ] as $campo)
            <label data-label="{{ ucfirst(str_replace('_', ' ', $campo)) }}:">
              <input type="{{ $campo === 'velocidade' ? 'text' : 'number' }}" name="{{ $campo }}" value="{{ old($campo, $player->$campo) }}">
            </label>
          @endforeach
        </div>

        <div class="ficha-section">
          <h2 class="titulo-centralizado">Habilidades e Poderes</h2>

          @foreach ([
            'habilidades_passivas', 'habilidades_ativas', 'magias_conhecidas',
            'slots_magia', 'magias_preparadas', 'talentos_proficiências'
          ] as $campo)
            <label data-label="{{ ucfirst(str_replace('_', ' ', $campo)) }}:">
              <textarea name="{{ $campo }}">{{ old($campo, $player->$campo) }}</textarea>
            </label>
          @endforeach
        </div>

        <div class="ficha-section">
          <h2 class="titulo-centralizado">Inventário</h2>

          @foreach ([
            'equipamentos_basicos', 'itens_utilizaveis', 'recursos'
          ] as $campo)
            <label data-label="{{ ucfirst(str_replace('_', ' ', $campo)) }}:">
              <textarea name="{{ $campo }}">{{ old($campo, $player->$campo) }}</textarea>
            </label>
          @endforeach
        </div>

        <div class="ficha-section">
          <h2 class="titulo-centralizado">Personalidade</h2>

          @foreach ([
            'motivacoes', 'medos_fraquezas', 'traços_personalidade',
            'ideais', 'vinculos', 'defeitos'
          ] as $campo)
            <label data-label="{{ ucfirst(str_replace('_', ' ', $campo)) }}:">
              <textarea name="{{ $campo }}">{{ old($campo, $player->$campo) }}</textarea>
            </label>
          @endforeach
        </div>

        <div class="ficha-section">
          <h2 class="titulo-centralizado">História</h2>

          @foreach ([
            'background', 'eventos_marcantes', 'conexoes', 'segredos'
          ] as $campo)
            <label data-label="{{ ucfirst(str_replace('_', ' ', $campo)) }}:">
              <textarea name="{{ $campo }}">{{ old($campo, $player->$campo) }}</textarea>
            </label>
          @endforeach
        </div>

        <div class="ficha-section">
          <h2 class="titulo-centralizado">Estatísticas de Combate</h2>

          @foreach ([
            'ataques_magias', 'resistencias', 'fraquezas', 'testes_resistencia'
          ] as $campo)
            <label data-label="{{ ucfirst(str_replace('_', ' ', $campo)) }}:">
              <textarea name="{{ $campo }}">{{ old($campo, $player->$campo) }}</textarea>
            </label>
          @endforeach
        </div>

        <div class="ficha-section">
          <h2 class="titulo-centralizado">Notas Finais</h2>

          <label data-label="Frases de Efeito:">
            <textarea name="frases_efeito">{{ old('frases_efeito', $player->frases_efeito) }}</textarea>
          </label>
        </div>
      </form>
    </div>
  </div>


@include('sidebar.entidade', ['entidade' => 'players', 'objeto' => $player])




</div>
@endsection

)
players.index.blade.php
(
  @extends('layouts.app')

@section('content')
<div class="container">
    <h1>Lista de Players</h1>

    @if(session('success'))
        <div style="color: green;">{{ session('success') }}</div>
    @endif

    <a href="{{ route('players.create') }}">Cadastrar Novo Player</a>

    <table border="1" cellpadding="8" cellspacing="0" style="width: 100%; margin-top: 20px;">
        <thead>
            <tr>
                <th>Nome</th>
                <th>Raça</th>
                <th>Classe</th>
                <th>Alinhamento</th>
                <th>Pontos de Vida</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($players as $player)
                <tr>
                    <td>{{ $player->nome }}</td>
                    <td>{{ $player->raca ?? '-' }}</td>
                    <td>{{ $player->classe ?? '-' }}</td>
                    <td>{{ $player->alinhamento ?? '-' }}</td>
                    <td>
                        {{ $player->pontos_vida_atual ?? 0 }} / {{ $player->pontos_vida_max ?? 0 }}
                    </td>
                    <td>
                        <a href="{{ route('players.show', $player->id) }}">Ver</a> |
                        <a href="{{ route('players.edit', $player->id) }}">Editar</a> |
                        <form action="{{ route('players.destroy', $player->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Confirma a exclusão?')">Excluir</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" style="text-align: center;">Nenhum player cadastrado.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{-- Paginação, se houver --}}
    <div style="margin-top: 20px;">
        {{ $players->links() }}
    </div>
</div>
@endsection

)
players.show-pdf.blade.php
(
  <!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Ficha do Jogador - {{ $player->nome }}</title>
    <link rel="stylesheet" href="{{ public_path('css/ficha-player-pdf.css') }}">
</head>

<body>
    <h1 class="ficha-titulo">{{ $player->nome }}</h1>
    <div class="page-wrapper">
        <table width="100%" cellspacing="0" cellpadding="5">
            <tr>
                <!-- COLUNA ESQUERDA -->
                <td style="width: 49%; vertical-align: top;">
                    <div class="ficha-section">
                        <h2 class="titulo-centralizado">Identificação</h2>
                        <p><strong>Raça:</strong> {{ $player->raca ?? '-' }}</p>
                        <p><strong>Classe:</strong> {{ $player->classe ?? '-' }}</p>
                        <p><strong>Alinhamento:</strong> {{ $player->alinhamento ?? '-' }}</p>
                        <p><strong>Idade:</strong> {{ $player->idade ?? '-' }}</p>
                        <p><strong>Gênero:</strong> {{ $player->genero ?? '-' }}</p>
                        <p><strong>Altura:</strong> {{ $player->altura ?? '-' }}</p>
                        <p><strong>Peso:</strong> {{ $player->peso ?? '-' }}</p>
                        <p><strong>Aparência:</strong><br> {!! nl2br(e($player->aparencia ?? '-')) !!}</p>
                    </div>

                    <div class="ficha-section">
                        <h2 class="titulo-centralizado">Atributos</h2>
                        <p><strong>Força:</strong> {{ $player->forca ?? '-' }}</p>
                        <p><strong>Destreza:</strong> {{ $player->destreza ?? '-' }}</p>
                        <p><strong>Constituição:</strong> {{ $player->constituicao ?? '-' }}</p>
                        <p><strong>Inteligência:</strong> {{ $player->inteligencia ?? '-' }}</p>
                        <p><strong>Sabedoria:</strong> {{ $player->sabedoria ?? '-' }}</p>
                        <p><strong>Carisma:</strong> {{ $player->carisma ?? '-' }}</p>
                        <p><strong>PV Máx:</strong> {{ $player->pontos_vida_max ?? '-' }}</p>
                        <p><strong>PV Atual:</strong> {{ $player->pontos_vida_atual ?? '-' }}</p>
                        <p><strong>CA:</strong> {{ $player->classe_armadura ?? '-' }}</p>
                        <p><strong>Iniciativa:</strong> {{ $player->iniciativa ?? '-' }}</p>
                        <p><strong>Velocidade:</strong> {{ $player->velocidade ?? '-' }}</p>
                    </div>

                    <div class="ficha-section">
                        <h2 class="titulo-centralizado">Inventário</h2>
                        <p><strong>Equipamentos:</strong><br> {!! nl2br(e($player->equipamentos_basicos ?? '-')) !!}</p>
                        <p><strong>Itens Utilizáveis:</strong><br> {!! nl2br(e($player->itens_utilizaveis ?? '-')) !!}</p>
                        <p><strong>Recursos:</strong><br> {!! nl2br(e($player->recursos ?? '-')) !!}</p>
                    </div>

                    <div class="ficha-section">
                        <h2 class="titulo-centralizado">Estatísticas de Combate</h2>
                        <p><strong>Ataques e Magias:</strong><br> {!! nl2br(e($player->ataques_magias ?? '-')) !!}</p>
                        <p><strong>Resistências:</strong><br> {!! nl2br(e($player->resistencias ?? '-')) !!}</p>
                        <p><strong>Fraquezas:</strong><br> {!! nl2br(e($player->fraquezas ?? '-')) !!}</p>
                        <p><strong>Testes de Resistência:</strong><br> {!! nl2br(e($player->testes_resistencia ?? '-')) !!}</p>
                    </div>
                </td>

                <!-- COLUNA DIREITA -->
                <td style="width: 49%; vertical-align: top;">
                    @if($player->imagem)
                        <div class="imagem-jogador" style="text-align: center; margin-bottom: 10px;">
                            <img src="{{ public_path('storage/' . $player->imagem) }}" alt="Imagem do jogador" style="max-width: 100%; max-height: 220px;">
                        </div>
                    @endif

                    <div class="ficha-section">
                        <h2 class="titulo-centralizado">Habilidades e Magias</h2>
                        <p><strong>Habilidades Passivas:</strong><br> {!! nl2br(e($player->habilidades_passivas ?? '-')) !!}</p>
                        <p><strong>Habilidades Ativas:</strong><br> {!! nl2br(e($player->habilidades_ativas ?? '-')) !!}</p>
                        <p><strong>Magias Conhecidas:</strong><br> {!! nl2br(e($player->magias_conhecidas ?? '-')) !!}</p>
                        <p><strong>Slots de Magia:</strong><br> {!! nl2br(e($player->slots_magia ?? '-')) !!}</p>
                        <p><strong>Magias Preparadas:</strong><br> {!! nl2br(e($player->magias_preparadas ?? '-')) !!}</p>
                        <p><strong>Talentos / Proficiências:</strong><br> {!! nl2br(e($player->talentos_proficiências ?? '-')) !!}</p>
                    </div>

                    <div class="ficha-section">
                        <h2 class="titulo-centralizado">Personalidade</h2>
                        <p><strong>Motivações:</strong><br> {!! nl2br(e($player->motivacoes ?? '-')) !!}</p>
                        <p><strong>Medos e Fraquezas:</strong><br> {!! nl2br(e($player->medos_fraquezas ?? '-')) !!}</p>
                        <p><strong>Traços de Personalidade:</strong><br> {!! nl2br(e($player->traços_personalidade ?? '-')) !!}</p>
                        <p><strong>Ideais:</strong><br> {!! nl2br(e($player->ideais ?? '-')) !!}</p>
                        <p><strong>Vínculos:</strong><br> {!! nl2br(e($player->vinculos ?? '-')) !!}</p>
                        <p><strong>Defeitos:</strong><br> {!! nl2br(e($player->defeitos ?? '-')) !!}</p>
                    </div>

                    <div class="ficha-section">
                        <h2 class="titulo-centralizado">História</h2>
                        <p><strong>Background:</strong><br> {!! nl2br(e($player->background ?? '-')) !!}</p>
                        <p><strong>Eventos Marcantes:</strong><br> {!! nl2br(e($player->eventos_marcantes ?? '-')) !!}</p>
                        <p><strong>Conexões:</strong><br> {!! nl2br(e($player->conexoes ?? '-')) !!}</p>
                        <p><strong>Segredos:</strong><br> {!! nl2br(e($player->segredos ?? '-')) !!}</p>
                    </div>

                    <div class="ficha-section">
                        <h2 class="titulo-centralizado">Notas Finais</h2>
                        <p><strong>Frases de Efeito:</strong><br> {!! nl2br(e($player->frases_efeito ?? '-')) !!}</p>
                    </div>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>

)
players.show.blade.php
(
  @extends('layouts.app')

@section('content')
<link rel="stylesheet" href="{{ asset('css/ficha.view.css') }}">
<link rel="stylesheet" href="{{ asset('css/sidebar-esquerda.css') }}">

<div class="ficha-container">
    <div class="ficha">
        <h1 class="ficha-titulo">{{ $player->nome }}</h1>

        @if($player->imagem)
        <div class="ficha-img-container">
            <img src="{{ asset('storage/' . $player->imagem) }}" alt="{{ $player->nome }}" class="ficha-img">
        </div>
        @endif

        <div class="ficha-section">
            <h2 class="titulo-centralizado">Identificação</h2>
            <p><strong>Raça:</strong> {{ $player->raca ?? '-' }}</p>
            <p><strong>Classe:</strong> {{ $player->classe ?? '-' }}</p>
            <p><strong>Alinhamento:</strong> {{ $player->alinhamento ?? '-' }}</p>
            <p><strong>Idade:</strong> {{ $player->idade ?? '-' }}</p>
            <p><strong>Gênero:</strong> {{ $player->genero ?? '-' }}</p>
            <p><strong>Altura:</strong> {{ $player->altura ?? '-' }}</p>
            <p><strong>Peso:</strong> {{ $player->peso ?? '-' }}</p>
            <p><strong>Aparência:</strong> {!! nl2br(e($player->aparencia)) ?? '-' !!}</p>
        </div>

        <div class="ficha-section">
            <h2 class="titulo-centralizado">Atributos</h2>
            <p><strong>Força:</strong> {{ $player->forca ?? '-' }}</p>
            <p><strong>Destreza:</strong> {{ $player->destreza ?? '-' }}</p>
            <p><strong>Constituição:</strong> {{ $player->constituicao ?? '-' }}</p>
            <p><strong>Inteligência:</strong> {{ $player->inteligencia ?? '-' }}</p>
            <p><strong>Sabedoria:</strong> {{ $player->sabedoria ?? '-' }}</p>
            <p><strong>Carisma:</strong> {{ $player->carisma ?? '-' }}</p>
            <p><strong>Pontos de Vida (Máx):</strong> {{ $player->pontos_vida_max ?? '-' }}</p>
            <p><strong>Pontos de Vida (Atual):</strong> {{ $player->pontos_vida_atual ?? '-' }}</p>
            <p><strong>Classe de Armadura:</strong> {{ $player->classe_armadura ?? '-' }}</p>
            <p><strong>Iniciativa:</strong> {{ $player->iniciativa ?? '-' }}</p>
            <p><strong>Velocidade:</strong> {{ $player->velocidade ?? '-' }}</p>
        </div>

        <div class="ficha-section">
            <h2 class="titulo-centralizado">Habilidades e Magias</h2>
            <p><strong>Habilidades Passivas:</strong> {!! nl2br(e($player->habilidades_passivas)) ?? '-' !!}</p>
            <p><strong>Habilidades Ativas:</strong> {!! nl2br(e($player->habilidades_ativas)) ?? '-' !!}</p>
            <p><strong>Magias Conhecidas:</strong> {!! nl2br(e($player->magias_conhecidas)) ?? '-' !!}</p>
            <p><strong>Slots de Magia:</strong> {!! nl2br(e($player->slots_magia)) ?? '-' !!}</p>
            <p><strong>Magias Preparadas:</strong> {!! nl2br(e($player->magias_preparadas)) ?? '-' !!}</p>
            <p><strong>Talentos / Proficiências:</strong> {!! nl2br(e($player->talentos_proficiências)) ?? '-' !!}</p>
        </div>

        <div class="ficha-section">
            <h2 class="titulo-centralizado">Inventário</h2>
            <p><strong>Equipamentos Básicos:</strong> {!! nl2br(e($player->equipamentos_basicos)) ?? '-' !!}</p>
            <p><strong>Itens Utilizáveis:</strong> {!! nl2br(e($player->itens_utilizaveis)) ?? '-' !!}</p>
            <p><strong>Recursos:</strong> {!! nl2br(e($player->recursos)) ?? '-' !!}</p>
        </div>

        <div class="ficha-section">
            <h2 class="titulo-centralizado">Personalidade</h2>
            <p><strong>Motivações:</strong> {!! nl2br(e($player->motivacoes)) ?? '-' !!}</p>
            <p><strong>Medos e Fraquezas:</strong> {!! nl2br(e($player->medos_fraquezas)) ?? '-' !!}</p>
            <p><strong>Traços de Personalidade:</strong> {!! nl2br(e($player->traços_personalidade)) ?? '-' !!}</p>
            <p><strong>Ideais:</strong> {!! nl2br(e($player->ideais)) ?? '-' !!}</p>
            <p><strong>Vínculos:</strong> {!! nl2br(e($player->vinculos)) ?? '-' !!}</p>
            <p><strong>Defeitos:</strong> {!! nl2br(e($player->defeitos)) ?? '-' !!}</p>
        </div>

        <div class="ficha-section">
            <h2 class="titulo-centralizado">História</h2>
            <p><strong>Background:</strong> {!! nl2br(e($player->background)) ?? '-' !!}</p>
            <p><strong>Eventos Marcantes:</strong> {!! nl2br(e($player->eventos_marcantes)) ?? '-' !!}</p>
            <p><strong>Conexões:</strong> {!! nl2br(e($player->conexoes)) ?? '-' !!}</p>
            <p><strong>Segredos:</strong> {!! nl2br(e($player->segredos)) ?? '-' !!}</p>
        </div>

        <div class="ficha-section">
            <h2 class="titulo-centralizado">Estatísticas de Combate</h2>
            <p><strong>Ataques e Magias:</strong> {!! nl2br(e($player->ataques_magias)) ?? '-' !!}</p>
            <p><strong>Resistências:</strong> {!! nl2br(e($player->resistencias)) ?? '-' !!}</p>
            <p><strong>Fraquezas:</strong> {!! nl2br(e($player->fraquezas)) ?? '-' !!}</p>
            <p><strong>Testes de Resistência:</strong> {!! nl2br(e($player->testes_resistencia)) ?? '-' !!}</p>
        </div>

        <div class="ficha-section">
            <h2 class="titulo-centralizado">Notas Finais</h2>
            <p><strong>Frases de Efeito:</strong> {!! nl2br(e($player->frases_efeito)) ?? '-' !!}</p>
        </div>
    </div>

@include('sidebar.entidade', ['entidade' => 'players', 'objeto' => $player])

</div>
@endsection

)
entidade.blade.php
(
  {{-- Importação do CSS da sidebar de botões --}}
<link rel="stylesheet" href="{{ asset('css/sidebar-botoes.css') }}">

<div class="sidebar-direita-box">
  <div class="sidebar-direita">
    <h3>Ações</h3>
    
    <div class="sidebar-botoes">
      {{-- Botões comuns --}}
      <a href="{{ url('/') }}" class="sidebar-btn btn-menu">Voltar ao Menu</a>
      <a href="{{ route($entidade . '.index') }}" class="sidebar-btn btn-lista">Voltar à Lista</a>

      {{-- Caso: Criar --}}
      @if (request()->routeIs($entidade . '.create'))
        <button type="submit" form="form-criar-{{ $entidade }}" class="sidebar-btn btn-atualizar">
          Salvar {{ ucfirst($entidade) }}
        </button>

      {{-- Caso: Editar --}}
      @elseif (request()->routeIs($entidade . '.edit'))
        <a href="{{ route($entidade . '.show', $objeto?->id) }}" class="sidebar-btn btn-visualizar">
          Visualizar {{ ucfirst($entidade) }}
        </a>

        <form action="{{ route($entidade . '.destroy', $objeto?->id) }}" method="POST" onsubmit="return confirm('Tem certeza que deseja excluir?')">
          @csrf
          @method('DELETE')
          <button type="submit" class="sidebar-btn btn-excluir">Excluir</button>
        </form>

        <button type="submit" form="form-editar-{{ $entidade }}" class="sidebar-btn btn-atualizar">
          Atualizar
        </button>

      {{-- Caso: Visualização --}}
      @elseif (request()->routeIs($entidade . '.show'))
        <form action="{{ route($entidade . '.edit', $objeto?->id) }}" method="GET">
          <button type="submit" class="sidebar-btn btn-atualizar">Editar</button>
        </form>

        <form action="{{ route($entidade . '.destroy', $objeto?->id) }}" method="POST" onsubmit="return confirm('Tem certeza que deseja excluir?')">
          @csrf
          @method('DELETE')
          <button type="submit" class="sidebar-btn btn-excluir">Excluir</button>
        </form>

        @if (Route::has($entidade . '.exportar.pdf'))
          <a href="{{ route($entidade . '.exportar.pdf', $objeto?->id) }}" class="sidebar-btn btn-pdf">
            Exportar PDF
          </a>
        @endif
      @endif
    </div>
  </div>
</div>

)
right.blade.php
(
  
<div id="sidebar-interativa" class="sidebar-right">
  <div class="sidebar-icons">
    <button onclick="openTab('chat')" data-tab="chat">💬</button>
    <button onclick="openTab('imagens')" data-tab="imagens">🖼️</button>
    <button onclick="openTab('personagens')" data-tab="personagens">📚</button>
    <button onclick="openTab('musicas')" data-tab="musicas">🎵</button>
    <button onclick="openTab('macros')" data-tab="macros">⚙️</button>
    <button onclick="openTab('config')" data-tab="config">🔧</button>
  </div>


  <div class="sidebar-content">
 
    {{-- Chat --}}
    <div id="chat" class="tab chat-tab">
      <h3 style="margin-bottom: 8px;">Chat</h3>

      <div id="chat-display">
        <p><strong>Frost:</strong> Bem-vindo ao chat!</p>
        <p><strong>Lility:</strong> Preparada para a missão?</p>
      </div>

      <div id="chat-input">
        <label for="nickname">Nickname:</label>
        <select id="nickname">
          <option>Frost</option>
          <option>Lility</option>
        </select>

        <textarea id="chat-message" placeholder="Digite sua mensagem..." rows="2"></textarea>
        <button onclick="enviarMensagem()">Enviar</button>
      </div>
    </div>


    {{-- Biblioteca de Imagens --}}
    <div id="imagens" class="tab" style="display: none;">
      <h3>Biblioteca de Imagens</h3>

      @isset($imagens)
        @foreach ($imagens as $categoria => $lista)
          <h4 style="margin-top: 15px;">{{ ucfirst($categoria) }}/</h4>
          <table style="width: 100%; border-collapse: collapse; margin-bottom: 10px;">
            <thead>
              <tr>
                <th style="text-align: left; padding: 8px;">Miniatura</th>
                <th style="text-align: left; padding: 8px;">Nome</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($lista as $img)
                <tr style="border-bottom: 1px solid #ccc;">
                  <td style="padding: 8px;">
                    <img src="{{ $img['path'] }}" alt="{{ $img['nome'] }}" style="height: 40px; border-radius: 4px;">
                  </td>
                  <td style="padding: 8px;">{{ $img['nome'] }}</td>
                </tr>
              @empty
                <tr>
                  <td colspan="2" style="padding: 8px;">Nenhuma imagem encontrada na categoria {{ $categoria }}.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        @endforeach
      @else
        <p style="padding: 8px;">Nenhuma imagem encontrada.</p>
      @endisset

      <div style="margin-top: 15px; display: flex; gap: 10px;">
        <button>Upload</button>
        <button>Adicionar ao Jogo</button>
      </div>
    </div>


    {{-- Biblioteca de Personagens --}}
    <div id="personagens" class="tab" style="display: none;">
      <h3>Biblioteca de Personagens</h3>
      <input type="text" placeholder="Buscar por nome ou tag" style="width: 100%;">
      <ul>
        <li>Frost (Tag: guerreiro)</li>
        <li>Lility (Tag: arcana)</li>
      </ul>
      <button>Adicionar Personagem</button>
      <button>Adicionar Folheto</button>
    </div>

    {{-- Biblioteca de Músicas --}}
    <div id="musicas" class="tab" style="display: none;">
      <h3>Biblioteca de Músicas</h3>
      <ul>
        <li>🎵 Trilha 1 <button>▶️</button> <button>🔁</button> <input type="range" /></li>
        <li>🎵 Combate <button>⏸️</button> <button>🔁</button> <input type="range" /></li>
      </ul>
      <button>Nova Playlist</button>
      <button>Gerir Áudio</button>
    </div>

    {{-- Macros --}}
    <div id="macros" class="tab" style="display: none;">
      <h3>Macros</h3>
      <ul>
        <li>Macro: Ataque Rápido → 1d20+5</li>
        <li>Macro: Cura → 2d4+2</li>
      </ul>
      <input type="text" placeholder="Nova macro" style="width: 100%;">
      <button>Adicionar Macro</button>
      <hr>
      <h4>Baralhos</h4>
      <ul>
        <li>Cartas de Ação <button>Mostrar</button></li>
      </ul>
      <button>Adicionar Tabela Rolável</button>
    </div>

    {{-- Configurações --}}
    <div id="config" class="tab" style="display: none;">
      <h3>Configurações</h3>
      <details>
        <summary>Personalização</summary>
        <p>Opções futuras...</p>
      </details>
      <details>
        <summary>Gráficos</summary>
        <p>Resolução, animações...</p>
      </details>
      <details>
        <summary>Áudio</summary>
        <p>Volume geral, efeitos...</p>
      </details>
      <details>
        <summary>Chat</summary>
        <p>Preferências de exibição...</p>
      </details>
      <details>
        <summary>Dados</summary>
        <p>Estilo de rolagem, visibilidade...</p>
      </details>
      <details>
        <summary>Atalhos</summary>
        <p>Configuração de teclas...</p>
      </details>
      <button>Voltar como Jogador</button>
      <button>Sair do Jogo</button>
    </div>
  </div>
</div>

)
biblioteca.blade.php
(
  <!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Guia RPG</title>
  <link rel="stylesheet" href="{{ asset('css/home.css') }}">
  <link rel="stylesheet" href="{{ asset('css/sidebar-home.css?v=2') }}">
</head>

<body>
  {{-- Sidebar Esquerda --}}
  <div class="sidebar">
    <div class="sidebar-content">
      <h2>Guia RPG</h2>

      <label class="filter-label" for="category-select">Filtrar por tipo:</label>
      <select id="category-select" class="filter-select" onchange="filtrar()">
        <option value="todos">Todos</option>
        <option value="player">Players</option>
        <option value="equipamento">Equipamentos</option>
        <option value="magia">Magias</option>
        <option value="criatura">Criaturas</option>
        <option value="habilidade">Habilidades</option>
        <option value="cenario">Cenário</option>
      </select>

      <label class="filter-label" for="search-input">Buscar por nome:</label>
      <input type="text" id="search-input" class="search-input" placeholder="Ex: Espada" oninput="filtrar()">

      <a href="{{ route('players.index') }}" class="nav-link">Personagem</a>
      <a href="{{ route('equipamentos.index') }}" class="nav-link">Equipamentos</a>
      <a href="{{ route('magias.index') }}" class="nav-link">Magias</a>
      <a href="{{ route('criaturas.index') }}" class="nav-link">Criaturas</a>
      <a href="{{ route('habilidades.index') }}" class="nav-link">Habilidades</a>
      <a href="{{ route('cenarios.index') }}" class="nav-link">Cenário</a>
    </div>
    
    @if(session('success'))
      <div style="color: green; margin-bottom: 10px;">
        {{ session('success') }}
      </div>
    @endif

    <div class="sidebar-content">
      <a href="{{ route('criaturas.exportarSeeder') }}" class="nav-link">💾 Exportar Seeder</a>
      <a href="{{ route('importar.seeder') }}" class="nav-link">📥 Importar Seeder</a>
    </div>

    <div class="author">
      Autor: <strong>Frost Salazar</strong>
    </div>
  </div>

  {{-- Sidebar Direita Interativa --}}
  @include('sidebar.right')

  {{-- Conteúdo Principal --}}
  <div class="main">
    <div class="title">Itens Criados</div>
    <div class="cards" id="cards-container">
   
      {{-- Criaturas --}}
      @foreach ($criaturas as $criatura)
        <a href="{{ route('criaturas.show', $criatura->id) }}" class="card"
           data-type="criatura" data-name="{{ strtolower($criatura->nome) }}" style="text-decoration: none; color: inherit;">
          <h3>{{ $criatura->nome }}</h3>
          @if ($criatura->imagem)
            <img src="{{ asset('storage/' . $criatura->imagem) }}" alt="Imagem de {{ $criatura->nome }}">
          @else
            <img src="{{ asset('Assets/character.png') }}" alt="Imagem padrão">
          @endif
          <p>Tipo: {{ $criatura->tipo ?? 'Criatura' }}</p>
        </a>
      @endforeach

      {{-- Equipamentos --}}
      @foreach ($equipamentos as $equipamento)
        <a href="{{ route('equipamentos.show', $equipamento->id) }}" class="card"
           data-type="equipamento" data-name="{{ strtolower($equipamento->nome) }}" style="text-decoration: none; color: inherit;">
          <h3>{{ $equipamento->nome }}</h3>
          @if ($equipamento->imagem)
            <img src="{{ asset('storage/' . $equipamento->imagem) }}" alt="Imagem de {{ $equipamento->nome }}">
          @else
            <img src="{{ asset('Assets/item.png') }}" alt="Imagem padrão do equipamento">
          @endif
          <p>Tipo: {{ $equipamento->categoria ?? 'Equipamento' }}</p>
        </a>
      @endforeach

      {{-- Players --}}
      @foreach ($players as $player)
        <a href="{{ route('players.show', $player->id) }}" class="card"
          data-type="player" data-name="{{ strtolower($player->nome) }}" style="text-decoration: none; color: inherit;">
          <h3>{{ $player->nome }}</h3>
          @if ($player->imagem)
            <img src="{{ asset('storage/' . $player->imagem) }}" alt="Imagem de {{ $player->nome }}">
          @else
            <img src="{{ asset('Assets/character.png') }}" alt="Imagem padrão do player">
          @endif
          <p>Classe: {{ $player->classe ?? 'Player' }}</p>
        </a>
      @endforeach

      {{-- Magias --}}
      @foreach ($magias as $magia)
        <a href="{{ route('magias.show', $magia->id) }}" class="card"
          data-type="magia" data-name="{{ strtolower($magia->nome) }}" style="text-decoration: none; color: inherit;">
          <h3>{{ $magia->nome }}</h3>
          @if ($magia->imagem)
            <img src="{{ asset('storage/' . $magia->imagem) }}" alt="Imagem de {{ $magia->nome }}">
          @else
            <img src="{{ asset('Assets/magic.png') }}" alt="Imagem padrão da magia">
          @endif
          <p>Escola: {{ $magia->escola ?? 'Magia' }}</p>
        </a>
      @endforeach

      {{-- Habilidades --}}
      @foreach ($habilidades as $habilidade)
        <a href="{{ route('habilidades.show', $habilidade->id) }}" class="card"
          data-type="habilidade" data-name="{{ strtolower($habilidade->nome) }}" style="text-decoration: none; color: inherit;">
          <h3>{{ $habilidade->nome }}</h3>
          @if ($habilidade->imagem)
            <img src="{{ asset('storage/' . $habilidade->imagem) }}" alt="Imagem de {{ $habilidade->nome }}">
          @else
            <img src="{{ asset('Assets/skill.png') }}" alt="Imagem padrão da habilidade">
          @endif
          <p>Tipo: {{ $habilidade->tipo ?? 'Habilidade' }}</p>
        </a>
      @endforeach

      {{-- Cenários --}}
      @foreach ($cenarios as $cenario)
        <a href="{{ route('cenarios.show', $cenario->id) }}" class="card"
          data-type="cenario" data-name="{{ strtolower($cenario->nome) }}" style="text-decoration: none; color: inherit;">
          <h3>{{ $cenario->nome }}</h3>
          @if ($cenario->imagem)
            <img src="{{ asset('storage/' . $cenario->imagem) }}" alt="Imagem de {{ $cenario->nome }}">
          @else
            <img src="{{ asset('Assets/scenario.png') }}" alt="Imagem padrão do cenário">
          @endif
          <p>Tipo: {{ $cenario->tipo ?? 'Cenário' }}</p>
        </a>
      @endforeach

    </div>
  </div>


  <script src="{{ asset('js/home.js') }}"></script>
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      openTab('chat');
    });
  </script>
</body>
</html>


)
informacoes.blade.php
(
  @extends('layouts.informacoes')

@section('title', 'Informações')

@section('content')

<link rel="stylesheet" href="{{ asset('css/pagina_informacao.css') }}">

<!-- Slick Carousel CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick-theme.min.css">

<!-- Slick Carousel JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.8.1/slick.min.js"></script>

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

<!-- Exportação -->
<section class="py-5 bg-light text-dark">
  <div class="container text-center">
    <h2 class="mb-4">Importação e Exportação de Dados via Seeder</h2>

    <!-- Container para o texto e a imagem -->
    <div class="export-container">
      <!-- Texto explicativo -->
      <div class="export-text">
        <p>Com um simples comando, você pode importar ou exportar todos os dados do sistema.</p>
        <code class="d-block mb-3">php artisan db:seed --class=GuiaRPGSeeder</code>
        <p>Arquivo salvo em: <code>database/seeders/GuiaRPGSeeder.php</code></p>
      </div>

      <!-- Imagem -->
      <div class="export-image">
        <img src="https://i.pinimg.com/736x/57/67/10/5767104b0f365433411df189e3e212a0.jpg" alt="Exportação de dados">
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

@endsection

)
modosimulador.blade.php
(
  <!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Escolha o Modo</title>
  <link rel="stylesheet" href="{{ asset('css/pagina_modosimulador.css') }}">

</head>

<body>

  <h1>RPG Master</h1>
  <h2>Escolha seu modo de simulação</h2>
  <p class="descricao">
    Você pode testar o simulador sozinho, com controle total, ou entrar no modo multiplayer com amigos.
  </p>

  <div class="container">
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
opcoes.blade.php
(
  <!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Opções - Circuito RPG</title>
  <link rel="stylesheet" href="{{ asset('css/pagina_opcoes.css') }}">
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
      <a href="{{ url('biblioteca') }}" class="card biblioteca">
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
simulador.blade.php
(
  <?php
// =========================
// VERIFICAÇÃO DE ACESSO
// =========================
$modo = isset($_GET['modo']) ? strtolower($_GET['modo']) : null;
$role = isset($_GET['role']) ? strtolower($_GET['role']) : null;

// Se não escolher nenhum modo → volta para página inicial
if (!$modo) {
    header("Location: modosimulador.php?erro=modo_nao_informado");
    exit();
}

// Se for modo grupo mas não escolheu cargo → volta para escolher
if ($modo === "grupo" && !$role) {
    header("Location: modosimulador.php?erro=role_nao_informado");
    exit();
}
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Simulador de RPG</title>
  <link rel="stylesheet" href="{{ asset('css/pagina_simulador.css') }}">
</head>

<body>
  <div class="container">

    <!-- Sidebar Esquerda -->
    <aside class="sidebar-left">
      <div class="menu-buttons">
        <button>Botão 1</button>
        <button>Botão 2</button>
        <button>Botão 3</button>
      </div>

      <?php if ($modo === "grupo" && $role === "mestre"): ?>
      <!-- Botões exclusivos para o mestre -->
      <div class="master-buttons">
        <button>Mestre 1</button>
        <button>Mestre 2</button>
        <button>Mestre 3</button>
      </div>
      <?php endif; ?>
    </aside>

    <!-- Área Central do Mapa -->
    <main class="map-area">
      <h2>Mapa da Sessão</h2>
      <div class="map-placeholder">
        <p>Mapa carregado aqui</p>
      </div>
    </main>

    <!-- Sidebar Direita Interna (Iniciativa e Combate) -->
    <aside class="sidebar-right combat">
      <h3>Ordem de Iniciativa</h3>
      <ul>
        <li>Jogador 1 - 18</li>
        <li>Jogador 2 - 15</li>
        <li>Monstro - 12</li>
      </ul>
      <button class="next-turn">Próximo Turno</button>

      <h3>Rolador de Dados</h3>
      <div class="dice-buttons">
        <button>d4</button>
        <button>d6</button>
        <button>d8</button>
        <button>d10</button>
        <button>d12</button>
        <button>d20</button>
      </div>
      <div class="dice-result">Último resultado: --</div>
    </aside>

    <!-- Sidebar Direita Externa (Funções Extras) -->
    <aside class="sidebar-right functions">

      <!-- Menu de Ícones -->
      <div class="icon-menu">
        <button data-tab="chat">💬</button>
        <button data-tab="fichas">📜</button>
        <button data-tab="musica">🎵</button>
        <button data-tab="macros">⚔️</button>
        <button data-tab="config">⚙️</button>
      </div>

      <!-- Conteúdo das Abas -->
      <div class="tab-content">

        <!-- CHAT -->
        <div id="chat" class="tab active">
          <h3>Chat</h3>

          <!-- Área de mensagens -->
          <div class="chat-display">
            <p><strong>Mestre:</strong> Bem-vindo à aventura!</p>
            <p><strong>Jogador:</strong> Vamos nessa!</p>
          </div>

          <!-- Input fixo embaixo -->
          <div class="chat-input">
            <div class="input-wrapper">
              <textarea id="chatMessage" placeholder="Digite sua mensagem..."></textarea>

              <!-- Botão de adicionar ficha -->
              <button class="add-ficha-btn" title="Adicionar ficha">📜</button>

              <!-- Botão de expandir -->
              <button class="expand-btn" title="Expandir">⤢</button>
            </div>

            <div class="chat-controls">
              <select>
                <option value="jogador" <?= $role === "jogador" ? "selected" : "" ?>>Jogador</option>
                <option value="mestre" <?= $role === "mestre" ? "selected" : "" ?>>Mestre</option>
              </select>
              <button class="send-btn">Enviar</button>
            </div>
          </div>
        </div>

        <!-- FICHAS -->
        <div id="fichas" class="tab">
          <h3>Fichas</h3>
          <div class="fichas-menu">
            <button>Players</button>
            <button>Criaturas</button>
          </div>
          <div class="fichas-display">
            <p>Selecione uma ficha para visualizar.</p>
          </div>
        </div>

        <!-- MÚSICA -->
        <div id="musica" class="tab">
          <h3>Música da Sessão</h3>
          <div class="music-controls">
            <button>&lt;</button>
            <button>▶</button>
            <button>&gt;</button>
          </div>
          <ul class="music-list">
            <li>Taverna Medieval</li>
            <li>Floresta Misteriosa</li>
            <li>Batalha Épica</li>
          </ul>
        </div>

        <!-- MACROS -->
        <div id="macros" class="tab">
          <h3>Macros e Rolagens</h3>
          <div class="dice-buttons">
            <button>d4</button>
            <button>d6</button>
            <button>d8</button>
            <button>d10</button>
            <button>d12</button>
            <button>d20</button>
          </div>
        </div>

        <!-- CONFIG -->
        <div id="config" class="tab">
          <h3>Configurações</h3>
          <p>Ajustes gerais do sistema.</p>
          <button>Salvar</button>
        </div>

      </div>
    </aside>

    <script src="script.js"></script>

  </div>
</body>

</html>

)
web.php
(
  <?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CriaturaController;
use App\Http\Controllers\EquipamentoController;
use App\Http\Controllers\PlayerController;
use App\Http\Controllers\MagiaController;
use App\Http\Controllers\HabilidadeController;
use App\Http\Controllers\CenarioController;
use App\Http\Controllers\ExportSeederController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SeederExecController;
use App\Http\Controllers\SidebarDireitaController;
use App\Http\Controllers\PaginasController;
use App\Http\Controllers\SimuladorController;
use App\Http\Controllers\PerfilController;


// Página inicial = Informações
Route::get('/', [PaginasController::class, 'informacoes'])->name('informacoes');

// Página Opções
Route::get('/opcoes', [PaginasController::class, 'opcoes'])->name('opcoes');

// Biblioteca
Route::get('/biblioteca', [HomeController::class, 'index'])->name('biblioteca');

// Rota opcional para imagens
Route::get('/sidebar-imagens', [SidebarDireitaController::class, 'carregar'])->name('sidebar.imagens');

// Rotas do simulador
Route::get('/modosimulador', [SimuladorController::class, 'escolherModo'])->name('modosimulador');
Route::get('/simulador', [SimuladorController::class, 'simulador'])->name('simulador');

// Rotas do perfil
Route::get('/perfil', [PerfilController::class, 'index'])->name('perfil');

// Recursos principais
Route::resource('criaturas', CriaturaController::class);
Route::resource('equipamentos', EquipamentoController::class);
Route::resource('players', PlayerController::class);
Route::resource('magias', MagiaController::class);
Route::resource('habilidades', HabilidadeController::class);
Route::resource('cenarios', CenarioController::class);

// Seeder
Route::get('/exportar-seeder', [ExportSeederController::class, 'exportar'])->name('criaturas.exportarSeeder');
Route::get('/importar-seeder', [SeederExecController::class, 'importarSeeder'])->name('importar.seeder');

// PDFs
Route::get('/criaturas/{criatura}/pdf', [CriaturaController::class, 'exportarPDF'])->name('criaturas.exportar.pdf');
Route::get('/players/{player}/pdf', [PlayerController::class, 'exportarPDF'])->name('players.exportar.pdf');
Route::get('/magias/{magia}/pdf', [MagiaController::class, 'exportarPDF'])->name('magias.exportar.pdf');
Route::get('/equipamentos/{equipamento}/pdf', [EquipamentoController::class, 'exportarPDF'])->name('equipamentos.exportar.pdf');
Route::get('/habilidades/{habilidade}/pdf', [HabilidadeController::class, 'exportarPDF'])->name('habilidades.exportar.pdf');
Route::get('/cenarios/{cenario}/pdf', [CenarioController::class, 'exportarPDF'])->name('cenarios.exportar.pdf');

)