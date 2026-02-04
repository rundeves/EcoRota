@extends('layouts.app')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')
@section('page_subtitle', 'Resumo operacional • ECO-ROTA')
@section('content')
    @php
        $role = (string) ($u->role ?? 'motorista');
        $badge = match ($role) {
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
                <div class="d-flex align-items-start justify-content-between flex-wrap gap-2">
                    <div>
                        <div class="d-flex align-items-center gap-2">
                            <h5 class="mb-0">Bem-vindo, {{ $u->name }}</h5>
                            <span class="badge {{ $badge }}">{{ strtoupper($role) }}</span>
                        </div>
                        <div class="text-secondary mt-1">
                            Hoje vamos ligar estes números aos módulos de Pontos e Rotas.
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <span class="badge text-bg-light border"><i class='bx bx-mobile-alt'></i> Mobile-first</span>
                        <span class="badge text-bg-light border"><i class='bx bx-map'></i> Mapa + Rotas</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="app-card p-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-secondary small">Pontos</div>
                        <div class="fs-4 fw-bold">{{ $stats['pontos_total'] }}</div>
                    </div>
                    <i class='bx bxs-map-pin fs-2 text-secondary'></i>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="app-card p-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-secondary small">Rotas hoje</div>
                        <div class="fs-4 fw-bold">{{ $stats['rotas_hoje'] }}</div>
                    </div>
                    <i class='bx bxs-route fs-2 text-secondary'></i>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="app-card p-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-secondary small">Concluídas</div>
                        <div class="fs-4 fw-bold">{{ $stats['concluidas_hoje'] }}</div>
                    </div>
                    <i class='bx bxs-check-circle fs-2 text-secondary'></i>
                </div>
            </div>
        </div>

        <div class="col-6 col-lg-3">
            <div class="app-card p-3">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-secondary small">Falhas</div>
                        <div class="fs-4 fw-bold">{{ $stats['falhas_hoje'] }}</div>
                    </div>
                    <i class='bx bxs-error-circle fs-2 text-secondary'></i>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="app-card p-3 p-lg-4">
                <div class="fw-semibold mb-2"><i class='bx bx-target-lock'></i> Próximo passo</div>
                <div class="text-secondary">
                    No <b>Módulo 2</b> vamos construir o núcleo: <b>Bairros + Pontos de Recolha</b> com mapa
                    (Leaflet/OpenStreetMap),
                    incluindo criação por GPS, lista premium, filtros e permissões.
                </div>
            </div>
        </div>
    </div>
@endsection
