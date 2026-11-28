<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(['email' => 'admin@vote.com'], [
            'name' => 'Admin',
            'password' => password_hash('Admin@123', PASSWORD_DEFAULT),
            'role' => 'admin',
        ]);

        User::firstOrCreate(['email' => 'voter@vote.com'], [
            'name' => 'Demo Voter',
            'password' => password_hash('Voter@123', PASSWORD_DEFAULT),
            'role' => 'voter',
        ]);
    }
}
