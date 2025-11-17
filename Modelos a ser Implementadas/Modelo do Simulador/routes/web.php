<?php

use Illuminate\Support\Facades\Route;

// Página inicial
Route::get('/', function () {
    return view('rpg'); // resources/views/rpg.blade.php
});

// Página da ficha
Route::get('/ficha', function () {
    return view('includes.ficha'); // resources/views/includes/ficha.blade.php
})->name('ficha');
