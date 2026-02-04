<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UserStoreRequest;
use App\Http\Requests\Admin\UserUpdateRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;


class UserController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->get('q', ''));
        $role = (string) $request->get('role', '');

        $users = User::query()
            ->when($q !== '', function ($qq) use ($q) {
                $qq->where(function ($w) use ($q) {
                    $w->where('name', 'like', "%{$q}%")
                        ->orWhere('email', 'like', "%{$q}%");
                });
            })
            ->when(in_array($role, ['admin', 'supervisor', 'registador', 'motorista'], true), fn ($qq) => $qq->where('role', $role))
            ->orderByDesc('is_active')
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('admin.users.index', compact('users', 'q', 'role'));
    }

    public function create()
    {
        $roles = $this->roles();

        return view('admin.users.create', compact('roles'));
    }

    public function store(UserStoreRequest $request)
    {
        $data = $request->validated();

        return DB::transaction(function () use ($data) {
            $u = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'role' => $data['role'],
                'is_active' => (bool) ($data['is_active'] ?? true),
                'must_change_password' => (bool) ($data['must_change_password'] ?? true),
                'password' => Hash::make($data['password']),
            ]);

            return redirect()
                ->route('users.index')
                ->with('success', 'Utilizador criado com sucesso.');
        });
    }

    public function edit(User $user)
    {
        $roles = $this->roles();

        return view('admin.users.edit', compact('user', 'roles'));
    }

    public function update(UserUpdateRequest $request, User $user)
    {
        $data = $request->validated();

        try {
            DB::transaction(function () use ($user, $data) {
                $user->fill([
                    'name' => $data['name'],
                    'email' => $data['email'],
                    'role' => $data['role'],
                    'is_active' => (bool) ($data['is_active'] ?? false),
                    'must_change_password' => (bool) ($data['must_change_password'] ?? false),
                ]);

                if (! empty($data['password'])) {
                    $user->password = Hash::make($data['password']);
                    $user->must_change_password = true; // segurança: forçar troca
                }

                $user->save();
            });

            return redirect()
                ->route('users.index')
                ->with('success', 'Utilizador actualizado com sucesso.');
        } catch (\Throwable $e) {
            Log::error('Erro ao actualizar utilizador', ['error' => $e->getMessage()]);

            return back()->withInput()->with('error', 'Erro ao actualizar utilizador.');
        }
    }

    public function destroy(User $user)
    {
        // Protecção: impedir apagar o próprio admin
        if ((int) auth()->id() === (int) $user->id) {
            return back()->with('error', 'Não pode eliminar o seu próprio utilizador.');
        }

        try {
            $user->delete();

            return back()->with('success', 'Utilizador eliminado.');
        } catch (\Throwable $e) {
            Log::error('Erro ao eliminar utilizador', ['error' => $e->getMessage()]);

            return back()->with('error', 'Erro ao eliminar utilizador.');
        }
    }

    public function toggle(User $user)
    {
        if ((int) auth()->id() === (int) $user->id) {
            return back()->with('error', 'Não pode desactivar a sua própria conta.');
        }

        $user->is_active = ! $user->is_active;
        $user->save();

        return back()->with('success', 'Estado do utilizador actualizado.');
    }

    private function roles(): array
    {
        return [
            'admin' => 'Administrador Municipal',
            'supervisor' => 'Supervisor/Operador',
            'registador' => 'Registador de Pontos',
            'motorista' => 'Motorista',
        ];
    }
}
