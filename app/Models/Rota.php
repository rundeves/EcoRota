<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Rota extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'data', 'turno', 'codigo', 'titulo', 'motorista_id', 'bairro_id',
        'estado', 'iniciada_em', 'concluida_em',
        'total_pontos', 'pontos_concluidos',
        'criado_por', 'atualizado_por',
    ];

    protected $casts = [
        'data' => 'date',
        'iniciada_em' => 'datetime',
        'concluida_em' => 'datetime',
    ];

    public function motorista()
    {
        return $this->belongsTo(User::class, 'motorista_id');
    }

    public function bairro()
    {
        return $this->belongsTo(Bairro::class, 'bairro_id');
    }

    public function itens()
    {
        return $this->hasMany(RotaPonto::class, 'rota_id')->orderBy('ordem');
    }
}
