<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PaginasInfoController extends Controller
{
    /**
     * Página principal de informações (Landing Page)
     */
    public function informacoes()
    {
        return view('pagina de info/index');
    }

    /**
     * Página sobre os autores do projeto
     */
    public function autores()
    {
        return view('pagina de info/autores');
    }
}
