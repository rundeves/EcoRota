<?php

namespace App\Http\Controllers;

use App\Models\Bairro;
use App\Models\Rota;
use App\Models\RotaPonto;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class RelatorioController extends Controller
{
  public function index(Request $request)
  {
    [$from, $to] = $this->periodo($request);

    $motoristaId = $request->get('motorista_id');
    $bairroId = $request->get('bairro_id');
    $turno = $request->get('turno');

    // ===========================
    // KPIs principais
    // ===========================
    $rotasBase = Rota::query()
      ->whereBetween('data', [$from->toDateString(), $to->toDateString()])
      ->when($motoristaId, fn($q)=>$q->where('motorista_id',$motoristaId))
      ->when($bairroId, fn($q)=>$q->where('bairro_id',$bairroId))
      ->when(in_array($turno,['manha','tarde','noite'],true), fn($q)=>$q->where('turno',$turno));

    $kpiRotas = (clone $rotasBase)
      ->selectRaw("
        COUNT(*) as total,
        SUM(CASE WHEN estado='concluida' THEN 1 ELSE 0 END) as concluidas,
        SUM(CASE WHEN estado='em_execucao' THEN 1 ELSE 0 END) as em_execucao,
        SUM(CASE WHEN estado='planeada' THEN 1 ELSE 0 END) as planeadas,
        SUM(CASE WHEN estado='cancelada' THEN 1 ELSE 0 END) as canceladas
      ")
      ->first();

    // Itens (recolhas / falhas / ignorados / pendentes)
    $itensBase = RotaPonto::query()
      ->join('rotas','rotas.id','=','rota_pontos.rota_id')
      ->whereBetween('rotas.data', [$from->toDateString(), $to->toDateString()])
      ->when($motoristaId, fn($q)=>$q->where('rotas.motorista_id',$motoristaId))
      ->when($bairroId, fn($q)=>$q->where('rotas.bairro_id',$bairroId))
      ->when(in_array($turno,['manha','tarde','noite'],true), fn($q)=>$q->where('rotas.turno',$turno));

    $kpiItens = (clone $itensBase)
      ->selectRaw("
        COUNT(*) as total_itens,
        SUM(CASE WHEN rota_pontos.estado='recolhido' THEN 1 ELSE 0 END) as recolhidos,
        SUM(CASE WHEN rota_pontos.estado='falha' THEN 1 ELSE 0 END) as falhas,
        SUM(CASE WHEN rota_pontos.estado='ignorado' THEN 1 ELSE 0 END) as ignorados,
        SUM(CASE WHEN rota_pontos.estado='pendente' THEN 1 ELSE 0 END) as pendentes
      ")
      ->first();

    $taxaConclusao = ($kpiItens->total_itens ?? 0) > 0
      ? round((($kpiItens->recolhidos + $kpiItens->falhas + $kpiItens->ignorados) / $kpiItens->total_itens) * 100, 1)
      : 0;

    // ===========================
    // Gráficos (Evolução por dia)
    // ===========================
    $evolucao = (clone $itensBase)
      ->whereNotNull('rota_pontos.marcado_em')
      ->selectRaw("DATE(rota_pontos.marcado_em) as dia,
        SUM(CASE WHEN rota_pontos.estado='recolhido' THEN 1 ELSE 0 END) as recolhidos,
        SUM(CASE WHEN rota_pontos.estado='falha' THEN 1 ELSE 0 END) as falhas
      ")
      ->groupBy('dia')
      ->orderBy('dia')
      ->get();

    // ===========================
    // Top bairros (recolhas)
    // ===========================
    $topBairros = (clone $itensBase)
      ->leftJoin('bairros','bairros.id','=','rotas.bairro_id')
      ->selectRaw("COALESCE(bairros.nome,'(Sem bairro)') as bairro,
        SUM(CASE WHEN rota_pontos.estado='recolhido' THEN 1 ELSE 0 END) as recolhidos,
        SUM(CASE WHEN rota_pontos.estado='falha' THEN 1 ELSE 0 END) as falhas
      ")
      ->groupBy('bairro')
      ->orderByDesc('recolhidos')
      ->limit(10)
      ->get();

    // ===========================
    // Top motoristas (produtividade)
    // ===========================
    $topMotoristas = (clone $itensBase)
      ->join('users','users.id','=','rotas.motorista_id')
      ->selectRaw("users.name as motorista,
        SUM(CASE WHEN rota_pontos.estado='recolhido' THEN 1 ELSE 0 END) as recolhidos,
        SUM(CASE WHEN rota_pontos.estado='falha' THEN 1 ELSE 0 END) as falhas
      ")
      ->groupBy('motorista')
      ->orderByDesc('recolhidos')
      ->limit(10)
      ->get();

    // ===========================
    // Motivos de falha (extraído da nota)
    // ===========================
    $motivosFalha = (clone $itensBase)
      ->where('rota_pontos.estado','falha')
      ->whereNotNull('rota_pontos.nota')
      ->selectRaw("LEFT(TRIM(rota_pontos.nota), 42) as motivo, COUNT(*) as total")
      ->groupBy('motivo')
      ->orderByDesc('total')
      ->limit(8)
      ->get();

    $motoristas = User::query()->where('role','motorista')->orderBy('name')->get(['id','name']);
    $bairros = Bairro::query()->where('ativo',1)->orderBy('nome')->get(['id','nome']);

    return view('relatorios.index', compact(
      'from','to','motoristaId','bairroId','turno',
      'kpiRotas','kpiItens','taxaConclusao',
      'evolucao','topBairros','topMotoristas','motivosFalha',
      'motoristas','bairros'
    ));
  }

  // Páginas “segmentadas” — deixam o sistema bem organizado para crescer
  public function rotas(Request $request){ return $this->index($request); }
  public function motoristas(Request $request){ return $this->index($request); }
  public function bairros(Request $request){ return $this->index($request); }

  private function periodo(Request $request): array
  {
    // Por padrão: últimos 14 dias (bom para operação)
    $from = $request->get('from');
    $to = $request->get('to');

    $dTo = $to ? Carbon::parse($to)->endOfDay() : now()->endOfDay();
    $dFrom = $from ? Carbon::parse($from)->startOfDay() : now()->subDays(13)->startOfDay();

    if ($dFrom->greaterThan($dTo)) {
      [$dFrom, $dTo] = [$dTo->copy()->startOfDay(), $dFrom->copy()->endOfDay()];
    }

    return [$dFrom, $dTo];
  }
}
