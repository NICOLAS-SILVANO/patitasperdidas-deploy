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
        Schema::table('mascotas', function (Blueprint $table) {
            if (Schema::hasColumn('mascotas', 'edad')) {
                $table->dropColumn('edad');
            }

            if (Schema::hasColumn('mascotas', 'tamanio')) {
                $table->dropColumn('tamanio');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('mascotas', function (Blueprint $table) {
            if (! Schema::hasColumn('mascotas', 'edad')) {
                $table->string('edad', 50)->nullable()->after('sexo');
            }

            if (! Schema::hasColumn('mascotas', 'tamanio')) {
                $table->enum('tamanio', ['muy_pequenio', 'pequenio', 'mediano', 'grande', 'muy_grande'])
                    ->nullable()
                    ->after('edad');
            }
        });
    }
};
