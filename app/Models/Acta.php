<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Acta extends Model
{
    //
  protected $fillable = [
    'recinto_id',
    'mesa_id',
    'imagen_url',
    'total_votos',
    'votos_validos',
    'votos_nulos',
    'votos_blancos',
  ];

  public function recinto() {
    return $this->belongsTo(Recinto::class);
  }
  public function mesa() {
    return $this->belongsTo(Mesa::class);
  }

  public function votosPartido() {
    return $this->hasMany(VotoPartido::class);
  }
}

