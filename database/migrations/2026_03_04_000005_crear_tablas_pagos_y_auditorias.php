<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ── 19. pagos ────────────────────────────────────────────────────
        Schema::create('pagos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('usuario_id')->nullable()->constrained('usuarios')->nullOnDelete();
            $table->enum('tipo', ['suscripcion', 'donacion']);
            $table->decimal('monto', 10, 2);
            $table->string('moneda', 3)->default('MXN');
            $table->enum('metodo_pago', ['tarjeta', 'paypal', 'transferencia', 'oxxo']);
            $table->string('referencia_externa', 255)->nullable();
            $table->string('proveedor_pago', 50)->nullable();
            $table->json('respuesta_proveedor')->nullable();
            $table->enum('estado', ['pendiente', 'completado', 'fallido', 'reembolsado'])->default('pendiente');
            $table->timestamp('completado_en')->nullable();
            $table->string('ip_pago', 45)->nullable();
            $table->timestamps();

            $table->index('usuario_id', 'idx_pago_usuario');
            $table->index('tipo', 'idx_pago_tipo');
            $table->index('estado', 'idx_pago_estado');
            $table->index('referencia_externa', 'idx_pago_ref_ext');
        });

        // ── 20. suscripciones ────────────────────────────────────────────
        Schema::create('suscripciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('perfil_comercial_id')->constrained('perfiles_comerciales')->cascadeOnDelete();
            $table->foreignId('pago_id')->constrained('pagos')->restrictOnDelete();
            $table->decimal('monto', 10, 2)->default(35.00);
            $table->date('periodo_inicio');
            $table->date('periodo_fin');
            $table->enum('estado', ['activa', 'vencida', 'cancelada'])->default('activa');
            $table->tinyInteger('renovacion_auto')->default(0);
            $table->timestamp('cancelada_en')->nullable();
            $table->timestamps();

            $table->index('perfil_comercial_id', 'idx_sus_perfil');
            $table->index('estado', 'idx_sus_estado');
            $table->index('periodo_fin', 'idx_sus_vence');
        });

        // ── 21. donaciones ───────────────────────────────────────────────
        Schema::create('donaciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pago_id')->constrained('pagos')->restrictOnDelete();
            $table->foreignId('usuario_id')->nullable()->constrained('usuarios')->nullOnDelete();
            $table->tinyInteger('anonima')->default(0);
            $table->text('mensaje')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index('usuario_id', 'idx_don_usuario');
            $table->index('pago_id', 'idx_don_pago');
        });

        // ── 22. auditorias ───────────────────────────────────────────────
        Schema::create('auditorias', function (Blueprint $table) {
            $table->id();
            $table->foreignId('admin_id')->constrained('usuarios')->restrictOnDelete();
            $table->enum('accion', ['crear', 'editar', 'eliminar', 'suspender', 'activar', 'verificar', 'rechazar', 'advertir', 'revisar']);
            $table->string('entidad', 80);
            $table->unsignedBigInteger('entidad_id');
            $table->text('detalle')->nullable();
            $table->json('datos_antes')->nullable();
            $table->json('datos_nuevo')->nullable();
            $table->string('ip', 45)->nullable();
            $table->string('user_agent', 300)->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index('admin_id', 'idx_aud_admin');
            $table->index(['entidad', 'entidad_id'], 'idx_aud_entidad');
            $table->index('accion', 'idx_aud_accion');
            $table->index('created_at', 'idx_aud_fecha');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('auditorias');
        Schema::dropIfExists('donaciones');
        Schema::dropIfExists('suscripciones');
        Schema::dropIfExists('pagos');
    }
};
