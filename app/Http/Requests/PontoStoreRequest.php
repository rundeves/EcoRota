<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PontoStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user();
    }

    public function rules(): array
    {
        return [
            'bairro_id' => ['required', 'exists:bairros,id'],
            'titulo' => ['required', 'string', 'max:160'],
            'descricao' => ['nullable', 'string', 'max:5000'],

            'tipo' => ['required', 'in:contentor,lixeira,ponto_temporario,outro'],
            'frequencia' => ['required', 'in:diaria,semanal,quinzenal,mensal,sob_demanda'],

            'lat' => ['required', 'numeric', 'between:-90,90'],
            'lng' => ['required', 'numeric', 'between:-180,180'],

            'endereco_ref' => ['nullable', 'string', 'max:190'],
            'estado' => ['required', 'in:activo,inactivo,bloqueado,temporario'],

            'raio_validacao_m' => ['nullable', 'integer', 'min:10', 'max:1000'],

            'fotos' => ['nullable', 'array', 'max:6'],
            'fotos.*' => ['file', 'mimes:jpg,jpeg,png,webp', 'max:5120'], // 5MB
        ];
    }
}
