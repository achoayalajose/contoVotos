<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
      if (!Schema::hasTable('voto_partidos')) {
        Schema::create('voto_partidos', function (Blueprint $table) {
          $table->id();
          $table->unsignedBigInteger('acta_id');
          $table->unsignedBigInteger('partido_id');
          $table->integer('votos');
          $table->timestamps();

          $table->foreign('acta_id')->references('id')->on('actas')->onDelete('cascade');
          $table->foreign('partido_id')->references('id')->on('candidatos')->onDelete('cascade');
        });
      }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('voto_partidos');
    }
};
