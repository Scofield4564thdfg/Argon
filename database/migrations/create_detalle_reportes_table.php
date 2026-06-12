<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detalle_reportes', function (Blueprint $table) {
            $table->id('id_detalle_reporte');
            $table->string('dato');
            $table->string('valor');
            $table->text('observaciones')->nullable();
            $table->foreignId('id_reporte')->constrained('reportes', 'id_reporte')->onDelete('cascade');
            $table->foreignId('id_prestamo')->constrained('prestamos', 'id_prestamo')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detalle_reportes');
    }
};
