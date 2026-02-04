<?php

namespace App\Http\Controllers;

use App\Http\Requests\PontoStoreRequest;
use App\Http\Requests\PontoUpdateRequest;
use App\Models\Bairro;
use App\Models\PontoFoto;
use App\Models\PontoRecolha;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PontoRecolhaController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->get('q', ''));
        $bairroId = $request->get('bairro_id');
        $estado = (string) $request->get('estado', '');
        $tipo = (string) $request->get('tipo', '');

        $bairros = Bairro::query()->where('ativo', 1)->orderBy('nome')->get(['id', 'nome']);

        $pontos = PontoRecolha::query()
            ->with(['bairro'])
            ->when($q !== '', function ($qq) use ($q) {
                $qq->where(function ($w) use ($q) {
                    $w->where('codigo', 'like', "%{$q}%")
                        ->orWhere('titulo', 'like', "%{$q}%")
                        ->orWhere('endereco_ref', 'like', "%{$q}%");
                });
            })
            ->when($bairroId, fn ($qq) => $qq->where('bairro_id', $bairroId))
            ->when(in_array($estado, ['activo', 'inactivo', 'bloqueado', 'temporario'], true), fn ($qq) => $qq->where('estado', $estado))
            ->when(in_array($tipo, ['contentor', 'lixeira', 'ponto_temporario', 'outro'], true), fn ($qq) => $qq->where('tipo', $tipo))
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        // Para o mapa: devolver também um “mini dataset” do que está na página
        $mapPoints = $pontos->getCollection()->map(fn ($p) => [
            'id' => $p->id,
            'codigo' => $p->codigo,
            'titulo' => $p->titulo,
            'estado' => $p->estado,
            'tipo' => $p->tipo,
            'lat' => (float) $p->lat,
            'lng' => (float) $p->lng,
            'bairro' => $p->bairro?->nome,
            'show_url' => route('pontos.show', $p),
            'edit_url' => route('pontos.edit', $p),
        ])->values();

        return view('pontos.index', compact('pontos', 'bairros', 'q', 'bairroId', 'estado', 'tipo', 'mapPoints'));
    }

    public function show(PontoRecolha $ponto)
    {
        $ponto->load(['bairro', 'fotos']);

        return view('pontos.show', compact('ponto'));
    }

    public function create()
    {
        $bairros = Bairro::query()->where('ativo', 1)->orderBy('nome')->get(['id', 'nome']);

        return view('pontos.create', compact('bairros'));
    }

    public function store(PontoStoreRequest $request)
    {
        $u = $request->user();
        $data = $request->validated();

        return DB::transaction(function () use ($data, $u, $request) {

            $nextId = (PontoRecolha::withTrashed()->max('id') ?? 0) + 1;
            $codigo = 'PR-'.str_pad((string) $nextId, 6, '0', STR_PAD_LEFT);

            $ponto = PontoRecolha::create([
                ...$data,
                'codigo' => $codigo,
                'raio_validacao_m' => (int) ($data['raio_validacao_m'] ?? 80),
                'criado_por' => $u->id,
                'atualizado_por' => $u->id,
            ]);

            $this->handleFotos($request, $ponto, $u->id);

            return redirect()->route('pontos.show', $ponto)->with('success', 'Ponto criado com sucesso.');
        });
    }

    public function edit(PontoRecolha $ponto)
    {
        $ponto->load(['fotos']);
        $bairros = Bairro::query()->where('ativo', 1)->orderBy('nome')->get(['id', 'nome']);

        return view('pontos.edit', compact('ponto', 'bairros'));
    }

    public function update(PontoUpdateRequest $request, PontoRecolha $ponto)
    {
        $u = $request->user();
        $data = $request->validated();

        return DB::transaction(function () use ($data, $u, $request, $ponto) {
            $ponto->update([
                ...$data,
                'raio_validacao_m' => (int) ($data['raio_validacao_m'] ?? $ponto->raio_validacao_m),
                'atualizado_por' => $u->id,
            ]);

            $this->handleFotos($request, $ponto, $u->id);

            return redirect()->route('pontos.show', $ponto)->with('success', 'Ponto actualizado.');
        });
    }

    public function destroy(PontoRecolha $ponto)
    {
        $ponto->delete();

        return redirect()->route('pontos.index')->with('success', 'Ponto eliminado.');
    }

    public function deleteFoto(PontoRecolha $ponto, PontoFoto $foto)
    {
        abort_unless((int) $foto->ponto_id === (int) $ponto->id, 404);

        if ($foto->path && Storage::disk('public')->exists($foto->path)) {
            Storage::disk('public')->delete($foto->path);
        }
        $foto->delete();

        return back()->with('success', 'Foto removida.');
    }

    private function handleFotos(Request $request, PontoRecolha $ponto, int $userId): void
    {
        $files = $request->file('fotos', []);
        if (! $files) {
            return;
        }

        foreach ($files as $file) {
            if (! $file) {
                continue;
            }

            $path = $file->storePublicly("pontos/{$ponto->id}/fotos", 'public');

            $ponto->fotos()->create([
                'path' => $path,
                'mime' => $file->getClientMimeType(),
                'size' => (int) $file->getSize(),
                'criado_por' => $userId,
            ]);
        }
    }
}
