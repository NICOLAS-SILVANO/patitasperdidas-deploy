<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Deshabilitar verificación de FKs temporalmente
        DB::statement('SET FOREIGN_KEY_CHECKS=0');

        try {
            // Intentar eliminar la FK existente
            DB::statement('ALTER TABLE auditorias DROP FOREIGN KEY auditorias_admin_id_foreign');
        } catch (QueryException $e) {
            // Continuar si no existe
        }

        // Hacer que admin_id sea nullable
        Schema::table('auditorias', function (Blueprint $table) {
            $table->unsignedBigInteger('admin_id')->nullable()->change();
        });

        // Crear la nueva FK con ON DELETE SET NULL
        DB::statement('
            ALTER TABLE auditorias 
            ADD CONSTRAINT auditorias_admin_id_foreign 
            FOREIGN KEY (admin_id) 
            REFERENCES usuarios(id) 
            ON DELETE SET NULL 
            ON UPDATE NO ACTION
        ');

        // Reabilitar verificación de FKs
        DB::statement('SET FOREIGN_KEY_CHECKS=1');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0');

        try {
            DB::statement('ALTER TABLE auditorias DROP FOREIGN KEY auditorias_admin_id_foreign');
        } catch (QueryException $e) {
            // Continuar si no existe
        }

        Schema::table('auditorias', function (Blueprint $table) {
            $table->unsignedBigInteger('admin_id')->nullable(false)->change();
        });

        DB::statement('
            ALTER TABLE auditorias 
            ADD CONSTRAINT auditorias_admin_id_foreign 
            FOREIGN KEY (admin_id) 
            REFERENCES usuarios(id) 
            ON DELETE RESTRICT 
            ON UPDATE NO ACTION
        ');

        DB::statement('SET FOREIGN_KEY_CHECKS=1');
    }
};
