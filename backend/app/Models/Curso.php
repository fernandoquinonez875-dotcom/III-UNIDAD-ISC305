<?php
namespace App\Models;
class Curso extends ModelBase
{
 protected $table = 'cursos';
 protected $fillable = ['codigo', 'nombre'];
 public function personas()
 {
 return $this->belongsToMany(
 Persona::class, 'curso_persona',
 'curso_id', 'persona_id'
 )->withTimestamps();
 }
}