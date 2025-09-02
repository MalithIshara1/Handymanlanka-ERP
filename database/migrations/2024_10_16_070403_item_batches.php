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
        Schema::create('item_batches', function (Blueprint $table) {
            
            $table->id();          // Auto-incremented batch ID

            $table->string('itemId');         // Reference to the parent item
            $table->foreign('itemId')->references('itemId')->on('items')
            ->onDelete('cascade')->onUpdate('cascade');

            $table->integer('batchNumber');   // E.g., 'BATCH001', 'BATCH002'
            $table->double('price')->nullable();         // Batch-specific unit price
            $table->double('quantity');      // Quantity available in this batch
            $table->date('receivedDate')->nullable();    // When the batch was received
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
        //
    }
};
