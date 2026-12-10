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
            $table->string('grade', 1)->nullable()->after('waste_type');
            $table->unsignedInteger('actual_quantity')->nullable()->after('quantity');
            $table->unsignedInteger('actual_weight_grams')->nullable()->after('weight_grams');
            $table->text('admin_notes')->nullable()->after('notes');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('waste_submissions', function (Blueprint $table) {
            $table->dropColumn([
                'grade',
                'actual_quantity',
                'actual_weight_grams',
                'admin_notes',
            ]);
        });
    }
};
