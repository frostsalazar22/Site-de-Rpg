<?php

namespace App\Http\Controllers\entidades;

use App\Http\Controllers\Controller;
use App\Models\Criatura;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CriaturaController extends Controller
{
    // Lista todas as criaturas DO USUÁRIO LOGADO
    public function index()
    {
        $user = session('user');
        if (!$user) {
            return redirect()->route('login');
        }

        $entidades = Criatura::where('user_id', $user['id'])->get();
        return view('pagina de form list/criatura/painel-form-list', compact('entidades'));

    }

    // Formulário de criação
    public function create()
    {
        $user = session('user');
        if (!$user) {
            return redirect()->route('login');
        }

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

        // Adicionar user_id do usuário logado
        $user = session('user');
        if ($user) {
            $data['user_id'] = $user['id'];
        }

        Criatura::create($data);

        return redirect()->route('biblioteca.lista', 'criatura')->with('success', 'Criatura criada com sucesso!');
    }

    // Exibe os detalhes de uma criatura
    public function show(Criatura $criatura)
    {
        $user = session('user');
        if (!$user) {
            return redirect()->route('login');
        }

        // Validar propriedade
        if ($criatura->user_id !== $user['id']) {
            abort(404, "Criatura não encontrada");
        }

        return view('pagina de form show/criatura/painel-form-show', compact('criatura'));
    }

    // Formulário para editar uma criatura
    public function edit(Criatura $criatura)
    {
        $user = session('user');
        if (!$user) {
            return redirect()->route('login');
        }

        // Validar propriedade
        if ($criatura->user_id !== $user['id']) {
            abort(404, "Criatura não encontrada");
        }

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

        // Validar sessão e propriedade
        $user = session('user');
        if (!$user) {
            return redirect()->route('login');
        }

        if ($criatura->user_id !== $user['id']) {
            abort(404, "Criatura não encontrada");
        }

        $criatura->update($data);

        return redirect()->route('biblioteca.show', ['tipo' => 'criatura', 'id' => $criatura->id])->with('success', 'Criatura atualizada com sucesso!');
    }

    // Remove a criatura
    public function destroy(Criatura $criatura)
    {
        // Validar sessão e propriedade
        $user = session('user');
        if (!$user) {
            return redirect()->route('login');
        }

        if ($criatura->user_id !== $user['id']) {
            abort(404, "Criatura não encontrada");
        }

        // Remove imagem do storage se existir (apenas se for arquivo)
        if ($criatura->imagem_valor && $criatura->imagem_tipo === 'arquivo') {
            Storage::disk('public')->delete($criatura->imagem_valor);
        }

        $criatura->delete();

        return redirect()->route('biblioteca.lista', 'criatura')->with('success', 'Criatura excluída!');
    }

    // Método de exportação PDF comentado até que a dependência seja instalada
    // public function exportarPDF(Criatura $criatura)
    // {
    //     $pdf = Pdf::loadView('criaturas.show-pdf', compact('criatura'));
    //     return $pdf->download('ficha_' . $criatura->nome . '.pdf');
    // }

}