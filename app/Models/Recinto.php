<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Recinto extends Model
{
    //
  protected $fillable = [
    'nombre',
    'numero',
    'datos_extra',
    'departamento_id'
  ];

  public function departamento(){
    return $this->belongsTo(Departamento::class);
  }
}
