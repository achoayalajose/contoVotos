<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Departamento extends Model
{
    //
  protected $fillable = [
      'departamento'
  ];

  public function recintos(){
    return $this->hasMany(Recinto::class);
  }
}
