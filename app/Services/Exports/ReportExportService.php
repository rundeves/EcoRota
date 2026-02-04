<?php

namespace App\Services\Exports;

use App\Models\Rota;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class ReportExportService
{
    // Wrapper para PDF (fica consistente)
    public function pdf(string $view, array $data)
    {
        return Pdf::loadView($view, $data)->setOption('isHtml5ParserEnabled', true);
    }

    public function filename(string $prefix, $from, $to): string
    {
        $f = Carbon::parse($from)->format('Ymd');
        $t = Carbon::parse($to)->format('Ymd');

        return "{$prefix}_{$f}_{$t}.pdf";
    }

    // =========================================================
    // 3.1) Período padrão + filtros (igual ao Módulo 4)
    // =========================================================
    public function periodo(Request $request): array
    {
        $from = $request->get('from');
        $to = $request->get('to');

        $dTo = $to ? Carbon::parse($to)->endOfDay() : now()->endOfDay();
        $dFrom = $from ? Carbon::parse($from)->startOfDay() : now()->subDays(13)->startOfDay();

        if ($dFrom->greaterThan($dTo)) {
            [$dFrom, $dTo] = [$dTo->copy()->startOfDay(), $dFrom->copy()->endOfDay()];
        }

        return [$dFrom, $dTo];
    }

    // =========================================================
    // 3.2) Payload: Relatórios geral
    // =========================================================
    public function buildRelatoriosPayload(Request $request): array
    {
        [$from, $to] = $this->periodo($request);

        $motoristaId = $request->get('motorista_id');
        $bairroId = $request->get('bairro_id');
        $turno = $request->get('turno');

        $rotasBase = DB::table('rotas')
            ->whereBetween('data', [$from->toDateString(), $to->toDateString()])
            ->when($motoristaId, fn ($q) => $q->where('motorista_id', $motoristaId))
            ->when($bairroId, fn ($q) => $q->where('bairro_id', $bairroId))
            ->when(in_array($turno, ['manha', 'tarde', 'noite'], true), fn ($q) => $q->where('turno', $turno));

        $kpiRotas = (clone $rotasBase)->selectRaw("
      COUNT(*) as total,
      SUM(CASE WHEN estado='concluida' THEN 1 ELSE 0 END) as concluidas,
      SUM(CASE WHEN estado='em_execucao' THEN 1 ELSE 0 END) as em_execucao,
      SUM(CASE WHEN estado='planeada' THEN 1 ELSE 0 END) as planeadas,
      SUM(CASE WHEN estado='cancelada' THEN 1 ELSE 0 END) as canceladas
    ")->first();

        $itensBase = DB::table('rota_pontos')
            ->join('rotas', 'rotas.id', '=', 'rota_pontos.rota_id')
            ->whereBetween('rotas.data', [$from->toDateString(), $to->toDateString()])
            ->when($motoristaId, fn ($q) => $q->where('rotas.motorista_id', $motoristaId))
            ->when($bairroId, fn ($q) => $q->where('rotas.bairro_id', $bairroId))
            ->when(in_array($turno, ['manha', 'tarde', 'noite'], true), fn ($q) => $q->where('rotas.turno', $turno));

        $kpiItens = (clone $itensBase)->selectRaw("
      COUNT(*) as total_itens,
      SUM(CASE WHEN rota_pontos.estado='recolhido' THEN 1 ELSE 0 END) as recolhidos,
      SUM(CASE WHEN rota_pontos.estado='falha' THEN 1 ELSE 0 END) as falhas,
      SUM(CASE WHEN rota_pontos.estado='ignorado' THEN 1 ELSE 0 END) as ignorados,
      SUM(CASE WHEN rota_pontos.estado='pendente' THEN 1 ELSE 0 END) as pendentes
    ")->first();

        $taxaConclusao = ($kpiItens->total_itens ?? 0) > 0
          ? round((($kpiItens->recolhidos + $kpiItens->falhas + $kpiItens->ignorados) / $kpiItens->total_itens) * 100, 1)
          : 0;

        $topBairros = (clone $itensBase)
            ->leftJoin('bairros', 'bairros.id', '=', 'rotas.bairro_id')
            ->selectRaw("COALESCE(bairros.nome,'(Sem bairro)') as bairro,
        SUM(CASE WHEN rota_pontos.estado='recolhido' THEN 1 ELSE 0 END) as recolhidos,
        SUM(CASE WHEN rota_pontos.estado='falha' THEN 1 ELSE 0 END) as falhas
      ")
            ->groupBy('bairro')->orderByDesc('recolhidos')->limit(12)->get();

        $topMotoristas = (clone $itensBase)
            ->join('users', 'users.id', '=', 'rotas.motorista_id')
            ->selectRaw("users.name as motorista,
        SUM(CASE WHEN rota_pontos.estado='recolhido' THEN 1 ELSE 0 END) as recolhidos,
        SUM(CASE WHEN rota_pontos.estado='falha' THEN 1 ELSE 0 END) as falhas
      ")
            ->groupBy('motorista')->orderByDesc('recolhidos')->limit(12)->get();

        return [
            'meta' => $this->meta(),
            'periodo' => ['from' => $from, 'to' => $to],
            'filtros' => [
                'motorista_id' => $motoristaId,
                'bairro_id' => $bairroId,
                'turno' => $turno,
            ],
            'kpiRotas' => $kpiRotas,
            'kpiItens' => $kpiItens,
            'taxaConclusao' => $taxaConclusao,
            'topBairros' => $topBairros,
            'topMotoristas' => $topMotoristas,
        ];
    }

    // =========================================================
    // 3.3) Payload: Rota (relatório oficial)
    // =========================================================
    public function buildRotaPayload(Rota $rota, Request $request): array
    {
        $rota->load(['motorista', 'bairro', 'itens.ponto.bairro']);

        $kpi = [
            'total' => $rota->itens->count(),
            'recolhidos' => $rota->itens->where('estado', 'recolhido')->count(),
            'falhas' => $rota->itens->where('estado', 'falha')->count(),
            'ignorados' => $rota->itens->where('estado', 'ignorado')->count(),
            'pendentes' => $rota->itens->where('estado', 'pendente')->count(),
        ];

        return [
            'meta' => $this->meta(),
            'rota' => $rota,
            'kpi' => $kpi,
            'assinaturas' => [
                'supervisor' => null, // prepara para assinar manualmente
                'motorista' => $rota->motorista?->name,
            ],
            'qr' => [
                // reserva para QR; podes apontar para URL interna de verificação
                'verify_url' => route('rotas.show', $rota),
            ],
        ];
    }

    // =========================================================
    // 3.4) Payload: Motorista (período)
    // =========================================================
    public function buildMotoristaPayload(User $motorista, Request $request): array
    {
        [$from, $to] = $this->periodo($request);

        $itensBase = DB::table('rota_pontos')
            ->join('rotas', 'rotas.id', '=', 'rota_pontos.rota_id')
            ->where('rotas.motorista_id', $motorista->id)
            ->whereBetween('rotas.data', [$from->toDateString(), $to->toDateString()]);

        $kpi = (clone $itensBase)->selectRaw("
      COUNT(*) as total_itens,
      SUM(CASE WHEN rota_pontos.estado='recolhido' THEN 1 ELSE 0 END) as recolhidos,
      SUM(CASE WHEN rota_pontos.estado='falha' THEN 1 ELSE 0 END) as falhas,
      SUM(CASE WHEN rota_pontos.estado='ignorado' THEN 1 ELSE 0 END) as ignorados,
      SUM(CASE WHEN rota_pontos.estado='pendente' THEN 1 ELSE 0 END) as pendentes
    ")->first();

        $rotas = DB::table('rotas')
            ->where('motorista_id', $motorista->id)
            ->whereBetween('data', [$from->toDateString(), $to->toDateString()])
            ->orderByDesc('data')->orderByDesc('id')
            ->get();

        return [
            'meta' => $this->meta(),
            'periodo' => ['from' => $from, 'to' => $to],
            'motorista' => $motorista,
            'kpi' => $kpi,
            'rotas' => $rotas,
        ];
    }

    private function meta(): array
    {
        return [
            'org' => config('app.name', 'ECO-ROTA'),
            'gerado_em' => now(),
            'gerado_por' => auth()->user()?->name,
            'logo_path' => public_path('assets/image/logo.png'), // usa o teu logo
        ];
    }
}
