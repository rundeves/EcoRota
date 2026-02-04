@php
    $isEdit = isset($user);
    $roles = $roles ?? [
        'admin' => 'Administrador Municipal',
        'supervisor' => 'Supervisor/Operador',
        'registador' => 'Registador de Pontos',
        'motorista' => 'Motorista',
    ];

    $val = fn($k, $d = null) => old($k, $isEdit ? data_get($user, $k, $d) : $d);
@endphp

<div class="row g-3">
    <div class="col-12 col-lg-6">
        <div class="app-card p-3 p-lg-4">
            <div class="fw-semibold mb-3"><i class='bx bx-id-card'></i> Dados do utilizador</div>

            <div class="mb-3">
                <label class="form-label">Nome completo <span class="text-danger">*</span></label>
                <input class="form-control form-control-lg" name="name" value="{{ $val('name') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email <span class="text-danger">*</span></label>
                <input class="form-control form-control-lg" type="email" name="email" value="{{ $val('email') }}"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">Perfil <span class="text-danger">*</span></label>
                <select class="form-select form-select-lg" name="role" required>
                    @foreach ($roles as $k => $label)
                        <option value="{{ $k }}" @selected($val('role', 'motorista') === $k)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div class="d-flex gap-3 flex-wrap">
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active"
                        @checked((bool) $val('is_active', true))>
                    <label class="form-check-label" for="is_active">Conta activa</label>
                </div>

                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="must_change_password" value="1"
                        id="must_change_password" @checked((bool) $val('must_change_password', true))>
                    <label class="form-check-label" for="must_change_password">Exigir troca de palavra-passe</label>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-6">
        <div class="app-card p-3 p-lg-4">
            <div class="fw-semibold mb-3"><i class='bx bx-lock'></i> Segurança</div>

            <div class="mb-3">
                <label class="form-label">{{ $isEdit ? 'Nova palavra-passe (opcional)' : 'Palavra-passe' }}
                    {{ $isEdit ? '' : '*' }}</label>
                <input class="form-control form-control-lg" type="password" name="password"
                    {{ $isEdit ? '' : 'required' }}>
                <div class="form-text">
                    Mínimo 6 caracteres. Em edição, deixe em branco para manter a actual.
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Confirmar palavra-passe {{ $isEdit ? '' : '*' }}</label>
                <input class="form-control form-control-lg" type="password" name="password_confirmation"
                    {{ $isEdit ? '' : 'required' }}>
            </div>

            @if ($isEdit)
                <hr>
                <div class="small text-secondary">
                    <div><b>Último login:</b>
                        {{ $user->last_login_at ? $user->last_login_at->format('d/m/Y H:i') : '—' }}</div>
                    <div><b>IP:</b> {{ $user->last_login_ip ?? '—' }}</div>
                </div>
            @endif
        </div>
    </div>
</div>
