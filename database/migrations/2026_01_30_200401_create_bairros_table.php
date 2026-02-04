<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void
  {
    Schema::create('bairros', function (Blueprint $table) {
      $table->id();
      $table->string('nome', 140)->unique();
      $table->string('zona', 140)->nullable(); // opcional
      $table->enum('prioridade', ['baixa','media','alta'])->default('media')->index();
      $table->boolean('ativo')->default(true)->index();
      $table->timestamps();
    });
  }

  public function down(): void
  {
    Schema::dropIfExists('bairros');
  }
};
