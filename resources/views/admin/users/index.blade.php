@extends('layouts.app')

@section('title', 'Utilizadores')
@section('page_title', 'Utilizadores')
@section('page_subtitle', 'Gestão de contas • Admin')

@section('content')
    @php
        $roleLabels = [
            'admin' => 'Administrador',
            'supervisor' => 'Supervisor',
            'registador' => 'Registador',
            'motorista' => 'Motorista',
        ];
        $badge = fn($r) => match ($r) {
            'admin' => 'text-bg-dark',
            'supervisor' => 'text-bg-primary',
            'registador' => 'text-bg-success',
            'motorista' => 'text-bg-warning',
            default => 'text-bg-secondary',
        };
    @endphp

    <div class="row g-3">
        <div class="col-12">
            <div class="app-card p-3 p-lg-4">
                <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
                    <div>
                        <h5 class="mb-1">Gestão de Utilizadores</h5>
                        <div class="text-secondary">Crie, edite, active/desactive e controle acessos por perfil.</div>
                    </div>
                    <a href="{{ route('users.create') }}" class="btn btn-primary">
                        <i class='bx bx-plus'></i> Novo utilizador
                    </a>
                </div>

                <form class="row g-2 mt-3" method="GET" action="{{ route('users.index') }}">
                    <div class="col-12 col-md-7">
                        <input type="text" name="q" value="{{ $q }}" class="form-control"
                            placeholder="Pesquisar por nome ou email...">
                    </div>
                    <div class="col-8 col-md-3">
                        <select name="role" class="form-select">
                            <option value="">Todos os perfis</option>
                            <option value="admin" @selected($role === 'admin')>Administrador</option>
                            <option value="supervisor" @selected($role === 'supervisor')>Supervisor</option>
                            <option value="registador" @selected($role === 'registador')>Registador</option>
                            <option value="motorista" @selected($role === 'motorista')>Motorista</option>
                        </select>
                    </div>
                    <div class="col-4 col-md-2 d-grid">
                        <button class="btn btn-outline-secondary">
                            <i class='bx bx-search'></i> Filtrar
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-12">
            <div class="app-card p-0 overflow-hidden">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Utilizador</th>
                                <th class="d-none d-md-table-cell">Perfil</th>
                                <th class="d-none d-md-table-cell">Estado</th>
                                <th class="d-none d-lg-table-cell">Último login</th>
                                <th class="text-end">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($users as $u)
                                <tr>
                                    <td>
                                        <div class="fw-semibold">{{ $u->name }}</div>
                                        <div class="text-secondary small">{{ $u->email }}</div>
                                        <div class="d-md-none mt-1">
                                            <span
                                                class="badge {{ $badge($u->role) }}">{{ $roleLabels[$u->role] ?? strtoupper($u->role) }}</span>
                                            <span
                                                class="badge {{ $u->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">
                                                {{ $u->is_active ? 'Activo' : 'Inactivo' }}
                                            </span>
                                        </div>
                                    </td>

                                    <td class="d-none d-md-table-cell">
                                        <span
                                            class="badge {{ $badge($u->role) }}">{{ $roleLabels[$u->role] ?? strtoupper($u->role) }}</span>
                                    </td>

                                    <td class="d-none d-md-table-cell">
                                        <span class="badge {{ $u->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">
                                            {{ $u->is_active ? 'Activo' : 'Inactivo' }}
                                        </span>
                                    </td>

                                    <td class="d-none d-lg-table-cell">
                                        <div class="small text-secondary">
                                            {{ $u->last_login_at ? $u->last_login_at->format('d/m/Y H:i') : '—' }}
                                            @if ($u->last_login_ip)
                                                <div>IP: {{ $u->last_login_ip }}</div>
                                            @endif
                                        </div>
                                    </td>

                                    <td class="text-end">
                                        <div class="d-inline-flex gap-1">
                                            <a class="btn btn-sm btn-light border"
                                                href="{{ route('users.edit', $u) }}">
                                                <i class='bx bx-edit'></i>
                                            </a>

                                            <form method="POST" action="{{ route('users.toggle', $u) }}">
                                                @csrf @method('PATCH')
                                                <button class="btn btn-sm btn-light border" title="Activar/Desactivar">
                                                    <i class='bx {{ $u->is_active ? 'bx-user-x' : 'bx-user-check' }}'></i>
                                                </button>
                                            </form>

                                            <form method="POST" action="{{ route('users.destroy', $u) }}"
                                                onsubmit="return confirm('Eliminar utilizador? Esta ação não pode ser desfeita.');">
                                                @csrf @method('DELETE')
                                                <button class="btn btn-sm btn-outline-danger"
                                                    {{ auth()->id() === $u->id ? 'disabled' : '' }}>
                                                    <i class='bx bx-trash'></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-secondary p-4">Sem registos.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="p-3">
                    {{ $users->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
