<?php

use App\Http\Controllers\InscripcionController;
use App\Http\Controllers\PaginaController;
use App\Http\Controllers\TallerController;
use Illuminate\Support\Facades\Route;

// Parte pública
Route::get('/', [PaginaController::class, 'inicio'])->name('inicio');
Route::get('/talleres', [PaginaController::class, 'talleres'])->name('talleres.publico');
Route::get('/talleres/{taller}', [PaginaController::class, 'detalle'])->name('talleres.detalle');
Route::get('/contacto', [PaginaController::class, 'contacto'])->name('contacto');

// Gestión de talleres (ABM)
Route::resource('gestion/talleres', TallerController::class)
    ->only(['index', 'create', 'store', 'edit', 'update', 'destroy'])
    ->parameters(['talleres' => 'taller'])
    ->names('talleres');

// Inscripciones
Route::post('/talleres/{taller}/inscripciones', [InscripcionController::class, 'store'])
    ->name('inscripciones.store');
Route::get('/gestion/talleres/{taller}/inscripciones', [InscripcionController::class, 'index'])
    ->name('inscripciones.index');
Route::delete('/gestion/inscripciones/{inscripcion}', [InscripcionController::class, 'destroy'])
    ->name('inscripciones.destroy');