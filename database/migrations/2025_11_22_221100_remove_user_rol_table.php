<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Elimina la tabla pivote 'user_rol'.
     */
    public function up(): void
    {
        // ⭐ ACCIÓN PRINCIPAL: Eliminar la tabla pivote, ya no es necesaria.
        Schema::dropIfExists('user_rol');
    }

    /**
     * Reverse the migrations.
     * Si hacemos un rollback, recreamos la tabla pivote.
     */
    public function down(): void
    {
        // Recrea la tabla 'user_rol' con sus claves foráneas si decides revertir el cambio.
        Schema::create('user_rol', function (Blueprint $table) {
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('rol_id')->constrained()->onDelete('cascade');
            // La combinación de ambas claves forma la clave primaria compuesta
            $table->primary(['user_id', 'rol_id']); 
            // Si tu tabla original tenía timestamps, inclúyelos:
            $table->timestamps(); 
        });
    }
};