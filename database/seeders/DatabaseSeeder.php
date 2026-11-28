<?php

namespace Database\Seeders;

use App\Models\Candidate;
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

        $candidates = [
            ['Jean Claude Mugisha', 'President', 'Unity Party'],
            ['Aline Uwase', 'Vice President', 'Progress Alliance'],
            ['Eric Niyonzima', 'Secretary', 'Youth Movement'],
            ['Grace Ingabire', 'Treasurer', 'Unity Party'],
            ['David Habimana', 'Speaker', 'Progress Alliance'],
            ['Sandrine Mukamana', 'Auditor', 'Youth Movement'],
        ];

        foreach ($candidates as [$name, $position, $party]) {
            Candidate::firstOrCreate(['name' => $name], ['position' => $position, 'party' => $party]);
        }
    }
}
