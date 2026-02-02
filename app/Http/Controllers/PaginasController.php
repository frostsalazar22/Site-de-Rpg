<?php

namespace App\Http\Controllers;

class PaginasController extends Controller
{
    public function informacoes()
    {
        return view('pagina de info/index');
    }

    public function opcoes()
    {
        return view('pagina de opcoes/index');
    }
}
