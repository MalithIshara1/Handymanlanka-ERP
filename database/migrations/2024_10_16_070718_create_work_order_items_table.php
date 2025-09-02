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
        Schema::create('work_order_items', function (Blueprint $table) {

            $table->id();
            
            $table->unique(['itemId', 'workOrderId', 'sequenceNumber'], 'unique_work_order_item_sequence');

            $table->string('itemId', 100);
            $table->foreign('itemId')->references('itemId')->on('items')->onDelete('cascade')->onUpdate('cascade');

            $table->string('itemCategoryId');
            $table->foreign('itemCategoryId')->references('itemCategoryId')->on('item_categories')->onDelete('cascade')->onUpdate('cascade');

            $table->string('workOrderId', 100);
            $table->foreign('workOrderId')->references('workOrderId')->on('work_orders')->onDelete('cascade')->onUpdate('cascade');

            $table->integer('sequenceNumber');
            $table->double('quantity');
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
        Schema::dropIfExists('work_order_items');
    }
};
