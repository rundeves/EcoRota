@extends('layouts.app')

@section('title', 'Ponto')
@section('page_title', 'Ponto de Recolha')
@section('page_subtitle', $ponto->codigo . ' • ' . $ponto->titulo)

@push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <style>
        #showMap {
            height: 38vh;
            min-height: 280px;
            border-radius: 16px;
            overflow: hidden;
        }
    </style>
@endpush

@section('content')
    @php
        $badge = match ($ponto->estado) {
            'activo' => 'text-bg-success',
            'inactivo' => 'text-bg-secondary',
            'bloqueado' => 'text-bg-danger',
            'temporario' => 'text-bg-warning',
            default => 'text-bg-light text-dark border',
        };
    @endphp

    <div class="row g-3">
        <div class="col-12">
            <div class="app-card p-3 p-lg-4">
                <div class="d-flex justify-content-between flex-wrap gap-2">
                    <div>
                        <div class="d-flex align-items-center gap-2">
                            <h5 class="mb-0">{{ $ponto->codigo }}</h5>
                            <span class="badge {{ $badge }}">{{ strtoupper($ponto->estado) }}</span>
                        </div>
                        <div class="text-secondary mt-1">{{ $ponto->titulo }} • {{ $ponto->bairro?->nome }}</div>
                    </div>
                    <div class="d-flex gap-2 flex-wrap">
                        <a class="btn btn-light border" href="{{ route('pontos.index') }}"><i class='bx bx-arrow-back'></i>
                            Voltar</a>
                        @if (\App\Support\Access::can((string) auth()->user()->role, 'pontos_manage'))
                            <a class="btn btn-primary" href="{{ route('pontos.edit', $ponto) }}"><i class='bx bx-edit'></i>
                                Editar</a>
                        @endif
                    </div>
                </div>

                <div class="row g-3 mt-2">
                    <div class="col-12 col-lg-7">
                        <div id="showMap"></div>
                    </div>
                    <div class="col-12 col-lg-5">
                        <div class="app-card p-3">
                            <div class="fw-semibold mb-2"><i class='bx bx-detail'></i> Detalhes</div>
                            <div class="small text-secondary">Tipo</div>
                            <div class="fw-semibold mb-2">{{ str_replace('_', ' ', $ponto->tipo) }}</div>

                            <div class="small text-secondary">Frequência</div>
                            <div class="fw-semibold mb-2">{{ str_replace('_', ' ', $ponto->frequencia) }}</div>

                            <div class="small text-secondary">Coordenadas</div>
                            <div class="fw-semibold mb-2">{{ $ponto->lat }}, {{ $ponto->lng }}</div>

                            <div class="small text-secondary">Referência</div>
                            <div class="fw-semibold">{{ $ponto->endereco_ref ?: '—' }}</div>

                            @if ($ponto->descricao)
                                <hr>
                                <div class="small text-secondary">Descrição</div>
                                <div class="mt-1">{{ $ponto->descricao }}</div>
                            @endif
                        </div>
                    </div>
                </div>

                @if ($ponto->fotos->count())
                    <hr class="my-3">
                    <div class="fw-semibold mb-2"><i class='bx bx-image'></i> Fotos</div>
                    <div class="row g-2">
                        @foreach ($ponto->fotos as $foto)
                            <div class="col-6 col-md-4 col-lg-3">
                                <div class="app-card p-2">
                                    <img class="img-fluid rounded" src="{{ asset('storage/' . $foto->path) }}"
                                        alt="foto">
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        const map = L.map('showMap').setView([{{ (float) $ponto->lat }}, {{ (float) $ponto->lng }}], 16);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 20,
            attribution: '&copy; OpenStreetMap'
        }).addTo(map);

        L.marker([{{ (float) $ponto->lat }}, {{ (float) $ponto->lng }}]).addTo(map)
            .bindPopup(`{{ $ponto->codigo }} — {{ addslashes($ponto->titulo) }}`).openPopup();
    </script>
@endpush
