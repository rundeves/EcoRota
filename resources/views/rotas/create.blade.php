@extends('layouts.app')
@section('title','Nova rota')
@section('page_title','Nova rota')
@section('page_subtitle','Planeamento por turno')

@section('content')
<div class="app-card p-3 p-lg-4">
  <div class="d-flex justify-content-between flex-wrap gap-2 mb-3">
    <div>
      <h5 class="mb-1">Criar rota</h5>
      <div class="text-secondary">Depois de criar, vais ordenar e ajustar os pontos.</div>
    </div>
    <a class="btn btn-light border" href="{{ route('rotas.index') }}"><i class='bx bx-arrow-back'></i> Voltar</a>
  </div>

  @if($errors->any())
    <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
  @endif

  <form method="POST" action="{{ route('rotas.store') }}" class="needs-validation" novalidate>
    @csrf

    <div class="row g-3">
      <div class="col-12 col-lg-3">
        <label class="form-label">Data *</label>
        <input class="form-control form-control-lg" type="date" name="data" value="{{ old('data', now()->toDateString()) }}" required>
      </div>
      <div class="col-12 col-lg-3">
        <label class="form-label">Turno *</label>
        <select class="form-select form-select-lg" name="turno" required>
          @foreach(['manha'=>'Manhã','tarde'=>'Tarde','noite'=>'Noite'] as $k=>$v)
            <option value="{{ $k }}" @selected(old('turno','manha')===$k)>{{ $v }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-12 col-lg-6">
        <label class="form-label">Título (opcional)</label>
        <input class="form-control form-control-lg" name="titulo" value="{{ old('titulo') }}" placeholder="Ex.: Rota Manhã • Zona Norte">
      </div>

      <div class="col-12 col-lg-6">
        <label class="form-label">Motorista *</label>
        <select class="form-select form-select-lg" name="motorista_id" required>
          <option value="">— Selecionar —</option>
          @foreach($motoristas as $m)
            <option value="{{ $m->id }}" @selected((string)old('motorista_id')===(string)$m->id)>{{ $m->name }}</option>
          @endforeach
        </select>
      </div>

      <div class="col-12 col-lg-6">
        <label class="form-label">Bairro (opcional)</label>
        <select class="form-select form-select-lg" name="bairro_id">
          <option value="">— Todos / Misto —</option>
          @foreach($bairros as $b)
            <option value="{{ $b->id }}" @selected((string)old('bairro_id')===(string)$b->id)>{{ $b->nome }}</option>
          @endforeach
        </select>
      </div>

      <div class="col-12">
        <div class="alert alert-info mb-0">
          Após criar, vais adicionar e ordenar os pontos na tela de edição da rota.
        </div>
      </div>
    </div>

    <div class="mt-3 d-flex justify-content-end">
      <button class="btn btn-primary btn-lg"><i class='bx bx-save'></i> Criar rota</button>
    </div>
  </form>
</div>

@push('scripts')
<script>
  (function(){
    document.querySelectorAll('.needs-validation').forEach(f=>{
      f.addEventListener('submit', (e)=>{
        if(!f.checkValidity()){ e.preventDefault(); e.stopPropagation(); }
        f.classList.add('was-validated');
      });
    });
  })();
</script>
@endpush
@endsection
