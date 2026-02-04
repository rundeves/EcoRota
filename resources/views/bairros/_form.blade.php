@php
    $isEdit = isset($bairro);
    $val = fn($k, $d = null) => old($k, $isEdit ? data_get($bairro, $k, $d) : $d);
@endphp

<div class="row g-3">
    <div class="col-12 col-lg-6">
        <label class="form-label">Nome *</label>
        <input class="form-control form-control-lg" name="nome" value="{{ $val('nome') }}" required>
    </div>
    <div class="col-12 col-lg-6">
        <label class="form-label">Zona (opcional)</label>
        <input class="form-control form-control-lg" name="zona" value="{{ $val('zona') }}">
    </div>
    <div class="col-6">
        <label class="form-label">Prioridade *</label>
        <select class="form-select form-select-lg" name="prioridade" required>
            @foreach (['baixa', 'media', 'alta'] as $p)
                <option value="{{ $p }}" @selected($val('prioridade', 'media') === $p)>{{ strtoupper($p) }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-6 d-flex align-items-end">
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" name="ativo" value="1" id="ativo"
                @checked((bool) $val('ativo', true))>
            <label class="form-check-label" for="ativo">Activo</label>
        </div>
    </div>
</div>
