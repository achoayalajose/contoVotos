<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RecintoAsignado extends Model
{
    //
  protected $fillable = [
    'responsable_id',
    'recinto_id',
    'mesa_id',
    'recomendaciones',
  ];

  public function responsable() {
    return $this->belongsTo(User::class, 'responsable_id');
  }

  public function recinto(){
    return $this->belongsTo(Recinto::class);
  }

  public function mesa(){
    return $this->belongsTo(Mesa::class);
  }
}
