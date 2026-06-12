<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('usuarios', function (Blueprint $table) {
            $table->id('id_usuario');
            $table->string('cedula')->unique();
            $table->string('nombre_completo');
            $table->string('rol_academico');
            $table->string('numero_contacto')->nullable();
            $table->string('correo_electronico')->unique();
            $table->string('estado_usuario');
            $table->string('id_docente')->nullable()->unique();
            $table->string('titulo_academico')->nullable();
            $table->string('especialidad')->nullable();
            $table->string('departamento')->nullable();
            $table->string('id_estudiante')->nullable()->unique();
            $table->string('carrera')->nullable();
            $table->string('semestre')->nullable();
            $table->string('grupo')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('usuarios');
    }
};
