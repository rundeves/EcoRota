@extends('layouts.app')
@section('title', 'Bairros')
@section('page_title', 'Bairros')
@section('page_subtitle', 'Organização territorial')

@section('content')
    <div class="app-card p-3 p-lg-4">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
            <div>
                <h5 class="mb-1">Bairros</h5>
                <div class="text-secondary">Crie e mantenha bairros activos para o cadastro de pontos.</div>
            </div>
            <a class="btn btn-primary" href="{{ route('bairros.create') }}"><i class='bx bx-plus'></i> Novo bairro</a>
        </div>

        <form class="row g-2 mt-3" method="GET">
            <div class="col-12 col-md-10">
                <input class="form-control" name="q" value="{{ $q }}"
                    placeholder="Pesquisar por nome/zona...">
            </div>
            <div class="col-12 col-md-2 d-grid">
                <button class="btn btn-outline-secondary"><i class='bx bx-search'></i> Filtrar</button>
            </div>
        </form>
    </div>

    <div class="app-card p-0 mt-3 overflow-hidden">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Nome</th>
                        <th class="d-none d-md-table-cell">Zona</th>
                        <th>Prioridade</th>
                        <th>Estado</th>
                        <th class="text-end">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bairros as $b)
                        <tr>
                            <td class="fw-semibold">{{ $b->nome }}</td>
                            <td class="d-none d-md-table-cell text-secondary">{{ $b->zona ?? '—' }}</td>
                            <td><span class="badge text-bg-light border">{{ strtoupper($b->prioridade) }}</span></td>
                            <td><span
                                    class="badge {{ $b->ativo ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $b->ativo ? 'Activo' : 'Inactivo' }}</span>
                            </td>
                            <td class="text-end">
                                <a class="btn btn-sm btn-light border" href="{{ route('bairros.edit', $b) }}"><i
                                        class='bx bx-edit'></i></a>
                                <form class="d-inline" method="POST" action="{{ route('bairros.destroy', $b) }}"
                                    onsubmit="return confirm('Eliminar bairro?');">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class='bx bx-trash'></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-secondary p-4">Sem registos.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3">{{ $bairros->links() }}</div>
    </div>
@endsection
