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
        Schema::create('petty_cash_expenses', function (Blueprint $table) {
            $table->string('pettyCashId')->primary();

            // Define projectId as a string to match the type in project_details
            $table->string('projectId');
            // Foreign key constraint with updated type
            $table->foreign('projectId')->references('projectId')->on('project_details')
            ->onDelete('cascade')->onUpdate('cascade');('cascade'); 

            // Define employeeId as a string to match the type in project_details
            $table->string('employeeId');
            // Foreign key constraint with updated type
            $table->foreign('employeeId')->references('employeeId')->on('employees')
            ->onDelete('cascade')->onUpdate('cascade');('cascade');

            $table->timestamp('date');
            $table->double('amount');
            $table->string('description');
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
        Schema::dropIfExists('petty_cash_expenses');
    }
};
