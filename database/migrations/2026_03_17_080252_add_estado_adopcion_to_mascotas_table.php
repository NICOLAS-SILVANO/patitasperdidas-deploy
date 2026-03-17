<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mascotas', function (Blueprint $table) {
            $table->enum('estado_adopcion', [
                'disponible',
                'en_adopcion',
                'adoptado',
                'no_disponible'
            ])->nullable()->after('estado_actual');
        });
    }

    public function down(): void
    {
        Schema::table('mascotas', function (Blueprint $table) {
            $table->dropColumn('estado_adopcion');
        });
    }
};