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
