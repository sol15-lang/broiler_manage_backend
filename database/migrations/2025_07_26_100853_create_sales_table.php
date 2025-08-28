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
        Schema::create('sales', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('broiler_id');
            $table->date('date_of_sale');
            $table->integer('number_of_birds_sold')->unsigned()->default(0);
            $table->integer('number_of_birds_per_crate')->unsigned()->default(0);
            $table->decimal('total_weight', 8, 2)->default(0);
            $table->integer('mortality')->unsigned()->default(0);
            $table->decimal('weight_of_mortality', 8, 2)->default(0);
            $table->integer('number_of_crates')->unsigned()->default(0);
            $table->decimal('weight_of_crate', 8, 2)->default(0);
            $table->decimal('weight_of_crates', 8, 2)->default(0);
            $table->decimal('final_weight', 8, 2)->default(0);
            $table->integer('final_number_of_birds')->unsigned()->default(0);
            $table->decimal('mean_weight', 8, 2)->default(0);
            $table->decimal('cost_per_bird', 10, 2)->unsigned()->default(0);
            $table->decimal('total_amount', 10, 2)->unsigned()->default(0);
            $table->timestamps();

            //Relationship
            $table->foreign('broiler_id')->references('id')->on('broilers');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};
