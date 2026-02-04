<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RotaStoreRequest extends FormRequest
{
  public function authorize(): bool { return (bool) $this->user(); }

  public function rules(): array
  {
    return [
      'data' => ['required','date'],
      'turno' => ['required','in:manha,tarde,noite'],
      'titulo' => ['nullable','string','max:160'],
      'motorista_id' => ['required','exists:users,id'],
      'bairro_id' => ['nullable','exists:bairros,id'],

      // pontos selecionados (ids)
      'pontos' => ['nullable','array','max:300'],
      'pontos.*' => ['integer','exists:pontos_recolha,id'],
    ];
  }
}
