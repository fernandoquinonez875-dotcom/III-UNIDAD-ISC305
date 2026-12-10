<?php

namespace App\Services;

use App\Models\DetalleVenta;
use App\Models\Producto;
use App\Models\Venta;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Registrar, modificar, anular (borrado suave) y restaurar ventas.
 * Toda operación ajusta el stock dentro de la misma transacción.
 */
class VentaService
{
    public function crear(array $datos): Venta
    {
        return DB::transaction(function () use ($datos) {
            $venta = Venta::create([
                'numero' => 'V-'.now()->format('Ymd').'-'.Str::upper(Str::random(6)),
                'fecha' => $datos['fecha'] ?? now(),
                'cliente_id' => $datos['cliente_id'] ?? null,
                'subtotal' => 0,
                'impuesto' => 0,
                'total' => 0,
            ]);
            $this->registrarDetalles($venta, $datos['items']);

            return $venta->load('detalles.producto', 'cliente');
        });
    }

    /** Devuelve al inventario los productos anteriores y registra los nuevos. */
    public function actualizar(int $id, array $datos): Venta
    {
        return DB::transaction(function () use ($id, $datos) {
            $venta = Venta::lockForUpdate()->findOrFail($id);
            $this->devolverStock($venta);
            foreach ($venta->detalles()->get() as $detalle) {
                // Borrado físico del renglón reemplazado: el renglón no es
                // una entidad independiente y se vuelve a crear abajo.
                $detalle->forceDeleteQuietly();
            }
            $venta->fill([
                'fecha' => $datos['fecha'] ?? $venta->fecha,
                'cliente_id' => $datos['cliente_id'] ?? null,
            ]);
            $this->registrarDetalles($venta, $datos['items']);

            return $venta->load('detalles.producto', 'cliente');
        });
    }

    /** Anular: borrado suave de la venta y sus detalles; el stock regresa. */
    public function eliminar(int $id): void
    {
        DB::transaction(function () use ($id) {
            $venta = Venta::lockForUpdate()->findOrFail($id);
            $this->devolverStock($venta);
            foreach ($venta->detalles()->get() as $detalle) {
                if ($detalle->delete() === false) {
                    throw new \RuntimeException('No se pudo anular el detalle.');
                }
            }
            if ($venta->delete() === false) {
                throw new \RuntimeException('No se pudo anular la venta.');
            }
        });
    }

    /** Restaurar: vuelve a descontar el stock, si todavía alcanza. */
    public function restaurar(int $id): Venta
    {
        return DB::transaction(function () use ($id) {
            $venta = Venta::onlyTrashed()->lockForUpdate()->findOrFail($id);
            $detalles = DetalleVenta::onlyTrashed()->where('venta_id', $venta->id)->get();
            foreach ($detalles as $detalle) {
                $producto = Producto::lockForUpdate()->find($detalle->producto_id);
                if (! $producto) {
                    throw ValidationException::withMessages([
                        'venta' => 'Un producto de la venta está en la papelera; restáurelo primero.',
                    ]);
                }
                $this->descontar($producto, $detalle->cantidad);
                if ($detalle->restore() === false) {
                    throw new \RuntimeException('No se pudo restaurar el detalle.');
                }
            }
            if ($venta->restore() === false) {
                throw new \RuntimeException('No se pudo restaurar la venta.');
            }

            return $venta->load('detalles.producto', 'cliente');
        });
    }

    private function registrarDetalles(Venta $venta, array $items): void
    {
        $subtotal = 0;
        foreach ($items as $item) {
            $producto = Producto::lockForUpdate()->findOrFail($item['producto_id']);
            $cantidad = (int) $item['cantidad'];
            $this->descontar($producto, $cantidad);
            $linea = round((float) $producto->precio * $cantidad, 2);
            $venta->detalles()->create([
                'producto_id' => $producto->id,
                'cantidad' => $cantidad,
                'precio_unitario' => $producto->precio,
                'subtotal' => $linea,
            ]);
            $subtotal += $linea;
        }
        $impuesto = round($subtotal * Venta::TASA_IMPUESTO, 2);
        $venta->fill([
            'subtotal' => $subtotal,
            'impuesto' => $impuesto,
            'total' => round($subtotal + $impuesto, 2),
        ])->save();
    }

    private function descontar(Producto $producto, int $cantidad): void
    {
        if ($producto->stock < $cantidad) {
            throw ValidationException::withMessages([
                'items' => "Stock insuficiente para {$producto->nombre} (disponible: {$producto->stock}).",
            ]);
        }
        $producto->stock -= $cantidad;
        $producto->save();
    }

    private function devolverStock(Venta $venta): void
    {
        foreach ($venta->detalles()->get() as $detalle) {
            $producto = Producto::withTrashed()->lockForUpdate()->find($detalle->producto_id);
            $producto->stock += $detalle->cantidad;
            $producto->save();
        }
    }
}
