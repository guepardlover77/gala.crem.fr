<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('registrants', function (Blueprint $table) {
            $table->foreignId('shuttle_aller_id')->nullable()->constrained('shuttles')->nullOnDelete();
            $table->foreignId('shuttle_retour_id')->nullable()->constrained('shuttles')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('registrants', function (Blueprint $table) {
            $table->dropConstrainedForeignId('shuttle_aller_id');
            $table->dropConstrainedForeignId('shuttle_retour_id');
        });
    }
};
