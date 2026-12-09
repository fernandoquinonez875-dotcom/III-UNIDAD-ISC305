<?php
namespace App\Models;
class Telefono extends ModelBase
{
 protected $table = 'telefonos';
 protected $fillable = ['numero', 'tipo'];
 public function persona()
 {
 return $this->belongsTo(Persona::class, 'persona_id');
 }
}