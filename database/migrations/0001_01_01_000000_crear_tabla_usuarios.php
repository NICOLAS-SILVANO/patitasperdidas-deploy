<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ── 01. ubicaciones ──────────────────────────────────────────────
        Schema::create('ubicaciones', function (Blueprint $table) {
            $table->id();
            $table->string('calle', 200)->nullable();
            $table->string('colonia', 150)->nullable();
            $table->string('municipio', 150)->nullable();
            $table->string('ciudad', 100);
            $table->string('estado_rep', 100);
            $table->string('pais', 80)->default('México');
            $table->string('codigo_postal', 10)->nullable();
            $table->text('referencias')->nullable();
            $table->decimal('latitud', 10, 7)->nullable();
            $table->decimal('longitud', 10, 7)->nullable();
            $table->string('direccion_formateada', 500)->nullable();
            $table->string('google_place_id', 300)->nullable();
            $table->string('google_maps_url', 700)->nullable();
            $table->enum('fuente_geo', ['gps', 'mapa_manual', 'texto', 'desconocida'])->default('desconocida');
            $table->timestamps();

            $table->index(['latitud', 'longitud'], 'idx_ub_coords');
            $table->index('google_place_id', 'idx_ub_place_id');
            $table->index('ciudad', 'idx_ub_ciudad');
        });

        // ── 02. usuarios ─────────────────────────────────────────────────
        Schema::create('usuarios', function (Blueprint $table) {
            $table->id();
            $table->enum('rol', ['super_admin', 'admin', 'socio_comercial', 'usuario_base'])->default('usuario_base');
            $table->enum('estado', ['activo', 'pendiente', 'suspendido', 'eliminado'])->default('pendiente');
            $table->string('nombres', 100);
            $table->string('apellidos', 100)->default('');
            $table->string('telefono', 20)->nullable(); // nullable para compatibilidad con OAuth
            $table->string('foto_perfil', 500)->nullable();
            $table->string('avatar_url', 500)->nullable();
            $table->text('biografia')->nullable();
            $table->string('correo_electronico', 255)->unique();
            $table->string('contrasena', 255)->nullable();
            $table->tinyInteger('correo_verificado')->default(0);
            $table->string('token_verificacion', 100)->nullable();
            $table->timestamp('token_verificacion_exp')->nullable();
            $table->enum('proveedor', ['local', 'google', 'facebook'])->default('local');
            $table->string('proveedor_id', 255)->nullable();
            $table->text('proveedor_token')->nullable();
            $table->string('id_google', 255)->nullable()->unique();
            $table->string('id_facebook', 255)->nullable()->unique();
            $table->foreignId('ubicacion_id')->nullable()->constrained('ubicaciones')->nullOnDelete();
            $table->tinyInteger('terminos_aceptados')->default(0);
            $table->timestamp('terminos_aceptados_en')->nullable();
            $table->timestamp('ultimo_acceso')->nullable();
            $table->rememberToken();
            $table->timestamp('suspendido_en')->nullable();
            $table->text('razon_suspension')->nullable();
            $table->unsignedBigInteger('suspendido_por')->nullable();
            $table->timestamp('eliminado_en')->nullable();
            $table->unsignedBigInteger('eliminado_por')->nullable();
            $table->timestamps();

            $table->index('rol', 'idx_usr_rol');
            $table->index('estado', 'idx_usr_estado');
            $table->index('proveedor', 'idx_usr_proveedor');
            $table->index('proveedor_id', 'idx_usr_proveedor_id');
            $table->index('ubicacion_id', 'idx_usr_ubicacion');
        });

        Schema::table('usuarios', function (Blueprint $table) {
            $table->foreign('suspendido_por')->references('id')->on('usuarios')->nullOnDelete();
            $table->foreign('eliminado_por')->references('id')->on('usuarios')->nullOnDelete();
        });

        // ── 03. tokens_restablecimiento_contrasena ───────────────────────
        Schema::create('tokens_restablecimiento_contrasena', function (Blueprint $table) {
            $table->id();
            $table->foreignId('usuario_id')->constrained('usuarios')->cascadeOnDelete();
            $table->string('token', 255);
            $table->timestamp('expira_en');
            $table->tinyInteger('usado')->default(0);
            $table->string('ip_solicitud', 45)->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->unique('token', 'uq_token');
            $table->index('usuario_id', 'idx_trst_usr');
            $table->index('expira_en', 'idx_trst_exp');
        });

        // ── 04. sesiones (compatible con driver de sesiones de Laravel) ──
        Schema::create('sesiones', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('id_usuario')->nullable()->constrained('usuarios', 'id')->nullOnDelete();
            $table->string('direccion_ip', 45)->nullable();
            $table->text('agente_usuario')->nullable();
            $table->longText('datos');
            $table->integer('ultima_actividad')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sesiones');
        Schema::dropIfExists('tokens_restablecimiento_contrasena');
        Schema::dropIfExists('usuarios');
        Schema::dropIfExists('ubicaciones');
    }
};
