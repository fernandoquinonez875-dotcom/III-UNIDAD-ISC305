<?php

namespace App\Queries;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

/** Utilidades compartidas por las consultas de listado. */
trait Listado
{
    /** Búsqueda en columnas fijas, con los OR agrupados para no escapar de otros filtros. */
    protected function buscar(Builder $consulta, ?string $q, array $columnas): void
    {
        $q = trim((string) $q);
        if ($q === '') {
            return;
        }
        $consulta->where(function (Builder $sub) use ($q, $columnas) {
            foreach ($columnas as $columna) {
                $sub->orWhere($columna, 'like', '%'.$q.'%');
            }
        });
    }

    protected function rangoFechas(Builder $consulta, array $c, string $columna = 'created_at'): void
    {
        if (! empty($c['fecha_desde'])) {
            $consulta->whereDate($columna, '>=', $c['fecha_desde']);
        }
        if (! empty($c['fecha_hasta'])) {
            $consulta->whereDate($columna, '<=', $c['fecha_hasta']);
        }
    }

    protected function paginar(Builder $consulta, array $c): LengthAwarePaginator
    {
        if ($c['papelera'] ?? false) {
            $consulta->onlyTrashed();
        }

        return $consulta->orderByDesc('id')->paginate($c['per_page'])->withQueryString();
    }
}
