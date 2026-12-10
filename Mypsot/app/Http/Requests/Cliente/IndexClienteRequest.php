<?php

namespace App\Http\Requests\Cliente;

use App\Http\Requests\ListadoRequest;

class IndexClienteRequest extends ListadoRequest
{
    protected function filtros(): array
    {
        return [
            'fecha_desde' => ['nullable', 'date'],
            'fecha_hasta' => ['nullable', 'date', 'after_or_equal:fecha_desde'],
        ];
    }
}
