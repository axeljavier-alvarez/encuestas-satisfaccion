<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('plantilla_pregunta', function (Blueprint $table) {
            $table->id();
            
            // $table->foreignId('plantilla_id')
            //     ->constrained('plantillas')
            //     ->cascadeOnDelete();

            // $table->foreignId('pregunta_id')
            //     ->constrained('preguntas')
            //     ->cascadeOnDelete();
            $table->foreignId('plantilla_id')
            ->constrained('plantillas')
            ->restrictOnDelete();

            $table->foreignId('pregunta_id')
            ->constrained('preguntas')
            ->restrictOnDelete();

            // Tipo de respuesta elegido para esta pregunta
            $table->foreignId('tipo_respuesta_id')
                ->nullable()
                ->constrained('tipos_respuesta')
                ->restrictOnDelete();

            // tipo de experiencia
            $table->foreignId('tipo_experiencia_id')
                ->nullable()
                ->constrained('tipos_experiencia')
                ->restrictOnDelete();

            // Orden de presentación
            $table->unsignedTinyInteger('orden')->nullable();

            $table->timestamps();

            $table->unique([
                'plantilla_id',
                'pregunta_id'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plantilla_pregunta');
    }
};