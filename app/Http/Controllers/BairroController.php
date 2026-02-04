<?php

namespace App\Http\Controllers;

use App\Http\Requests\BairroStoreRequest;
use App\Http\Requests\BairroUpdateRequest;
use App\Models\Bairro;
use Illuminate\Http\Request;

class BairroController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->get('q', ''));

        $bairros = Bairro::query()
            ->when($q !== '', fn ($qq) => $qq->where('nome', 'like', "%{$q}%")->orWhere('zona', 'like', "%{$q}%"))
            ->orderByDesc('ativo')
            ->orderBy('nome')
            ->paginate(12)
            ->withQueryString();

        return view('bairros.index', compact('bairros', 'q'));
    }

    public function create()
    {
        return view('bairros.create');
    }

    public function store(BairroStoreRequest $request)
    {
        $data = $request->validated();
        $data['ativo'] = (bool) ($data['ativo'] ?? true);

        Bairro::create($data);

        return redirect()->route('bairros.index')->with('success', 'Bairro criado com sucesso.');
    }

    public function edit(Bairro $bairro)
    {
        return view('bairros.edit', compact('bairro'));
    }

    public function update(BairroUpdateRequest $request, Bairro $bairro)
    {
        $data = $request->validated();
        $data['ativo'] = (bool) ($data['ativo'] ?? false);

        $bairro->update($data);

        return redirect()->route('bairros.index')->with('success', 'Bairro actualizado.');
    }

    public function destroy(Bairro $bairro)
    {
        $bairro->delete();

        return back()->with('success', 'Bairro eliminado.');
    }
}
