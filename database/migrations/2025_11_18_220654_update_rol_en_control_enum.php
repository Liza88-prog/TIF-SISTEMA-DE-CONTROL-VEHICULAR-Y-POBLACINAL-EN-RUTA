<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('personal_control', function (Blueprint $table) {
            $table->enum('rol_en_control', [
                'CHOFER',
                'ESCOPETERO',
                'OPERADOR',
                'ENCARGADO',
                'PLANILLERO',
                'CHOFER/ESCOPETERO',
                'CHOFER/OPERADOR',
                'CHOFER/PLANILLERO',
                'CHOFER/ESCOPETERO/OPERADOR',
                'ESCOPETERO/OPERADOR',
                'PLANILLERO/OPERADOR',
                'PLANILLERO/CHOFER',
                'ENCARGADO/CHOFER/ESCOPETERO',
                'ENCARGADO/CHOFER/OPERADOR',
                'ENCARGADO/CHOFER/PLANILLERO',
                'ENCARGADO/ESCOPETERO',
                'ENCARGADO/OPERADOR',
                'ENCARGADO/PLANILLERO',
            ])->nullable()->change(); 
        });
    }

    public function down(): void
    {
        Schema::table('personal_control', function (Blueprint $table) {
            $table->string('rol_en_control')->nullable()->change();
        });
    }
};
