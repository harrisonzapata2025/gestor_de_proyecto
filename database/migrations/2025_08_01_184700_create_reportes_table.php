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
        Schema::create('reportes', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->text('descripcion')->nullable();
            $table->string('tipo');
            $table->date('fecha_generacion')->nullable();
            // Ajuste clave foránea al nombre correcto de la tabla
            $table->foreignId('usuario_id')
                  ->constrained('users')
                  ->onDelete('cascade');
            $table->enum('estado', ['pendiente', 'revisado', 'aprobado'])
                  ->default('pendiente');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reportes');
    }
};