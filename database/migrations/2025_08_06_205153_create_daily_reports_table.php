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
        Schema::create('daily_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('broiler_id')->constrained()->onDelete('cascade');
            $table->date('report_date');
            $table->decimal('mean_weight', 8, 2)->nullable();
            $table->integer('mortality')->default(0);
            $table->foreignId('feed_category_id')->nullable()->constrained('categories');
            $table->integer('feed_quantity_used')->nullable();
            $table->foreignId('medicine_category_id')->nullable()->constrained('categories');
            $table->integer('medicine_quantity_used')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('daily_reports');
    }
};
