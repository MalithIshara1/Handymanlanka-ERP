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
        Schema::create('work_order_progress_employee', function (Blueprint $table) {

            $table->id();
            
            // $table->unique(['itemId', 'workOrderId', 'sequenceNumber'], 'unique_work_order_item_sequence');

            // $table->unsignedBigInteger('WorkOrderProgressId');
            

            $table->integer('WorkOrderProgressId');
            $table->foreign('WorkOrderProgressId')->references('WorkOrderProgressId')->on('work_order_progress')->onDelete('cascade')->onUpdate('cascade');

            $table->string('workOrderId', 100);
            $table->foreign('workOrderId')->references('workOrderId')->on('work_orders')->onDelete('cascade')->onUpdate('cascade');

            $table->string('employeeId');
            $table->foreign('employeeId')->references('employeeId')->on('employees')->onDelete('cascade')->onUpdate('cascade');

            // $table->string('itemId');
            // $table->foreign('itemId')->references('itemId')->on('items')->onDelete('cascade')->onUpdate('cascade');

            $table->double('sequenceNumber');
            $table->time('startTime');
            $table->time('endTime');
            $table->string('workedHours');
            $table->double('payment');
            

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
