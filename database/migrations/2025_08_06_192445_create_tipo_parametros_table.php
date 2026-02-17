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
        Schema::create('tipo_parametros', function (Blueprint $table) {
            $table->id();
            $table->string('nombre')->unique();         // Ej: Prioridad, Ambiente
            $table->text('descripcion')->nullable();    // Descripción opcional
            $table->boolean('activo')->default(true);   // Para activar/desactivar el tipo
            $table->timestamps();                       // created_at y updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tipo_parametros');
    }
};