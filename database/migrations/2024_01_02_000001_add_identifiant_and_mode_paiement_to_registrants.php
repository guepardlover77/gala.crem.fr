<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('registrants', function (Blueprint $table) {
            $table->string('identifiant', 8)->nullable()->unique()->after('helloasso_order_id');
            $table->enum('mode_paiement', ['especes', 'cheque', 'cb'])->nullable()->after('statut_paiement');
        });
    }

    public function down(): void
    {
        Schema::table('registrants', function (Blueprint $table) {
            $table->dropColumn(['identifiant', 'mode_paiement']);
        });
    }
};
