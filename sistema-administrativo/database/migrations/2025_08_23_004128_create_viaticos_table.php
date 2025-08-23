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
        Schema::create('viaticos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('personal_id')->constrained()->onDelete('cascade');
            $table->date('fecha_solicitud');
            $table->string('destino');
            $table->string('motivo_viaje');
            $table->date('fecha_salida');
            $table->date('fecha_regreso');
            $table->integer('dias_viaje');
            $table->decimal('monto_solicitado', 10, 2);
            $table->decimal('monto_aprobado', 10, 2)->nullable();
            $table->decimal('monto_viatico_diario', 10, 2);
            $table->decimal('monto_transporte', 10, 2)->default(0);
            $table->decimal('monto_hospedaje', 10, 2)->default(0);
            $table->decimal('monto_alimentacion', 10, 2)->default(0);
            $table->decimal('monto_otros', 10, 2)->default(0);
            $table->decimal('total_gastos', 10, 2)->default(0);
            $table->text('observaciones')->nullable();
            $table->string('aprobado_por')->nullable();
            $table->string('firma_solicitante')->nullable();
            $table->string('firma_aprobador')->nullable();
            $table->enum('estado', ['pendiente', 'aprobado', 'rechazado', 'liquidado'])->default('pendiente');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('viaticos');
    }
};
