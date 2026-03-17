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
            if (! Schema::hasColumn('reportes_perdidos', 'direccion_formateada')) {
                $table->string('direccion_formateada', 255)->nullable()->after('descripcion_zona');
            }

            if (! Schema::hasColumn('reportes_perdidos', 'metodo_ubicacion')) {
                $table->string('metodo_ubicacion', 20)->default('manual')->after('longitud');
            }

            if (! Schema::hasColumn('reportes_perdidos', 'precision_metros')) {
                $table->decimal('precision_metros', 8, 2)->nullable()->after('metodo_ubicacion');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reportes_perdidos', function (Blueprint $table) {
            $table->dropColumn(['direccion_formateada', 'metodo_ubicacion', 'precision_metros']);
        });
    }
};
