<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('personal_control', function (Blueprint $table) {
            $table->dropColumn('rol_id');  // Eliminamos el ENUM viejo
        });
    }

    public function down(): void
    {
        Schema::table('personal_control', function (Blueprint $table) {
            // Restauramos la columna si hacemos rollback
            $table->enum('rol_id', ['chofer', 'escopetero', 'planillero', 'encargado']);
        });
    }
};
