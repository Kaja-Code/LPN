<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        Admin::updateOrCreate(
            ['email' => 'admin@realestate.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('123456'),
                'is_super' => true,
            ]
        );
    }
}