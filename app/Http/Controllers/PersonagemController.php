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
