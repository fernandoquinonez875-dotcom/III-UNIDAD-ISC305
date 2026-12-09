<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
class Persona extends ModelBase
{
 use HasFactory;
 protected $table = 'personas';
 protected $fillable = ['dni', 'nombre', 'fecha_nacimiento'];

 /**
  * Obtiene el perfil asociado a esta persona.
  * La clave foránea persona_id está en perfiles y apunta al id de personas.
  */
 public function perfil(): HasOne
 {
 return $this->hasOne(Perfil::class, 'persona_id', 'id');
 }

 public function creador()
 {
 return $this->belongsTo(User::class, 'created_by');
 }
 public function editor()
 {
 return $this->belongsTo(User::class, 'updated_by');
 }
 public function eliminador()
 {
 return $this->belongsTo(User::class, 'deleted_by');
 }

 public function telefonos()
{
 return $this->hasMany(Telefono::class, 'persona_id');
}

public function cursos()
{
 return $this->belongsToMany(
 Curso::class, 'curso_persona',
 'persona_id', 'curso_id'
 )->withTimestamps();
}

}
