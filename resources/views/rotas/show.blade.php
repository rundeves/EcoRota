@extends('layouts.app')
@section('title', 'Rota')
@section('page_title', 'Rota')
@section('page_subtitle', $rota->codigo)

@push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <style>
        #map {
            height: 40vh;
            min-height: 280px;
            border-radius: 16px;
            overflow: hidden
        }
    </style>
@endpush

@section('content')
    @php
        $badge = match ($rota->estado) {
            'planeada' => 'text-bg-secondary',
            'em_execucao' => 'text-bg-primary',
            'concluida' => 'text-bg-success',
            'cancelada' => 'text-bg-dark',
            default => 'text-bg-light text-dark border',
        };
    @endphp

    <div class="app-card p-3 p-lg-4">
        <div class="d-flex justify-content-between flex-wrap gap-2">
            <div>
                <div class="d-flex align-items-center gap-2">
                    <h5 class="mb-0">{{ $rota->codigo }}</h5>
                    <span class="badge {{ $badge }}">{{ strtoupper($rota->estado) }}</span>
                </div>
                <div class="text-secondary mt-1">
                    {{ $rota->data?->format('d/m/Y') }} • {{ strtoupper($rota->turno) }} • Motorista:
                    {{ $rota->motorista?->name }}
                </div>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                <a class="btn btn-light border" href="{{ route('rotas.index') }}"><i class='bx bx-arrow-back'></i> Voltar</a>
                <a class="btn btn-outline-secondary" href="{{ route('exports.rotas.pdf', $rota) }}">
                    <i class='bx bxs-file-pdf'></i> PDF da Rota
                </a>
                @if ($rota->estado === 'planeada')
                    <a class="btn btn-primary" href="{{ route('rotas.edit', $rota) }}"><i class='bx bx-edit'></i> Editar</a>
                @endif
            </div>
        </div>

        <div class="row g-3 mt-2">
            <div class="col-12 col-lg-7">
                <div id="map"></div>
            </div>
            <div class="col-12 col-lg-5">
                <div class="app-card p-3">
                    <div class="fw-semibold mb-2"><i class='bx bx-stats'></i> Progresso</div>
                    <div class="small text-secondary">{{ $rota->pontos_concluidos }}/{{ $rota->total_pontos }} concluídos
                    </div>
                    @php $pct = $rota->total_pontos ? round(($rota->pontos_concluidos/$rota->total_pontos)*100) : 0; @endphp
                    <div class="progress mt-1" style="height:8px">
                        <div class="progress-bar" style="width:{{ $pct }}%"></div>
                    </div>

                    <hr>
                    <div class="fw-semibold mb-2"><i class='bx bx-list-ol'></i> Itens</div>
                    <div style="max-height:36vh;overflow:auto">
                        @foreach ($rota->itens as $it)
                            <div class="d-flex align-items-start justify-content-between border-bottom py-2">
                                <div>
                                    <div class="fw-semibold">{{ $it->ordem }}. {{ $it->ponto?->codigo }} —
                                        {{ $it->ponto?->titulo }}</div>
                                    <div class="text-secondary small">{{ $it->ponto?->bairro?->nome }}</div>
                                </div>
                                <span class="badge text-bg-light border">{{ strtoupper($it->estado) }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        const POINTS = @json($mapPoints);
        const map = L.map('map');
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 20,
            attribution: '&copy; OpenStreetMap'
        }).addTo(map);

        const latlngs = [];
        POINTS.forEach((p, idx) => {
            const ll = [p.lat, p.lng];
            latlngs.push(ll);
            L.marker(ll).addTo(map).bindPopup(`<b>${idx+1}. ${p.codigo}</b><br>${p.titulo}`);
        });

        if (latlngs.length) {
            const poly = L.polyline(latlngs).addTo(map);
            map.fitBounds(poly.getBounds(), {
                padding: [18, 18]
            });
        } else {
            map.setView([-19.1167, 33.4833], 13);
        }
    </script>
@endpush
