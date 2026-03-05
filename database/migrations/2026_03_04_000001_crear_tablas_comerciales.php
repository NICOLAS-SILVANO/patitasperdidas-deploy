<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ── 05. perfiles_comerciales ──────────────────────────────────────
        Schema::create('perfiles_comerciales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('usuario_id')->unique()->constrained('usuarios')->cascadeOnDelete();
            $table->string('nombre_negocio', 200);
            $table->string('tipo_negocio', 100);
            $table->text('descripcion')->nullable();
            $table->string('eslogan', 300)->nullable();
            $table->string('rfc', 20)->nullable();
            $table->string('telefono_negocio', 20);
            $table->string('correo_negocio', 255)->nullable();
            $table->string('whatsapp', 20)->nullable();
            $table->string('sitio_web', 500)->nullable();
            $table->string('facebook_negocio', 300)->nullable();
            $table->string('instagram_negocio', 300)->nullable();
            $table->string('logo', 500)->nullable();
            $table->string('banner', 500)->nullable();
            $table->foreignId('ubicacion_id')->nullable()->constrained('ubicaciones')->nullOnDelete();
            $table->json('horarios')->nullable();
            $table->enum('estado', ['activo', 'inactivo', 'pendiente', 'suspendido'])->default('pendiente');
            $table->tinyInteger('verificado')->default(0);
            $table->timestamp('verificado_en')->nullable();
            $table->foreignId('verificado_por')->nullable()->constrained('usuarios')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes('deleted_at');

            $table->index('estado', 'idx_pc_estado');
            $table->index('verificado', 'idx_pc_verif');
            $table->index('tipo_negocio', 'idx_pc_tipo');
        });

        // ── 06. categorias ───────────────────────────────────────────────
        Schema::create('categorias', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 100)->unique();
            $table->enum('tipo', ['producto', 'servicio', 'ambos']);
            $table->string('icono', 200)->nullable();
            $table->tinyInteger('activa')->default(1);
            $table->timestamp('created_at')->useCurrent();

            $table->index('tipo', 'idx_cat_tipo');
        });

        // ── 07. productos ────────────────────────────────────────────────
        Schema::create('productos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('perfil_comercial_id')->constrained('perfiles_comerciales')->cascadeOnDelete();
            $table->foreignId('categoria_id')->nullable()->constrained('categorias')->nullOnDelete();
            $table->string('nombre', 200);
            $table->text('descripcion')->nullable();
            $table->decimal('precio', 10, 2)->default(0.00);
            $table->decimal('precio_oferta', 10, 2)->nullable();
            $table->integer('stock')->nullable();
            $table->string('unidad', 50)->nullable();
            $table->json('imagenes')->nullable();
            $table->enum('estado', ['activo', 'inactivo', 'agotado'])->default('activo');
            $table->tinyInteger('destacado')->default(0);
            $table->unsignedInteger('visitas')->default(0);
            $table->timestamps();
            $table->softDeletes('deleted_at');

            $table->index('perfil_comercial_id', 'idx_prod_comercial');
            $table->index('categoria_id', 'idx_prod_categoria');
            $table->index('estado', 'idx_prod_estado');
            $table->index('destacado', 'idx_prod_destacado');
        });

        // ── 08. servicios ────────────────────────────────────────────────
        Schema::create('servicios', function (Blueprint $table) {
            $table->id();
            $table->foreignId('perfil_comercial_id')->constrained('perfiles_comerciales')->cascadeOnDelete();
            $table->foreignId('categoria_id')->nullable()->constrained('categorias')->nullOnDelete();
            $table->string('nombre', 200);
            $table->text('descripcion')->nullable();
            $table->decimal('precio_desde', 10, 2)->nullable();
            $table->decimal('precio_hasta', 10, 2)->nullable();
            $table->integer('duracion_minutos')->nullable();
            $table->enum('modalidad', ['presencial', 'domicilio', 'en_linea'])->nullable();
            $table->json('imagenes')->nullable();
            $table->enum('estado', ['activo', 'inactivo'])->default('activo');
            $table->tinyInteger('destacado')->default(0);
            $table->unsignedInteger('visitas')->default(0);
            $table->timestamps();
            $table->softDeletes('deleted_at');

            $table->index('perfil_comercial_id', 'idx_serv_comercial');
            $table->index('categoria_id', 'idx_serv_categoria');
            $table->index('estado', 'idx_serv_estado');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('servicios');
        Schema::dropIfExists('productos');
        Schema::dropIfExists('categorias');
        Schema::dropIfExists('perfiles_comerciales');
    }
};
