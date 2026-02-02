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
