@extends('layouts.app')

@section('title', 'Editar ponto')
@section('page_title', 'Editar ponto')
@section('page_subtitle', $ponto->codigo . ' • ' . $ponto->titulo)

@section('content')
    <div class="app-card p-3 p-lg-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <div>
                <h5 class="mb-1">Editar ponto</h5>
                <div class="text-secondary">{{ $ponto->codigo }} • {{ $ponto->bairro?->nome }}</div>
            </div>
            <a class="btn btn-light border" href="{{ route('pontos.show', $ponto) }}"><i class='bx bx-show'></i> Ver</a>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <div class="fw-semibold mb-1">Corrija os erros:</div>
                <ul class="mb-0">
                    @foreach ($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('pontos.update', $ponto) }}" enctype="multipart/form-data"
            class="needs-validation" novalidate>
            @csrf @method('PUT')
            @include('pontos._form', ['ponto' => $ponto, 'bairros' => $bairros])
            <div class="mt-3 d-flex justify-content-between gap-2 flex-wrap">
                <form method="POST" action="{{ route('pontos.destroy', $ponto) }}"
                    onsubmit="return confirm('Eliminar este ponto?');">
                    @csrf @method('DELETE')
                    <button class="btn btn-outline-danger"><i class='bx bx-trash'></i> Eliminar</button>
                </form>
                <button class="btn btn-primary btn-lg"><i class='bx bx-save'></i> Actualizar</button>
            </div>
        </form>
    </div>

    @push('scripts')
        <script>
            (function() {
                const forms = document.querySelectorAll('.needs-validation');
                forms.forEach(f => {
                    f.addEventListener('submit', (e) => {
                        if (!f.checkValidity()) {
                            e.preventDefault();
                            e.stopPropagation();
                        }
                        f.classList.add('was-validated');
                    });
                });
            })();
        </script>
    @endpush
@endsection
