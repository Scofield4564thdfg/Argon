<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reposicions', function (Blueprint $table) {
            $table->id('id_reposicion');
            $table->date('fecha_reposicion');
            $table->string('motivo');
            $table->text('descripcion');
            $table->decimal('costo', 10, 2)->default(0.00);
            $table->text('observaciones')->nullable();
            $table->foreignId('id_equipo')->constrained('equipos', 'id_equipo')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reposicions');
    }
};
