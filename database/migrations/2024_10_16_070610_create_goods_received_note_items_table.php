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
        Schema::create('goods_received_note_items', function (Blueprint $table) {
            $table->id();
            $table->unique(['grnId', 'itemId','sequenceNumber'], 'unique_item_grn_sequence');

            $table->string('grnId', 100);
            $table->foreign('grnId')->references('grnId')->on('goods_received_notes')->onDelete('cascade')->onUpdate('cascade');

            $table->string('itemId', 100);
            $table->foreign('itemId')->references('itemId')->on('items')->onDelete('cascade')->onUpdate('cascade');

            $table->string('itemCategoryId');
            $table->foreign('itemCategoryId')->references('itemCategoryId')->on('item_categories')->onDelete('cascade')->onUpdate('cascade');


            $table->integer('sequenceNumber');
            $table->integer('batchNumber');
            $table->double('unitPrice');
            $table->double('receivedQuantity');
            $table->double('totalAmount');
            $table->double('total')->default(0);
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
        Schema::dropIfExists('goods_received_note_items');
    }
};
