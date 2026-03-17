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
            if (Schema::hasColumn('reportes_perdidos', 'contacto_telefono')) {
                $table->dropColumn('contacto_telefono');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reportes_perdidos', function (Blueprint $table) {
            if (! Schema::hasColumn('reportes_perdidos', 'contacto_telefono')) {
                $table->string('contacto_telefono', 20)->nullable()->after('contacto_nombre');
            }
        });
    }
};
