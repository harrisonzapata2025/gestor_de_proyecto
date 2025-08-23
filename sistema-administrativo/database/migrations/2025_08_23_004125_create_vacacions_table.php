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
        Schema::create('vacacions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('personal_id')->constrained()->onDelete('cascade');
            $table->date('fecha_solicitud');
            $table->string('periodo_vacacional');
            $table->date('fecha_desde');
            $table->date('fecha_hasta');
            $table->integer('total_dias');
            $table->date('fecha_reintegro');
            $table->decimal('adelanto_quincena_1', 10, 2)->default(0);
            $table->decimal('adelanto_quincena_2', 10, 2)->default(0);
            $table->integer('dias_habiles');
            $table->integer('cantidad_lunes');
            $table->integer('feriados_sabados_domingos');
            $table->decimal('prima_profesionalizacion', 10, 2)->default(0);
            $table->decimal('otras_primas', 10, 2)->default(0);
            $table->decimal('descuentos', 10, 2)->default(0);
            $table->decimal('total', 10, 2)->default(0);
            $table->text('observaciones')->nullable();
            $table->string('elaborado_por')->nullable();
            $table->string('revisado_por')->nullable();
            $table->string('aprobado_gerente_rrhh')->nullable();
            $table->string('firma_empleado')->nullable();
            $table->string('firma_gerente_linea')->nullable();
            $table->string('firma_gerente_general')->nullable();
            $table->enum('estado', ['pendiente', 'aprobada', 'rechazada', 'en_proceso'])->default('pendiente');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vacacions');
    }
};
