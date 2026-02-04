<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function show()
    {
        return view('auth.login');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'email' => ['required','email','max:190'],
            'password' => ['required','string','max:120'],
            'remember' => ['nullable','boolean'],
        ]);

        if (!Auth::attempt(['email' => $data['email'], 'password' => $data['password'], 'is_active' => 1], (bool)($data['remember'] ?? false))) {
            throw ValidationException::withMessages([
                'email' => 'Credenciais inválidas ou utilizador inactivo.',
            ]);
        }

        $request->session()->regenerate();

        $u = $request->user();
        $u->forceFill([
            'last_login_at' => now(),
            'last_login_ip' => $request->ip(),
        ])->save();

        return redirect()->route('dashboard');
    }

    public function destroy(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
