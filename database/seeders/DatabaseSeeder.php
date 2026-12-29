<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@org.test'],
            [
                'name' => 'Test Admin',
                'role' => 'admin',
                'password' => 'password',
                'email_verified_at' => now(),
            ],
        );

        User::updateOrCreate(
            ['email' => 'staff@org.test'],
            [
                'name' => 'Test Officer',
                'role' => 'officer',
                'password' => 'password',
                'email_verified_at' => now(),
            ],
        );

        $this->call([
            DemoOfficerAccountSeeder::class,
            DemoSchoolDataSeeder::class,
            EventSeeder::class,
            AttendanceSeeder::class,
        ]);
    }
}
