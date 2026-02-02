<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CriaturaController;
use App\Http\Controllers\EquipamentoController;
use App\Http\Controllers\MagiaController;
use App\Http\Controllers\HabilidadeController;
use App\Http\Controllers\CenarioController;
use App\Http\Controllers\PersonagemController;
use App\Http\Controllers\ExportSeederController;
use App\Http\Controllers\SeederExecController;
use App\Http\Controllers\PaginasController;
use App\Http\Controllers\SimuladorController;
use App\Http\Controllers\PerfilController;
use App\Http\Controllers\BibliotecaController;


// Página inicial = Informações
Route::get('/', [PaginasController::class, 'informacoes'])->name('informacoes');

// Página Opções
Route::get('/opcoes', [PaginasController::class, 'opcoes'])->name('opcoes');

// Biblioteca
Route::get('/biblioteca', [BibliotecaController::class, 'index'])->name('biblioteca.home');

// Rotas de Navegação da Biblioteca
Route::prefix('biblioteca')->name('biblioteca.')->group(function () {
    // Rotas específicas PRIMEIRO (evita captura indevida)
    Route::get('{tipo}/criar', [BibliotecaController::class, 'create'])->name('create');
    Route::get('{tipo}/lista', [BibliotecaController::class, 'lista'])->name('lista');
    Route::get('{tipo}/{id}/editar', [BibliotecaController::class, 'edit'])->name('edit');
    
    // Rotas genéricas POR ÚLTIMO
    Route::get('{tipo}/{id}', [BibliotecaController::class, 'show'])->name('show');
});




// Rotas do simulador
Route::get('/modosimulador', [SimuladorController::class, 'escolherModo'])->name('modosimulador');
Route::get('/simulador', [SimuladorController::class, 'simulador'])->name('simulador');
Route::get('/simulador/mestre', [SimuladorController::class, 'mestre'])->name('simulador.mestre');

// Rotas do perfil
Route::get('/perfil', [PerfilController::class, 'index'])->name('perfil');

// Resources dos Controllers (para store, update, destroy)
Route::resource('criaturas', CriaturaController::class)->except(['show', 'create', 'edit']);
Route::resource('equipamentos', EquipamentoController::class)->except(['show', 'create', 'edit']);
Route::resource('magias', MagiaController::class)->except(['show', 'create', 'edit']);
Route::resource('habilidades', HabilidadeController::class)->except(['show', 'create', 'edit']);
Route::resource('cenarios', CenarioController::class)->except(['show', 'create', 'edit']);
Route::resource('personagens', PersonagemController::class)->except(['show', 'create', 'edit']);

// Rotas de Backup/Histórico
Route::get('/historico/exportar', [ExportSeederController::class, 'exportar'])->name('historico.exportar');
Route::post('/historico/importar', [SeederExecController::class, 'importarSeeder'])->name('historico.importar');

// Rotas legadas (compatibilidade)
Route::post('/criatura/set-base', function (Illuminate\Http\Request $request) {
    session(['criatura_base' => $request->all()]);
    return response()->json(['status' => 'ok']);
});

Route::post('/criatura/clear-base', function () {
    session()->forget('criatura_base');
    return back();
});


// PDFs
Route::get('/criaturas/{criatura}/pdf', [CriaturaController::class, 'exportarPDF'])->name('criaturas.exportar.pdf');
Route::get('/personagens/{personagem}/pdf', [PersonagemController::class, 'exportarPDF'])->name('personagens.exportar.pdf');
Route::get('/magias/{magia}/pdf', [MagiaController::class, 'exportarPDF'])->name('magias.exportar.pdf');
Route::get('/equipamentos/{equipamento}/pdf', [EquipamentoController::class, 'exportarPDF'])->name('equipamentos.exportar.pdf');
Route::get('/habilidades/{habilidade}/pdf', [HabilidadeController::class, 'exportarPDF'])->name('habilidades.exportar.pdf');
Route::get('/cenarios/{cenario}/pdf', [CenarioController::class, 'exportarPDF'])->name('cenarios.exportar.pdf');
