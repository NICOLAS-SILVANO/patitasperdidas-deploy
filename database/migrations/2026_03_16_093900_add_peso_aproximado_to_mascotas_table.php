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
        if (Schema::hasColumn('mascotas', 'peso_aproximado')) {
            Schema::table('mascotas', function (Blueprint $table) {
                $table->dropColumn('peso_aproximado');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasColumn('mascotas', 'peso_aproximado')) {
            Schema::table('mascotas', function (Blueprint $table) {
                $table->string('peso_aproximado', 30)->nullable()->after('sexo');
            });
        }
    }
};
