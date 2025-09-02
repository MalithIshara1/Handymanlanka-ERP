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
        Schema::create('goods_received_notes', function (Blueprint $table) {
            $table->string('grnId')->primary();

            $table->string('purchaseOrderId');
            $table->foreign('purchaseOrderId')->references('purchaseOrderId')->on('purchase_orders')
            ->onDelete('cascade')->onUpdate('cascade');
            
            // Define supplierId as a string to match the type in supplier_table
            $table->string('supplierId')->nullable();
            // Foreign key constraint with updated type
            $table->foreign('supplierId')->references('supplierId')->on('suppliers')
            ->onDelete('cascade')->onUpdate('cascade');
            
            $table->timestamp('grnDate');
            $table->double('discount');
            $table->double('vat');
            $table->double('grandTotal');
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
        Schema::dropIfExists('goods_received_notes');
    }
};
