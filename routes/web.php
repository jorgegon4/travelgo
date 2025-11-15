<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DestinoController;
use App\Http\Controllers\PaqueteController;
use App\Http\Controllers\ReservaController;
use App\Http\Controllers\AlertaController;
use App\Http\Controllers\AuthController;

// Autenticación
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/', [HomeController::class, 'index'])->name('home');

// Rutas públicas (sin autenticación)
Route::get('/destinos', [DestinoController::class, 'index'])->name('destinos.index');
Route::get('/destinos/{id}', [DestinoController::class, 'show'])->name('destinos.show');

Route::get('/paquetes', [PaqueteController::class, 'index'])->name('paquetes.index');
Route::get('/paquetes/{id}', [PaqueteController::class, 'show'])->name('paquetes.show');

// Rutas protegidas (requieren login)
Route::middleware(['auth'])->group(function () {
    Route::get('/reservas', [ReservaController::class, 'index'])->name('reservas.index');
    Route::post('/reservas', [ReservaController::class, 'store'])->name('reservas.store');
    Route::get('/reservas/{id}', [ReservaController::class, 'show'])->name('reservas.show');
    Route::delete('/reservas/{id}', [ReservaController::class, 'destroy'])->name('reservas.destroy');
    Route::get('/alertas', [AlertaController::class, 'index'])->name('alertas.index');
    Route::post('/alertas/{id}/leer', [AlertaController::class, 'marcarLeida'])->name('alertas.marcar-leida');
    
    Route::get('/paquetes/crear', [PaqueteController::class, 'create'])->name('paquetes.create');
    Route::post('/paquetes', [PaqueteController::class, 'store'])->name('paquetes.store');
    Route::get('/paquetes/{id}/editar', [PaqueteController::class, 'edit'])->name('paquetes.edit');
    Route::put('/paquetes/{id}', [PaqueteController::class, 'update'])->name('paquetes.update');
    Route::delete('/paquetes/{id}', [PaqueteController::class, 'destroy'])->name('paquetes.destroy');
});