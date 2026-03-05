<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ── 15. historias_felices ────────────────────────────────────────
        Schema::create('historias_felices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('autor_id')->constrained('usuarios')->restrictOnDelete();
            $table->foreignId('mascota_id')->nullable()->constrained('mascotas')->nullOnDelete();
            $table->foreignId('adopcion_id')->nullable()->constrained('adopciones')->nullOnDelete();
            $table->foreignId('reporte_id')->nullable()->constrained('reportes_perdidos')->nullOnDelete();
            $table->string('titulo', 300);
            $table->text('contenido');
            $table->string('foto_portada', 500)->nullable();
            $table->json('fotos')->nullable();
            $table->enum('estado_revision', ['pendiente', 'aprobada', 'rechazada'])->default('pendiente');
            $table->timestamp('publicada_en')->nullable();
            $table->foreignId('revisado_por')->nullable()->constrained('usuarios')->nullOnDelete();
            $table->text('motivo_rechazo')->nullable();
            $table->unsignedInteger('likes')->default(0);
            $table->unsignedInteger('vistas')->default(0);
            $table->timestamps();
            $table->softDeletes('deleted_at');

            $table->index('autor_id', 'idx_hf_autor');
            $table->index('estado_revision', 'idx_hf_estado');
            $table->index('created_at', 'idx_hf_fecha');
        });

        // ── 16. likes_historias ──────────────────────────────────────────
        Schema::create('likes_historias', function (Blueprint $table) {
            $table->foreignId('historia_id')->constrained('historias_felices')->cascadeOnDelete();
            $table->foreignId('usuario_id')->constrained('usuarios')->cascadeOnDelete();
            $table->timestamp('created_at')->useCurrent();

            $table->primary(['historia_id', 'usuario_id']);
        });

        // ── 17. mensajes ─────────────────────────────────────────────────
        Schema::create('mensajes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('remitente_id')->constrained('usuarios')->restrictOnDelete();
            $table->text('contenido');
            $table->string('adjunto_url', 500)->nullable();
            $table->string('adjunto_tipo', 50)->nullable();
            $table->tinyInteger('eliminado')->default(0);
            $table->timestamp('eliminado_en')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index('remitente_id', 'idx_msg_remitente');
            $table->index('created_at', 'idx_msg_fecha');
            $table->index(['eliminado', 'created_at'], 'idx_msg_activos');
        });

        // ── 18. notificaciones ───────────────────────────────────────────
        Schema::create('notificaciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('usuario_id')->constrained('usuarios')->cascadeOnDelete();
            $table->string('tipo', 80);
            $table->string('titulo', 200);
            $table->text('cuerpo')->nullable();
            $table->unsignedBigInteger('referencia_id')->nullable();
            $table->string('referencia_tipo', 80)->nullable();
            $table->tinyInteger('leida')->default(0);
            $table->timestamp('leida_en')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index('usuario_id', 'idx_notif_usuario');
            $table->index(['usuario_id', 'leida'], 'idx_notif_no_leidas');
            $table->index('tipo', 'idx_notif_tipo');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notificaciones');
        Schema::dropIfExists('mensajes');
        Schema::dropIfExists('likes_historias');
        Schema::dropIfExists('historias_felices');
    }
};
