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
        Schema::create('ausencias', function (Blueprint $table) {
            $table->id();
            $table->foreignId('personal_id')->constrained()->onDelete('cascade');
            $table->date('fecha_ausencia');
            $table->enum('tipo_ausencia', ['permiso', 'licencia', 'incapacidad', 'otro']);
            $table->text('motivo');
            $table->string('documento_soporte')->nullable();
            $table->boolean('justificada')->default(false);
            $table->text('observaciones')->nullable();
            $table->string('aprobado_por')->nullable();
            $table->enum('estado', ['pendiente', 'aprobada', 'rechazada'])->default('pendiente');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ausencias');
    }
};
