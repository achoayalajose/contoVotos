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
        Schema::create('recinto_asignados', function (Blueprint $table) {
          $table->id();
          $table->unsignedBigInteger('responsable_id');
          $table->unsignedBigInteger('recinto_id');
          $table->unsignedBigInteger('mesa_id');
          $table->string('recomendaciones')->nullable();
          $table->timestamps();

          $table->foreign('responsable_id')->references('id')->on('users');
          $table->foreign('recinto_id')->references('id')->on('recintos');
          $table->foreign('mesa_id')->references('id')->on('mesas');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recinto_asignados');
    }
};
