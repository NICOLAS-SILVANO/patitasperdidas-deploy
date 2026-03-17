<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reportes_perdidos', function (Blueprint $table) {
            $table->boolean('es_publico')->default(true)->after('estado');
        });
    }

    public function down(): void
    {
        Schema::table('reportes_perdidos', function (Blueprint $table) {
            $table->dropColumn('es_publico');
        });
    }
};