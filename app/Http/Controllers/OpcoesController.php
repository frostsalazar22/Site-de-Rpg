<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OpcoesController extends Controller
{
    /**
     * Página de opções do sistema (Menu Principal)
     */
    public function index()
    {
        return view('pagina de opcoes/index');
    }
}


