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
         Schema::table('valor_parametros', function (Blueprint $table) {
        $table->unsignedBigInteger('tipo_id')->after('id');

        $table->foreign('tipo_id')
              ->references('id')
              ->on('tipo_parametros')
              ->onDelete('cascade');
              });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('valor_parametros', function (Blueprint $table) {
            //
        });
    }
};
