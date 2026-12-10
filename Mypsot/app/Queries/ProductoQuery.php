<?php

namespace App\Queries;

use App\Models\Producto;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ProductoQuery
{
    use Listado;

    public function listar(array $c): LengthAwarePaginator
    {
        $consulta = Producto::query()->with('categoria');
        $this->buscar($consulta, $c['q'] ?? null, ['codigo', 'nombre']);
        if (! empty($c['categoria_id'])) {
            $consulta->where('categoria_id', $c['categoria_id']);
        }

        return $this->paginar($consulta, $c);
    }
}
