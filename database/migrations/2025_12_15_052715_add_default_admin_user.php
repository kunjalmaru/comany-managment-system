<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Check if admin already exists
        $adminExists = DB::table('admins')->where('email', 'admin@admin.com')->exists();
        
        if (!$adminExists) {
            DB::table('admins')->insert([
                'email' => 'admin@admin.com',
                'password' => Hash::make('password'),
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove the default admin user
        DB::table('admins')->where('email', 'admin@admin.com')->delete();
    }
};
