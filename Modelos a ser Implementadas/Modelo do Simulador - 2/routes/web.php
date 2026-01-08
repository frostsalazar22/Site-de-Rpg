<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MapController;

// Página inicial
Route::get('/', [MapController::class, 'index']);

// Página da ficha
Route::get('/ficha', function () {
    return view('includes.ficha'); // resources/views/includes/ficha.blade.php
})->name('ficha');

// debug: retornar os dados do mapa em JSON
Route::get('/debug-map', [App\Http\Controllers\MapController::class, 'data']);
