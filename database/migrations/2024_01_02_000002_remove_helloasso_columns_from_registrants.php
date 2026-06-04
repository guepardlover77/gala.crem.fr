<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // SQLite requires dropping the index before the column
        Schema::table('registrants', function (Blueprint $table) {
            $table->dropUnique('registrants_helloasso_order_id_unique');
        });

        Schema::table('registrants', function (Blueprint $table) {
            $table->dropColumn('helloasso_order_id');
        });

        Schema::table('registrants', function (Blueprint $table) {
            $table->dropColumn('source');
        });
    }

    public function down(): void
    {
        Schema::table('registrants', function (Blueprint $table) {
            $table->enum('source', ['helloasso', 'manuel'])->default('manuel');
            $table->string('helloasso_order_id')->nullable()->unique();
        });
    }
};
