<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void
  {
    Schema::create('pontos_recolha', function (Blueprint $table) {
      $table->id();
      $table->foreignId('bairro_id')->constrained('bairros')->cascadeOnDelete();
      $table->string('codigo', 30)->unique(); // PR-000001
      $table->string('titulo', 160);         // "Contentor Mercado X"
      $table->text('descricao')->nullable();
      $table->enum('tipo', ['contentor','lixeira','ponto_temporario','outro'])->default('contentor')->index();
      $table->enum('frequencia', ['diaria','semanal','quinzenal','mensal','sob_demanda'])->default('diaria')->index();
      $table->decimal('lat', 10, 7)->index();
      $table->decimal('lng', 10, 7)->index();
      $table->string('endereco_ref', 190)->nullable(); // referência textual
      $table->enum('estado', ['activo','inactivo','bloqueado','temporario'])->default('activo')->index();
      $table->unsignedSmallInteger('raio_validacao_m')->default(80); // validação por raio (futuro)
      $table->timestamp('validado_em')->nullable();
      $table->foreignId('validado_por')->nullable()->constrained('users')->nullOnDelete();
      $table->foreignId('criado_por')->nullable()->constrained('users')->nullOnDelete();
      $table->foreignId('atualizado_por')->nullable()->constrained('users')->nullOnDelete();
      $table->timestamps();
      $table->softDeletes();
      $table->index(['bairro_id','estado']);
    });
  }

  public function down(): void
  {
    Schema::dropIfExists('pontos_recolha');
  }
};
