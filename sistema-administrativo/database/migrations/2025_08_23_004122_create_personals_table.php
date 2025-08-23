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
        Schema::create('personals', function (Blueprint $table) {
            $table->id();
            // Datos personales
            $table->string('apellidos');
            $table->string('nombres');
            $table->string('cedula')->unique();
            $table->string('cargo');
            $table->string('extension')->nullable();
            $table->string('gerencia');
            $table->string('unidad_adscripcion');
            $table->date('fecha_ingreso');
            $table->decimal('sueldo_actual', 10, 2);
            $table->string('estado_civil')->nullable();
            $table->date('fecha_nacimiento')->nullable();
            $table->string('direccion')->nullable();
            $table->string('telefono')->nullable();
            $table->string('email')->nullable();
            $table->string('emergencia_contacto')->nullable();
            $table->string('emergencia_telefono')->nullable();
            $table->string('tipo_sangre')->nullable();
            $table->text('observaciones')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('personals');
    }
};
