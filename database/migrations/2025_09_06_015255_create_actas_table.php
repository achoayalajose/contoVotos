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
        Schema::create('actas', function (Blueprint $table) {
          $table->id();
          $table->unsignedBigInteger('recinto_id');
          $table->unsignedBigInteger('mesa_id');
          $table->text('imagen_url')->nullable();
          $table->integer('total_votos');
          $table->integer('votos_validos');
          $table->integer('votos_nulos');
          $table->integer('votos_blancos');
          $table->timestamps();

          $table->foreign('recinto_id')->references('id')->on('recintos')->onDelete('cascade');
          $table->foreign('mesa_id')->references('id')->on('mesas')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('actas');
    }
};
