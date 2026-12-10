<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Crear un usuario para iniciar sesión, sin contraseñas predeterminadas.
Artisan::command('pos:usuario', function () {
    $nombre = $this->ask('Nombre');
    $email = $this->ask('Correo');
    $password = $this->secret('Contraseña (mínimo 8 caracteres)');

    $validador = Illuminate\Support\Facades\Validator::make(
        compact('nombre', 'email', 'password'),
        [
            'nombre' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
        ],
    );
    if ($validador->fails()) {
        foreach ($validador->errors()->all() as $error) {
            $this->error($error);
        }

        return 1;
    }

    $usuario = App\Models\User::create(['name' => $nombre, 'email' => $email, 'password' => $password]);
    $this->info("Usuario #{$usuario->id} creado.");
})->purpose('Crear un usuario de MyPOS');
