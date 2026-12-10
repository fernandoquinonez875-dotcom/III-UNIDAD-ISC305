<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Cliente;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Auth;

/**
 * Datos de prueba del punto de venta: 5 categorías, 30 productos y 15 clientes.
 * Solo para desarrollo local. El responsable de auditoría es un usuario real
 * indicado por correo en SEED_USER_EMAIL (debe existir).
 */
class PosSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->isProduction()) {
            $this->command?->error('PosSeeder no se ejecuta en producción.');

            return;
        }

        $email = env('SEED_USER_EMAIL');
        $actor = $email ? User::where('email', $email)->first() : null;
        if (! $actor) {
            $this->command?->error('Defina SEED_USER_EMAIL en .env con el correo de un usuario existente (php artisan pos:usuario).');

            return;
        }

        Auth::setUser($actor);
        try {
            $categorias = Categoria::factory()->count(5)->create();
            Producto::factory()->count(30)->recycle($categorias)->create();
            Cliente::factory()->count(15)->create();
        } finally {
            Auth::forgetGuards();
        }

        $this->command?->info('Creados 5 categorías, 30 productos y 15 clientes con created_by = '.$actor->id.'.');
    }
}
