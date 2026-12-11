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
        Schema::create('plantillas', function (Blueprint $table) {
            $table->id();

            $table->string('codigo')->unique();
            $table->string('nombre', 150);

            // Identificadores externos de Oracle
            $table->unsignedBigInteger('dependencia_id')->nullable();
            $table->unsignedBigInteger('programa_id')->nullable();

            // Nombre de la escuela obtenido desde la API
            $table->string('escuela', 255)->nullable();

            $table->text('descripcion')->nullable();

            $table->enum('estado', [
                'borrador',
                'publicada',
                'inactiva'
            ])->default('borrador');

            $table->index(['dependencia_id', 'programa_id']);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('plantillas');
    }
};
