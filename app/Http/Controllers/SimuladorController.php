<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SimuladorController extends Controller
{
    // Página inicial para escolher o modo
    public function escolherModo()
    {
        return view('modosimulador');
    }

    // Página do simulador com validação
    public function simulador(Request $request)
    {
        $modo = strtolower($request->query('modo', ''));
        $role = strtolower($request->query('role', ''));

        // Validação do modo
        if (!$modo || !in_array($modo, ['solo', 'grupo'])) {
            return redirect()->route('modosimulador')->with('erro', 'Escolha um modo válido.');
        }

        // Se for grupo, exige cargo
        if ($modo === 'grupo' && !$role) {
            return redirect()->route('modosimulador')->with('erro', 'Escolha um cargo.');
        }

        // Passa os dados para a view do simulador
        return view('simulador', compact('modo', 'role'));
    }
}
