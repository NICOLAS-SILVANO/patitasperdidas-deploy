<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ── 13. adopciones ───────────────────────────────────────────────
        Schema::create('adopciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mascota_id')->constrained('mascotas')->cascadeOnDelete();
            $table->foreignId('ofrecida_por')->constrained('usuarios')->restrictOnDelete();
            $table->enum('estado', ['disponible', 'en_proceso', 'concretada', 'cancelada'])->default('disponible');
            $table->text('motivo');
            $table->text('descripcion');
            $table->tinyInteger('convive_ninos')->nullable();
            $table->tinyInteger('convive_mascotas')->nullable();
            $table->enum('nivel_actividad', ['sedentario', 'moderado', 'activo'])->nullable();
            $table->text('ambiente_ideal')->nullable();
            $table->tinyInteger('requiere_patio')->default(0);
            $table->tinyInteger('requiere_experiencia')->default(0);
            $table->text('requisitos_adoptante')->nullable();
            $table->json('fotos_adicionales')->nullable();
            $table->foreignId('adoptado_por')->nullable()->constrained('usuarios')->nullOnDelete();
            $table->date('fecha_entrega')->nullable();
            $table->text('notas_entrega')->nullable();
            $table->timestamps();
            $table->softDeletes('deleted_at');

            $table->index('mascota_id', 'idx_adop_mascota');
            $table->index('ofrecida_por', 'idx_adop_duenio');
            $table->index('estado', 'idx_adop_estado');
        });

        // ── 14. solicitudes_adopcion ─────────────────────────────────────
        Schema::create('solicitudes_adopcion', function (Blueprint $table) {
            $table->id();
            $table->foreignId('adopcion_id')->constrained('adopciones')->cascadeOnDelete();
            $table->foreignId('solicitante_id')->constrained('usuarios')->restrictOnDelete();
            $table->enum('estado', ['pendiente', 'aprobada', 'rechazada', 'cancelada'])->default('pendiente');
            $table->string('tipo_vivienda', 80)->nullable();
            $table->tinyInteger('tiene_patio')->nullable();
            $table->tinyInteger('otras_mascotas')->nullable();
            $table->text('desc_otras_mascotas')->nullable();
            $table->tinyInteger('hay_ninos')->nullable();
            $table->string('edades_ninos', 200)->nullable();
            $table->decimal('horas_solo_dia', 4, 1)->nullable();
            $table->text('experiencia_previa')->nullable();
            $table->text('razon_adopcion');
            $table->text('compromisos')->nullable();
            $table->text('respuesta_duenio')->nullable();
            $table->timestamp('respondido_en')->nullable();
            $table->timestamps();

            $table->unique(['adopcion_id', 'solicitante_id'], 'uq_solicitud');
            $table->index('adopcion_id', 'idx_sol_adopcion');
            $table->index('estado', 'idx_sol_estado');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('solicitudes_adopcion');
        Schema::dropIfExists('adopciones');
    }
};
