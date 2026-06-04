<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gala_editions', function (Blueprint $table) {
            $table->id();
            $table->smallInteger('annee')->unique();
            $table->date('date')->nullable();
            $table->string('lieu')->nullable();
            $table->unsignedInteger('nb_tables')->default(74);
            $table->unsignedInteger('places_par_table')->default(9);
            $table->boolean('phase_inscription_ouverte')->default(false);
            $table->boolean('phase_tables_ouverte')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gala_editions');
    }
};
