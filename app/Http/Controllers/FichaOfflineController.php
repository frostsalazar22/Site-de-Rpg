<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class FichaOfflineController extends Controller
{
    /**
     * Exibe a página de criação de ficha offline
     */
    public function index()
    {
        return view('ficha-offline/index');
    }

    /**
     * Exporta a ficha offline em JSON
     * Reutiliza os campos de validação dos controllers correspondentes
     */
    public function export(Request $request)
    {
        try {
            // Validação inicial básica
            $request->validate([
                'nome' => 'required|string',
                'entityType' => 'required|in:criatura,equipamento,personagem,habilidade,magia,cenario'
            ]);

            $tipo = $request->input('entityType');
            $nome = $request->input('nome');
            
            // Obter todos os dados do request
            $dados = $request->except(['_token', 'entityType']);

            // Remover campos de imagem (se forem enviados) e somente entradas vazias (mas preservar '0')
            $camposImagem = ['imagem_tipo', 'imagem_arquivo', 'imagem_upload', 'imagem_link', 'imagem_url', 'tipo_imagem'];

            $dadosFiltrados = [];
            foreach ($dados as $chave => $valor) {
                // Pular campos de imagem
                if (in_array($chave, $camposImagem)) {
                    continue;
                }

                // Pular apenas campos realmente vazios (null ou string vazia). Não descartar '0'.
                if ($valor === null || $valor === '') {
                    continue;
                }

                $dadosFiltrados[$chave] = $valor;
            }

            // Garantir nome e metadados mínimos
            $dadosFiltrados['nome'] = $dadosFiltrados['nome'] ?? $nome;
            $dadosFiltrados['tipo_entidade'] = $tipo;
            $dadosFiltrados['exportado_em'] = now()->format('Y-m-d H:i:s');
            $dadosFiltrados['versao'] = '1.0';

            // Montar estrutura compatível com o importador da biblioteca
            $exportData = [
                'criaturas' => [],
                'equipamentos' => [],
                'personagens' => [],
                'cenarios' => [],
                'habilidades' => [],
                'magias' => []
            ];

            $map = [
                'criatura' => 'criaturas',
                'equipamento' => 'equipamentos',
                'personagem' => 'personagens',
                'cenario' => 'cenarios',
                'habilidade' => 'habilidades',
                'magia' => 'magias'
            ];

            $key = $map[$tipo] ?? null;
            if ($key) {
                $exportData[$key][] = $dadosFiltrados;
            } else {
                // Se por algum motivo o tipo não bater, colocar em 'criaturas' como fallback
                $exportData['criaturas'][] = $dadosFiltrados;
            }

            // Metadados de arquivo para facilitar debug/import
            $exportData['_meta'] = [
                'source' => 'ficha-offline',
                'generated_by' => 'FichaOfflineController',
                'generated_at' => now()->toDateTimeString(),
                'entity_type' => $tipo,
                'entity_count' => array_sum(array_map('count', [$exportData['criaturas'], $exportData['equipamentos'], $exportData['personagens'], $exportData['cenarios'], $exportData['habilidades'], $exportData['magias']]))
            ];

            // Gerar nome do arquivo (compatível com histórico de import/export)
            $nomeArquivo = 'historico-' . Str::slug($nome, '-') . '-' . date('Y-m-d-His') . '.json';

            // Log para debug
            Log::info('Histórico exportado offline: ' . $nomeArquivo, [
                'tipo' => $tipo,
                'colunas' => array_keys($dadosFiltrados),
                'col_count' => count($dadosFiltrados)
            ]);

            // Retornar como arquivo para download (JSON bonito, sem escapar unicode)
            $json = json_encode($exportData, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

            return Response::make($json, 200, [
                'Content-Type' => 'application/json; charset=utf-8',
                'Content-Disposition' => "attachment; filename=\"$nomeArquivo\""
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::warning('Erro de validação na exportação offline', $e->errors());
            
            return response()->json([
                'sucesso' => false,
                'mensagem' => 'Erro de validação dos dados',
                'erros' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Erro ao exportar ficha offline: ' . $e->getMessage());
            
            return response()->json([
                'sucesso' => false,
                'mensagem' => 'Erro ao exportar a ficha: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Retorna as regras de validação conforme tipo de entidade
     * Reutilizando as mesmas regras dos controllers
     */
    private function getValidacoesPorTipo($tipo)
    {
        switch ($tipo) {
            case 'criatura':
                return [
                    'imagem_tipo' => 'nullable|in:arquivo,url',
                    'imagem_arquivo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
                    'imagem_url' => 'nullable|url',
                    'nome' => 'required|string|max:255',
                    'tipo' => 'nullable|string|max:255',
                    'subtipo' => 'nullable|string|max:255',
                    'alinhamento' => 'nullable|string|max:255',
                    'classe_desafio' => 'nullable|string|max:255',
                    'categoria_perigo' => 'nullable|string|max:255',
                    'tamanho' => 'nullable|string|max:255',
                    'velocidade' => 'nullable|string|max:255',
                    'peso_altura' => 'nullable|string|max:255',
                    'aparencia' => 'nullable|string',
                    'presenca_ambiental' => 'nullable|string',
                    'localizacao_preferida' => 'nullable|string|max:255',
                    'for' => 'nullable|integer',
                    'des' => 'nullable|integer',
                    'con' => 'nullable|integer',
                    'int' => 'nullable|integer',
                    'sab' => 'nullable|integer',
                    'car' => 'nullable|integer',
                    'iniciativa' => 'nullable|string|max:255',
                    'sentidos' => 'nullable|string',
                    'percepcao_passiva' => 'nullable|string|max:255',
                    'idiomas' => 'nullable|string|max:255',
                    'forma_comunicacao' => 'nullable|string',
                    'resistencias' => 'nullable|string',
                    'imunidades' => 'nullable|string',
                    'vulnerabilidades' => 'nullable|string',
                    'testes_resistencia' => 'nullable|string|max:255',
                    'pericias' => 'nullable|string',
                    'origem' => 'nullable|string',
                    'motivacoes' => 'nullable|string',
                    'habito_social' => 'nullable|string',
                    'impacto_mundo' => 'nullable|string',
                    'ataques_comuns' => 'nullable|string',
                    'acoes_especiais' => 'nullable|string',
                    'acoes_lendarias' => 'nullable|string',
                    'tesouro' => 'nullable|string',
                    'conhecimento_obtido' => 'nullable|string',
                    'beneficios_temporarios' => 'nullable|string',
                    'notas_opcionais' => 'nullable|string',
                    'evolucao' => 'nullable|string',
                    'impacto_ambiente' => 'nullable|string',
                ];

            case 'equipamento':
                return [
                    'tipo_imagem' => 'nullable|in:upload,link',
                    'imagem_upload' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
                    'imagem_link' => 'nullable|url',
                    'nome' => 'required|string|max:255',
                    'categoria' => 'nullable|string|max:255',
                    'tipo_uso' => 'nullable|string|max:255',
                    'classe_necessaria' => 'nullable|string|max:255',
                    'raridade' => 'nullable|string|max:255',
                    'nivel_recomendado' => 'nullable|integer',
                    'tier_campanha' => 'nullable|string|max:255',
                    'requisitos' => 'nullable|string',
                    'bonus' => 'nullable|string',
                    'condicao_bonus' => 'nullable|string',
                    'limite_bonus' => 'nullable|string',
                    'peso' => 'nullable|numeric',
                    'estado_item' => 'nullable|string|max:255',
                    'durabilidade_max' => 'nullable|integer',
                    'durabilidade_atual' => 'nullable|integer',
                    'consequencia_quebra' => 'nullable|string',
                    'habilidades_passivas' => 'nullable|string',
                    'habilidades_ativas' => 'nullable|string',
                    'custo_ativacao' => 'nullable|string',
                    'recarga' => 'nullable|string',
                    'acao_combate' => 'nullable|string',
                    'afinidade_elemental' => 'nullable|string|max:255',
                    'encantamentos' => 'nullable|string',
                    'efeitos_colaterais' => 'nullable|string',
                    'atencao_indesejada' => 'nullable|string',
                    'preco_narrativo' => 'nullable|string',
                    'escolha_portador' => 'nullable|string|max:255',
                    'reacao_emocional' => 'nullable|string',
                    'progressao' => 'nullable|string',
                    'historia' => 'nullable|string',
                    'local_origem' => 'nullable|string|max:255',
                    'curiosidades' => 'nullable|string',
                    'conexoes' => 'nullable|string',
                    'preco' => 'nullable|numeric',
                    'restricao_uso' => 'nullable|string',
                    'evolucoes' => 'nullable|string',
                ];

            case 'personagem':
                return [
                    'tipo_imagem' => 'nullable|in:upload,link',
                    'imagem_upload' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
                    'imagem_link' => 'nullable|url',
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
                    'equipamentos_basicos' => 'nullable|string',
                    'itens_utilizaveis' => 'nullable|string',
                    'itens_chave' => 'nullable|string',
                    'itens_maldicao' => 'nullable|string',
                    'moedas' => 'nullable|string',
                    'peso_carga' => 'nullable|string',
                    'recursos' => 'nullable|string',
                    'acao_principal' => 'nullable|string',
                    'acao_bonus' => 'nullable|string',
                    'reacao' => 'nullable|string',
                    'ataques_magias' => 'nullable|string',
                    'tipos_dano' => 'nullable|string',
                    'resistencias' => 'nullable|string',
                    'fraquezas' => 'nullable|string',
                    'testes_resistencia' => 'nullable|string',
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
                    'background' => 'nullable|string',
                    'eventos_marcantes' => 'nullable|string',
                    'conexoes' => 'nullable|string',
                    'segredos' => 'nullable|string',
                    'frases_efeito' => 'nullable|string',
                ];

            case 'habilidade':
                return [
                    'tipo_imagem' => 'nullable|in:upload,link',
                    'imagem_upload' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
                    'imagem_link' => 'nullable|url',
                    'nome' => 'required|string|max:255',
                    'tipo' => 'nullable|string|max:255',
                    'subtipo' => 'nullable|string|max:255',
                    'alinhamento' => 'nullable|string|max:255',
                    'classe_desafio' => 'nullable|string|max:255',
                    'categoria_perigo' => 'nullable|string|max:255',
                    'tamanho' => 'nullable|string|max:255',
                    'velocidade' => 'nullable|string|max:255',
                    'peso_altura' => 'nullable|string|max:255',
                    'aparencia' => 'nullable|string',
                    'presenca_ambiental' => 'nullable|string',
                    'localizacao_preferida' => 'nullable|string|max:255',
                    'for' => 'nullable|integer',
                    'des' => 'nullable|integer',
                    'con' => 'nullable|integer',
                    'int' => 'nullable|integer',
                    'sab' => 'nullable|integer',
                    'car' => 'nullable|integer',
                    'iniciativa' => 'nullable|string|max:255',
                    'sentidos' => 'nullable|string',
                    'percepcao_passiva' => 'nullable|string|max:255',
                    'idiomas' => 'nullable|string|max:255',
                    'forma_comunicacao' => 'nullable|string',
                    'resistencias' => 'nullable|string',
                    'imunidades' => 'nullable|string',
                    'vulnerabilidades' => 'nullable|string',
                    'testes_resistencia' => 'nullable|string|max:255',
                    'pericias' => 'nullable|string',
                    'origem' => 'nullable|string',
                    'motivacoes' => 'nullable|string',
                    'habito_social' => 'nullable|string',
                    'impacto_mundo' => 'nullable|string',
                    'ataques_comuns' => 'nullable|string',
                    'acoes_especiais' => 'nullable|string',
                    'acoes_lendarias' => 'nullable|string',
                    'tesouro' => 'nullable|string',
                    'conhecimento_obtido' => 'nullable|string',
                    'beneficios_temporarios' => 'nullable|string',
                    'notas_opcionais' => 'nullable|string',
                    'evolucao' => 'nullable|string',
                    'impacto_ambiente' => 'nullable|string',
                ];

            case 'magia':
                return [
                    'tipo_imagem' => 'nullable|in:upload,link',
                    'imagem_upload' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
                    'imagem_link' => 'nullable|url',
                    'nome' => 'required|string|max:255',
                    'escola' => 'nullable|string|max:255',
                    'nivel' => 'nullable|integer|min:0|max:9',
                    'classe_usuario' => 'nullable|string|max:255',
                    'origem_magia' => 'nullable|string|max:255',
                    'escala_magia' => 'nullable|string|max:255',
                    'acao_conjuracao' => 'nullable|string|max:255',
                    'custo_conjuracao' => 'nullable|string|max:255',
                    'ritual' => 'nullable|boolean',
                    'verbal' => 'nullable|string|max:3',
                    'somatico' => 'nullable|string|max:3',
                    'material' => 'nullable|string',
                    'alvo' => 'nullable|string|max:255',
                    'area_efeito' => 'nullable|string|max:255',
                    'duracao' => 'nullable|string|max:255',
                    'tipo_efeito' => 'nullable|string|max:255',
                    'efeito_principal' => 'nullable|string',
                    'resistencia' => 'nullable|string',
                    'limites_uso' => 'nullable|string',
                    'interrupcoes' => 'nullable|string',
                    'falha_critica' => 'nullable|string',
                    'custo_narrativo' => 'nullable|string',
                    'rastro_magico' => 'nullable|string',
                    'aprimoramento' => 'nullable|string',
                    'vinculo' => 'nullable|string',
                    'variacoes_regionais' => 'nullable|string',
                ];

            case 'cenario':
                return [
                    'tipo_imagem' => 'nullable|in:upload,link',
                    'imagem_upload' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
                    'imagem_link' => 'nullable|url',
                    'nome' => 'nullable|string|max:255',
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
                ];

            default:
                return ['nome' => 'required|string'];
        }
    }
}
