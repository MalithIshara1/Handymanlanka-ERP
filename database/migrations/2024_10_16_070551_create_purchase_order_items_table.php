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
        Schema::create('purchase_order_items', function (Blueprint $table) {

            $table->id();
            $table->unique(['itemId', 'purchaseOrderId', 'sequenceNumber'], 'unique_item_order_sequence');

            $table->string('purchaseOrderId', 100);
            $table->foreign('purchaseOrderId')->references('purchaseOrderId')->on('purchase_orders')->onDelete('cascade')->onUpdate('cascade');
            
            $table->string('itemId', 100);
            $table->foreign('itemId')->references('itemId')->on('items')->onDelete('cascade')->onUpdate('cascade');

            $table->string('itemCategoryId');
            $table->foreign('itemCategoryId')->references('itemCategoryId')->on('item_categories')->onDelete('cascade')->onUpdate('cascade');

            $table->integer('sequenceNumber');
            $table->double('quantity');
            $table->double('unitPrice');
            $table->double('totalAmount');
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
        Schema::dropIfExists('purchase_order_items');
    }
};
