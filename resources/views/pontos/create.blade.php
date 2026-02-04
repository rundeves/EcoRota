@extends('layouts.app')

@section('title', 'Novo ponto')
@section('page_title', 'Novo ponto')
@section('page_subtitle', 'Cadastro georreferenciado • Leaflet')

@section('content')
    <div class="app-card p-3 p-lg-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <div>
                <h5 class="mb-1">Cadastrar ponto</h5>
                <div class="text-secondary">Use GPS ou clique no mapa para definir a localização.</div>
            </div>
            <a class="btn btn-light border" href="{{ route('pontos.index') }}"><i class='bx bx-arrow-back'></i> Voltar</a>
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

        <form method="POST" action="{{ route('pontos.store') }}" enctype="multipart/form-data" class="needs-validation"
            novalidate>
            @csrf
            @include('pontos._form', ['bairros' => $bairros])
            <div class="mt-3 d-flex justify-content-end gap-2">
                <button class="btn btn-primary btn-lg"><i class='bx bx-save'></i> Guardar</button>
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
