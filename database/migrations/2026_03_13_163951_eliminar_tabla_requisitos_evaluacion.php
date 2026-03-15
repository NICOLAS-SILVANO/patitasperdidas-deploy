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
        Schema::dropIfExists('requisitos_evaluacion');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Nota: Esta tabla fue creada en una migración anterior.
        // Para recrearla, se necesitaría ejecutar nuevamente esa migración.
    }
};
