<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(['email' => 'admin@grocery.local'], ['name' => 'System Administrator', 'phone_number' => null, 'role' => 'admin', 'password' => 'password']);
    }
}
