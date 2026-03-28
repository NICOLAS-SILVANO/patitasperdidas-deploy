<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('adopciones', function (Blueprint $table) {
            $table->id();

            // Relaciones
            $table->foreignId('mascota_id')->constrained()->onDelete('cascade');
            $table->foreignId('usuario_id')->constrained('usuarios')->onDelete('cascade');
            $table->foreignId('ofrecida_por')->constrained('usuarios')->onDelete('cascade'); // Cambiado a 'usuarios'

            // Campos del formulario
            $table->text('motivo');
            $table->text('descripcion');
            $table->boolean('convive_ninos')->default(false);
            $table->boolean('convive_mascotas')->default(false);
            $table->string('nivel_actividad')->nullable();
            $table->string('ambiente_ideal')->nullable();
            $table->boolean('requiere_patio')->default(false);
            $table->boolean('requiere_experiencia')->default(false);
            $table->text('requisitos_adoptante')->nullable();
            $table->date('fecha_entrega')->nullable();
            $table->text('notas_entrega')->nullable();

            // Estado
            $table->enum('estado', ['disponible', 'en_proceso', 'adoptado', 'cancelado'])
                  ->default('disponible');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('adopciones');
    }
};