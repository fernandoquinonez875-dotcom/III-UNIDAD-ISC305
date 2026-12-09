<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Perfil extends ModelBase
{
    protected $table = 'perfiles';

    protected $fillable = ['persona_id', 'direccion', 'ocupacion'];

    /**
     * Relación inversa: el perfil pertenece a una persona.
     */
    public function persona(): BelongsTo
    {
        return $this->belongsTo(Persona::class, 'persona_id', 'id');
    }
}
