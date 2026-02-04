@extends('exports.pdf._layout')

@php
    $title = 'Relatório do Motorista';
    $doc_code = 'REL-MOTORISTA-' . $motorista->id . '-' . now()->format('Ymd');
@endphp

@section('content')
    <h2 style="margin:0 0 4px 0;">Relatório do Motorista</h2>
    <div class="muted">
        Motorista: <b>{{ $motorista->name }}</b><br>
        Período: <b>{{ $periodo['from']->format('d/m/Y') }}</b> — <b>{{ $periodo['to']->format('d/m/Y') }}</b>
    </div>

    <div class="hr"></div>

    <table class="kpi">
        <tr>
            <td>
                <div class="muted">Total Itens</div>
                <div class="v">{{ (int) ($kpi->total_itens ?? 0) }}</div>
            </td>
            <td>
                <div class="muted">Recolhidos</div>
                <div class="v">{{ (int) ($kpi->recolhidos ?? 0) }}</div>
            </td>
            <td>
                <div class="muted">Falhas</div>
                <div class="v">{{ (int) ($kpi->falhas ?? 0) }}</div>
            </td>
            <td>
                <div class="muted">Pendentes</div>
                <div class="v">{{ (int) ($kpi->pendentes ?? 0) }}</div>
            </td>
        </tr>
    </table>

    <div class="hr"></div>

    <h3 style="margin:0;">Rotas no período</h3>
    <table class="data">
        <thead>
            <tr>
                <th>Data</th>
                <th>Código</th>
                <th>Turno</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            @forelse($rotas as $r)
                <tr>
                    <td>{{ \Illuminate\Support\Carbon::parse($r->data)->format('d/m/Y') }}</td>
                    <td>{{ $r->codigo }}</td>
                    <td>{{ strtoupper($r->turno) }}</td>
                    <td>{{ strtoupper($r->estado) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="muted">Sem registos.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <table class="sig" style="width:100%;border-collapse:collapse;">
        <tr>
            <td style="width:50%;">Assinatura do Motorista<br><br>______________________________</td>
            <td style="width:50%;">Validação do Supervisor<br><br>______________________________</td>
        </tr>
    </table>
@endsection
