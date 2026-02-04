<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rotas', function (Blueprint $table) {
            $table->id();

            $table->date('data')->index();
            $table->enum('turno', ['manha', 'tarde', 'noite'])->default('manha')->index();

            $table->string('codigo', 30)->unique(); // RT-2026-000001
            $table->string('titulo', 160)->nullable(); // "Rota Manhã - Zona Norte"

            $table->foreignId('motorista_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('bairro_id')->nullable()->constrained('bairros')->nullOnDelete(); // opcional

            $table->enum('estado', ['planeada', 'em_execucao', 'concluida', 'cancelada'])->default('planeada')->index();

            $table->timestamp('iniciada_em')->nullable();
            $table->timestamp('concluida_em')->nullable();

            $table->unsignedInteger('total_pontos')->default(0);
            $table->unsignedInteger('pontos_concluidos')->default(0);

            $table->foreignId('criado_por')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('atualizado_por')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['motorista_id', 'data', 'estado']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rotas');
    }
};
