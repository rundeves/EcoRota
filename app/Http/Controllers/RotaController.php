<?php

namespace App\Http\Controllers;

use App\Http\Requests\RotaStoreRequest;
use App\Http\Requests\RotaUpdateRequest;
use App\Models\Bairro;
use App\Models\PontoRecolha;
use App\Models\Rota;
use App\Models\RotaPonto;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RotaController extends Controller
{
  public function index(Request $request)
  {
    $q = trim((string)$request->get('q',''));
    $estado = (string)$request->get('estado','');
    $data = (string)$request->get('data','');
    $motoristaId = $request->get('motorista_id');

    $motoristas = User::query()->whereIn('role',['motorista'])->orderBy('name')->get(['id','name']);

    $rotas = Rota::query()
      ->with(['motorista','bairro'])
      ->when($q !== '', fn($qq)=>$qq->where('codigo','like',"%{$q}%")->orWhere('titulo','like',"%{$q}%"))
      ->when(in_array($estado,['planeada','em_execucao','concluida','cancelada'],true), fn($qq)=>$qq->where('estado',$estado))
      ->when($data !== '', fn($qq)=>$qq->whereDate('data',$data))
      ->when($motoristaId, fn($qq)=>$qq->where('motorista_id',$motoristaId))
      ->orderByDesc('data')->orderByDesc('id')
      ->paginate(12)->withQueryString();

    return view('rotas.index', compact('rotas','motoristas','q','estado','data','motoristaId'));
  }

  public function create()
  {
    $bairros = Bairro::query()->where('ativo',1)->orderBy('nome')->get(['id','nome']);
    $motoristas = User::query()->where('role','motorista')->orderBy('name')->get(['id','name']);
    return view('rotas.create', compact('bairros','motoristas'));
  }

  public function store(RotaStoreRequest $request)
  {
    $u = $request->user();
    $data = $request->validated();

    return DB::transaction(function() use ($data,$u){
      $nextId = (Rota::withTrashed()->max('id') ?? 0) + 1;
      $codigo = 'RT-' . now()->format('Y') . '-' . str_pad((string)$nextId, 6, '0', STR_PAD_LEFT);

      $rota = Rota::create([
        'data' => $data['data'],
        'turno' => $data['turno'],
        'codigo' => $codigo,
        'titulo' => $data['titulo'] ?? null,
        'motorista_id' => $data['motorista_id'],
        'bairro_id' => $data['bairro_id'] ?? null,
        'estado' => 'planeada',
        'criado_por' => $u->id,
        'atualizado_por' => $u->id,
      ]);

      $pontos = $data['pontos'] ?? [];
      if ($pontos) {
        $this->attachItens($rota->id, $pontos);
        $rota->update(['total_pontos' => count($pontos)]);
      }

      return redirect()->route('rotas.edit',$rota)->with('success','Rota criada. Agora selecione e ordene os pontos.');
    });
  }

  public function show(Rota $rota)
  {
    $rota->load(['motorista','bairro','itens.ponto.bairro']);
    $mapPoints = $rota->itens->map(fn($i)=>[
      'id'=>$i->id,
      'ordem'=>$i->ordem,
      'estado'=>$i->estado,
      'codigo'=>$i->ponto?->codigo,
      'titulo'=>$i->ponto?->titulo,
      'bairro'=>$i->ponto?->bairro?->nome,
      'lat'=>(float)($i->ponto?->lat),
      'lng'=>(float)($i->ponto?->lng),
    ])->values();

    return view('rotas.show', compact('rota','mapPoints'));
  }

  public function edit(Rota $rota, Request $request)
  {
    $rota->load(['itens.ponto']);

    $bairros = Bairro::query()->where('ativo',1)->orderBy('nome')->get(['id','nome']);
    $motoristas = User::query()->where('role','motorista')->orderBy('name')->get(['id','name']);

    // catálogo de pontos para adicionar
    $q = trim((string)$request->get('q',''));
    $bairroId = $request->get('bairro_id');
    $tipo = (string)$request->get('tipo','');
    $estado = (string)$request->get('estado','activo');

    $pontos = PontoRecolha::query()
      ->with('bairro')
      ->when($q!=='', fn($qq)=>$qq->where('titulo','like',"%{$q}%")->orWhere('codigo','like',"%{$q}%"))
      ->when($bairroId, fn($qq)=>$qq->where('bairro_id',$bairroId))
      ->when(in_array($tipo,['contentor','lixeira','ponto_temporario','outro'],true), fn($qq)=>$qq->where('tipo',$tipo))
      ->when(in_array($estado,['activo','inactivo','bloqueado','temporario'],true), fn($qq)=>$qq->where('estado',$estado))
      ->orderBy('bairro_id')->orderBy('titulo')
      ->limit(200)
      ->get();

    $selectedIds = $rota->itens->pluck('ponto_id')->all();

    $mapPoints = $rota->itens->map(fn($i)=>[
      'item_id'=>$i->id,
      'ordem'=>$i->ordem,
      'estado'=>$i->estado,
      'ponto_id'=>$i->ponto_id,
      'codigo'=>$i->ponto?->codigo,
      'titulo'=>$i->ponto?->titulo,
      'lat'=>(float)$i->ponto?->lat,
      'lng'=>(float)$i->ponto?->lng,
    ])->values();

    return view('rotas.edit', compact(
      'rota','bairros','motoristas',
      'pontos','selectedIds','q','bairroId','tipo','estado',
      'mapPoints'
    ));
  }

  public function update(RotaUpdateRequest $request, Rota $rota)
  {
    $data = $request->validated();
    abort_unless($rota->estado === 'planeada', 422);

    $rota->update([
      'data'=>$data['data'],
      'turno'=>$data['turno'],
      'titulo'=>$data['titulo'] ?? null,
      'motorista_id'=>$data['motorista_id'],
      'bairro_id'=>$data['bairro_id'] ?? null,
      'atualizado_por'=>$request->user()->id,
    ]);

    return back()->with('success','Rota actualizada.');
  }

  public function syncItens(Request $request, Rota $rota)
  {
    abort_unless($rota->estado === 'planeada', 422);

    $data = $request->validate([
      'pontos' => ['required','array','min:1','max:300'],
      'pontos.*' => ['integer','exists:pontos_recolha,id'],
    ]);

    DB::transaction(function() use ($rota, $data){
      RotaPonto::query()->where('rota_id',$rota->id)->delete();
      $this->attachItens($rota->id, $data['pontos']);
      $rota->update(['total_pontos'=>count($data['pontos']),'pontos_concluidos'=>0]);
    });

    return back()->with('success','Pontos sincronizados.');
  }

  public function reorderItens(Request $request, Rota $rota)
  {
    abort_unless($rota->estado === 'planeada', 422);

    $data = $request->validate([
      'item_ids' => ['required','array','min:1'],
      'item_ids.*' => ['integer','exists:rota_pontos,id'],
    ]);

    DB::transaction(function() use ($rota, $data){
      $ids = $data['item_ids'];
      foreach ($ids as $idx => $id) {
        RotaPonto::query()
          ->where('id',$id)
          ->where('rota_id',$rota->id)
          ->update(['ordem'=>$idx+1]);
      }
    });

    return back()->with('success','Ordem actualizada.');
  }

  public function cancel(Rota $rota)
  {
    abort_unless(in_array($rota->estado,['planeada','em_execucao'],true), 422);

    $rota->update(['estado'=>'cancelada']);
    return back()->with('success','Rota cancelada.');
  }

  private function attachItens(int $rotaId, array $pontos): void
  {
    $rows = [];
    $ord = 1;
    foreach ($pontos as $pid) {
      $rows[] = [
        'rota_id'=>$rotaId,
        'ponto_id'=>$pid,
        'ordem'=>$ord++,
        'estado'=>'pendente',
        'created_at'=>now(),
        'updated_at'=>now(),
      ];
    }
    RotaPonto::insert($rows);
  }
}
