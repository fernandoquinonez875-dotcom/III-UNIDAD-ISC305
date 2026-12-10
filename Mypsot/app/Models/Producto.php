<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Producto extends ModelBase
{
    use HasFactory;

    protected $table = 'productos';

    protected $fillable = ['codigo', 'nombre', 'precio', 'stock', 'categoria_id'];

    protected function casts(): array
    {
        return ['precio' => 'decimal:2', 'stock' => 'integer'];
    }

    /** Cada producto pertenece a exactamente 1 categoría. */
    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class, 'categoria_id')->withTrashed();
    }

    public function detalles(): HasMany
    {
        return $this->hasMany(DetalleVenta::class, 'producto_id');
    }
}
