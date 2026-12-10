<?php

use App\Models\WasteSubmission;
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
        Schema::create('waste_submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('waste_type', 32)->index();
            $table->unsignedInteger('quantity')->default(1);
            $table->decimal('weight_kg', 8, 2)->nullable();
            $table->unsignedInteger('points_earned')->default(0);
            $table->string('status', 32)->default(WasteSubmission::STATUS_PENDING)->index();
            $table->text('notes')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('waste_submissions');
    }
};
