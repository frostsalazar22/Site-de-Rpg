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

    // Página da ficha do simulador
    public function ficha()
    {
        $user = session('user');
        if (!$user) {
            return redirect()->route('login')->with('erro', 'Você precisa estar logado para acessar a ficha.');
        }

        // Dados de exemplo para a ficha (você pode buscar do banco de dados depois)
        $personagem = (object) [
            'avatar_url' => 'https://i.pinimg.com/736x/2b/8e/26/2b8e26f11887ff53dc7e91c41924a411.jpg',
            'nome' => 'Ashlynn',
            'raca' => 'Elfa',
            'classe' => 'Feiticeira',
            'nivel' => '11',
            'xp' => '12.068 / 15.000',
            'tendencia' => 'Neutra Boa',
            'antecedente' => 'Sábia',
            'forca' => '10',
            'forca_mod' => '+0',
            'destreza' => '14',
            'destreza_mod' => '+2',
            'constituicao' => '16',
            'constituicao_mod' => '+3',
            'inteligencia' => '12',
            'inteligencia_mod' => '+1',
            'sabedoria' => '15',
            'sabedoria_mod' => '+2',
            'carisma' => '18',
            'carisma_mod' => '+4',
            'ca' => '16',
            'iniciativa' => '+2',
            'deslocamento' => '9m',
            'hp_atual' => '68',
            'hp_maximo' => '74',
            'dados_vida' => '11d6',
            'pv_temporario' => '8',
            'proficiencia' => '+4',
            'percepcao' => '14',
            'tracos' => '',
            'anotacoes' => '',
            'pontos_feiticaria' => '6',
            'metamagia' => 'Potencializar / Distorcer'
        ];

        $pericias = [];
        $equipados = [];
        $inventario = [];
        $peso_total = '25.7';

        return view('pagina de simulador.includes.Ficha', compact('personagem', 'pericias', 'equipados', 'inventario', 'peso_total'));
    }
}
