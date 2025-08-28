<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();

            $table->foreignId('broiler_id')->constrained('broilers')->cascadeOnDelete();


            $table->foreignId('category_id')->constrained('categories')->cascadeOnDelete();

            $table->decimal('amount', 12, 2);
            $table->integer('quantity')->default(0);
            $table->string('unit')->nullable();
            $table->date('expense_date')->nullable();
            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('expenses');
    }
};
