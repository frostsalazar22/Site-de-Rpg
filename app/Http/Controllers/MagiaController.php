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
