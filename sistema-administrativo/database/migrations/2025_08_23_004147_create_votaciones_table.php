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
        Schema::create('votaciones', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->text('descripcion');
            $table->date('fecha_inicio');
            $table->date('fecha_fin');
            $table->enum('tipo', ['gerencia', 'coordinacion']);
            $table->enum('estado', ['activa', 'cerrada'])->default('activa');
            $table->timestamps();
        });

        Schema::create('opciones_votacion', function (Blueprint $table) {
            $table->id();
            $table->foreignId('votacion_id')->constrained()->onDelete('cascade');
            $table->string('opcion');
            $table->integer('votos')->default(0);
            $table->timestamps();
        });

        Schema::create('votos_emitidos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('votacion_id')->constrained()->onDelete('cascade');
            $table->foreignId('empleado_id')->constrained()->onDelete('cascade');
            $table->foreignId('opcion_id')->constrained('opciones_votacion')->onDelete('cascade');
            $table->timestamp('fecha_voto');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('votos_emitidos');
        Schema::dropIfExists('opciones_votacion');
        Schema::dropIfExists('votaciones');
    }
};
