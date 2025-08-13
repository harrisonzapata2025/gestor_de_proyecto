<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ejecuta las migraciones.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('projects', function (Blueprint $table) {
            // Identificador único
            $table->id();
            
            // Información básica del proyecto
            $table->string('name');
            $table->string('code')->unique();
            $table->string('requirement_type')->nullable();  // Nuevo campo solicitado
            $table->string('requirement_code')->nullable();  // Nuevo campo solicitado
            
            // Relación con sistemas y tipos (desde parámetros)
            $table->string('impacting_system');
            $table->string('project_type');
            
            // Fechas importantes
            $table->date('reception_date');  // Nuevo campo solicitado
            $table->date('start_date');
            $table->date('end_date');
            $table->date('production_date')->nullable();  // Para la vista TV
            $table->date('return_date')->nullable();      // Para documentos devueltos
            
            // Progreso y semestre
            $table->integer('progress')->default(0);
            $table->string('semester');
            
            // Responsables (relacionados con parámetros)
            $table->string('project_leader');
            $table->string('tech_leader');
            $table->string('functional_user');
            $table->string('assigned_resources');
            
            // Clasificación
            $table->string('priority');
            $table->string('environment');
            $table->string('status')->default('Por Iniciar');  // Para el workflow
            
            // Documentación
            $table->boolean('has_documentation')->default(false);
            $table->string('document_classification')->nullable();
            $table->string('document_path')->nullable();
            
            // Auditoría
            $table->timestamps();
            $table->softDeletes();  // Para eliminación lógica
            
            // Índices para mejor performance
            $table->index('priority');
            $table->index('environment');
            $table->index('status');
        });
    }

    /**
     * Revierte las migraciones.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('projects');
    }
};