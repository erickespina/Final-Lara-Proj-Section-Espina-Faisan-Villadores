<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DemoOfficerAccountSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'officer@org.test'],
            [
                'name' => 'Demo Officer',
                'role' => 'officer',
                'password' => 'password',
                'email_verified_at' => now(),
            ],
        );
    }
}
