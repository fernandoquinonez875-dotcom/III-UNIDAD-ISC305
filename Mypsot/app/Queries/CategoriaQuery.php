<?php

namespace App\Queries;

use App\Models\Categoria;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class CategoriaQuery
{
    use Listado;

    public function listar(array $c): LengthAwarePaginator
    {
        $consulta = Categoria::query()->withCount('productos');
        $this->buscar($consulta, $c['q'] ?? null, ['nombre', 'descripcion']);
        $this->rangoFechas($consulta, $c);

        return $this->paginar($consulta, $c);
    }
}
