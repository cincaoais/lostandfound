<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;
class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Admin::create([
            'adminName' => 'Super Admin',
            'adminEmail' => 'admin@gmail.com',
            'adminPassword' => Hash::make('admin123'), 
            'role' => 'admin',
            'adminPhoneNumber' => '1234567890',
        ]);

        Admin::create([
            'adminName' => 'System Admin',
            'adminEmail' => 'system@gmail.com',
            'adminPassword' => Hash::make('admin123'), 
            'role' => 'admin',
            'adminPhoneNumber' => '0987654321',
        ]);
    }
}