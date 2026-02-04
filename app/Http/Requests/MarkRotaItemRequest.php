<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MarkRotaItemRequest extends FormRequest
{
  public function authorize(): bool { return (bool) $this->user(); }

  public function rules(): array
  {
    return [
      'estado' => ['required','in:recolhido,falha,ignorado'],
      'nota' => ['nullable','string','max:1000'],
      'gps_lat' => ['nullable','numeric','between:-90,90'],
      'gps_lng' => ['nullable','numeric','between:-180,180'],
      'foto' => ['nullable','file','mimes:jpg,jpeg,png,webp','max:5120'],
    ];
  }
}
