<?php

use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\BairroController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\Motorista\MinhaRotaController;
use App\Http\Controllers\PontoRecolhaController;
use App\Http\Controllers\RelatorioController;
use App\Http\Controllers\RotaController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('dashboard'));

Route::get('/login', [LoginController::class, 'show'])->name('login');
Route::post('/login', [LoginController::class, 'store'])->name('login.store');
Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

Route::resource('users', UserController::class)->except(['show']);
Route::patch('users/{user}/toggle', [UserController::class, 'toggle'])->name('users.toggle');
Route::view('/offline', 'offline')->name('offline');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)
        ->name('dashboard')
        ->middleware('perm:dashboard');

    // Bairros (admin/supervisor/registador)
    Route::middleware('perm:pontos_manage')->group(function () {
        Route::resource('bairros', BairroController::class)->except(['show']);
    });

    // Pontos
    Route::middleware('perm:pontos_manage')->group(function () {
        Route::get('pontos/create', [PontoRecolhaController::class, 'create'])->name('pontos.create');
        Route::post('pontos', [PontoRecolhaController::class, 'store'])->name('pontos.store');
        Route::get('pontos/{ponto}/edit', [PontoRecolhaController::class, 'edit'])->name('pontos.edit');
        Route::put('pontos/{ponto}', [PontoRecolhaController::class, 'update'])->name('pontos.update');
        Route::delete('pontos/{ponto}', [PontoRecolhaController::class, 'destroy'])->name('pontos.destroy');

        Route::delete('pontos/{ponto}/fotos/{foto}', [PontoRecolhaController::class, 'deleteFoto'])->name('pontos.fotos.destroy');
    });
    Route::middleware('perm:pontos_read')->group(function () {
        Route::get('pontos', [PontoRecolhaController::class, 'index'])->name('pontos.index');
        Route::get('pontos/{ponto}', [PontoRecolhaController::class, 'show'])->name('pontos.show');
    });

    // Gestão (admin/supervisor)
    Route::middleware('perm:rotas_manage')->group(function () {
        Route::get('rotas', [RotaController::class, 'index'])->name('rotas.index');
        Route::get('rotas/create', [RotaController::class, 'create'])->name('rotas.create');
        Route::post('rotas', [RotaController::class, 'store'])->name('rotas.store');
        Route::get('rotas/{rota}', [RotaController::class, 'show'])->name('rotas.show');
        Route::get('rotas/{rota}/edit', [RotaController::class, 'edit'])->name('rotas.edit');
        Route::put('rotas/{rota}', [RotaController::class, 'update'])->name('rotas.update');
        Route::delete('rotas/{rota}', [RotaController::class, 'destroy'])->name('rotas.destroy');

        // Itens
        Route::post('rotas/{rota}/itens', [RotaController::class, 'syncItens'])->name('rotas.itens.sync');
        Route::patch('rotas/{rota}/itens/reordenar', [RotaController::class, 'reorderItens'])->name('rotas.itens.reorder');

        // Ações de estado
        Route::patch('rotas/{rota}/cancelar', [RotaController::class, 'cancel'])->name('rotas.cancel');
    });

    // Leitura (registador pode ver)
    Route::middleware('perm:rotas_read')->group(function () {
        Route::get('rotas/{rota}', [RotaController::class, 'show'])->name('rotas.show'); // já acima, mas ok se preferires centralizar
    });

    // Motorista (execução)
    Route::middleware('perm:rotas_execute')->prefix('motorista')->name('motorista.')->group(function () {
        Route::get('rotas', [MinhaRotaController::class, 'index'])->name('rotas.index');
        Route::get('rotas/{rota}', [MinhaRotaController::class, 'show'])->name('rotas.show');
        Route::patch('rotas/{rota}/iniciar', [MinhaRotaController::class, 'start'])->name('rotas.start');
        Route::patch('rotas/{rota}/finalizar', [MinhaRotaController::class, 'finish'])->name('rotas.finish');

        Route::patch('rotas/{rota}/itens/{item}/marcar', [MinhaRotaController::class, 'markItem'])->name('rotas.itens.mark');
    });

    Route::middleware(['auth', 'perm:relatorios_read'])->group(function () {
        Route::get('relatorios', [RelatorioController::class, 'index'])->name('relatorios.index');

        // vistas segmentadas (opcional, mas bom para organização)
        Route::get('relatorios/rotas', [RelatorioController::class, 'rotas'])->name('relatorios.rotas');
        Route::get('relatorios/motoristas', [RelatorioController::class, 'motoristas'])->name('relatorios.motoristas');
        Route::get('relatorios/bairros', [RelatorioController::class, 'bairros'])->name('relatorios.bairros');
    });

    Route::middleware(['auth', 'perm:relatorios_read'])->group(function () {

        // Export do dashboard de relatórios (período + filtros)
        Route::get('exports/relatorios/pdf', [ExportController::class, 'relatoriosPdf'])
            ->name('exports.relatorios.pdf');

        // Export de uma rota (relatório oficial por rota)
        Route::get('exports/rotas/{rota}/pdf', [ExportController::class, 'rotaPdf'])
            ->name('exports.rotas.pdf');

        // Export por motorista (período)
        Route::get('exports/motoristas/{motorista}/pdf', [ExportController::class, 'motoristaPdf'])
            ->name('exports.motoristas.pdf');
    });
});
