<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoriaController;
use App\Http\Controllers\Api\ClienteController;
use App\Http\Controllers\Api\ProductoController;
use App\Http\Controllers\Api\VentaController;
use Illuminate\Support\Facades\Route;

// Laravel agrega el prefijo /api a este archivo.

Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:6,1');

Route::middleware(['auth:sanctum', 'throttle:60,1'])->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    $entidades = [
        'categorias' => ['categoria', CategoriaController::class],
        'productos' => ['producto', ProductoController::class],
        'clientes' => ['cliente', ClienteController::class],
        'ventas' => ['venta', VentaController::class],
    ];

    foreach ($entidades as $ruta => [$parametro, $controlador]) {
        Route::get("/$ruta", [$controlador, 'index']);
        Route::post("/$ruta", [$controlador, 'store']);
        Route::get("/$ruta/{{$parametro}}", [$controlador, 'show'])->whereNumber($parametro);
        Route::put("/$ruta/{{$parametro}}", [$controlador, 'update'])->whereNumber($parametro);
        Route::delete("/$ruta/{{$parametro}}", [$controlador, 'destroy'])->whereNumber($parametro);
        Route::post("/$ruta/{{$parametro}}/restaurar", [$controlador, 'restore'])->whereNumber($parametro);
    }
});
