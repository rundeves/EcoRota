@extends('layouts.app')

@section('title', 'Novo utilizador')
@section('page_title', 'Novo utilizador')
@section('page_subtitle', 'Criar conta • Admin')

@section('content')
    <div class="app-card p-3 p-lg-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <div>
                <h5 class="mb-1">Criar utilizador</h5>
                <div class="text-secondary">Defina perfil, estado e palavra-passe inicial.</div>
            </div>
            <a href="{{ route('users.index') }}" class="btn btn-light border">
                <i class='bx bx-arrow-back'></i> Voltar
            </a>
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

        <form method="POST" action="{{ route('users.store') }}" class="needs-validation" novalidate>
            @csrf
            @include('admin.users._form')
            <div class="mt-3 d-flex gap-2 justify-content-end">
                <button class="btn btn-primary btn-lg">
                    <i class='bx bx-save'></i> Guardar
                </button>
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
