@extends('layouts.app')
@section('title','Minhas rotas')
@section('page_title','Minhas rotas')
@section('page_subtitle','Execução em campo')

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
      <h5 class="mb-1">Minhas rotas</h5>
      <div class="text-secondary">Escolha uma rota e inicie o turno.</div>
    </div>
  </div>

  <form class="row g-2 mt-3" method="GET">
    <div class="col-8">
      <select class="form-select" name="estado">
        <option value="">Todos estados</option>
        @foreach(['planeada','em_execucao','concluida','cancelada'] as $e)
          <option value="{{ $e }}" @selected($estado===$e)>{{ str_replace('_',' ',$e) }}</option>
        @endforeach
      </select>
    </div>
    <div class="col-4 d-grid">
      <button class="btn btn-outline-secondary"><i class='bx bx-filter'></i></button>
    </div>
  </form>
</div>

<div class="row g-3 mt-1">
@forelse($rotas as $r)
  <div class="col-12 col-lg-6">
    <a class="app-card p-3 d-block text-decoration-none" href="{{ route('motorista.rotas.show',$r) }}">
      <div class="d-flex justify-content-between align-items-start">
        <div>
          <div class="fw-semibold">{{ $r->codigo }}</div>
          <div class="text-secondary small">{{ $r->data?->format('d/m/Y') }} • {{ strtoupper($r->turno) }} • {{ $r->bairro?->nome ?? 'Misto' }}</div>
        </div>
        <span class="badge {{ $badge($r->estado) }}">{{ strtoupper($r->estado) }}</span>
      </div>
      <div class="mt-2 small text-secondary">{{ $r->pontos_concluidos }}/{{ $r->total_pontos }} concluídos</div>
      @php $pct = $r->total_pontos ? round(($r->pontos_concluidos/$r->total_pontos)*100) : 0; @endphp
      <div class="progress mt-1" style="height:8px"><div class="progress-bar" style="width:{{ $pct }}%"></div></div>
    </a>
  </div>
@empty
  <div class="col-12"><div class="app-card p-4 text-center text-secondary">Sem rotas atribuídas.</div></div>
@endforelse
</div>

<div class="mt-3">{{ $rotas->links() }}</div>
@endsection
