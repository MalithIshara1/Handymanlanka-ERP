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
        Schema::create('work_orders', function (Blueprint $table) {
            $table->string('workOrderId')->primary();

            // Define projectId as a string to match the type in project_details
            $table->string('projectId');
            // Foreign key constraint with updated type
            $table->foreign('projectId')->references('projectId')->on('project_details')->onDelete('cascade')->onUpdate('cascade');

            $table->string('assignedTo');
            $table->foreign('assignedTo')->references('employeeId')->on('employees')->onDelete('cascade')->onUpdate('cascade');

            $table->string('description')->nullable();
            $table->timestamp('startDate');
            $table->timestamp('endDate')->nullable();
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
        Schema::dropIfExists('work_orders');
    }
};
