@extends('layouts.app')
@section('title', 'Editar bairro')
@section('page_title', 'Editar bairro')
@section('page_subtitle', $bairro->nome)

@section('content')
    <div class="app-card p-3 p-lg-4">
        <div class="d-flex justify-content-between flex-wrap gap-2 mb-3">
            <div>
                <h5 class="mb-1">Editar bairro</h5>
                <div class="text-secondary">Actualizar dados do bairro.</div>
            </div>
            <a class="btn btn-light border" href="{{ route('bairros.index') }}"><i class='bx bx-arrow-back'></i> Voltar</a>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('bairros.update', $bairro) }}" class="needs-validation" novalidate>
            @csrf @method('PUT')
            @include('bairros._form', ['bairro' => $bairro])
            <div class="mt-3 d-flex justify-content-end">
                <button class="btn btn-primary btn-lg"><i class='bx bx-save'></i> Actualizar</button>
            </div>
        </form>
    </div>
@endsection
