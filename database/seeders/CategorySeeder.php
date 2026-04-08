<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = ['Novel', 'Majalah', 'Kamus', 'Komik', 'Ensiklopedia', 'Biografi', 'Buku Ilmiah', 'Atlas', 'Karya Tulis', 'Buku Saku'];

        foreach ($categories as $cat) {
            \App\Models\Category::create([
                'name' => $cat,
                'slug' => \Illuminate\Support\Str::slug($cat)
            ]);
        }
    }
}
