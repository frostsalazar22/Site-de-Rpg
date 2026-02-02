<?php

namespace App\Http\Controllers;

    use Illuminate\View\View;

    class MapController extends Controller
    {
        /**
         * Exibe o mapa RPG
         */
        public function index(): View
        {
            /**
             * Tamanho da célula do grid (px)
             * Usado diretamente no CSS via Blade
             */
            $gridSize = 50;

            /**
             * Totens do mapa
             * x e y começam em 1 (grid-based, não pixel)
             */
            $totems = [
                [
                    'id' => 1,
                    'name' => 'Player 1',
                    'type' => 'player',
                    'border' => '#00ffff',
                    'image' => 'player1.jpg',
                    'x' => 5,
                    'y' => 15,
                    'movable' => true, // explícito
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
                    'movable' => true, // pode travar depois se quiser
                ],
            ];

            return view('rpg', [
                'gridSize' => $gridSize,
                'totems'   => $totems,
            ]);
        }
    }
