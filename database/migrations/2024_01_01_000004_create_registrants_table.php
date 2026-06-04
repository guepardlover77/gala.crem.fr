<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('registrants', function (Blueprint $table) {
            $table->id();
            $table->string('prenom');
            $table->string('nom');
            $table->string('email');
            $table->string('regime_alimentaire')->nullable();
            $table->foreignId('category_id')->constrained('categories');
            $table->enum('statut_paiement', ['paye', 'en_attente', 'gratuit'])->default('en_attente');
            $table->enum('source', ['helloasso', 'manuel'])->default('manuel');
            $table->foreignId('table_id')->nullable()->constrained('gala_tables')->nullOnDelete();
            $table->foreignId('edition_id')->constrained('gala_editions')->cascadeOnDelete();
            $table->string('helloasso_order_id')->nullable()->unique();
            $table->timestamps();
            $table->index(['email', 'edition_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('registrants');
    }
};
