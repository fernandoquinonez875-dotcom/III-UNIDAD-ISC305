<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Venta extends ModelBase
{
    public const TASA_IMPUESTO = 0.15;

    protected $table = 'ventas';

    protected $fillable = ['numero', 'fecha', 'cliente_id', 'subtotal', 'impuesto', 'total'];

    protected function casts(): array
    {
        return [
            'fecha' => 'datetime',
            'subtotal' => 'decimal:2',
            'impuesto' => 'decimal:2',
            'total' => 'decimal:2',
        ];
    }

    /** 0..1 cliente; null es consumidor final. */
    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class, 'cliente_id')->withTrashed();
    }

    /** Una venta tiene 1..N detalles (el mínimo lo exige la validación). */
    public function detalles(): HasMany
    {
        return $this->hasMany(DetalleVenta::class, 'venta_id');
    }

    /** Venta N:N Producto a través de la entidad auditada detalle_ventas. */
    public function productos(): BelongsToMany
    {
        return $this->belongsToMany(Producto::class, 'detalle_ventas', 'venta_id', 'producto_id')
            ->withPivot(['cantidad', 'precio_unitario', 'subtotal'])
            ->wherePivotNull('deleted_at');
    }
}
