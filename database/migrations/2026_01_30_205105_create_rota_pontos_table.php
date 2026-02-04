<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rota_pontos', function (Blueprint $table) {
            $table->id();

            $table->foreignId('rota_id')->constrained('rotas')->cascadeOnDelete();
            $table->foreignId('ponto_id')->constrained('pontos_recolha')->cascadeOnDelete();

            $table->unsignedInteger('ordem')->default(1)->index();

            $table->enum('estado', ['pendente', 'recolhido', 'falha', 'ignorado'])->default('pendente')->index();

            $table->timestamp('marcado_em')->nullable();
            $table->decimal('marcado_lat', 10, 7)->nullable();
            $table->decimal('marcado_lng', 10, 7)->nullable();

            $table->text('nota')->nullable();

            // foto opcional de comprovação
            $table->string('comprovativo_path')->nullable();
            $table->string('comprovativo_mime', 80)->nullable();
            $table->unsignedBigInteger('comprovativo_size')->default(0);

            $table->timestamps();

            $table->unique(['rota_id', 'ponto_id']);
            $table->index(['rota_id', 'ordem']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rota_pontos');
    }
};
