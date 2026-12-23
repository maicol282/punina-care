<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('historial_clinicos', function (Blueprint $table) {
            $campos = [
                'ojos',
                'oidos',
                'nariz',
                'boca',
                'orofaringe',
                'miembros_superiores',
                'miembros_inferiores',
            ];

            foreach ($campos as $campo) {
                if (!Schema::hasColumn('historial_clinicos', $campo)) {
                    $table->text($campo)->nullable();
                }
                $tipo = $campo . '_tipo';
                if (!Schema::hasColumn('historial_clinicos', $tipo)) {
                    $table->enum($tipo, ['CP', 'SP'])->default('SP');
                }
            }
        });
    }

    public function down(): void
    {
        Schema::table('historial_clinicos', function (Blueprint $table) {
            $campos = [
                'ojos', 'ojos_tipo',
                'oidos', 'oidos_tipo',
                'nariz', 'nariz_tipo',
                'boca', 'boca_tipo',
                'orofaringe', 'orofaringe_tipo',
                'miembros_superiores', 'miembros_superiores_tipo',
                'miembros_inferiores', 'miembros_inferiores_tipo',
            ];

            foreach ($campos as $campo) {
                if (Schema::hasColumn('historial_clinicos', $campo)) {
                    $table->dropColumn($campo);
                }
            }
        });
    }
};
