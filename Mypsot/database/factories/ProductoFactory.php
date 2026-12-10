<?php

namespace Database\Factories;

use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Producto> */
class ProductoFactory extends Factory
{
    protected $model = Producto::class;

    public function definition(): array
    {
        return [
            'codigo' => 'P-'.$this->faker->unique()->numerify('######'),
            'nombre' => ucfirst($this->faker->words(3, true)),
            'precio' => $this->faker->randomFloat(2, 5, 2500),
            'stock' => $this->faker->numberBetween(0, 120),
            'categoria_id' => Categoria::factory(),
        ];
    }
}
