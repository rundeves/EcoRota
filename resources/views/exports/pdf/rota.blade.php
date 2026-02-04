@extends('exports.pdf._layout')

@php
    $title = 'Relatório da Rota';
    $doc_code = 'ROTA-' . $rota->codigo . '-' . now()->format('Ymd');
@endphp

@section('content')
    <h2 style="margin:0 0 4px 0;">Relatório da Rota</h2>
    <div class="muted">
        Código: <b>{{ $rota->codigo }}</b> • Data: <b>{{ $rota->data?->format('d/m/Y') }}</b> • Turno:
        <b>{{ strtoupper($rota->turno) }}</b><br>
        Motorista: <b>{{ $rota->motorista?->name }}</b>
        • Bairro: <b>{{ $rota->bairro?->nome ?? 'Misto' }}</b>
        • Estado: <b>{{ strtoupper($rota->estado) }}</b>
    </div>

    <div class="hr"></div>

    <table class="kpi">
        <tr>
            <td>
                <div class="muted">Total</div>
                <div class="v">{{ $kpi['total'] }}</div>
            </td>
            <td>
                <div class="muted">Recolhidos</div>
                <div class="v">{{ $kpi['recolhidos'] }}</div>
            </td>
            <td>
                <div class="muted">Falhas</div>
                <div class="v">{{ $kpi['falhas'] }}</div>
            </td>
            <td>
                <div class="muted">Pendentes</div>
                <div class="v">{{ $kpi['pendentes'] }}</div>
            </td>
        </tr>
    </table>

    <div class="hr"></div>

    <h3 style="margin:0;">Detalhe dos pontos</h3>
    <table class="data">
        <thead>
            <tr>
                <th>#</th>
                <th>Ponto</th>
                <th>Bairro</th>
                <th>Estado</th>
                <th>Marcado em</th>
                <th>Nota</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($rota->itens as $it)
                <tr>
                    <td>{{ $it->ordem }}</td>
                    <td>{{ $it->ponto?->codigo }} — {{ $it->ponto?->titulo }}</td>
                    <td>{{ $it->ponto?->bairro?->nome ?? '—' }}</td>
                    <td>{{ strtoupper($it->estado) }}</td>
                    <td>{{ $it->marcado_em ? $it->marcado_em->format('d/m/Y H:i') : '—' }}</td>
                    <td>{{ $it->nota ? \Illuminate\Support\Str::limit($it->nota, 60) : '—' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="hr"></div>

    <table class="sig" style="width:100%;border-collapse:collapse;">
        <tr>
            <td style="width:50%;">
                Assinatura do Motorista<br><br>
                ______________________________<br>
                <span class="muted">{{ $assinaturas['motorista'] ?? '—' }}</span>
            </td>
            <td style="width:50%;">
                Validação do Supervisor<br><br>
                ______________________________<br>
                <span class="muted">{{ $assinaturas['supervisor'] ?? '—' }}</span>
            </td>
        </tr>
    </table>

    <div class="muted" style="margin-top:10px;">
        Verificação: {{ $qr['verify_url'] }}
    </div>
@endsection
