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

Route::get('/', [HomeController::class, 'index'])->name('home');

// Recursos
Route::resource('criaturas', CriaturaController::class);
Route::resource('equipamentos', EquipamentoController::class);
Route::resource('players', PlayerController::class);
Route::resource('magias', MagiaController::class);
Route::resource('habilidades', HabilidadeController::class);
Route::resource('cenarios', CenarioController::class);

// Rota para exportar Seeder de criaturas
Route::get('/exportar-seeder', [ExportSeederController::class, 'exportar'])->name('criaturas.exportarSeeder');
Route::get('/importar-seeder', [SeederExecController::class, 'importarSeeder'])->name('importar.seeder');

// Rota para as iamgens
Route::get('/home', [SidebarDireitaController::class, 'carregar'])->name('home');

// Rotas para exportar PDF de entidades
Route::get('/criaturas/{criatura}/pdf', [CriaturaController::class, 'exportarPDF'])->name('criaturas.exportar.pdf');
Route::get('/players/{player}/pdf', [PlayerController::class, 'exportarPDF'])->name('players.exportar.pdf');
Route::get('/magias/{magia}/pdf', [MagiaController::class, 'exportarPDF'])->name('magias.exportar.pdf');
Route::get('/equipamentos/{equipamento}/pdf', [EquipamentoController::class, 'exportarPDF'])->name('equipamentos.exportar.pdf');
Route::get('/habilidades/{habilidade}/pdf', [HabilidadeController::class, 'exportarPDF'])->name('habilidades.exportar.pdf');
Route::get('/cenarios/{cenario}/pdf', [CenarioController::class, 'exportarPDF'])->name('cenarios.exportar.pdf');