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
        Schema::table('reportes_perdidos', function (Blueprint $table) {
            $table->decimal('latitud', 10, 7)->nullable()->after('descripcion_zona');
            $table->decimal('longitud', 10, 7)->nullable()->after('latitud');
        });

        Schema::table('avistamientos', function (Blueprint $table) {
            $table->decimal('latitud', 10, 7)->nullable()->after('descripcion_lugar');
            $table->decimal('longitud', 10, 7)->nullable()->after('latitud');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reportes_perdidos', function (Blueprint $table) {
            $table->dropColumn(['latitud', 'longitud']);
        });

        Schema::table('avistamientos', function (Blueprint $table) {
            $table->dropColumn(['latitud', 'longitud']);
        });
    }
};
