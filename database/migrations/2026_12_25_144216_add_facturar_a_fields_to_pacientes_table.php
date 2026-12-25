<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pacientes', function (Blueprint $table) {
            if (!Schema::hasColumn('pacientes', 'facturar_a')) {
                $table->enum('facturar_a', ['paciente', 'padre', 'madre', 'tutor'])->default('paciente')->after('email_facturacion');
            }
            if (!Schema::hasColumn('pacientes', 'facturacion_nombre')) {
                $table->string('facturacion_nombre')->nullable()->after('facturar_a');
            }
            if (!Schema::hasColumn('pacientes', 'facturacion_cedula')) {
                $table->string('facturacion_cedula', 20)->nullable()->after('facturacion_nombre');
            }
            if (!Schema::hasColumn('pacientes', 'facturacion_parentesco')) {
                $table->string('facturacion_parentesco', 50)->nullable()->after('facturacion_cedula');
            }
        });
    }

    public function down(): void
    {
        Schema::table('pacientes', function (Blueprint $table) {
            foreach (['facturar_a', 'facturacion_nombre', 'facturacion_cedula', 'facturacion_parentesco'] as $col) {
                if (Schema::hasColumn('pacientes', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
