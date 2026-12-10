<?php

namespace App\Services;

use App\Models\Producto;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ProductoService
{
    use Papelera;

    protected function modelo(): string
    {
        return Producto::class;
    }

    public function crear(array $datos): Producto
    {
        return Producto::create($datos)->load('categoria');
    }

    public function actualizar(int $id, array $datos): Producto
    {
        return DB::transaction(function () use ($id, $datos) {
            $producto = Producto::lockForUpdate()->findOrFail($id);
            $producto->update($datos);

            return $producto->load('categoria');
        });
    }

    /** No se restaura un producto cuya categoría sigue en la papelera. */
    public function restaurar(int $id): Model
    {
        $producto = Producto::onlyTrashed()->findOrFail($id);
        if ($producto->categoria()->getQuery()->whereNull('deleted_at')->doesntExist()) {
            throw ValidationException::withMessages([
                'producto' => 'Restaure primero la categoría del producto.',
            ]);
        }

        return DB::transaction(function () use ($id) {
            $registro = Producto::onlyTrashed()->lockForUpdate()->findOrFail($id);
            if ($registro->restore() === false) {
                throw new \RuntimeException('No se pudo restaurar el registro.');
            }

            return $registro;
        });
    }
}
