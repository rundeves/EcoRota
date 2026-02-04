<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UserUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->is_active;
    }

    public function rules(): array
    {
        $id = $this->route('user')?->id;

        return [
            'name' => ['required','string','max:190'],
            'email' => ['required','email','max:190',"unique:users,email,{$id}"],
            'role' => ['required','in:admin,supervisor,registador,motorista'],
            'is_active' => ['nullable','boolean'],
            'must_change_password' => ['nullable','boolean'],
            'password' => ['nullable','string','min:6','max:120','confirmed'],
        ];
    }
}
