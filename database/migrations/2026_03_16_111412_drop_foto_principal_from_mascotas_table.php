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
        if (Schema::hasColumn('mascotas', 'foto_principal')) {
            Schema::table('mascotas', function (Blueprint $table) {
                $table->dropColumn('foto_principal');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasColumn('mascotas', 'foto_principal')) {
            Schema::table('mascotas', function (Blueprint $table) {
                $table->string('foto_principal', 500)->nullable()->after('tiene_collar');
            });
        }
    }
};
