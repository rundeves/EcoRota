@extends('layouts.app')
@section('title','Editar rota')
@section('page_title','Editar rota')
@section('page_subtitle',$rota->codigo)

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<style>
  #map { height: 46vh; min-height: 320px; border-radius: 16px; overflow:hidden; }
  .list-card { border:1px solid rgba(148,163,184,.25); border-radius: 16px; }
  .drag-item { cursor: grab; }
  .drag-item:active { cursor: grabbing; }
</style>
@endpush

@section('content')
<div class="row g-3">

  <div class="col-12">
    <div class="app-card p-3 p-lg-4">
      <div class="d-flex justify-content-between flex-wrap gap-2">
        <div>
          <h5 class="mb-1">{{ $rota->codigo }}</h5>
          <div class="text-secondary">Planeada • Edite dados e defina a sequência dos pontos</div>
        </div>
        <div class="d-flex gap-2 flex-wrap">
          <a class="btn btn-light border" href="{{ route('rotas.show',$rota) }}"><i class='bx bx-show'></i> Ver</a>
          <a class="btn btn-light border" href="{{ route('rotas.index') }}"><i class='bx bx-arrow-back'></i> Voltar</a>
        </div>
      </div>

      @if($errors->any())
        <div class="alert alert-danger mt-3"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
      @endif

      <form class="row g-2 mt-3" method="POST" action="{{ route('rotas.update',$rota) }}">
        @csrf @method('PUT')
        <div class="col-12 col-lg-3">
          <label class="form-label">Data</label>
          <input class="form-control" type="date" name="data" value="{{ old('data',$rota->data?->toDateString()) }}" required>
        </div>
        <div class="col-6 col-lg-2">
          <label class="form-label">Turno</label>
          <select class="form-select" name="turno" required>
            @foreach(['manha'=>'Manhã','tarde'=>'Tarde','noite'=>'Noite'] as $k=>$v)
              <option value="{{ $k }}" @selected(old('turno',$rota->turno)===$k)>{{ $v }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-6 col-lg-3">
          <label class="form-label">Motorista</label>
          <select class="form-select" name="motorista_id" required>
            @foreach($motoristas as $m)
              <option value="{{ $m->id }}" @selected((string)old('motorista_id',$rota->motorista_id)===(string)$m->id)>{{ $m->name }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-12 col-lg-4">
          <label class="form-label">Título</label>
          <input class="form-control" name="titulo" value="{{ old('titulo',$rota->titulo) }}">
        </div>

        <div class="col-12 d-flex justify-content-end">
          <button class="btn btn-primary"><i class='bx bx-save'></i> Guardar rota</button>
        </div>
      </form>
    </div>
  </div>

  <div class="col-12 col-xl-6">
    <div class="app-card p-3 p-lg-4">
      <div class="d-flex justify-content-between align-items-center mb-2">
        <div class="fw-semibold"><i class='bx bx-map'></i> Sequência no mapa</div>
        <span class="text-secondary small">Arraste na lista → o mapa actualiza</span>
      </div>
      <div id="map"></div>
    </div>
  </div>

  <div class="col-12 col-xl-6">
    <div class="app-card p-3 p-lg-4">
      <div class="fw-semibold mb-2"><i class='bx bx-list-ol'></i> Ordem dos pontos</div>

      <form method="POST" action="{{ route('rotas.itens.reorder',$rota) }}" id="reorderForm">
        @csrf @method('PATCH')
        <input type="hidden" name="item_ids[]" id="item_ids_holder">

        <div class="list-card p-2" id="sortable">
          @foreach($rota->itens as $it)
            <div class="drag-item p-2 d-flex align-items-center gap-2 border-bottom" draggable="true" data-item-id="{{ $it->id }}">
              <i class='bx bx-menu'></i>
              <div class="flex-grow-1">
                <div class="fw-semibold">{{ $it->ordem }}. {{ $it->ponto?->codigo }} — {{ $it->ponto?->titulo }}</div>
                <div class="text-secondary small">{{ $it->ponto?->bairro?->nome }} • {{ $it->ponto?->lat }}, {{ $it->ponto?->lng }}</div>
              </div>
              <span class="badge text-bg-light border">{{ strtoupper($it->estado) }}</span>
            </div>
          @endforeach
        </div>

        <div class="mt-2 d-flex gap-2 justify-content-end">
          <button class="btn btn-outline-secondary" type="button" id="btnSyncMap">
            <i class='bx bx-refresh'></i> Atualizar mapa
          </button>
          <button class="btn btn-primary">
            <i class='bx bx-save'></i> Guardar ordem
          </button>
        </div>
      </form>

      <hr class="my-3">

      <div class="fw-semibold mb-2"><i class='bx bx-plus-circle'></i> Selecionar pontos para a rota</div>

      <form class="row g-2" method="GET" action="{{ route('rotas.edit',$rota) }}">
        <div class="col-12">
          <input class="form-control" name="q" value="{{ $q }}" placeholder="Pesquisar ponto...">
        </div>
        <div class="col-6">
          <select class="form-select" name="bairro_id">
            <option value="">Todos bairros</option>
            @foreach($bairros as $b)
              <option value="{{ $b->id }}" @selected((string)$bairroId===(string)$b->id)>{{ $b->nome }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-6">
          <select class="form-select" name="tipo">
            <option value="">Todos tipos</option>
            @foreach(['contentor','lixeira','ponto_temporario','outro'] as $t)
              <option value="{{ $t }}" @selected($tipo===$t)>{{ str_replace('_',' ',$t) }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-8">
          <select class="form-select" name="estado">
            @foreach(['activo','inactivo','bloqueado','temporario'] as $e)
              <option value="{{ $e }}" @selected($estado===$e)>{{ ucfirst($e) }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-4 d-grid">
          <button class="btn btn-outline-secondary"><i class='bx bx-filter'></i></button>
        </div>
      </form>

      <form method="POST" action="{{ route('rotas.itens.sync',$rota) }}" class="mt-2">
        @csrf
        <div class="list-card p-2" style="max-height: 38vh; overflow:auto;">
          @foreach($pontos as $p)
            <label class="d-flex align-items-start gap-2 p-2 border-bottom">
              <input class="form-check-input mt-1" type="checkbox" name="pontos[]" value="{{ $p->id }}"
                     @checked(in_array($p->id,$selectedIds,true))>
              <div class="flex-grow-1">
                <div class="fw-semibold">{{ $p->codigo }} — {{ $p->titulo }}</div>
                <div class="text-secondary small">{{ $p->bairro?->nome }} • {{ $p->lat }}, {{ $p->lng }}</div>
              </div>
              <span class="badge text-bg-light border">{{ strtoupper($p->estado) }}</span>
            </label>
          @endforeach
        </div>

        <div class="mt-2 d-flex justify-content-end">
          <button class="btn btn-primary"><i class='bx bx-check'></i> Aplicar pontos</button>
        </div>
      </form>

    </div>
  </div>

</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
  const MAP_POINTS = @json($mapPoints);

  // Leaflet map
  const map = L.map('map');
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 20, attribution: '&copy; OpenStreetMap' }).addTo(map);

  let markers = [];
  let poly = null;

  function draw(points){
    markers.forEach(m=>map.removeLayer(m));
    markers = [];
    if(poly){ map.removeLayer(poly); poly = null; }

    const latlngs = [];
    points.forEach((p, idx)=>{
      const ll = [p.lat,p.lng];
      latlngs.push(ll);
      const m = L.marker(ll).addTo(map).bindPopup(`<b>${idx+1}. ${p.codigo}</b><br>${p.titulo}`);
      markers.push(m);
    });

    if(latlngs.length){
      poly = L.polyline(latlngs).addTo(map);
      map.fitBounds(poly.getBounds(), { padding: [18,18] });
    } else {
      map.setView([-19.1167, 33.4833], 13);
    }
  }

  // read current list order from DOM
  function currentOrder(){
    const items = Array.from(document.querySelectorAll('#sortable [data-item-id]'));
    const ids = items.map(el=>Number(el.getAttribute('data-item-id')));
    // update hidden fields (array)
    const holder = document.getElementById('item_ids_holder');
    holder.value = ''; // not used directly
    // inject inputs (clean and rebuild)
    document.querySelectorAll('#reorderForm input[name="item_ids[]"]').forEach(i=>i.remove());
    const form = document.getElementById('reorderForm');
    ids.forEach(id=>{
      const inp = document.createElement('input');
      inp.type='hidden'; inp.name='item_ids[]'; inp.value=id;
      form.appendChild(inp);
    });

    // map points in that order
    const byItem = new Map(MAP_POINTS.map(p=>[p.item_id,p]));
    return ids.map(id=>byItem.get(id)).filter(Boolean);
  }

  draw(currentOrder());

  document.getElementById('btnSyncMap').addEventListener('click', ()=>{
    draw(currentOrder());
  });

  // HTML5 drag&drop sortable
  const list = document.getElementById('sortable');
  let dragEl = null;

  list.addEventListener('dragstart', (e)=>{
    dragEl = e.target.closest('.drag-item');
    if(!dragEl) return;
    e.dataTransfer.effectAllowed = 'move';
    dragEl.classList.add('opacity-50');
  });

  list.addEventListener('dragend', ()=>{
    if(dragEl) dragEl.classList.remove('opacity-50');
    dragEl = null;
  });

  list.addEventListener('dragover', (e)=>{
    e.preventDefault();
    const over = e.target.closest('.drag-item');
    if(!dragEl || !over || over === dragEl) return;

    const rect = over.getBoundingClientRect();
    const next = (e.clientY - rect.top) > (rect.height/2);
    list.insertBefore(dragEl, next ? over.nextSibling : over);
  });

  // before submit, ensure item_ids[] reflect order
  document.getElementById('reorderForm').addEventListener('submit', ()=>{
    currentOrder();
  });
</script>
@endpush
