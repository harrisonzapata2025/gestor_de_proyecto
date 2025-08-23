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
        Schema::create('votacions', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->text('descripcion');
            $table->date('fecha_inicio');
            $table->date('fecha_fin');
            $table->enum('tipo', ['gerencia', 'coordinacion']);
            $table->string('gerencia')->nullable();
            $table->string('coordinacion')->nullable();
            $table->integer('total_votantes')->default(0);
            $table->integer('votos_emitidos')->default(0);
            $table->enum('estado', ['activa', 'cerrada', 'cancelada'])->default('activa');
            $table->text('opciones_voto')->nullable(); // JSON con las opciones de voto
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('votacions');
    }
};
