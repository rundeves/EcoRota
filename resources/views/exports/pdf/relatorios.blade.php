@extends('exports.pdf._layout')

@php
    $title = 'Relatório Geral';
    $doc_code = 'REL-GERAL-' . now()->format('Ymd-His');
@endphp

@section('content')
    <h2 style="margin:0 0 4px 0;">Relatório Geral</h2>
    <div class="muted">
        Período: <b>{{ $periodo['from']->format('d/m/Y') }}</b> — <b>{{ $periodo['to']->format('d/m/Y') }}</b>
        @if ($filtros['turno'])
            • Turno: <b>{{ strtoupper($filtros['turno']) }}</b>
        @endif
    </div>

    <div class="hr"></div>

    <table class="kpi">
        <tr>
            <td>
                <div class="muted">Rotas</div>
                <div class="v">{{ (int) ($kpiRotas->total ?? 0) }}</div>
                <div class="muted">Concluídas: {{ (int) ($kpiRotas->concluidas ?? 0) }}</div>
            </td>
            <td>
                <div class="muted">Itens</div>
                <div class="v">{{ (int) ($kpiItens->total_itens ?? 0) }}</div>
                <div class="muted">Taxa de conclusão: {{ $taxaConclusao }}%</div>
            </td>
            <td>
                <div class="muted">Recolhas</div>
                <div class="v">{{ (int) ($kpiItens->recolhidos ?? 0) }}</div>
                <div class="muted">Falhas: {{ (int) ($kpiItens->falhas ?? 0) }}</div>
            </td>
            <td>
                <div class="muted">Pendentes</div>
                <div class="v">{{ (int) ($kpiItens->pendentes ?? 0) }}</div>
                <div class="muted">Ignorados: {{ (int) ($kpiItens->ignorados ?? 0) }}</div>
            </td>
        </tr>
    </table>

    <div class="hr"></div>

    <h3 style="margin:0;">Top Bairros</h3>
    <table class="data">
        <thead>
            <tr>
                <th>Bairro</th>
                <th class="right">Recolhidos</th>
                <th class="right">Falhas</th>
            </tr>
        </thead>
        <tbody>
            @forelse($topBairros as $b)
                <tr>
                    <td>{{ $b->bairro }}</td>
                    <td class="right">{{ (int) $b->recolhidos }}</td>
                    <td class="right">{{ (int) $b->falhas }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="muted">Sem dados.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div style="height:10px;"></div>

    <h3 style="margin:0;">Top Motoristas</h3>
    <table class="data">
        <thead>
            <tr>
                <th>Motorista</th>
                <th class="right">Recolhidos</th>
                <th class="right">Falhas</th>
            </tr>
        </thead>
        <tbody>
            @forelse($topMotoristas as $m)
                <tr>
                    <td>{{ $m->motorista }}</td>
                    <td class="right">{{ (int) $m->recolhidos }}</td>
                    <td class="right">{{ (int) $m->falhas }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="muted">Sem dados.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <table class="sig" style="width:100%;border-collapse:collapse;">
        <tr>
            <td style="width:50%;">Assinatura do Supervisor<br><br>______________________________</td>
            <td style="width:50%;">Carimbo/Validação<br><br>______________________________</td>
        </tr>
    </table>
@endsection
