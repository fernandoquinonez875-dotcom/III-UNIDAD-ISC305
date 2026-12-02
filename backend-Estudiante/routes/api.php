<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EstudianteController;

Route::get('/hola', function () {
    return response()->json([
        'mensaje' => 'Hola mundo desde mi API Laravel',
        'asignatura' => 'ISC-305 Programación Web',
    ]);
});

Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:6,1');

Route::middleware(['auth:sanctum', 'throttle:60,1'])
    ->group(function () {
        Route::get('/me', [AuthController::class, 'me']);
        Route::post('/logout', [AuthController::class, 'logout']);

        Route::get('/estudiantes', [EstudianteController::class, 'index']);
        Route::get('/estudiantes/{id}', [EstudianteController::class, 'show'])
            ->whereNumber('id');
        Route::post('/estudiantes', [EstudianteController::class, 'store']);
        Route::put('/estudiantes/{id}', [EstudianteController::class, 'update'])
            ->whereNumber('id');
        Route::delete('/estudiantes/{id}', [EstudianteController::class, 'destroy'])
            ->whereNumber('id');
    });