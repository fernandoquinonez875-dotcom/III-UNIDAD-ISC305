<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cliente extends ModelBase
{
    use HasFactory;

    protected $table = 'clientes';

    protected $fillable = ['dni', 'nombre', 'telefono', 'email'];

    /** Un cliente tiene 0..N ventas. */
    public function ventas(): HasMany
    {
        return $this->hasMany(Venta::class, 'cliente_id');
    }
}
