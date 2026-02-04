@extends('layouts.app')
@section('title','Relatórios')
@section('page_title','Relatórios')
@section('page_subtitle','KPIs operacionais e desempenho')

@push('styles')
<style>
  .kpi { border:1px solid rgba(148,163,184,.25); border-radius:16px; }
  .kpi .v { font-size: 1.35rem; font-weight: 800; }
  .chart-box { border:1px solid rgba(148,163,184,.25); border-radius:16px; padding:12px; }
  canvas { width:100% !important; height: 260px !important; }
  @media (max-width: 576px){ canvas{ height: 220px !important; } }
</style>
@endpush

@section('content')
@php
  $fmtD = fn($d)=> \Illuminate\Support\Carbon::parse($d)->format('d/m/Y');
@endphp

<div class="app-card p-3 p-lg-4">
  <div class="d-flex justify-content-between flex-wrap gap-2">
    <div>
      <h5 class="mb-1">Relatórios</h5>
      <div class="text-secondary">Período: <b>{{ $fmtD($from) }}</b> — <b>{{ $fmtD($to) }}</b></div>
    </div>
  </div>

  <form class="row g-2 mt-3" method="GET">
    <div class="col-6 col-lg-2">
      <label class="form-label small mb-1">De</label>
      <input class="form-control" type="date" name="from" value="{{ request('from', $from->toDateString()) }}">
    </div>
    <div class="col-6 col-lg-2">
      <label class="form-label small mb-1">Até</label>
      <input class="form-control" type="date" name="to" value="{{ request('to', $to->toDateString()) }}">
    </div>

    <div class="col-12 col-lg-3">
      <label class="form-label small mb-1">Motorista</label>
      <select class="form-select" name="motorista_id">
        <option value="">Todos</option>
        @foreach($motoristas as $m)
          <option value="{{ $m->id }}" @selected((string)request('motorista_id',$motoristaId)===(string)$m->id)>{{ $m->name }}</option>
        @endforeach
      </select>
    </div>

    <div class="col-12 col-lg-3">
      <label class="form-label small mb-1">Bairro</label>
      <select class="form-select" name="bairro_id">
        <option value="">Todos</option>
        @foreach($bairros as $b)
          <option value="{{ $b->id }}" @selected((string)request('bairro_id',$bairroId)===(string)$b->id)>{{ $b->nome }}</option>
        @endforeach
      </select>
    </div>

    <div class="col-8 col-lg-1">
      <label class="form-label small mb-1">Turno</label>
      <select class="form-select" name="turno">
        <option value="">Todos</option>
        @foreach(['manha'=>'Manhã','tarde'=>'Tarde','noite'=>'Noite'] as $k=>$v)
          <option value="{{ $k }}" @selected((string)request('turno',$turno)===(string)$k)>{{ $v }}</option>
        @endforeach
      </select>
    </div>

    <div class="col-4 col-lg-1 d-grid align-self-end">
      <button class="btn btn-outline-secondary"><i class='bx bx-filter'></i></button>
    </div>
  </form>
</div>

{{-- KPIs --}}
<div class="row g-3 mt-1">
  <div class="col-6 col-lg-3">
    <div class="app-card p-3 kpi">
      <div class="text-secondary small">Rotas (total)</div>
      <div class="v">{{ (int)($kpiRotas->total ?? 0) }}</div>
      <div class="small text-secondary">Concluídas: {{ (int)($kpiRotas->concluidas ?? 0) }}</div>
    </div>
  </div>

  <div class="col-6 col-lg-3">
    <div class="app-card p-3 kpi">
      <div class="text-secondary small">Itens (total)</div>
      <div class="v">{{ (int)($kpiItens->total_itens ?? 0) }}</div>
      <div class="small text-secondary">Taxa conclusão: {{ $taxaConclusao }}%</div>
    </div>
  </div>

  <div class="col-6 col-lg-3">
    <div class="app-card p-3 kpi">
      <div class="text-secondary small">Recolhidos</div>
      <div class="v">{{ (int)($kpiItens->recolhidos ?? 0) }}</div>
      <div class="small text-secondary">Falhas: {{ (int)($kpiItens->falhas ?? 0) }}</div>
    </div>
  </div>

  <div class="col-6 col-lg-3">
    <div class="app-card p-3 kpi">
      <div class="text-secondary small">Pendentes</div>
      <div class="v">{{ (int)($kpiItens->pendentes ?? 0) }}</div>
      <div class="small text-secondary">Ignorados: {{ (int)($kpiItens->ignorados ?? 0) }}</div>
    </div>
  </div>
</div>

{{-- Charts --}}
<div class="row g-3 mt-1">
  <div class="col-12 col-xl-7">
    <div class="app-card chart-box">
      <div class="fw-semibold mb-2"><i class='bx bx-line-chart'></i> Evolução diária</div>
      <canvas id="chartEvolucao"></canvas>
    </div>
  </div>

  <div class="col-12 col-xl-5">
    <div class="app-card chart-box">
      <div class="fw-semibold mb-2"><i class='bx bx-bar-chart'></i> Top bairros</div>
      <canvas id="chartBairros"></canvas>
    </div>
  </div>

  <div class="col-12 col-xl-7">
    <div class="app-card chart-box">
      <div class="fw-semibold mb-2"><i class='bx bx-user-voice'></i> Top motoristas</div>
      <canvas id="chartMotoristas"></canvas>
    </div>
  </div>

  <div class="col-12 col-xl-5">
    <div class="app-card chart-box">
      <div class="fw-semibold mb-2"><i class='bx bx-error-circle'></i> Motivos de falha</div>

      @if($motivosFalha->isEmpty())
        <div class="text-secondary">Sem dados de falhas com nota no período.</div>
      @else
        <div class="table-responsive">
          <table class="table align-middle mb-0">
            <thead class="table-light">
              <tr><th>Motivo</th><th class="text-end">Total</th></tr>
            </thead>
            <tbody>
              @foreach($motivosFalha as $m)
                <tr>
                  <td>{{ $m->motivo }}</td>
                  <td class="text-end fw-semibold">{{ $m->total }}</td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      @endif
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
  // ---- Evolução diária
  const evolucao = @json($evolucao);
  const labelsE = evolucao.map(x => x.dia);
  const recolhidosE = evolucao.map(x => Number(x.recolhidos || 0));
  const falhasE = evolucao.map(x => Number(x.falhas || 0));

  new Chart(document.getElementById('chartEvolucao'), {
    type: 'line',
    data: {
      labels: labelsE,
      datasets: [
        { label: 'Recolhidos', data: recolhidosE, tension: .35 },
        { label: 'Falhas', data: falhasE, tension: .35 }
      ]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: { legend: { display: true } }
    }
  });

  // ---- Top bairros
  const topB = @json($topBairros);
  new Chart(document.getElementById('chartBairros'), {
    type: 'bar',
    data: {
      labels: topB.map(x => x.bairro),
      datasets: [
        { label: 'Recolhidos', data: topB.map(x => Number(x.recolhidos || 0)) },
        { label: 'Falhas', data: topB.map(x => Number(x.falhas || 0)) }
      ]
    },
    options: { responsive:true, maintainAspectRatio:false }
  });

  // ---- Top motoristas
  const topM = @json($topMotoristas);
  new Chart(document.getElementById('chartMotoristas'), {
    type: 'bar',
    data: {
      labels: topM.map(x => x.motorista),
      datasets: [
        { label: 'Recolhidos', data: topM.map(x => Number(x.recolhidos || 0)) },
        { label: 'Falhas', data: topM.map(x => Number(x.falhas || 0)) }
      ]
    },
    options: { responsive:true, maintainAspectRatio:false }
  });
</script>
@endpush
