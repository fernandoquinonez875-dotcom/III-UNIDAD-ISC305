<?php

namespace App\Services;

use App\Models\Cliente;
use Illuminate\Support\Facades\DB;

class ClienteService
{
    use Papelera;

    protected function modelo(): string
    {
        return Cliente::class;
    }

    public function crear(array $datos): Cliente
    {
        return Cliente::create($datos);
    }

    public function actualizar(int $id, array $datos): Cliente
    {
        return DB::transaction(function () use ($id, $datos) {
            $cliente = Cliente::lockForUpdate()->findOrFail($id);
            $cliente->update($datos);

            return $cliente;
        });
    }
}
