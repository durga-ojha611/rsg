<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(['email' => 'admin@rsgie.test'], [
            'name' => 'RSG Super Admin',
            'password' => 'Admin@12345',
            'role' => 'super_admin',
            'email_verified_at' => now(),
        ]);
    }
}
