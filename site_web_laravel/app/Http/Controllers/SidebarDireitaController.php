<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;

class SidebarDireitaController extends Controller
{
    public function carregar()
    {
        $categorias = ['criaturas', 'equipamentos', 'players', 'magias', 'cenarios', 'habilidades'];

        $imagens = [];

        foreach ($categorias as $categoria) {
            $arquivos = Storage::disk('public')->files($categoria);

            $listaFiltrada = collect($arquivos)
                ->filter(fn($arquivo) => preg_match('/\.(png|jpe?g|gif|webp)$/i', $arquivo))
                ->map(fn($arquivo) => [
                    'path' => asset('storage/' . $arquivo),
                    'nome' => basename($arquivo)
                ]);

            if ($listaFiltrada->isNotEmpty()) {
                $imagens[$categoria] = $listaFiltrada;
            }
        }

        return view('biblioteca', compact('imagens'));
    }
}
