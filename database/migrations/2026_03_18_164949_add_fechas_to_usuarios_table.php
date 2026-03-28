// database/migrations/[timestamp]_add_fechas_to_usuarios_table.php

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
            // Agregar las columnas de fecha si no existen
            if (!Schema::hasColumn('usuarios', 'fecha_registro')) {
                $table->timestamp('fecha_registro')->nullable();
            }

            if (!Schema::hasColumn('usuarios', 'fecha_actualizacion')) {
                $table->timestamp('fecha_actualizacion')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('usuarios', function (Blueprint $table) {
            $table->dropColumn(['fecha_registro', 'fecha_actualizacion']);
        });
    }
};