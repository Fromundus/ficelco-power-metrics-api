<?php

namespace Database\Seeders;

use App\Models\Setting;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'employeeid' => 489,
            'username' => 'admin',
            'name' => 'Francis A. Gianan',
            'password' => Hash::make("1234"),
            'role' => 'user',
        ]);
    }
}
