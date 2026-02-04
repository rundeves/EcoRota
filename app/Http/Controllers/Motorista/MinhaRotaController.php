<?php

namespace App\Http\Controllers\Motorista;

use App\Http\Controllers\Controller;
use App\Http\Requests\MarkRotaItemRequest;
use App\Models\Rota;
use App\Models\RotaPonto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class MinhaRotaController extends Controller
{
  private function assertMotorista(Rota $rota, Request $request): void
  {
    abort_unless((int)$rota->motorista_id === (int)$request->user()->id, 403);
  }

  public function index(Request $request)
  {
    $u = $request->user();
    $estado = (string)$request->get('estado','');

    $rotas = Rota::query()
      ->with('bairro')
      ->where('motorista_id',$u->id)
      ->when(in_array($estado,['planeada','em_execucao','concluida','cancelada'],true), fn($q)=>$q->where('estado',$estado))
      ->orderByDesc('data')->orderByDesc('id')
      ->paginate(12)->withQueryString();

    return view('motorista.rotas.index', compact('rotas','estado'));
  }

  public function show(Request $request, Rota $rota)
  {
    $this->assertMotorista($rota, $request);

    $rota->load(['bairro','itens.ponto.bairro']);

    $mapPoints = $rota->itens->map(fn($i)=>[
      'item_id'=>$i->id,
      'ordem'=>$i->ordem,
      'estado'=>$i->estado,
      'codigo'=>$i->ponto?->codigo,
      'titulo'=>$i->ponto?->titulo,
      'bairro'=>$i->ponto?->bairro?->nome,
      'lat'=>(float)($i->ponto?->lat),
      'lng'=>(float)($i->ponto?->lng),
    ])->values();

    return view('motorista.rotas.show', compact('rota','mapPoints'));
  }

  public function start(Request $request, Rota $rota)
  {
    $this->assertMotorista($rota, $request);
    abort_unless($rota->estado === 'planeada', 422);

    $rota->update(['estado'=>'em_execucao','iniciada_em'=>now()]);
    return back()->with('success','Rota iniciada.');
  }

  public function finish(Request $request, Rota $rota)
  {
    $this->assertMotorista($rota, $request);
    abort_unless($rota->estado === 'em_execucao', 422);

    // concluir mesmo que haja falhas/ignorados; só exige não pendentes
    $pendentes = RotaPonto::query()->where('rota_id',$rota->id)->where('estado','pendente')->count();
    abort_unless($pendentes === 0, 422, 'Ainda existem pontos pendentes.');

    $rota->update(['estado'=>'concluida','concluida_em'=>now()]);
    return back()->with('success','Rota finalizada.');
  }

  public function markItem(MarkRotaItemRequest $request, Rota $rota, RotaPonto $item)
  {
    $this->assertMotorista($rota, $request);
    abort_unless((int)$item->rota_id === (int)$rota->id, 404);
    abort_unless($rota->estado === 'em_execucao', 422);

    $data = $request->validated();

    // validação por raio (se GPS enviado)
    $ponto = $item->ponto()->first();
    $raio = (int)($ponto?->raio_validacao_m ?? 80);

    if (!empty($data['gps_lat']) && !empty($data['gps_lng']) && $ponto) {
      $dist = $this->distanceMeters((float)$data['gps_lat'], (float)$data['gps_lng'], (float)$ponto->lat, (float)$ponto->lng);
      // se for recolhido, exige dentro do raio; para falha/ignorado não obriga
      if (($data['estado'] ?? '') === 'recolhido') {
        abort_unless($dist <= $raio, 422, "Fora do raio permitido ({$raio}m). Aproxima-te do ponto.");
      }
    }

    return DB::transaction(function() use ($request,$rota,$item,$data){
      $path = $item->comprovativo_path;

      if ($request->hasFile('foto')) {
        $f = $request->file('foto');
        $path = $f->storePublicly("rotas/{$rota->id}/comprovativos", 'public');
        $item->comprovativo_mime = $f->getClientMimeType();
        $item->comprovativo_size = (int)$f->getSize();
      }

      $item->update([
        'estado' => $data['estado'],
        'nota' => $data['nota'] ?? null,
        'marcado_em' => now(),
        'marcado_lat' => $data['gps_lat'] ?? null,
        'marcado_lng' => $data['gps_lng'] ?? null,
        'comprovativo_path' => $path,
      ]);

      // recalcular concluídos (recolhido/falha/ignorado contam como concluído)
      $done = RotaPonto::query()
        ->where('rota_id',$rota->id)
        ->whereIn('estado',['recolhido','falha','ignorado'])
        ->count();

      $rota->update(['pontos_concluidos'=>$done]);

      return back()->with('success','Ponto actualizado.');
    });
  }

  private function distanceMeters(float $lat1, float $lon1, float $lat2, float $lon2): float
  {
    // Haversine
    $R = 6371000;
    $dLat = deg2rad($lat2 - $lat1);
    $dLon = deg2rad($lon2 - $lon1);
    $a = sin($dLat/2)**2 + cos(deg2rad($lat1))*cos(deg2rad($lat2))*sin($dLon/2)**2;
    $c = 2 * atan2(sqrt($a), sqrt(1-$a));
    return $R * $c;
  }
}
