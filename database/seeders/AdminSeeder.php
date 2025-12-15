<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Admin;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        Admin::create([
            'email' => 'admin@admin.com',
            'password' => 'password', // hashed automatically if mutator exists
            'status' => 1
        ]);
    }
}
