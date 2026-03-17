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
            if (Schema::hasColumn('reportes_perdidos', 'descripcion_zona')) {
                $table->dropColumn('descripcion_zona');
            }
        });

        Schema::table('reportes_perdidos', function (Blueprint $table) {
            if (! Schema::hasColumn('reportes_perdidos', 'calle')) {
                $table->string('calle', 150)->nullable()->after('direccion_formateada');
            }

            if (! Schema::hasColumn('reportes_perdidos', 'colonia')) {
                $table->string('colonia', 120)->nullable()->after('calle');
            }

            if (! Schema::hasColumn('reportes_perdidos', 'estado_rep')) {
                $table->string('estado_rep', 120)->nullable()->after('colonia');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reportes_perdidos', function (Blueprint $table) {
            if (! Schema::hasColumn('reportes_perdidos', 'descripcion_zona')) {
                $table->text('descripcion_zona')->nullable()->after('ubicacion_id');
            }

            if (Schema::hasColumn('reportes_perdidos', 'estado_rep')) {
                $table->dropColumn('estado_rep');
            }

            if (Schema::hasColumn('reportes_perdidos', 'colonia')) {
                $table->dropColumn('colonia');
            }

            if (Schema::hasColumn('reportes_perdidos', 'calle')) {
                $table->dropColumn('calle');
            }
        });
    }
};
