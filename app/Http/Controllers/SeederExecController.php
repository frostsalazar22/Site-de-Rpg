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
     */
    public function importarSeeder(Request $request)
    {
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

            // Validar estrutura
            $camposObrigatorios = ['criaturas', 'equipamentos', 'personagens', 'cenarios', 'habilidades', 'magias'];
            foreach ($camposObrigatorios as $campo) {
                if (!isset($dados[$campo])) {
                    return response()->json([
                        'sucesso' => false,
                        'mensagem' => "Arquivo não contém dados de '$campo'"
                    ], 400);
                }
            }

            // Importar dados
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');

            Criatura::truncate();
            Equipamento::truncate();
            Personagem::truncate();
            Cenario::truncate();
            Habilidade::truncate();
            Magia::truncate();

            // Inserir dados
            foreach ($dados['criaturas'] as $item) {
                Criatura::create($item);
            }

            foreach ($dados['equipamentos'] as $item) {
                Equipamento::create($item);
            }

            foreach ($dados['personagens'] as $item) {
                Personagem::create($item);
            }

            foreach ($dados['cenarios'] as $item) {
                Cenario::create($item);
            }

            foreach ($dados['habilidades'] as $item) {
                Habilidade::create($item);
            }

            foreach ($dados['magias'] as $item) {
                Magia::create($item);
            }

            DB::statement('SET FOREIGN_KEY_CHECKS=1;');

            return response()->json([
                'sucesso' => true,
                'mensagem' => 'Histórico importado com sucesso!'
            ]);

        } catch (\Exception $e) {
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');

            return response()->json([
                'sucesso' => false,
                'mensagem' => 'Erro ao importar: ' . $e->getMessage()
            ], 500);
        }
    }
}
