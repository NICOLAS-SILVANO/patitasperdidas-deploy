<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('fotos_mascotas', function (Blueprint $table) {
            if (Schema::hasColumn('fotos_mascotas', 'orden')) {
                $table->dropColumn('orden');
            }

            if (Schema::hasColumn('fotos_mascotas', 'es_principal')) {
                $table->dropColumn('es_principal');
            }

            if (! Schema::hasColumn('fotos_mascotas', 'updated_at')) {
                $table->timestamp('updated_at')
                    ->nullable()
                    ->useCurrent()
                    ->useCurrentOnUpdate();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('fotos_mascotas', function (Blueprint $table) {
            if (! Schema::hasColumn('fotos_mascotas', 'orden')) {
                $table->tinyInteger('orden')->default(1)->after('url_foto');
            }

            if (! Schema::hasColumn('fotos_mascotas', 'es_principal')) {
                $table->boolean('es_principal')->default(false)->after('orden');
            }

            if (Schema::hasColumn('fotos_mascotas', 'updated_at')) {
                $table->dropColumn('updated_at');
            }
        });
    }
};
