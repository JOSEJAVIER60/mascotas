<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdoptanteController;
use App\Http\Controllers\RefugioController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'rol:admin'])->prefix('admin')->group(function () {
    Route::get('/solicitudes', [AdminController::class, 'solicitudes']);
    Route::get('/visita', [AdminController::class, 'visita']);
});

Route::middleware(['auth', 'rol:adoptante'])->prefix('adoptante')->group(function () {
    Route::get('/catalogo', [AdoptanteController::class, 'catalogo']);
    Route::get('/solicitud', [AdoptanteController::class, 'solicitud']);
});

Route::middleware(['auth', 'rol:refugio'])->prefix('refugio')->group(function () {
    Route::get('/mascotas', [RefugioController::class, 'mascotas']);
    Route::get('/registrar', [RefugioController::class, 'registrar']);
});


Route::redirect('/', '/login');
Route::redirect('/home', '/login')->name('home');
