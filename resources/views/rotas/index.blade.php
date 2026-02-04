@extends('layouts.app')
@section('title','Rotas')
@section('page_title','Rotas')
@section('page_subtitle','Planeamento e acompanhamento')

@section('content')
@php
  $badge = fn($e)=> match($e){
    'planeada'=>'text-bg-secondary',
    'em_execucao'=>'text-bg-primary',
    'concluida'=>'text-bg-success',
    'cancelada'=>'text-bg-dark',
    default=>'text-bg-light text-dark border'
  };
@endphp

<div class="app-card p-3 p-lg-4">
  <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
    <div>
      <h5 class="mb-1">Rotas</h5>
      <div class="text-secondary">Crie rotas por turno, atribua motorista e ordene pontos.</div>
    </div>
    <a class="btn btn-primary" href="{{ route('rotas.create') }}"><i class='bx bx-plus'></i> Nova rota</a>
  </div>

  <form class="row g-2 mt-3" method="GET">
    <div class="col-12 col-lg-3">
      <input class="form-control" name="q" value="{{ $q }}" placeholder="Pesquisar código/título...">
    </div>
    <div class="col-6 col-lg-2">
      <input class="form-control" type="date" name="data" value="{{ $data }}">
    </div>
    <div class="col-6 col-lg-2">
      <select class="form-select" name="estado">
        <option value="">Todos estados</option>
        @foreach(['planeada','em_execucao','concluida','cancelada'] as $e)
          <option value="{{ $e }}" @selected($estado===$e)>{{ str_replace('_',' ',$e) }}</option>
        @endforeach
      </select>
    </div>
    <div class="col-8 col-lg-3">
      <select class="form-select" name="motorista_id">
        <option value="">Todos motoristas</option>
        @foreach($motoristas as $m)
          <option value="{{ $m->id }}" @selected((string)$motoristaId===(string)$m->id)>{{ $m->name }}</option>
        @endforeach
      </select>
    </div>
    <div class="col-4 col-lg-2 d-grid">
      <button class="btn btn-outline-secondary"><i class='bx bx-filter'></i> Filtrar</button>
    </div>
  </form>
</div>

<div class="app-card p-0 mt-3 overflow-hidden">
  <div class="table-responsive">
    <table class="table align-middle mb-0">
      <thead class="table-light">
        <tr>
          <th>Rota</th>
          <th class="d-none d-md-table-cell">Motorista</th>
          <th class="d-none d-md-table-cell">Data/Turno</th>
          <th>Progresso</th>
          <th class="text-end">Ações</th>
        </tr>
      </thead>
      <tbody>
        @forelse($rotas as $r)
        <tr>
          <td>
            <div class="fw-semibold">{{ $r->codigo }}</div>
            <div class="text-secondary small">
              {{ $r->titulo ?: ($r->bairro?->nome ? 'Rota '.$r->bairro->nome : '—') }}
              <span class="badge ms-2 {{ $badge($r->estado) }}">{{ strtoupper($r->estado) }}</span>
            </div>
          </td>
          <td class="d-none d-md-table-cell">{{ $r->motorista?->name ?? '—' }}</td>
          <td class="d-none d-md-table-cell">
            <div class="fw-semibold">{{ $r->data?->format('d/m/Y') }}</div>
            <div class="text-secondary small">{{ strtoupper($r->turno) }}</div>
          </td>
          <td>
            <div class="small text-secondary">{{ $r->pontos_concluidos }}/{{ $r->total_pontos }} concluídos</div>
            <div class="progress" style="height:8px">
              @php $pct = $r->total_pontos ? round(($r->pontos_concluidos/$r->total_pontos)*100) : 0; @endphp
              <div class="progress-bar" role="progressbar" style="width: {{ $pct }}%"></div>
            </div>
          </td>
          <td class="text-end">
            <a class="btn btn-sm btn-light border" href="{{ route('rotas.show',$r) }}"><i class='bx bx-show'></i></a>
            @if($r->estado==='planeada')
              <a class="btn btn-sm btn-light border" href="{{ route('rotas.edit',$r) }}"><i class='bx bx-edit'></i></a>
            @endif
          </td>
        </tr>
        @empty
          <tr><td colspan="5" class="text-center text-secondary p-4">Sem registos.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  <div class="p-3">{{ $rotas->links() }}</div>
</div>
@endsection
