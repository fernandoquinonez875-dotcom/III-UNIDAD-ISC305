<?php

namespace Database\Factories;

use App\Models\Cliente;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Cliente> */
class ClienteFactory extends Factory
{
    protected $model = Cliente::class;

    public function definition(): array
    {
        return [
            'dni' => $this->faker->unique()->numerify('0#0#19#######'),
            'nombre' => $this->faker->name(),
            'telefono' => $this->faker->numerify('9###-####'),
            'email' => $this->faker->unique()->safeEmail(),
        ];
    }
}
