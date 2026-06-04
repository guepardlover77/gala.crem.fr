<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shuttles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('edition_id')->constrained('gala_editions')->cascadeOnDelete();
            $table->enum('direction', ['aller', 'retour']);
            $table->string('horaire'); // ex: "17h", "1h"
            $table->unsignedInteger('capacite')->default(100);
            $table->timestamps();

            $table->unique(['edition_id', 'direction', 'horaire']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shuttles');
    }
};
