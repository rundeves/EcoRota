<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BairroStoreRequest extends FormRequest
{
  public function authorize(): bool { return (bool) $this->user(); }

  public function rules(): array
  {
    return [
      'nome' => ['required','string','max:140','unique:bairros,nome'],
      'zona' => ['nullable','string','max:140'],
      'prioridade' => ['required','in:baixa,media,alta'],
      'ativo' => ['nullable','boolean'],
    ];
  }
}
