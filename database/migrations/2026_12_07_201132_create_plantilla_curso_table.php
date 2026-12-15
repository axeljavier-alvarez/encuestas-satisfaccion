<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('plantilla_curso', function (Blueprint $table) {

            $table->id();

            $table->foreignId('plantilla_id')
                ->constrained('plantillas')
                ->cascadeOnDelete();
                
            $table->unsignedBigInteger('detalle_curso_id')
                ->unique();

            $table->unique(['plantilla_id', 'detalle_curso_id']);


            $table->string('token_publico', 64)
                ->nullable()
                ->unique();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('plantilla_curso');
    }
};