<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pacientes', function (Blueprint $table) {
            $table->id();

            $table->string('nombre', 150);
            $table->string('documento', 50)->unique();
            $table->string('email', 150)->unique();
            $table->string('telefono', 30)->nullable();

            $table->string('direccion')->nullable();

            $table->date('fecha_nacimiento')->nullable();

            $table->text('historial')->nullable();

            $table->string('foto')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pacientes');
    }
};
