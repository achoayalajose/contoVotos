<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VotoPartido extends Model
{
    //
  protected $fillable = [
    'acta_id',
    'partido_id',
    'votos',
  ];

  public function acta(){
    return $this->belongsTo(Acta::class);
  }

  public function partido(){
    return $this->belongsTo(Candidato::class);
  }
}
