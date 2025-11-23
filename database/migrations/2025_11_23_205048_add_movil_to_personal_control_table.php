<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('personal_control', function (Blueprint $table) {
            $table->string('movil')->nullable()->after('rol_en_control');
        });
    }

    public function down(): void
    {
        Schema::table('personal_control', function (Blueprint $table) {
            $table->dropColumn('movil');
        });
    }
};