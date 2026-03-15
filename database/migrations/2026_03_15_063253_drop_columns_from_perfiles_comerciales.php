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
        Schema::table('perfiles_comerciales', function (Blueprint $table) {
            $table->dropColumn(['eslogan', 'sitio_web', 'instagram_negocio']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('perfiles_comerciales', function (Blueprint $table) {
            $table->string('eslogan', 300)->nullable()->after('descripcion');
            $table->string('sitio_web', 500)->nullable()->after('whatsapp');
            $table->string('instagram_negocio', 300)->nullable()->after('facebook_negocio');
        });
    }
};
