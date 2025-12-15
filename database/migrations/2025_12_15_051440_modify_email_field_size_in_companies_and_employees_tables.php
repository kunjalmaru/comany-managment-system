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
        // Modify email field in companies table
        Schema::table('companies', function (Blueprint $table) {
            $table->string('email', 100)->nullable()->change();
        });

        // Modify email field in employees table
        // First drop the unique constraint, then change the column, then add it back
        Schema::table('employees', function (Blueprint $table) {
            $table->dropUnique(['email']);
        });
        
        Schema::table('employees', function (Blueprint $table) {
            $table->string('email', 100)->change();
        });
        
        Schema::table('employees', function (Blueprint $table) {
            $table->unique('email');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert email field in companies table
        Schema::table('companies', function (Blueprint $table) {
            $table->string('email')->nullable()->change();
        });

        // Revert email field in employees table
        Schema::table('employees', function (Blueprint $table) {
            $table->dropUnique(['email']);
        });
        
        Schema::table('employees', function (Blueprint $table) {
            $table->string('email')->change();
        });
        
        Schema::table('employees', function (Blueprint $table) {
            $table->unique('email');
        });
    }
};
