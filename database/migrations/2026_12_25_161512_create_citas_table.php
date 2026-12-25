<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('citas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('paciente_id')->constrained()->onDelete('cascade');
            $table->foreignId('medico_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('historial_clinico_id')->nullable()->constrained()->onDelete('set null');
            $table->dateTime('fecha_hora');
            $table->integer('duracion')->default(30);
            $table->text('motivo')->nullable();
            $table->enum('estado', ['programada', 'pagada', 'en_curso', 'completada', 'cancelada'])->default('programada');
            $table->decimal('precio', 10, 2)->default(0);
            $table->boolean('pagado')->default(false);
            $table->dateTime('fecha_pago')->nullable();
            $table->enum('metodo_pago', ['efectivo', 'transferencia', 'tarjeta', 'otro'])->nullable();
            $table->text('notas')->nullable();
            $table->timestamps();

            $table->index('fecha_hora');
            $table->index('estado');
            $table->index('pagado');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('citas');
    }
};