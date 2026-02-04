@extends('layouts.app')

@section('title', 'Pontos')
@section('page_title', 'Pontos de Recolha')
@section('page_subtitle', 'Mapa + Lista • Leaflet/OSM')

@push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <style>
        #map {
            height: 56vh;
            min-height: 340px;
            border-radius: 16px;
            overflow: hidden;
        }

        .chip {
            border: 1px solid rgba(148, 163, 184, .28);
            border-radius: 999px;
            padding: 6px 10px;
            font-size: 12px;
        }

        .mini {
            font-size: 12px;
        }
    </style>
@endpush

@section('content')
    @php
        $estadoBadge = fn($e) => match ($e) {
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
                <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
                    <div>
                        <h5 class="mb-1">Pontos de Recolha</h5>
                        <div class="text-secondary">Filtra, visualiza no mapa e abre o detalhe do ponto.</div>
                    </div>
                    <div class="d-flex gap-2 flex-wrap">
                        @if (\App\Support\Access::can((string) auth()->user()->role, 'pontos_manage'))
                            <a class="btn btn-primary" href="{{ route('pontos.create') }}">
                                <i class='bx bx-plus'></i> Novo ponto
                            </a>
                        @endif
                        <a class="btn btn-light border" href="{{ route('bairros.index') }}">
                            <i class='bx bx-buildings'></i> Bairros
                        </a>
                    </div>
                </div>

                <form class="row g-2 mt-3" method="GET" action="{{ route('pontos.index') }}">
                    <div class="col-12 col-lg-4">
                        <input class="form-control" name="q" value="{{ $q }}"
                            placeholder="Pesquisar (código, título, referência)...">
                    </div>
                    <div class="col-6 col-lg-3">
                        <select class="form-select" name="bairro_id">
                            <option value="">Todos os bairros</option>
                            @foreach ($bairros as $b)
                                <option value="{{ $b->id }}" @selected((string) $bairroId === (string) $b->id)>{{ $b->nome }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-6 col-lg-2">
                        <select class="form-select" name="estado">
                            <option value="">Todos estados</option>
                            @foreach (['activo', 'inactivo', 'bloqueado', 'temporario'] as $e)
                                <option value="{{ $e }}" @selected($estado === $e)>{{ ucfirst($e) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-6 col-lg-2">
                        <select class="form-select" name="tipo">
                            <option value="">Todos tipos</option>
                            @foreach (['contentor', 'lixeira', 'ponto_temporario', 'outro'] as $t)
                                <option value="{{ $t }}" @selected($tipo === $t)>
                                    {{ str_replace('_', ' ', $t) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-6 col-lg-1 d-grid">
                        <button class="btn btn-outline-secondary"><i class='bx bx-filter'></i></button>
                    </div>
                </form>
            </div>
        </div>

        <div class="col-12 col-xl-6">
            <div class="app-card p-3 p-lg-4">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <div class="fw-semibold"><i class='bx bx-map'></i> Mapa</div>
                    <div class="chip text-secondary"><i class='bx bx-info-circle'></i> Toque num marcador</div>
                </div>
                <div id="map"></div>
                <div class="text-secondary mini mt-2">
                    Dica: em tablet, use “split view”. Em telemóvel, a lista aparece abaixo.
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-6">
            <div class="app-card p-0 overflow-hidden">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Ponto</th>
                                <th class="d-none d-md-table-cell">Bairro</th>
                                <th class="d-none d-md-table-cell">Estado</th>
                                <th class="text-end">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pontos as $p)
                                <tr data-point-id="{{ $p->id }}">
                                    <td>
                                        <div class="fw-semibold">{{ $p->codigo }} — {{ $p->titulo }}</div>
                                        <div class="text-secondary small">
                                            {{ str_replace('_', ' ', $p->tipo) }} •
                                            {{ str_replace('_', ' ', $p->frequencia) }}
                                            <span class="ms-2">({{ $p->lat }}, {{ $p->lng }})</span>
                                        </div>
                                    </td>
                                    <td class="d-none d-md-table-cell">{{ $p->bairro?->nome ?? '—' }}</td>
                                    <td class="d-none d-md-table-cell">
                                        <span
                                            class="badge {{ $estadoBadge($p->estado) }}">{{ strtoupper($p->estado) }}</span>
                                    </td>
                                    <td class="text-end">
                                        <div class="d-inline-flex gap-1">
                                            <a class="btn btn-sm btn-light border" href="{{ route('pontos.show', $p) }}"><i
                                                    class='bx bx-show'></i></a>
                                            @if (\App\Support\Access::can((string) auth()->user()->role, 'pontos_manage'))
                                                <a class="btn btn-sm btn-light border"
                                                    href="{{ route('pontos.edit', $p) }}"><i class='bx bx-edit'></i></a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-secondary p-4">Sem registos.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="p-3">{{ $pontos->links() }}</div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        const MAP_POINTS = @json($mapPoints);

        const map = L.map('map', {
            zoomControl: true
        });
        const fallbackCenter = [-19.1167, 33.4833]; // Chimoio (ajusta depois)
        map.setView(fallbackCenter, 13);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 20,
            attribution: '&copy; OpenStreetMap'
        }).addTo(map);

        const bounds = [];
        const markersById = new Map();

        function badgeColor(estado) {
            switch (estado) {
                case 'activo':
                    return '#16a34a';
                case 'bloqueado':
                    return '#dc2626';
                case 'temporario':
                    return '#f59e0b';
                case 'inactivo':
                    return '#64748b';
                default:
                    return '#475569';
            }
        }

        MAP_POINTS.forEach(p => {
            const m = L.circleMarker([p.lat, p.lng], {
                radius: 9,
                color: badgeColor(p.estado),
                weight: 2,
                fillOpacity: 0.6
            }).addTo(map);

            m.bindPopup(`
      <div style="min-width:220px">
        <div style="font-weight:700">${p.codigo}</div>
        <div style="margin-top:2px">${p.titulo}</div>
        <div style="margin-top:6px;font-size:12px;color:#64748b">
          ${p.bairro ?? '—'} • ${p.tipo} • ${p.estado}
        </div>
        <div style="margin-top:10px;display:flex;gap:8px">
          <a href="${p.show_url}" class="btn btn-sm btn-primary">Ver</a>
          <a href="${p.edit_url}" class="btn btn-sm btn-light border">Editar</a>
        </div>
      </div>
    `);

            markersById.set(p.id, m);
            bounds.push([p.lat, p.lng]);
        });

        if (bounds.length) {
            map.fitBounds(bounds, {
                padding: [24, 24]
            });
        }

        // clique na linha destaca marcador
        document.querySelectorAll('tr[data-point-id]').forEach(tr => {
            tr.addEventListener('click', () => {
                const id = Number(tr.getAttribute('data-point-id'));
                const m = markersById.get(id);
                if (m) {
                    map.setView(m.getLatLng(), Math.max(map.getZoom(), 16));
                    m.openPopup();
                }
            });
        });
    </script>
@endpush
