<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mantenimientos', function (Blueprint $table) {
            $table->id();

            $table->foreignId('equipo_id')
                  ->constrained('equipos')
                  ->onDelete('cascade');

            $table->string('tipo_mantenimiento');
            $table->text('descripcion_falla');
            $table->text('acciones_realizadas');
            $table->date('fecha_mantenimiento');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mantenimientos');
    }
};
