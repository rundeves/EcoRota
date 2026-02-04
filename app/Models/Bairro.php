<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bairro extends Model
{
  protected $fillable = ['nome','zona','prioridade','ativo'];

  protected $casts = [
    'ativo' => 'boolean',
  ];

  public function pontos()
  {
    return $this->hasMany(PontoRecolha::class, 'bairro_id');
  }
}
