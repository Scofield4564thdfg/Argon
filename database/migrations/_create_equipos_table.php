<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('equipos', function (Blueprint $table) {
            $table->id('id_equipo');
            $table->string('tipo_equipo');
            $table->string('marca')->nullable();
            $table->string('modelo')->nullable();
            $table->string('numero_serie')->unique()->nullable();
            $table->string('estado_actual');
            $table->string('estado_operativo')->nullable();
            $table->text('descripcion')->nullable();
            $table->date('fecha_adquisicion')->nullable();
            $table->decimal('valor', 10, 2)->nullable();
            $table->text('observaciones')->nullable();
            $table->string('ubicacion_actual')->nullable();
            $table->foreignId('id_area')->constrained('areas', 'id_area')->onDelete('cascade');
            $table->foreignId('id_ubicacion')->constrained('ubicacions', 'id_ubicacion')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('equipos');
    }
};
