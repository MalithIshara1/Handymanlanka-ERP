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
        Schema::create('expenses', function (Blueprint $table) {
            $table->string('expensesId')->primary();
            
            // Define projectId as a string to match the type in project_details
            $table->string('projectId');
            // Foreign key constraint with updated type
            $table->foreign('projectId')->references('projectId')->on('project_details')
            ->onDelete('cascade')->onUpdate('cascade');

            // Define expensesCategoryId as a string to match the type in project_details
            $table->string('expensesCategoryId');
            // Foreign key constraint with updated type
            $table->foreign('expensesCategoryId')->references('expensesCategoryId')->on('expenses_categories')
            ->onDelete('cascade')->onUpdate('cascade');

            $table->string('description');
            $table->timestamp('date');
            $table->string('voucherNo');
            $table->double('amount');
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
        Schema::dropIfExists('expenses');
    }
};
