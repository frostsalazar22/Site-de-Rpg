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
             * Inicialmente vazio: entidades devem ser adicionadas pelo painel de fichas
             */
            $totems = [];

            return view('rpg', [
                'gridSize' => $gridSize,
                'totems'   => $totems,
            ]);
        }
    }
