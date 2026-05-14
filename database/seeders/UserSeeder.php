<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Creator One',
            'email' => 'creator1@example.com',
            'password' => bcrypt('password'),
        ]);

        User::factory()->create([
            'name' => 'Creator Two',
            'email' => 'creator2@example.com',
            'password' => bcrypt('password'),
        ]);

        User::factory()->create([
            'name' => 'Attendee',
            'email' => 'attendee@example.com',
            'password' => bcrypt('password'),
        ]);
    }
}
