<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('adopciones', function (Blueprint $table) {
            // Relaciones (si no existen)
            if (!Schema::hasColumn('adopciones', 'mascota_id')) {
                $table->foreignId('mascota_id')->constrained()->onDelete('cascade');
            }
            if (!Schema::hasColumn('adopciones', 'usuario_id')) {
                $table->foreignId('usuario_id')->constrained()->onDelete('cascade');
            }
            if (!Schema::hasColumn('adopciones', 'ofrecida_por')) {
                $table->foreignId('ofrecida_por')->constrained('users')->onDelete('cascade');
            }

            // Campos del formulario
            if (!Schema::hasColumn('adopciones', 'motivo')) {
                $table->text('motivo');
            }
            if (!Schema::hasColumn('adopciones', 'descripcion')) {
                $table->text('descripcion');
            }
            if (!Schema::hasColumn('adopciones', 'convive_ninos')) {
                $table->boolean('convive_ninos')->default(false);
            }
            if (!Schema::hasColumn('adopciones', 'convive_mascotas')) {
                $table->boolean('convive_mascotas')->default(false);
            }
            if (!Schema::hasColumn('adopciones', 'nivel_actividad')) {
                $table->string('nivel_actividad')->nullable();
            }
            if (!Schema::hasColumn('adopciones', 'ambiente_ideal')) {
                $table->string('ambiente_ideal')->nullable();
            }
            if (!Schema::hasColumn('adopciones', 'requiere_patio')) {
                $table->boolean('requiere_patio')->default(false);
            }
            if (!Schema::hasColumn('adopciones', 'requiere_experiencia')) {
                $table->boolean('requiere_experiencia')->default(false);
            }
            if (!Schema::hasColumn('adopciones', 'requisitos_adoptante')) {
                $table->text('requisitos_adoptante')->nullable();
            }
            if (!Schema::hasColumn('adopciones', 'fecha_entrega')) {
                $table->date('fecha_entrega')->nullable();
            }
            if (!Schema::hasColumn('adopciones', 'notas_entrega')) {
                $table->text('notas_entrega')->nullable();
            }

            // Estado
            if (!Schema::hasColumn('adopciones', 'estado')) {
                $table->enum('estado', ['disponible', 'en_proceso', 'adoptado', 'cancelado'])
                      ->default('disponible');
            }
        });
    }

    public function down(): void
    {
        Schema::table('adopciones', function (Blueprint $table) {
            // Eliminar las columnas agregadas (opcional)
            $table->dropColumn([
                'mascota_id',
                'usuario_id',
                'ofrecida_por',
                'motivo',
                'descripcion',
                'convive_ninos',
                'convive_mascotas',
                'nivel_actividad',
                'ambiente_ideal',
                'requiere_patio',
                'requiere_experiencia',
                'requisitos_adoptante',
                'fecha_entrega',
                'notas_entrega',
                'estado',
            ]);
        });
    }
};