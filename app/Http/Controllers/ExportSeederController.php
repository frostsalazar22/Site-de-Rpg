<?php

namespace App\Http\Controllers;

use App\Models\Criatura;
use App\Models\Equipamento;
use App\Models\Personagem;
use App\Models\Cenario;
use App\Models\Habilidade;
use App\Models\Magia;
use Illuminate\Support\Facades\Response;

class ExportSeederController extends Controller
{
    public function exportar()
    {
        $dados = [
            'criaturas' => Criatura::all(),
            'equipamentos' => Equipamento::all(),
            'personagens' => Personagem::all(),
            'cenarios' => Cenario::all(),
            'habilidades' => Habilidade::all(),
            'magias' => Magia::all(),
            'exportado_em' => now()->format('Y-m-d H:i:s'),
            'versao' => '1.0'
        ];

        $nomeArquivo = 'rpg-biblioteca-backup-' . date('Y-m-d-His') . '.json';

        return Response::json($dados)
            ->header('Content-Disposition', "attachment; filename=\"$nomeArquivo\"");
    }
}
