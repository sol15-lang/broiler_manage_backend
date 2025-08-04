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
        Schema::create('broilers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('farm_id');
            $table->string('batch_name');
            $table->integer('quantity')->unsigned();
            $table->date('arrival_date');
            $table->integer('age_in_days');
            $table->enum('status', ['active', 'sold'])->default('active');
            $table->decimal('total_sales', 12, 2)->default(0);
            $table->timestamps();

            //Relationships
            $table->foreign('farm_id')->references('id')->on('farms');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('broilers');
    }
};
