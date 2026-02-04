<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PontoRecolha extends Model
{
    use SoftDeletes;

    protected $table = 'pontos_recolha';

    protected $fillable = [
        'bairro_id', 'codigo', 'titulo', 'descricao', 'tipo', 'frequencia',
        'lat', 'lng', 'endereco_ref', 'estado', 'raio_validacao_m',
        'validado_em', 'validado_por', 'criado_por', 'atualizado_por',
    ];

    protected $casts = [
        'lat' => 'decimal:7',
        'lng' => 'decimal:7',
        'validado_em' => 'datetime',
    ];

    public function bairro()
    {
        return $this->belongsTo(Bairro::class, 'bairro_id');
    }

    public function fotos()
    {
        return $this->hasMany(PontoFoto::class, 'ponto_id');
    }

    public function scopeAtivos($q)
    {
        return $q->where('estado', 'activo');
    }
}
