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

// Rota para exportar em pdf ou imagens
Route::get('/criaturas/{criatura}/pdf', [CriaturaController::class, 'exportarPDF'])->name('criaturas.exportar.pdf');
Route::get('/criaturas/{criatura}/imagem', [CriaturaController::class, 'exportarImagem'])->name('criaturas.exportar.imagem');
