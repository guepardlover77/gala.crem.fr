<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gala_tables', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('numero');
            $table->foreignId('edition_id')->constrained('gala_editions')->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['numero', 'edition_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gala_tables');
    }
};
