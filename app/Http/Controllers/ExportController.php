<?php

namespace App\Http\Controllers;

use App\Models\Rota;
use App\Models\User;
use App\Services\Exports\ReportExportService;
use Illuminate\Http\Request;

class ExportController extends Controller
{
  public function __construct(private readonly ReportExportService $export) {}

  // PDF do dashboard de relatórios (período + filtros)
  public function relatoriosPdf(Request $request)
  {
    $payload = $this->export->buildRelatoriosPayload($request);

    $pdf = $this->export->pdf('exports.pdf.relatorios', $payload)
      ->setPaper('a4', 'portrait');

    $filename = $this->export->filename('Relatorio_Geral', $payload['periodo']['from'], $payload['periodo']['to']);
    return $pdf->download($filename);
  }

  // PDF oficial por rota
  public function rotaPdf(Request $request, Rota $rota)
  {
    $payload = $this->export->buildRotaPayload($rota, $request);

    $pdf = $this->export->pdf('exports.pdf.rota', $payload)
      ->setPaper('a4', 'portrait');

    $filename = "Rota_{$rota->codigo}.pdf";
    return $pdf->download($filename);
  }

  // PDF por motorista (período)
  public function motoristaPdf(Request $request, User $motorista)
  {
    abort_unless(($motorista->role ?? '') === 'motorista', 404);

    $payload = $this->export->buildMotoristaPayload($motorista, $request);

    $pdf = $this->export->pdf('exports.pdf.motorista', $payload)
      ->setPaper('a4', 'portrait');

    $filename = $this->export->filename('Relatorio_Motorista_'.$motorista->id, $payload['periodo']['from'], $payload['periodo']['to']);
    return $pdf->download($filename);
  }
}
