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
        Schema::create('purchase_orders', function (Blueprint $table) {
            $table->string('purchaseOrderId')->primary();

            $table->timestamp('purchaseOrderDate');
            $table->timestamp('expectedDelivery')->nullable();
            $table->double('grandTotal');
            $table->string('status')->default('Pending');

            $table->string('purchaseRequestId');
            $table->foreign('purchaseRequestId')->references('purchaseRequestId')->on('purchase_requests')
            ->onDelete('cascade')->onUpdate('cascade');

            // Define supplierId as a string to match the type in supplier_table
            $table->string('supplierId')->nullable();
            // Foreign key constraint with updated type
            $table->foreign('supplierId')->references('supplierId')->on('suppliers')
            ->onDelete('cascade')->onUpdate('cascade');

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
        Schema::dropIfExists('purchase_orders');
    }
};
