<?php

namespace App\Http\Requests\Categoria;

use App\Http\Requests\ListadoRequest;

class IndexCategoriaRequest extends ListadoRequest
{
    protected function filtros(): array
    {
        return [
            'fecha_desde' => ['nullable', 'date'],
            'fecha_hasta' => ['nullable', 'date', 'after_or_equal:fecha_desde'],
        ];
    }
}
