<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SimuladorController extends Controller
{
    // Página inicial para escolher o modo
    public function escolherModo()
    {
        $user = session('user');
        if (!$user) {
            return redirect()->route('login')->with('erro', 'Você precisa estar logado para acessar o simulador.');
        }

        return view('pagina de modosimulador.index');
    }

    // Página do simulador com validação
    public function simulador(Request $request)
    {
        $user = session('user');
        if (!$user) {
            return redirect()->route('login')->with('erro', 'Você precisa estar logado para acessar o simulador.');
        }

        $modo = strtolower($request->query('modo', ''));
        $role = strtolower($request->query('role', ''));

        // Validação do modo
        if (!$modo || !in_array($modo, ['solo', 'grupo', 'mestre'])) {
            return redirect()->route('modosimulador')->with('erro', 'Escolha um modo válido.');
        }

        // Se for grupo, exige cargo
        if ($modo === 'grupo' && !$role) {
            return redirect()->route('modosimulador')->with('erro', 'Escolha um cargo.');
        }

        // Configurar dados do mapa
        $gridSize = 50;
        $totems = [
            [
                'id' => 1,
                'name' => 'Player 1',
                'type' => 'player',
                'border' => '#00ffff',
                'image' => 'player1.jpg',
                'x' => 5,
                'y' => 15,
                'movable' => true,
            ],
            [
                'id' => 2,
                'name' => 'Player 2',
                'type' => 'player',
                'border' => '#00ff00',
                'image' => 'player2.jpg',
                'x' => 8,
                'y' => 15,
                'movable' => true,
            ],
            [
                'id' => 3,
                'name' => 'Inimigo',
                'type' => 'enemy',
                'border' => '#ff0000',
                'image' => 'enemy.jpg',
                'x' => 10,
                'y' => 3,
                'movable' => true,
            ],
        ];

        // Passa os dados para a view do simulador
        return view('pagina de simulador.index', compact('modo', 'role', 'gridSize', 'totems'));
    }

    // Rota direta para modo mestre
    public function mestre()
    {
        return $this->simulador(new Request(['modo' => 'mestre']));
    }
}
