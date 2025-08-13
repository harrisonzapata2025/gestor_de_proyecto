<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('valor_parametros', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tipo_parametro_id')->constrained()->onDelete('cascade');
            $table->string('valor');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('valor_parametros');
    }
};