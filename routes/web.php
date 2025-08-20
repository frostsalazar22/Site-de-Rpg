<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CriaturaController;
use App\Http\Controllers\EquipamentoController;
use App\Http\Controllers\PlayerController;
use App\Http\Controllers\MagiaController;
use App\Http\Controllers\HabilidadeController;
use App\Http\Controllers\CenarioController;
use App\Http\Controllers\ExportSeederController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\SeederExecController;
use App\Http\Controllers\SidebarDireitaController;
use App\Http\Controllers\PaginasController;
use App\Http\Controllers\SimuladorController;
use App\Http\Controllers\PerfilController;


// Página inicial = Informações
Route::get('/', [PaginasController::class, 'informacoes'])->name('informacoes');

// Página Opções
Route::get('/opcoes', [PaginasController::class, 'opcoes'])->name('opcoes');

// Biblioteca
Route::get('/biblioteca', [HomeController::class, 'index'])->name('biblioteca');

// Rota opcional para imagens
Route::get('/sidebar-imagens', [SidebarDireitaController::class, 'carregar'])->name('sidebar.imagens');



// Rotas do simulador
Route::get('/modosimulador', [SimuladorController::class, 'escolherModo'])->name('modosimulador');
Route::get('/simulador', [SimuladorController::class, 'simulador'])->name('simulador');

// Rotas do perfil
Route::get('/perfil', [PerfilController::class, 'index'])->name('perfil');



// Recursos principais
Route::resource('criaturas', CriaturaController::class);
Route::resource('equipamentos', EquipamentoController::class);
Route::resource('players', PlayerController::class);
Route::resource('magias', MagiaController::class);
Route::resource('habilidades', HabilidadeController::class);
Route::resource('cenarios', CenarioController::class);

// Seeder
Route::get('/exportar-seeder', [ExportSeederController::class, 'exportar'])->name('criaturas.exportarSeeder');
Route::get('/importar-seeder', [SeederExecController::class, 'importarSeeder'])->name('importar.seeder');

// PDFs
Route::get('/criaturas/{criatura}/pdf', [CriaturaController::class, 'exportarPDF'])->name('criaturas.exportar.pdf');
Route::get('/players/{player}/pdf', [PlayerController::class, 'exportarPDF'])->name('players.exportar.pdf');
Route::get('/magias/{magia}/pdf', [MagiaController::class, 'exportarPDF'])->name('magias.exportar.pdf');
Route::get('/equipamentos/{equipamento}/pdf', [EquipamentoController::class, 'exportarPDF'])->name('equipamentos.exportar.pdf');
Route::get('/habilidades/{habilidade}/pdf', [HabilidadeController::class, 'exportarPDF'])->name('habilidades.exportar.pdf');
Route::get('/cenarios/{cenario}/pdf', [CenarioController::class, 'exportarPDF'])->name('cenarios.exportar.pdf');
