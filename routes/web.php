<?php

use App\Http\Controllers\ClienteController;
use App\Http\Controllers\VehiculoController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome');
})->name('home');

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth'])->name('dashboard');

require __DIR__.'/settings.php';

// Rutas de los CRUDs protegidas o públicas (según tu configuración, aquí las dejamos normales)
Route::resource('clientes', ClienteController::class);
Route::resource('vehiculos', VehiculoController::class);
