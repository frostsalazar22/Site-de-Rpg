<?php

namespace App\Http\Controllers\entidades;

use App\Http\Controllers\Controller;
use App\Models\Magia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MagiaController extends Controller
{
    // Lista todas as magias DO USUÁRIO LOGADO
    public function index()
    {
        $user = session('user');
        if (!$user) {
            return redirect()->route('login');
        }

        $entidades = Magia::where('user_id', $user['id'])->get();
        return view('pagina de form list/magia/painel-form-list', compact('entidades'));
    }

    // Formulário de criação
    public function create()
    {
        $user = session('user');
        if (!$user) {
            return redirect()->route('login');
        }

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
            'imagem_tipo' => 'nullable|in:arquivo,url',
            'imagem_arquivo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'imagem_url' => 'nullable|url',
        ]);

        // Processar imagem
        if ($request->filled('imagem_tipo')) {
            if ($request->imagem_tipo === 'arquivo' && $request->hasFile('imagem_arquivo')) {
                $data['imagem_valor'] = $request->file('imagem_arquivo')->store('magias', 'public');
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

        Magia::create($data);

        return redirect()->route('biblioteca.lista', 'magia')->with('success', 'Magia criada com sucesso!');
    }

    // Exibe os detalhes de uma Magia
    public function show(Magia $Magia)
    {
        $user = session('user');
        if (!$user) {
            return redirect()->route('login');
        }

        // Validar propriedade
        if ($Magia->user_id !== $user['id']) {
            abort(404, "Magia não encontrada");
        }

        return view('pagina de form show/magia/painel-form-show', compact('Magia'));
    }

    // Formulário para editar uma Magia
    public function edit(Magia $Magia)
    {
        $user = session('user');
        if (!$user) {
            return redirect()->route('login');
        }

        // Validar propriedade
        if ($Magia->user_id !== $user['id']) {
            abort(404, "Magia não encontrada");
        }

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

        // Validar sessão e propriedade
        $user = session('user');
        if (!$user) {
            return redirect()->route('login');
        }

        if ($Magia->user_id !== $user['id']) {
            abort(404, "Magia não encontrada");
        }

        $Magia->update($data);

        return redirect()->route('biblioteca.show', ['tipo' => 'magia', 'id' => $Magia->id])->with('success', 'Magia atualizada com sucesso!');
    }

    // Remove a Magia
    public function destroy(Magia $Magia)
    {
        $user = session('user');
        if (!$user) {
            return redirect()->route('login');
        }

        // Validar propriedade
        if ($Magia->user_id !== $user['id']) {
            abort(404, "Magia não encontrada");
        }

        // Remove imagem do storage se existir (apenas se for arquivo)
        if ($Magia->imagem_valor && $Magia->imagem_tipo === 'arquivo') {
            Storage::disk('public')->delete($Magia->imagem_valor);
        }

        $Magia->delete();

        return redirect()->route('biblioteca.lista', 'magia')->with('success', 'Magia excluída!');
    }

    // exportarPDF comentado - requer dependência Barryvdh/DomPDF
    // public function exportarPDF(Magia $Magia)
    // {
    //     $pdf = Pdf::loadView('magias.show-pdf', compact('Magia'));
    //     return $pdf->download('ficha_' . $Magia->nome . '.pdf');
    // }

}
