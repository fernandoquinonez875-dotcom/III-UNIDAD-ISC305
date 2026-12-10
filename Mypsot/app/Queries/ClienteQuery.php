<?php

namespace App\Queries;

use App\Models\Cliente;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ClienteQuery
{
    use Listado;

    public function listar(array $c): LengthAwarePaginator
    {
        $consulta = Cliente::query();
        $this->buscar($consulta, $c['q'] ?? null, ['dni', 'nombre']);
        $this->rangoFechas($consulta, $c);

        return $this->paginar($consulta, $c);
    }
}
