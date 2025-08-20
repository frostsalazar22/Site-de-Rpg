<?php

namespace App\Http\Controllers;

class PaginasController extends Controller
{
    public function informacoes()
    {
        return view('informacoes');
    }

    public function opcoes()
    {
        return view('opcoes');
    }
}
