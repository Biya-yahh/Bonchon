<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        // Check if admin exists
        $admin = User::where('user_name', 'admin')->first();
        
        if (!$admin) {
            User::create([
                'user_name' => 'admin',
                'user_password' => Hash::make('admin123'),
                'status' => 'admin',
            ]);
            $this->command->info('Admin user created! Username: admin, Password: admin123');
        } else {
            $this->command->info('Admin user already exists');
        }
    }
}