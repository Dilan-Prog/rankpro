<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Comparativo de escenarios (hasta 4 planes lado a lado, con gráficas) de la
 * propuesta. Columna JSON aparte —igual que `visibilidad`— y sin backfill: las
 * propuestas existentes quedan en null, App\Support\Propuestas\Escenarios la
 * normaliza como «inactiva» y su PDF sale idéntico a como salía.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('propuestas', function (Blueprint $table) {
            $table->json('escenarios')->nullable()->after('condiciones_proyeccion');
        });
    }

    public function down(): void
    {
        Schema::table('propuestas', function (Blueprint $table) {
            $table->dropColumn('escenarios');
        });
    }
};
