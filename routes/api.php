<?php

use App\Http\Controllers\Api\InscripcionController;
use App\Http\Controllers\Api\TallerController;
use Illuminate\Support\Facades\Route;

Route::apiResource('talleres', TallerController::class)
    ->only(['index', 'show', 'store', 'update', 'destroy'])
    ->parameters(['talleres' => 'taller'])
    ->names('api.talleres');

Route::post('/talleres/{taller}/inscripciones', [InscripcionController::class, 'store'])
    ->name('api.inscripciones.store');