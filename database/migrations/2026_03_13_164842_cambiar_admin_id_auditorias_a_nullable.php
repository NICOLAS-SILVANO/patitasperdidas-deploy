<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('auditorias', function (Blueprint $table) {
            // Cambiar admin_id a nullable
            $table->unsignedBigInteger('admin_id')->nullable()->change();
        });

        // Eliminar la FK actual
        DB::statement("ALTER TABLE auditorias DROP FOREIGN KEY auditorias_admin_id_foreign");

        // Recrear la FK con nullOnDelete
        Schema::table('auditorias', function (Blueprint $table) {
            $table->foreign('admin_id')
                ->references('id')
                ->on('usuarios')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('auditorias', function (Blueprint $table) {
            $table->dropForeign(['admin_id']);
            $table->unsignedBigInteger('admin_id')->nullable(false)->change();
            
            $table->foreign('admin_id')
                ->references('id')
                ->on('usuarios')
                ->restrictOnDelete();
        });
    }
};
