<?php

namespace App\Services;

use App\Models\Categoria;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CategoriaService
{
    use Papelera;

    protected function modelo(): string
    {
        return Categoria::class;
    }

    public function crear(array $datos): Categoria
    {
        return Categoria::create($datos);
    }

    public function actualizar(int $id, array $datos): Categoria
    {
        return DB::transaction(function () use ($id, $datos) {
            $categoria = Categoria::lockForUpdate()->findOrFail($id);
            $categoria->update($datos);

            return $categoria;
        });
    }

    /** Regla de negocio: no se elimina una categoría con productos activos. */
    protected function antesDeEliminar(Model $registro): void
    {
        if ($registro->productos()->exists()) {
            throw ValidationException::withMessages([
                'categoria' => 'No se puede eliminar: la categoría tiene productos activos.',
            ]);
        }
    }
}
