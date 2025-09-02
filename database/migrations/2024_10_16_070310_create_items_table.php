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
        Schema::create('items', function (Blueprint $table) {
            $table->string('itemId')->primary();
            $table->string('itemName')->unique();
            // $table->double('price')->nullable();
            $table->boolean('fixed');
            // $table->double('quantity');
            $table->string('stockUnit');
            $table->string('status'); 

            // Define itemCategoryId as a string to match the type in item_categories
            $table->string('itemCategoryId');
            // Foreign key constraint with updated type
            $table->foreign('itemCategoryId')->references('itemCategoryId')->on('item_categories')
            ->onDelete('cascade')->onUpdate('cascade');

            $table->string('supplierId');
            $table->foreign('supplierId')->references('supplierId')->on('suppliers')->onDelete('cascade')->onUpdate('cascade');

            $table->boolean('deleted')->default(false);
            $table->string('deletedBy')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
