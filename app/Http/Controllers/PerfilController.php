<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PerfilController extends Controller
{
    public function index()
    {
        // Aqui carregamos a view do perfil
        return view('pagina de perfil.index');
    }
}
