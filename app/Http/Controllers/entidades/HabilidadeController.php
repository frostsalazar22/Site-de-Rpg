<?php

namespace App\Http\Controllers\entidades;

use App\Http\Controllers\Controller;
use App\Models\Habilidade;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class HabilidadeController extends Controller
{
    // Lista todas as habilidades DO USUÁRIO LOGADO
    public function index()
    {
        $user = session('user');
        if (!$user) {
            return redirect()->route('login');
        }

        $entidades = Habilidade::where('user_id', $user['id'])->get();
        return view('pagina de form list/habilidade/painel-form-list', compact('entidades'));
    }

    // Formulário de criação
    public function create()
    {
        $user = session('user');
        if (!$user) {
            return redirect()->route('login');
        }

        return view('pagina de form create/habilidade/painel-form-create');
    }

    // Salva uma nova Habilidade
    public function store(Request $request)
    {
        if ($request->filled('tipo_imagem') && !$request->filled('imagem_tipo')) {
            $request->merge([
                'imagem_tipo' => $request->tipo_imagem === 'upload' ? 'arquivo' : ($request->tipo_imagem === 'link' ? 'url' : $request->tipo_imagem),
            ]);
        }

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
            'imagem_tipo' => 'nullable|in:arquivo,url',
            'imagem_upload' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'imagem_link' => 'nullable|url',
        ]);

        // Processar imagem
        if ($request->filled('imagem_tipo')) {
            if ($request->imagem_tipo === 'arquivo' && $request->hasFile('imagem_upload')) {
                $data['imagem_valor'] = $request->file('imagem_upload')->store('habilidades', 'public');
                $data['imagem_tipo'] = 'arquivo';
            } elseif ($request->imagem_tipo === 'url' && $request->filled('imagem_link')) {
                $data['imagem_valor'] = $request->imagem_link;
                $data['imagem_tipo'] = 'url';
            }
        }

        // Adicionar user_id do usuário logado
        $user = session('user');
        if ($user) {
            $data['user_id'] = $user['id'];
        }

        Habilidade::create($data);

        return redirect()->route('biblioteca.lista', 'habilidade')->with('success', 'Habilidade criada com sucesso!');
    }

    // Exibe os detalhes de uma Habilidade
    public function show(Habilidade $habilidade)
    {
        $user = session('user');
        if (!$user) {
            return redirect()->route('login');
        }

        // Validar propriedade
        if ($habilidade->user_id !== $user['id']) {
            return abort(403, 'Acesso negado.');
        }

        return view('pagina de form show/habilidade/painel-form-show', compact('habilidade'));
    }

    // Formulário para editar uma Habilidade
    public function edit(Habilidade $habilidade)
    {
        $user = session('user');
        if (!$user) {
            return redirect()->route('login');
        }

        // Validar propriedade
        if ($habilidade->user_id !== $user['id']) {
            return abort(403, 'Acesso negado.');
        }

        return view('pagina de form edit/habilidade/painel-form-edit', compact('habilidade'));
    }

    // Atualiza a Habilidade
    public function update(Request $request, Habilidade $habilidade)
    {
        if ($request->filled('tipo_imagem') && !$request->filled('imagem_tipo')) {
            $request->merge([
                'imagem_tipo' => $request->tipo_imagem === 'upload' ? 'arquivo' : ($request->tipo_imagem === 'link' ? 'url' : $request->tipo_imagem),
            ]);
        }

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
            'imagem_tipo' => 'nullable|in:arquivo,url',
            'imagem_upload' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'imagem_link' => 'nullable|url',
        ]);
        
        // Processar imagem
        if ($request->filled('imagem_tipo')) {
            if ($request->imagem_tipo === 'arquivo' && $request->hasFile('imagem_upload')) {
                // Remove imagem anterior se era arquivo
                if ($habilidade->imagem_valor && $habilidade->imagem_tipo === 'arquivo') {
                    Storage::disk('public')->delete($habilidade->imagem_valor);
                }

                $data['imagem_valor'] = $request->file('imagem_upload')->store('habilidades', 'public');
                $data['imagem_tipo'] = 'arquivo';
            } elseif ($request->imagem_tipo === 'url' && $request->filled('imagem_link')) {
                // Remove imagem anterior se era arquivo
                if ($habilidade->imagem_valor && $habilidade->imagem_tipo === 'arquivo') {
                    Storage::disk('public')->delete($habilidade->imagem_valor);
                }

                $data['imagem_valor'] = $request->imagem_link;
                $data['imagem_tipo'] = 'url';
            }
        }

        // Validar sessão e propriedade
        $user = session('user');
        if (!$user) {
            return redirect()->route('login');
        }

        if ($habilidade->user_id !== $user['id']) {
            return abort(403, 'Acesso negado.');
        }

        $habilidade->update($data);

        return redirect()->route('biblioteca.show', ['tipo' => 'habilidade', 'id' => $habilidade->id])->with('success', 'Habilidade atualizada com sucesso!');
    }

    // Remove a Habilidade
    public function destroy(Habilidade $habilidade)
    {
        // Validar sessão e propriedade
        $user = session('user');
        if (!$user) {
            return redirect()->route('login');
        }

        if ($habilidade->user_id !== $user['id']) {
            return abort(403, 'Acesso negado.');
        }

        // Remove imagem do storage se existir (apenas se for arquivo)
        if ($habilidade->imagem_valor && $habilidade->imagem_tipo === 'arquivo') {
            Storage::disk('public')->delete($habilidade->imagem_valor);
        }

        $habilidade->delete();

        return redirect()->route('biblioteca.lista', 'habilidade')->with('success', 'Habilidade excluída!');
    }

}
