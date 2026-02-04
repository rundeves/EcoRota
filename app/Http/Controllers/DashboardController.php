<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $u = $request->user();
        abort_unless($u && $u->is_active, 403);

        // Estatísticas iniciais (placeholder) — no Módulo 2 ligamos aos Pontos/Rotas
        $stats = [
            'pontos_total' => 0,
            'rotas_hoje' => 0,
            'concluidas_hoje' => 0,
            'falhas_hoje' => 0,
        ];

        return view('dashboard', compact('u','stats'));
    }
}
