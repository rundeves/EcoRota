<!doctype html>
<html lang="pt">

<head>
    <meta charset="utf-8">
    <title>{{ $title ?? 'Relatório' }}</title>
    <style>
        @page {
            margin: 22mm 14mm;
        }

        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            font-size: 11px;
            color: #0f172a;
        }

        .muted {
            color: #64748b;
        }

        .hr {
            border-top: 1px solid #e2e8f0;
            margin: 10px 0;
        }

        .row {
            width: 100%;
        }

        .header {
            margin-bottom: 10px;
        }

        .brand {
            font-size: 14px;
            font-weight: 800;
            letter-spacing: .4px;
        }

        .meta {
            font-size: 10px;
        }

        .badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 10px;
            border: 1px solid #e2e8f0;
            font-size: 10px;
        }

        .kpi {
            width: 100%;
            border-collapse: collapse;
        }

        .kpi td {
            border: 1px solid #e2e8f0;
            padding: 8px;
            vertical-align: top;
        }

        .kpi .v {
            font-size: 16px;
            font-weight: 800;
        }

        table.data {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }

        table.data th,
        table.data td {
            border: 1px solid #e2e8f0;
            padding: 6px;
        }

        table.data th {
            background: #f8fafc;
            text-align: left;
        }

        .footer {
            position: fixed;
            bottom: -12mm;
            left: 0;
            right: 0;
            font-size: 9px;
            color: #64748b;
        }

        .footer .line {
            border-top: 1px solid #e2e8f0;
            padding-top: 6px;
        }

        .sig {
            margin-top: 16px;
        }

        .sig td {
            padding: 12px 8px;
            border: 1px solid #e2e8f0;
        }

        .right {
            text-align: right;
        }
    </style>
</head>

<body>

    <div class="header">
        <table class="row">
            <tr>
                <td style="width:72px;">
                    @if (!empty($meta['logo_path']) && file_exists($meta['logo_path']))
                        <img src="{{ $meta['logo_path'] }}" style="width:64px;height:auto;">
                    @endif
                </td>
                <td>
                    <div class="brand"> <h1>ECO-ROTA</h1></div>
                    <div class="muted">Relatório oficial • Gestão de Recolha de Lixo</div>
                    <div class="meta muted">
                        Gerado em: {{ \Illuminate\Support\Carbon::parse($meta['gerado_em'])->format('d/m/Y H:i') }}
                        @if (!empty($meta['gerado_por']))
                            • Por: {{ $meta['gerado_por'] }}
                        @endif
                    </div>
                </td>
                <td class="right" style="width:170px;">
                    <div class="badge">{{ $doc_code ?? 'DOC-' . now()->format('Ymd-His') }}</div>
                </td>
            </tr>
        </table>
        <div class="hr"></div>
    </div>

    @yield('content')

    <div class="footer">
        <div class="line">
            Documento gerado pelo sistema • {{ config('app.name', 'ECO-ROTA') }} — Página
            <script type="text/php">
        if (isset($pdf)) { echo $pdf->get_page_number()." / ".$pdf->get_page_count(); }
      </script>
        </div>
    </div>

</body>

</html>
