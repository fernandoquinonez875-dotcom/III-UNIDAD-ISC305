<?php

namespace App\Http\Requests\Producto;

use App\Http\Requests\ListadoRequest;

class IndexProductoRequest extends ListadoRequest
{
    protected function filtros(): array
    {
        return ['categoria_id' => ['nullable', 'integer', 'min:1']];
    }
}
