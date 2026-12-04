<?php

use App\Http\Controllers\InicioController;
use App\Http\Controllers\PratoController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoriaController;

Route::get('/', [InicioController::class, 'index'])
    ->name('inicio');

Route::get('/pratos', [PratoController::class, 'index'])
    ->name('pratos.index');

Route::get('/pratos/{prato}', [PratoController::class, 'show'])
    ->whereNumber('prato')
    ->name('pratos.show');

Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});

Route::get('/categorias/{categoria:slug}', [CategoriaController::class, 'show'])
    ->name('categorias.show');