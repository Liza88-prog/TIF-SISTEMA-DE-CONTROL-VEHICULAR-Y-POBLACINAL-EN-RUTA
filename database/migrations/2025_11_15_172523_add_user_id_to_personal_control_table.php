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
        Schema::table('personal_control', function (Blueprint $table) {
            // Agregamos la columna user_id
            $table->foreignId('user_id')->nullable()->after('rol_id')->constrained()->onDelete('set null');
            // El 'nullable()' y 'onDelete('set null')' permiten que el personal exista
            // sin un usuario, o si el usuario es eliminado.
        });
    }

    public function down(): void
    {
        Schema::table('personal_control', function (Blueprint $table) {
            // 1. Eliminar la clave foránea (importante antes de eliminar la columna)
            $table->dropForeign(['user_id']);
            // 2. Eliminar la columna
            $table->dropColumn('user_id');
        });
    }
};
