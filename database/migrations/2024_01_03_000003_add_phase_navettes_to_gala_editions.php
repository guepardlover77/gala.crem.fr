<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('gala_editions', function (Blueprint $table) {
            $table->boolean('phase_navettes_ouverte')->default(false);
        });
    }

    public function down(): void
    {
        Schema::table('gala_editions', function (Blueprint $table) {
            $table->dropColumn('phase_navettes_ouverte');
        });
    }
};
