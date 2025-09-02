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
        Schema::create('supplier_payments', function (Blueprint $table) {
            $table->string('supplierPaymentId')->primary();

            // Define supplierId as a string to match the type in project_details
            $table->string('supplierId');
            // Foreign key constraint with updated type
            $table->foreign('supplierId')->references('supplierId')->on('suppliers')->onDelete('cascade')->onUpdate('cascade');('cascade');
            
            $table->timestamp('paymentDate');
            $table->double('paymentAmount');
            $table->string('paymentMethod');
            $table->string('status');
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
        Schema::dropIfExists('supplier_payments');
    }
};
