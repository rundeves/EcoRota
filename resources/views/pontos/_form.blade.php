@php
    $isEdit = isset($ponto);
    $val = fn($k, $d = null) => old($k, $isEdit ? data_get($ponto, $k, $d) : $d);
@endphp

@push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <style>
        #pickMap {
            height: 46vh;
            min-height: 320px;
            border-radius: 16px;
            overflow: hidden;
        }

        .hint {
            font-size: 12px;
            color: var(--bs-secondary-color);
        }
    </style>
@endpush

<div class="row g-3">
    <div class="col-12 col-xl-6">
        <div class="app-card p-3 p-lg-4">
            <div class="fw-semibold mb-3"><i class='bx bx-map-pin'></i> Localização</div>

            <div class="d-flex gap-2 flex-wrap mb-2">
                <button type="button" class="btn btn-light border" id="btnGPS">
                    <i class='bx bx-current-location'></i> Obter GPS
                </button>
                <span class="hint">Clique no mapa ou arraste o marcador para ajustar.</span>
            </div>

            <div id="pickMap"></div>

            <div class="row g-2 mt-3">
                <div class="col-6">
                    <label class="form-label">Latitude *</label>
                    <input class="form-control" name="lat" id="lat" value="{{ $val('lat') }}" required>
                </div>
                <div class="col-6">
                    <label class="form-label">Longitude *</label>
                    <input class="form-control" name="lng" id="lng" value="{{ $val('lng') }}" required>
                </div>
            </div>

            <div class="mt-3">
                <label class="form-label">Referência / Endereço (opcional)</label>
                <input class="form-control" name="endereco_ref" value="{{ $val('endereco_ref') }}"
                    placeholder="Ex.: Próximo ao mercado...">
            </div>
        </div>
    </div>

    <div class="col-12 col-xl-6">
        <div class="app-card p-3 p-lg-4">
            <div class="fw-semibold mb-3"><i class='bx bx-detail'></i> Dados do ponto</div>

            <div class="mb-3">
                <label class="form-label">Bairro *</label>
                <select class="form-select" name="bairro_id" required>
                    <option value="">— Selecionar —</option>
                    @foreach ($bairros as $b)
                        <option value="{{ $b->id }}" @selected((string) $val('bairro_id') === (string) $b->id)>{{ $b->nome }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Título *</label>
                <input class="form-control" name="titulo" value="{{ $val('titulo') }}" required
                    placeholder="Ex.: Contentor Mercado Central">
            </div>

            <div class="mb-3">
                <label class="form-label">Descrição (opcional)</label>
                <textarea class="form-control" name="descricao" rows="3" placeholder="Observações, acesso, horário...">{{ $val('descricao') }}</textarea>
            </div>

            <div class="row g-2">
                <div class="col-6">
                    <label class="form-label">Tipo *</label>
                    <select class="form-select" name="tipo" required>
                        @foreach (['contentor', 'lixeira', 'ponto_temporario', 'outro'] as $t)
                            <option value="{{ $t }}" @selected($val('tipo', 'contentor') === $t)>
                                {{ str_replace('_', ' ', $t) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6">
                    <label class="form-label">Frequência *</label>
                    <select class="form-select" name="frequencia" required>
                        @foreach (['diaria', 'semanal', 'quinzenal', 'mensal', 'sob_demanda'] as $f)
                            <option value="{{ $f }}" @selected($val('frequencia', 'diaria') === $f)>
                                {{ str_replace('_', ' ', $f) }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="row g-2 mt-2">
                <div class="col-6">
                    <label class="form-label">Estado *</label>
                    <select class="form-select" name="estado" required>
                        @foreach (['activo', 'inactivo', 'bloqueado', 'temporario'] as $e)
                            <option value="{{ $e }}" @selected($val('estado', 'activo') === $e)>{{ ucfirst($e) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6">
                    <label class="form-label">Raio validação (m)</label>
                    <input class="form-control" type="number" name="raio_validacao_m"
                        value="{{ $val('raio_validacao_m', 80) }}" min="10" max="1000">
                </div>
            </div>

            <hr class="my-3">

            <div>
                <label class="form-label">Fotos (até 6)</label>
                <input class="form-control" type="file" name="fotos[]" multiple accept="image/*">
                <div class="hint mt-1">Recomendado: uma foto do ponto e uma do acesso.</div>
            </div>

            @if ($isEdit && $ponto->fotos?->count())
                <div class="mt-3">
                    <div class="fw-semibold mb-2">Fotos atuais</div>
                    <div class="row g-2">
                        @foreach ($ponto->fotos as $foto)
                            <div class="col-4 col-md-3">
                                <div class="app-card p-2">
                                    <img class="img-fluid rounded" src="{{ asset('storage/' . $foto->path) }}"
                                        alt="foto">
                                    <form method="POST" action="{{ route('pontos.fotos.destroy', [$ponto, $foto]) }}"
                                        class="mt-2">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger w-100" type="submit">
                                            <i class='bx bx-trash'></i> Remover
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

        </div>
    </div>
</div>

@push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        const latInput = document.getElementById('lat');
        const lngInput = document.getElementById('lng');

        const fallback = [-19.1167, 33.4833]; // Chimoio
        const initialLat = parseFloat(latInput.value || fallback[0]);
        const initialLng = parseFloat(lngInput.value || fallback[1]);

        const map = L.map('pickMap');
        map.setView([initialLat, initialLng], 15);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 20,
            attribution: '&copy; OpenStreetMap'
        }).addTo(map);

        let marker = L.marker([initialLat, initialLng], {
            draggable: true
        }).addTo(map);

        function setLatLng(lat, lng, zoom = null) {
            latInput.value = Number(lat).toFixed(7);
            lngInput.value = Number(lng).toFixed(7);
            marker.setLatLng([lat, lng]);
            if (zoom !== null) map.setView([lat, lng], zoom);
        }

        marker.on('dragend', () => {
            const p = marker.getLatLng();
            setLatLng(p.lat, p.lng, null);
        });

        map.on('click', (e) => {
            setLatLng(e.latlng.lat, e.latlng.lng, null);
        });

        document.getElementById('btnGPS').addEventListener('click', () => {
            if (!navigator.geolocation) {
                alert('Geolocalização não suportada neste dispositivo.');
                return;
            }
            navigator.geolocation.getCurrentPosition(
                (pos) => {
                    setLatLng(pos.coords.latitude, pos.coords.longitude, 17);
                },
                (err) => {
                    alert('Não foi possível obter GPS. Verifique permissões e localização.');
                }, {
                    enableHighAccuracy: true,
                    timeout: 12000,
                    maximumAge: 0
                }
            );
        });
    </script>
@endpush
