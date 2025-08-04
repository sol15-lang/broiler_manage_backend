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
            $table->unsignedBigInteger('broiler_id');
            $table->date('report_date');
            $table->unsignedBigInteger('feed_inventory_id');
            $table->integer('feed_used');
            $table->unsignedBigInteger('medicine_inventory_id')->nullable();
            $table->string('medicine_name')->nullable();
            $table->integer('medicine_used')->nullable();
            $table->decimal('mean_weight', 8, 2)->default(0);
            $table->integer('mortality')->default(0);
            $table->integer('current_number_of_birds')->nullable();
            $table->timestamps();

            $table->unique(['broiler_id', 'report_date']);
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
