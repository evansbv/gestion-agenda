<?php

use App\Http\Controllers\AmigoController;
use App\Http\Controllers\EventoController;
use App\Http\Controllers\MensajeController;
use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('eventos', EventoController::class);

    Route::get('mensajes', [MensajeController::class, 'index'])->name('mensajes.index');
    Route::get('mensajes/create', [MensajeController::class, 'create'])->name('mensajes.create');
    Route::post('mensajes', [MensajeController::class, 'store'])->name('mensajes.store');
    Route::patch('mensajes/{mensaje}/marcar-leido', [MensajeController::class, 'marcarLeido'])->name('mensajes.marcar-leido');
    Route::delete('mensajes/{mensaje}', [MensajeController::class, 'destroy'])->name('mensajes.destroy');

    Route::get('amigos', [AmigoController::class, 'index'])->name('amigos.index');
    Route::patch('amigos/{usuario}/habilitar', [AmigoController::class, 'habilitar'])->name('amigos.habilitar');
    Route::patch('amigos/{usuario}/deshabilitar', [AmigoController::class, 'deshabilitar'])->name('amigos.deshabilitar');
    Route::delete('amigos/{usuario}', [AmigoController::class, 'destroy'])->name('amigos.destroy');
});

require __DIR__.'/auth.php';
