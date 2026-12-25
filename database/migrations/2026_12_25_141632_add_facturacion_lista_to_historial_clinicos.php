<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('historial_clinicos', function (Blueprint $table) {
            if (!Schema::hasColumn('historial_clinicos', 'facturacion_lista')) {
                $table->boolean('facturacion_lista')->default(false)->after('observaciones');
            }
        });
    }

    public function down(): void
    {
        Schema::table('historial_clinicos', function (Blueprint $table) {
            if (Schema::hasColumn('historial_clinicos', 'facturacion_lista')) {
                $table->dropColumn('facturacion_lista');
            }
        });
    }
};