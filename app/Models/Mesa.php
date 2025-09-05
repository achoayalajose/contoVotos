<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mesa extends Model
{
    //
  protected $fillable = [
    'numero',
    'recinto_id',
    'datos_extra',
  ];

  public function recinto(){
    return $this->belongsTo(Recinto::class);
  }
}
