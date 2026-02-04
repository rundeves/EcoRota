<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RotaPonto extends Model
{
  protected $table = 'rota_pontos';

  protected $fillable = [
    'rota_id','ponto_id','ordem','estado',
    'marcado_em','marcado_lat','marcado_lng',
    'nota','comprovativo_path','comprovativo_mime','comprovativo_size'
  ];

  protected $casts = [
    'marcado_em' => 'datetime',
    'marcado_lat' => 'decimal:7',
    'marcado_lng' => 'decimal:7',
  ];

  public function rota()
  {
    return $this->belongsTo(Rota::class, 'rota_id');
  }

  public function ponto()
  {
    return $this->belongsTo(PontoRecolha::class, 'ponto_id');
  }
}
