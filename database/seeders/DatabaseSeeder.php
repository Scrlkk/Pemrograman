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
        $this->call([
            CategorySeeder::class,
            ProductSeeder::class,
        ]);

        // User::factory(10)->create();

        // User Admin
        User::query()->updateOrCreate([
            'email' => 'admin@example.com',
        ], [
            'name' => 'Admin User',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        // User Guest
        User::query()->updateOrCreate([
            'email' => 'test@example.com',
        ], [
            'name' => 'Guest User',
            'password' => bcrypt('password'),
            'role' => 'guest',
        ]);

        // User Teknologi (hanya bisa lihat kategori Elektronik)
        User::query()->updateOrCreate([
            'email' => 'teknologi@example.com',
        ], [
            'name' => 'Teknologi User',
            'password' => bcrypt('password'),
            'role' => 'teknologi',
        ]);
    }
}
