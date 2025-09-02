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
        Schema::create('issues', function (Blueprint $table) {
            $table->string('issueId')->primary();

            // Define projectId as a string to match the type in project_details
            $table->string('projectId');
            // Foreign key constraint with updated type
            $table->foreign('projectId')->references('projectId')->on('project_details')->onDelete('cascade')->onUpdate('cascade');

            $table->string('employeeId')->nullable();
            $table->foreign('employeeId')->references('employeeId')->on('employees')->onDelete('cascade')->onUpdate('cascade');
            
            // $table->string('workOrderId');
            // $table->foreign('workOrderId')->references('workOrderId')->on('work_orders')->onDelete('cascade')->onUpdate('cascade');

            
            $table->string('issuedBy');
            $table->timestamp('issueDate');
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
        Schema::dropIfExists('issues');
    }
};
