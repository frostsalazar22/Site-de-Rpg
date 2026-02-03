<?php

namespace App\Http\Controllers\entidades;

use App\Http\Controllers\Controller;
use App\Models\Equipamento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EquipamentoController extends Controller
{
    // Lista todas as equipamentos DO USUÁRIO LOGADO
    public function index()
    {
        $user = session('user');
        if (!$user) {
            return redirect()->route('login');
        }

        $entidades = Equipamento::where('user_id', $user['id'])->get();
        return view('pagina de form list/equipamento/painel-form-list', compact('entidades'));
    }

    // Formulário de criação
    public function create()
    {
        $user = session('user');
        if (!$user) {
            return redirect()->route('login');
        }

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
            'imagem_tipo' => 'nullable|in:arquivo,url',
            'imagem_arquivo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'imagem_url' => 'nullable|url',
        ]);

        // Processar imagem
        if ($request->filled('imagem_tipo')) {
            if ($request->imagem_tipo === 'arquivo' && $request->hasFile('imagem_arquivo')) {
                $data['imagem_valor'] = $request->file('imagem_arquivo')->store('equipamentos', 'public');
                $data['imagem_tipo'] = 'arquivo';
            } elseif ($request->imagem_tipo === 'url' && $request->filled('imagem_url')) {
                $data['imagem_valor'] = $request->imagem_url;
                $data['imagem_tipo'] = 'url';
            }
        }

        // Adicionar user_id do usuário logado
        $user = session('user');
        if ($user) {
            $data['user_id'] = $user['id'];
        }

        Equipamento::create($data);

        return redirect()->route('biblioteca.lista', 'equipamento')->with('success', 'Equipamento criada com sucesso!');
    }

    // Exibe os detalhes de uma Equipamento
    public function show(Equipamento $Equipamento)
    {
        $user = session('user');
        if (!$user) {
            return redirect()->route('login');
        }

        // Validar propriedade
        if ($Equipamento->user_id !== $user['id']) {
            abort(404, "Equipamento não encontrado");
        }

        return view('pagina de form show/equipamento/painel-form-show', compact('Equipamento'));
    }

    // Formulário para editar uma Equipamento
    public function edit(Equipamento $Equipamento)
    {
        $user = session('user');
        if (!$user) {
            return redirect()->route('login');
        }

        // Validar propriedade
        if ($Equipamento->user_id !== $user['id']) {
            abort(404, "Equipamento não encontrado");
        }

        return view('pagina de form edit/equipamento/painel-form-edit', compact('Equipamento'));
    }

    // Atualiza a Equipamento
    public function update(Request $request, Equipamento $Equipamento)
    {
        $user = session('user');
        if (!$user) {
            return redirect()->route('login');
        }

        // Validar propriedade
        if ($Equipamento->user_id !== $user['id']) {
            abort(404, "Equipamento não encontrado");
        }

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

        return redirect()->route('biblioteca.show', ['tipo' => 'equipamento', 'id' => $Equipamento->id])->with('success', 'Equipamento atualizado com sucesso!');
    }

    // Remove a Equipamento
    public function destroy(Equipamento $Equipamento)
    {
        $user = session('user');
        if (!$user) {
            return redirect()->route('login');
        }

        // Validar propriedade
        if ($Equipamento->user_id !== $user['id']) {
            abort(404, "Equipamento não encontrado");
        }

        // Remove imagem do storage se existir (apenas se for arquivo)
        if ($Equipamento->imagem_valor && $Equipamento->imagem_tipo === 'arquivo') {
            Storage::disk('public')->delete($Equipamento->imagem_valor);
        }

        $Equipamento->delete();

        return redirect()->route('biblioteca.lista', 'equipamento')->with('success', 'Equipamento excluída!');
    }

    // exportarPDF comentado - requer dependência Barryvdh/DomPDF
    // public function exportarPDF(Equipamento $Equipamento)
    // {
    //     $pdf = Pdf::loadView('equipamentos.show-pdf', compact('Equipamento'));
    //     return $pdf->download('ficha_' . $Equipamento->nome . '.pdf');
    // }

}
