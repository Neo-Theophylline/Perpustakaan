<?php

namespace Database\Seeders;


use Database\Seeders\UserSeeder;
use Database\Seeders\CategorySeeder;
use Database\Seeders\GenreSeeder;
use Database\Seeders\BookSeeder;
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
        $this->call([
            UserSeeder::class,
            CategorySeeder::class,
            GenreSeeder::class,
            BookSeeder::class,
            // BorrowingSeeder::class,
        ]);
    }
}
