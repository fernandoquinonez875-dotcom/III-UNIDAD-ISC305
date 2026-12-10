<?php

namespace App\Queries;

use App\Models\Venta;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

class VentaQuery
{
    use Listado;

    public function listar(array $c): LengthAwarePaginator
    {
        $consulta = Venta::query()->with('cliente')->withCount('detalles');
        $q = trim((string) ($c['q'] ?? ''));
        if ($q !== '') {
            $consulta->where(function (Builder $sub) use ($q) {
                $sub->where('numero', 'like', '%'.$q.'%')
                    ->orWhereHas('cliente', fn (Builder $cli) => $cli->withTrashed()
                        ->where(fn (Builder $w) => $w->where('nombre', 'like', '%'.$q.'%')
                            ->orWhere('dni', 'like', '%'.$q.'%')));
            });
        }
        $this->rangoFechas($consulta, $c, 'fecha');
        if (! empty($c['cliente_id'])) {
            $consulta->where('cliente_id', $c['cliente_id']);
        }

        return $this->paginar($consulta, $c);
    }
}
