<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PontoFoto extends Model
{
  protected $fillable = ['ponto_id','path','mime','size','criado_por'];

  public function ponto()
  {
    return $this->belongsTo(PontoRecolha::class, 'ponto_id');
  }
}
