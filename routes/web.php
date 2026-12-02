<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdoptanteController;
use App\Http\Controllers\RefugioController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');
Route::redirect('/home', '/login')->name('home');


Route::get('dashboard', function () {
    /** @var \App\Models\User $user */
    $user = Auth::user();

    return match ($user->rol) {
        'admin'     => redirect()->route('admin.solicitudes'),
        'adoptante' => redirect()->route('adoptante.catalogo'),
        'refugio'   => redirect()->route('refugio.mascotas'),
        default     => redirect('/login'),
    };
})->middleware('auth')->name('dashboard');


Route::middleware(['auth', 'rol:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/solicitudes', [AdminController::class, 'solicitudes'])->name('solicitudes');
    Route::post('/solicitudes/{solicitud}/aprobar', [AdminController::class, 'aprobar'])->name('aprobar');
    Route::post('/solicitudes/{solicitud}/rechazar', [AdminController::class, 'rechazar'])->name('rechazar');
    Route::get('/visita', [AdminController::class, 'visita'])->name('visita');
    Route::post('/visita', [AdminController::class, 'guardarVisita'])->name('guardarVisita');
});


Route::middleware(['auth', 'rol:adoptante'])->prefix('adoptante')->name('adoptante.')->group(function () {
    Route::get('/catalogo', [AdoptanteController::class, 'catalogo'])->name('catalogo');
    Route::get('/solicitud', [AdoptanteController::class, 'solicitud'])->name('solicitud');
    Route::post('/solicitud', [AdoptanteController::class, 'guardarSolicitud'])->name('guardarSolicitud');
    Route::get('/mis-solicitudes', [AdoptanteController::class, 'misSolicitudes'])->name('misSolicitudes');
});


Route::middleware(['auth', 'rol:refugio'])->prefix('refugio')->name('refugio.')->group(function () {
    Route::get('/mascotas', [RefugioController::class, 'mascotas'])->name('mascotas');
    Route::get('/registrar', [RefugioController::class, 'registrar'])->name('registrar');
    Route::post('/registrar', [RefugioController::class, 'guardar'])->name('guardar');
    Route::post('/mascotas/{mascota}/eliminar', [RefugioController::class, 'eliminar'])->name('eliminar');
});



require __DIR__.'/settings.php';
