<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

/**
 * Borrado suave y restauración auditados: siempre desde una instancia
 * recién recuperada, bloqueada y dentro de una transacción.
 */
trait Papelera
{
    /** @return class-string<Model> */
    abstract protected function modelo(): string;

    /** Regla de negocio opcional antes de borrar. */
    protected function antesDeEliminar(Model $registro): void {}

    protected function despuesDeEliminar(Model $registro): void {}

    protected function despuesDeRestaurar(Model $registro): void {}

    public function eliminar(int $id): void
    {
        DB::transaction(function () use ($id) {
            $registro = ($this->modelo())::lockForUpdate()->findOrFail($id);
            $this->antesDeEliminar($registro);
            if ($registro->delete() === false) {
                throw new \RuntimeException('No se pudo eliminar el registro.');
            }
            $this->despuesDeEliminar($registro);
        });
    }

    public function restaurar(int $id): Model
    {
        return DB::transaction(function () use ($id) {
            $registro = ($this->modelo())::onlyTrashed()->lockForUpdate()->findOrFail($id);
            if ($registro->restore() === false) {
                throw new \RuntimeException('No se pudo restaurar el registro.');
            }
            $this->despuesDeRestaurar($registro);

            return $registro;
        });
    }
}
