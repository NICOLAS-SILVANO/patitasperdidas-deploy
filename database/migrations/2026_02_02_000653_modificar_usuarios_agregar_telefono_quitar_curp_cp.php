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
        Schema::table('usuarios', function (Blueprint $table) {
            // Agregar campo teléfono después de apellidos
            $table->string('telefono', 15)->nullable()->after('apellidos');

            // Eliminar campos curp y codigo_postal
            $table->dropUnique(['curp']);
            $table->dropColumn(['curp', 'codigo_postal']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('usuarios', function (Blueprint $table) {
            // Restaurar campos curp y codigo_postal
            $table->string('curp', 18)->nullable()->unique()->after('id_facebook');
            $table->char('codigo_postal', 5)->nullable()->after('curp');

            // Eliminar campo teléfono
            $table->dropColumn('telefono');
        });
    }
};
