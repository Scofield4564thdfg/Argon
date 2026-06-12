<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prestamos', function (Blueprint $table) {
            $table->id('id_prestamo');
            $table->dateTime('fecha_salida');
            $table->dateTime('fecha_prevista_devolucion');
            $table->dateTime('fecha_real_devolucion')->nullable();
            $table->text('observaciones_entrega')->nullable();
            $table->string('estado_devolucion')->nullable();
            $table->string('estado_prestamo');
            $table->text('condiciones_entrega')->nullable();
            $table->text('condiciones_devolucion')->nullable();
            $table->foreignId('id_usuario')->constrained('usuarios', 'id_usuario')->onDelete('cascade');
            $table->foreignId('id_equipo')->constrained('equipos', 'id_equipo')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prestamos');
    }
};
