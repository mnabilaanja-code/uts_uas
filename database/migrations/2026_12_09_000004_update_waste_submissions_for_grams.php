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
        Schema::table('waste_submissions', function (Blueprint $table) {
            $table->unsignedInteger('quantity')->nullable()->default(null)->change();
            $table->unsignedInteger('weight_grams')->nullable()->after('quantity');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('waste_submissions', function (Blueprint $table) {
            $table->dropColumn('weight_grams');
            $table->unsignedInteger('quantity')->nullable(false)->default(1)->change();
        });
    }
};
