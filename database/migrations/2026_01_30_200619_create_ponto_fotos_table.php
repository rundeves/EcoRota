<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void
  {
    Schema::create('ponto_fotos', function (Blueprint $table) {
      $table->id();
      $table->foreignId('ponto_id')->constrained('pontos_recolha')->cascadeOnDelete();
      $table->string('path');
      $table->string('mime', 80)->nullable();
      $table->unsignedBigInteger('size')->default(0);
      $table->foreignId('criado_por')->nullable()->constrained('users')->nullOnDelete();
      $table->timestamps();
      $table->index(['ponto_id']);
    });
  }

  public function down(): void
  {
    Schema::dropIfExists('ponto_fotos');
  }
};
