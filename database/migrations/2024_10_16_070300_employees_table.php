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
        Schema::create('employees', function (Blueprint $table) {
            $table->string('employeeId')->primary();
            $table->string('employeeName');
            $table->string('employeeGender');
            $table->timestamp('employeeDateOfBirth')->nullable();
            $table->string('employeeEmail')->unique()->nullable();
            $table->string('employeeContact');
            $table->string('employeePosition')->nullable();
            $table->string('employeeAddressStreet')->nullable();
            $table->string('employeeAddressCity')->nullable();
            $table->string('employeeAddressPostalCode')->nullable();
            $table->string('employeeStatus');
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
