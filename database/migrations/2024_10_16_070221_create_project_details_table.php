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
        Schema::create('project_details', function (Blueprint $table) {
            $table->string('projectId')->primary();

            // Define projectCategoryId as a string to match the type in project_details
            $table->string('projectCategoryId');
            // Foreign key constraint with updated type
            $table->foreign('projectCategoryId')->references('projectCategoryId')->on('project_categories')
            ->onDelete('cascade')->onUpdate('cascade');('cascade');

            $table->string('projectName')->unique();
            $table->string('clientName');
            $table->string('clientContact');
            $table->string('description')->nullable();
            $table->string('clientAddressStreet');
            $table->string('clientAddressCity');
            $table->string('clientAddressPostalCode');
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
        Schema::dropIfExists('project_details');
    }
};
