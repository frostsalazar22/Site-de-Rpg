<?php

namespace App\Http\Controllers;

use App\Models\Criatura;
use App\Models\Equipamento;
use App\Models\Personagem;
use App\Models\Cenario;
use App\Models\Habilidade;
use App\Models\Magia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SeederExecController extends Controller
{
    /**
     * Importar arquivo JSON com dados
     * Suporta dois formatos:
     * 1. Backup completo: { criaturas: [...], equipamentos: [...], ... }
     * 2. Ficha individual: { nome: "...", tipo_entidade: "criatura", ... }
     */
    public function importarSeeder(Request $request)
    {
        // Validar sessão
        $user = session('user');
        if (!$user) {
            return response()->json([
                'sucesso' => false,
                'mensagem' => 'Usuário não autenticado'
            ], 401);
        }

        $userId = $user['id'];

        try {
            // Validar arquivo
            $request->validate([
                'arquivo' => 'required|file|mimes:json|max:50000' // máximo 50MB
            ]);

            // Ler arquivo
            $arquivo = $request->file('arquivo');
            $conteudo = file_get_contents($arquivo->getRealPath());
            $dados = json_decode($conteudo, true);

            if (!$dados) {
                return response()->json([
                    'sucesso' => false,
                    'mensagem' => 'Arquivo JSON inválido ou mal formatado'
                ], 400);
            }

            $contagem = 0;

            // FORMATO 2: Ficha individual (exportada pela ficha-offline)
            // Detecta se é uma ficha individual pelo campo 'tipo_entidade' ou 'entityType'
            if (isset($dados['tipo_entidade']) || isset($dados['entityType'])) {
                $tipoEntidade = $dados['tipo_entidade'] ?? $dados['entityType'] ?? null;
                
                if (!$tipoEntidade) {
                    return response()->json([
                        'sucesso' => false,
                        'mensagem' => 'Tipo de entidade não especificado no arquivo'
                    ], 400);
                }

                // Preparar dados da entidade
                $entityData = $this->prepararDadosEntidade($dados, $tipoEntidade, $userId);
                
                // Criar a entidade no banco
                $contagem = $this->criarEntidade($tipoEntidade, $entityData);
                
                if ($contagem > 0) {
                    return response()->json([
                        'sucesso' => true,
                        'mensagem' => "Ficha '{$dados['nome']}' importada com sucesso!"
                    ]);
                } else {
                    return response()->json([
                        'sucesso' => false,
                        'mensagem' => "Tipo de entidade '$tipoEntidade' não reconhecido"
                    ], 400);
                }
            }

            // FORMATO 1: Backup completo (exportado pela biblioteca)
            if (isset($dados['criaturas'])) {
                foreach ($dados['criaturas'] as $item) {
                    $item['user_id'] = $userId;
                    unset($item['id'], $item['created_at'], $item['updated_at']);
                    Criatura::create($item);
                    $contagem++;
                }
            }

            if (isset($dados['equipamentos'])) {
                foreach ($dados['equipamentos'] as $item) {
                    $item['user_id'] = $userId;
                    unset($item['id'], $item['created_at'], $item['updated_at']);
                    Equipamento::create($item);
                    $contagem++;
                }
            }

            if (isset($dados['personagens'])) {
                foreach ($dados['personagens'] as $item) {
                    $item['user_id'] = $userId;
                    unset($item['id'], $item['created_at'], $item['updated_at']);
                    Personagem::create($item);
                    $contagem++;
                }
            }

            if (isset($dados['cenarios'])) {
                foreach ($dados['cenarios'] as $item) {
                    $item['user_id'] = $userId;
                    unset($item['id'], $item['created_at'], $item['updated_at']);
                    Cenario::create($item);
                    $contagem++;
                }
            }

            if (isset($dados['habilidades'])) {
                foreach ($dados['habilidades'] as $item) {
                    $item['user_id'] = $userId;
                    unset($item['id'], $item['created_at'], $item['updated_at']);
                    Habilidade::create($item);
                    $contagem++;
                }
            }

            if (isset($dados['magias'])) {
                foreach ($dados['magias'] as $item) {
                    $item['user_id'] = $userId;
                    unset($item['id'], $item['created_at'], $item['updated_at']);
                    Magia::create($item);
                    $contagem++;
                }
            }

            if ($contagem === 0) {
                return response()->json([
                    'sucesso' => false,
                    'mensagem' => 'Nenhum item encontrado no arquivo para importar'
                ], 400);
            }

            return response()->json([
                'sucesso' => true,
                'mensagem' => "Importado com sucesso! $contagem itens adicionados."
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'sucesso' => false,
                'mensagem' => 'Erro ao importar: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Prepara os dados da entidade para inserção no banco
     */
    private function prepararDadosEntidade(array $dados, string $tipo, int $userId): array
    {
        // Campos a remover (metadados do JSON)
        $camposRemover = [
            'tipo_entidade', 'entityType', 'exportado_em', 'versao', 
            'criado_por', 'id', 'created_at', 'updated_at',
            'elementos', 'tags', 'efeitos', 'fragilidades', 'aparencia_cor'
        ];

        $entityData = [];
        
        foreach ($dados as $key => $value) {
            // Pular campos de metadados
            if (in_array($key, $camposRemover)) {
                continue;
            }
            
            // Converter arrays para string JSON se necessário
            if (is_array($value)) {
                $value = json_encode($value, JSON_UNESCAPED_UNICODE);
            }
            
            $entityData[$key] = $value;
        }

        // Adicionar user_id
        $entityData['user_id'] = $userId;

        // Mapear campos específicos baseado no tipo
        switch ($tipo) {
            case 'criatura':
                // Garantir campo 'nome' existe
                if (!isset($entityData['nome']) && isset($dados['nome'])) {
                    $entityData['nome'] = $dados['nome'];
                }
                // Mapear 'aparencia' se veio como string
                if (isset($dados['aparencia']) && is_string($dados['aparencia'])) {
                    $entityData['aparencia'] = $dados['aparencia'];
                }
                break;
                
            case 'equipamento':
                // Mapear campos específicos
                break;
                
            case 'personagem':
                // Mapear campos específicos
                break;
                
            case 'magia':
                // Mapear campos específicos
                break;
                
            case 'habilidade':
                // Mapear campos específicos
                break;
                
            case 'cenario':
                // Mapear campos específicos
                break;
        }

        return $entityData;
    }

    /**
     * Cria a entidade no banco de dados
     */
    private function criarEntidade(string $tipo, array $dados): int
    {
        switch ($tipo) {
            case 'criatura':
                Criatura::create($dados);
                return 1;
                
            case 'equipamento':
                Equipamento::create($dados);
                return 1;
                
            case 'personagem':
                Personagem::create($dados);
                return 1;
                
            case 'magia':
                Magia::create($dados);
                return 1;
                
            case 'habilidade':
                Habilidade::create($dados);
                return 1;
                
            case 'cenario':
                Cenario::create($dados);
                return 1;
                
            default:
                return 0;
        }
    }
}
