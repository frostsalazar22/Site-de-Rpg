<?php

use Illuminate\Support\Facades\Route;

// Controllers de Entidades (pasta entidades/)
use App\Http\Controllers\entidades\CriaturaController;
use App\Http\Controllers\entidades\EquipamentoController;
use App\Http\Controllers\entidades\MagiaController;
use App\Http\Controllers\entidades\HabilidadeController;
use App\Http\Controllers\entidades\CenarioController;
use App\Http\Controllers\entidades\PersonagemController;

// Controllers Gerais
use App\Http\Controllers\ExportSeederController;
use App\Http\Controllers\SeederExecController;
use App\Http\Controllers\OpcoesController;
use App\Http\Controllers\PaginasInfoController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SimuladorController;
use App\Http\Controllers\PerfilController;
use App\Http\Controllers\BibliotecaController;
use App\Http\Controllers\FichaOfflineController;


// ========================================
// PÁGINAS DE INFORMAÇÃO (Landing Page)
// ========================================
Route::get('/', [PaginasInfoController::class, 'informacoes'])->name('informacoes');
Route::get('/info/autores', [PaginasInfoController::class, 'autores'])->name('info.autores');

// ========================================
// FICHA OFFLINE (Serviços)
// ========================================
Route::get('/ficha-offline', [FichaOfflineController::class, 'index'])->name('fichaoffline');
Route::post('/ficha-offline/export', [FichaOfflineController::class, 'export'])->name('fichaoffline.export');

// ========================================
// AUTENTICAÇÃO (Login/Registro/Logout)
// ========================================
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'handleLogin'])->name('login.submit');
Route::post('/register', [AuthController::class, 'handleRegister'])->name('register.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ========================================
// PÁGINAS INTERNAS (Menu Principal)
// ========================================
Route::get('/opcoes', [OpcoesController::class, 'index'])->name('opcoes');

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




// ========================================
// SIMULADOR
// ========================================
Route::get('/modosimulador', [SimuladorController::class, 'escolherModo'])->name('modosimulador');
Route::get('/simulador', [SimuladorController::class, 'simulador'])->name('simulador');
Route::get('/simulador/mestre', [SimuladorController::class, 'mestre'])->name('simulador.mestre');

// ========================================
// PERFIL DO USUÁRIO
// ========================================
Route::get('/perfil', [PerfilController::class, 'index'])->name('perfil');
Route::post('/perfil/atualizar', [PerfilController::class, 'update'])->name('perfil.update');

// ========================================
// RESOURCES (CRUD das Entidades)
// ========================================
Route::resource('criaturas', CriaturaController::class)->except(['show', 'create', 'edit']);
Route::resource('equipamentos', EquipamentoController::class)->except(['show', 'create', 'edit']);
Route::resource('magias', MagiaController::class)->except(['show', 'create', 'edit']);
Route::resource('habilidades', HabilidadeController::class)->except(['show', 'create', 'edit']);
Route::resource('cenarios', CenarioController::class)->except(['show', 'create', 'edit']);
Route::resource('personagens', PersonagemController::class)->except(['show', 'create', 'edit'])->parameters(['personagens' => 'personagem']);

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
