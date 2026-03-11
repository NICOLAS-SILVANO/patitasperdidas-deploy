<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ── 09. mascotas ─────────────────────────────────────────────────
        Schema::create('mascotas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('usuario_id')->constrained('usuarios')->cascadeOnDelete();
            $table->string('nombre', 100);
            $table->enum('especie', ['perro', 'gato', 'ave', 'conejo', 'reptil', 'roedor', 'otro']);
            $table->string('raza', 100)->nullable();
            $table->string('color_primario', 80);
            $table->string('color_secundario', 200)->nullable();
            $table->enum('sexo', ['macho', 'hembra', 'desconocido'])->default('desconocido');
            $table->string('edad', 50)->nullable();
            $table->enum('tamanio', ['muy_pequenio', 'pequenio', 'mediano', 'grande', 'muy_grande'])->nullable();
            $table->string('peso_aproximado', 30)->nullable();
            $table->tinyInteger('esterilizado')->nullable();
            $table->tinyInteger('vacunas_al_dia')->nullable();
            $table->text('condicion_medica')->nullable();
            $table->text('alergias')->nullable();
            $table->text('senas_particulares')->nullable();
            $table->tinyInteger('tiene_collar')->default(0);
            $table->string('descripcion_collar', 200)->nullable();
            $table->string('foto_principal', 500)->nullable();
            $table->enum('estado_actual', ['registrada', 'perdida', 'encontrada', 'en_adopcion', 'adoptada'])->default('registrada');
            $table->timestamps();
            $table->softDeletes('deleted_at');

            $table->index('usuario_id', 'idx_masc_usuario');
            $table->index('especie', 'idx_masc_especie');
            $table->index('estado_actual', 'idx_masc_estado');
        });

        // ── 10. fotos_mascotas ─────────────────────────────────────────
        Schema::create('fotos_mascotas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mascota_id')->constrained('mascotas')->cascadeOnDelete();
            $table->string('url_foto', 500);
            $table->tinyInteger('orden')->default(1);
            $table->boolean('es_principal')->default(false);
            $table->timestamp('created_at')->useCurrent();

            $table->index('mascota_id', 'idx_fm_mascota');
            $table->index('es_principal', 'idx_fm_principal');
        });

        // ── 11. reportes_perdidos ────────────────────────────────────────
        Schema::create('reportes_perdidos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mascota_id')->constrained('mascotas')->cascadeOnDelete();
            $table->foreignId('reportado_por')->constrained('usuarios')->restrictOnDelete();
            $table->enum('estado', ['activo', 'encontrado', 'cerrado'])->default('activo');
            $table->date('fecha_extravio');
            $table->time('hora_aproximada')->nullable();
            $table->text('descripcion');
            $table->text('circunstancias')->nullable();
            $table->foreignId('ubicacion_id')->nullable()->constrained('ubicaciones')->nullOnDelete();
            $table->text('descripcion_zona')->nullable();
            $table->decimal('radio_busqueda_km', 5, 2)->nullable();
            $table->tinyInteger('lleva_collar')->default(0);
            $table->string('descripcion_collar', 200)->nullable();
            $table->tinyInteger('recompensa')->default(0);
            $table->decimal('monto_recompensa', 10, 2)->nullable();
            $table->string('metodo_pago_recomp', 80)->nullable();
            $table->string('contacto_nombre', 200)->nullable();
            $table->string('contacto_telefono', 20)->nullable();
            $table->string('contacto_correo', 255)->nullable();
            $table->timestamp('encontrado_en')->nullable();
            $table->date('fecha_resolucion')->nullable();
            $table->text('descripcion_resolucion')->nullable();
            $table->tinyInteger('eliminado_por_admin')->default(0);
            $table->text('motivo_eliminacion')->nullable();
            $table->foreignId('admin_id')->nullable()->constrained('usuarios')->nullOnDelete();
            $table->timestamps();

            $table->index('mascota_id', 'idx_rep_mascota');
            $table->index('reportado_por', 'idx_rep_usuario');
            $table->index('estado', 'idx_rep_estado');
            $table->index('fecha_extravio', 'idx_rep_fecha');
            $table->index(['estado', 'eliminado_por_admin'], 'idx_rep_activos');
        });

        // ── 12. fotos_reportes_perdidos ──────────────────────────────────
        Schema::create('fotos_reportes_perdidos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reporte_id')->constrained('reportes_perdidos')->cascadeOnDelete();
            $table->string('url_foto', 500);
            $table->tinyInteger('orden')->default(1);
            $table->timestamp('created_at')->useCurrent();

            $table->index('reporte_id', 'idx_frp_reporte');
        });

        // ── 13. avistamientos ────────────────────────────────────────────
        Schema::create('avistamientos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reporte_id')->constrained('reportes_perdidos')->cascadeOnDelete();
            $table->foreignId('reportado_por')->constrained('usuarios')->restrictOnDelete();
            $table->date('fecha_avistamiento');
            $table->time('hora_avistamiento')->nullable();
            $table->text('descripcion');
            $table->foreignId('ubicacion_id')->nullable()->constrained('ubicaciones')->nullOnDelete();
            $table->text('descripcion_lugar')->nullable();
            $table->text('condicion_observada')->nullable();
            $table->tinyInteger('estaba_sola')->nullable();
            $table->tinyInteger('tenia_collar')->nullable();
            $table->json('fotos')->nullable();
            $table->tinyInteger('revisado_por_duenio')->default(0);
            $table->timestamp('revisado_en')->nullable();
            $table->tinyInteger('verificado')->default(0);
            $table->foreignId('verificado_por')->nullable()->constrained('usuarios')->nullOnDelete();
            $table->timestamp('verificado_en')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index('reporte_id', 'idx_avis_reporte');
            $table->index('reportado_por', 'idx_avis_usuario');
            $table->index('fecha_avistamiento', 'idx_avis_fecha');
            $table->index('verificado', 'idx_avis_verif');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('avistamientos');
        Schema::dropIfExists('fotos_reportes_perdidos');
        Schema::dropIfExists('reportes_perdidos');
        Schema::dropIfExists('fotos_mascotas');
        Schema::dropIfExists('mascotas');
    }
};
