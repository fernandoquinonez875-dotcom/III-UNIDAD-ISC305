<?php
namespace App\Models;
class Perfil extends ModelBase
{
 protected $table = 'perfiles';
 protected $fillable = ['direccion', 'ocupacion'];

 public function persona()
 {
 return $this->belongsTo(Persona::class, 'persona_id');
 }

 public function perfil()
{
 return $this->hasOne(Perfil::class, 'persona_id');
}
 }
