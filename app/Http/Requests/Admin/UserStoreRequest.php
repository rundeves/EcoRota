<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UserStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->is_active;
    }

    public function rules(): array
    {
        return [
            'name' => ['required','string','max:190'],
            'email' => ['required','email','max:190','unique:users,email'],
            'role' => ['required','in:admin,supervisor,registador,motorista'],
            'is_active' => ['nullable','boolean'],
            'must_change_password' => ['nullable','boolean'],
            'password' => ['required','string','min:6','max:120','confirmed'],
        ];
    }

    public function messages(): array
    {
        return [
            'role.in' => 'Perfil inválido.',
            'password.confirmed' => 'A confirmação da palavra-passe não coincide.',
        ];
    }
}
