<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GenreSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $genres = ['Fiksi', 'Horror', 'Romance', 'Adventure', 'Sci-Fi', 'Psikologi', 'Sejarah', 'Misteri', 'Religi', 'Teknologi'];

        foreach ($genres as $gen) {
            \App\Models\Genre::create([
                'name' => $gen,
                'slug' => \Illuminate\Support\Str::slug($gen)
            ]);
        }
    }
}
