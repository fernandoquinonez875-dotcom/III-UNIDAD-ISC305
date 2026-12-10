<?php

namespace App\Http\Requests\Venta;

use App\Http\Requests\ListadoRequest;

class IndexVentaRequest extends ListadoRequest
{
    protected function filtros(): array
    {
        return [
            'fecha_desde' => ['nullable', 'date'],
            'fecha_hasta' => ['nullable', 'date', 'after_or_equal:fecha_desde'],
            'cliente_id' => ['nullable', 'integer', 'min:1'],
        ];
    }
}
