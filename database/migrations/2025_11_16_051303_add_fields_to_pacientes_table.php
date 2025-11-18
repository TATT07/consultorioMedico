<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pacientes', function (Blueprint $table) {
            if (!Schema::hasColumn('pacientes', 'documento')) {
                $table->string('documento', 50)->unique()->after('nombre');
            }

            if (!Schema::hasColumn('pacientes', 'direccion')) {
                $table->string('direccion')->nullable()->after('telefono');
            }

            if (!Schema::hasColumn('pacientes', 'fecha_nacimiento')) {
                $table->date('fecha_nacimiento')->nullable()->after('direccion');
            }

            if (!Schema::hasColumn('pacientes', 'historial_medico')) {
                $table->text('historial_medico')->nullable()->after('fecha_nacimiento');
            }
        });
    }

    public function down(): void
    {
        Schema::table('pacientes', function (Blueprint $table) {
            $table->dropColumn([
                'documento',
                'direccion',
                'fecha_nacimiento',
                'historial_medico'
            ]);
        });
    }
};
