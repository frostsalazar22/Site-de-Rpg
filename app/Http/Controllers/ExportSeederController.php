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
        // Validar sessão
        $user = session('user');
        if (!$user) {
            return redirect()->route('login');
        }

        $userId = $user['id'];

        $dados = [
            'criaturas' => Criatura::where('user_id', $userId)->get(),
            'equipamentos' => Equipamento::where('user_id', $userId)->get(),
            'personagens' => Personagem::where('user_id', $userId)->get(),
            'cenarios' => Cenario::where('user_id', $userId)->get(),
            'habilidades' => Habilidade::where('user_id', $userId)->get(),
            'magias' => Magia::where('user_id', $userId)->get(),
            'exportado_em' => now()->format('Y-m-d H:i:s'),
            'versao' => '1.0'
        ];

        $nomeArquivo = 'rpg-biblioteca-backup-' . date('Y-m-d-His') . '.json';

        return Response::json($dados)
            ->header('Content-Disposition', "attachment; filename=\"$nomeArquivo\"");
    }
}
