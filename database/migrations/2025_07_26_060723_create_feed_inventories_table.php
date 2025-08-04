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
        Schema::create('feed_inventories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('feed_type_id')->nullable();
            $table->integer('quantity')->nullable();
            $table->integer('unit_cost')->nullable();
            $table->integer('total_amount')->nullable();
            $table->timestamps();

            //Relationship
            $table->foreign('feed_type_id')->references('id')->on('feed_types');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('feed_inventories');
    }
};
