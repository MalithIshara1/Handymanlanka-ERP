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
        Schema::create('work_order_progress', function (Blueprint $table) {

            $table->integer('WorkOrderProgressId')->primary();
            
            // $table->unique(['itemId', 'workOrderId', 'sequenceNumber'], 'unique_work_order_item_sequence');

            $table->string('workOrderId', 100);
            $table->foreign('workOrderId')->references('workOrderId')->on('work_orders')->onDelete('cascade')->onUpdate('cascade');

            $table->string('updatedBy');
            $table->timestamp('date');
            $table->string('description')->nullable();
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
        //
    }
};
