<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Candidato extends Model
{
    //
  protected $fillable = [
    'nombre_partido',
    'nombre_candidato',
    'nombre_sub_candidato',
    'logo_imagen_base64'
  ];
}
