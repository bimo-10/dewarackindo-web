<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Jalankan semua seeder dalam urutan yang benar
        $this->call([
            CategorySeeder::class,
            ProductSeeder::class,
            ProjectSeeder::class,
            BlogPostSeeder::class,
            TestimonialSeeder::class,
        ]);

        // Buat admin user
        User::create([
            'name' => 'Admin Dewa Rackindo',
            'email' => 'admin@dewarackindo.com',
            'password' => bcrypt('admin123'),
        ]);
    }
}
