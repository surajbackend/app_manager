<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // \App\Models\User::factory(10)->create();

        User::factory()->create([
            'name' => 'Suraj Kumar Sharma',
            'email' => 'surajkumar@gmail.com',
            'password' => Hash::make('password123'), // Replace with your desired password
        ]);

        $this->call([
            AppNestSeeder::class,
        ]);
    }
}
