@extends('layouts.app')
@section('title', 'Executar rota')
@section('page_title', 'Executar rota')
@section('page_subtitle', $rota->codigo . ' • ' . $rota->data?->format('d/m/Y') . ' • ' . strtoupper($rota->turno))

@push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <style>
        #map {
            height: 34vh;
            min-height: 240px;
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
                <div class="text-secondary mt-1">Bairro: {{ $rota->bairro?->nome ?? 'Misto' }}</div>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                <a class="btn btn-light border" href="{{ route('motorista.rotas.index') }}"><i class='bx bx-arrow-back'></i>
                    Voltar</a>
                <a class="btn btn-outline-secondary" href="{{ route('exports.rotas.pdf', $rota) }}">
                    <i class='bx bxs-file-pdf'></i> PDF
                </a>
                @if ($rota->estado === 'planeada')
                    <form method="POST" action="{{ route('motorista.rotas.start', $rota) }}">
                        @csrf @method('PATCH')
                        <button class="btn btn-primary"><i class='bx bx-play'></i> Iniciar</button>
                    </form>
                @endif

                @if ($rota->estado === 'em_execucao')
                    <form method="POST" action="{{ route('motorista.rotas.finish', $rota) }}">
                        @csrf @method('PATCH')
                        <button class="btn btn-success"><i class='bx bx-check'></i> Finalizar</button>
                    </form>
                @endif
            </div>
        </div>

        <div class="mt-3" id="map"></div>

        <hr class="my-3">

        <div class="fw-semibold mb-2"><i class='bx bx-list-check'></i> Pontos</div>

        @foreach ($rota->itens as $it)
            @php
                $p = $it->ponto;
                $statusClass = match ($it->estado) {
                    'pendente' => 'text-bg-secondary',
                    'recolhido' => 'text-bg-success',
                    'falha' => 'text-bg-danger',
                    'ignorado' => 'text-bg-warning',
                    default => 'text-bg-light text-dark border',
                };
                $navUrl = $p ? 'https://www.google.com/maps?q=' . urlencode($p->lat . ',' . $p->lng) : '#';
            @endphp

            <div class="app-card p-3 mb-2">
                <div class="d-flex justify-content-between align-items-start gap-2">
                    <div>
                        <div class="fw-semibold">{{ $it->ordem }}. {{ $p?->codigo }} — {{ $p?->titulo }}</div>
                        <div class="text-secondary small">{{ $p?->bairro?->nome }} • {{ $p?->lat }},
                            {{ $p?->lng }}</div>
                    </div>
                    <span class="badge {{ $statusClass }}">{{ strtoupper($it->estado) }}</span>
                </div>

                <div class="d-flex gap-2 flex-wrap mt-2">
                    <a class="btn btn-light border" target="_blank" href="{{ $navUrl }}">
                        <i class='bx bx-navigation'></i> Navegar
                    </a>

                    @if ($rota->estado === 'em_execucao' && $it->estado === 'pendente')
                        <button class="btn btn-success" type="button" data-bs-toggle="collapse"
                            data-bs-target="#mark{{ $it->id }}">
                            <i class='bx bx-check'></i> Marcar
                        </button>
                    @endif
                </div>

                <div class="collapse mt-2" id="mark{{ $it->id }}">
                    <form method="POST" action="{{ route('motorista.rotas.itens.mark', [$rota, $it]) }}"
                        enctype="multipart/form-data">
                        @csrf @method('PATCH')

                        <input type="hidden" name="gps_lat" class="gps_lat">
                        <input type="hidden" name="gps_lng" class="gps_lng">

                        <div class="row g-2">
                            <div class="col-12 col-md-4">
                                <label class="form-label">Estado</label>
                                <select class="form-select" name="estado" required>
                                    <option value="recolhido">Recolhido</option>
                                    <option value="falha">Falha</option>
                                    <option value="ignorado">Ignorado</option>
                                </select>
                            </div>

                            <div class="col-12 col-md-8">
                                <label class="form-label">Nota (opcional)</label>
                                <input class="form-control" name="nota" placeholder="Ex.: sem acesso, rua bloqueada...">
                            </div>

                            <div class="col-12">
                                <label class="form-label">Foto (opcional)</label>
                                <input class="form-control" type="file" name="foto" accept="image/*">
                                <div class="text-secondary small mt-1">Antes de guardar, o sistema tenta captar o GPS do
                                    dispositivo.</div>
                            </div>
                        </div>

                        <div class="mt-2 d-flex justify-content-end gap-2">
                            <button type="button" class="btn btn-light border btnGPS"><i
                                    class='bx bx-current-location'></i> Captar GPS</button>
                            <button class="btn btn-primary"><i class='bx bx-save'></i> Guardar</button>
                        </div>
                    </form>
                </div>

                @if ($it->marcado_em)
                    <div class="text-secondary small mt-2">
                        Marcado em: {{ $it->marcado_em->format('d/m/Y H:i') }}
                        @if ($it->marcado_lat && $it->marcado_lng)
                            • GPS: {{ $it->marcado_lat }}, {{ $it->marcado_lng }}
                        @endif
                    </div>
                @endif

                @if ($it->comprovativo_path)
                    <div class="mt-2">
                        <a class="btn btn-sm btn-outline-secondary" target="_blank"
                            href="{{ asset('storage/' . $it->comprovativo_path) }}">
                            <i class='bx bx-image'></i> Ver comprovativo
                        </a>
                    </div>
                @endif
            </div>
        @endforeach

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
            if (!p.lat || !p.lng) return;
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

        function captureGPS(form) {
            return new Promise((resolve) => {
                if (!navigator.geolocation) {
                    resolve(null);
                    return;
                }
                navigator.geolocation.getCurrentPosition(
                    (pos) => resolve({
                        lat: pos.coords.latitude,
                        lng: pos.coords.longitude
                    }),
                    () => resolve(null), {
                        enableHighAccuracy: true,
                        timeout: 12000,
                        maximumAge: 0
                    }
                );
            });
        }

        // botão "Captar GPS" e antes do submit
        document.querySelectorAll('.btnGPS').forEach(btn => {
            btn.addEventListener('click', async () => {
                const form = btn.closest('form');
                const gps = await captureGPS(form);
                if (!gps) {
                    alert('Não foi possível captar GPS. Verifique permissões.');
                    return;
                }
                form.querySelector('.gps_lat').value = gps.lat;
                form.querySelector('.gps_lng').value = gps.lng;
                alert('GPS captado com sucesso.');
            });
        });

        document.querySelectorAll('form[action*="/marcar"]').forEach(form => {
            form.addEventListener('submit', async (e) => {
                // tenta captar GPS automaticamente, se ainda não existe
                if (!form.querySelector('.gps_lat').value || !form.querySelector('.gps_lng').value) {
                    const gps = await captureGPS(form);
                    if (gps) {
                        form.querySelector('.gps_lat').value = gps.lat;
                        form.querySelector('.gps_lng').value = gps.lng;
                    }
                }
            });
        });
    </script>
@endpush
