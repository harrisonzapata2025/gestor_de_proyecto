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
        Schema::create('votantes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('personal_id')->constrained()->onDelete('cascade');
            $table->foreignId('votacion_id')->constrained()->onDelete('cascade');
            $table->string('gerencia');
            $table->string('coordinacion')->nullable();
            $table->boolean('ha_votado')->default(false);
            $table->string('opcion_votada')->nullable();
            $table->timestamp('fecha_voto')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('votantes');
    }
};
