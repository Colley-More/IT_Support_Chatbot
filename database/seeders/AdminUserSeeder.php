<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        User::updateOrCreate([
            'email' => 'admin1@itsupport.com',
        ], [
            'name' => 'System Administrator',
            'password' => Hash::make('12345678'),
            'role' => 'admin',
            'is_active' => true,
        ]);
    }
}
