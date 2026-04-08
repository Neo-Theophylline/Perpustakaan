<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use App\Models\Genre;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Faker\Factory as Faker;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');
        $categories = Category::all();
        $genres = Genre::pluck('name')->toArray();

        $titles = [
            'Laskar Pelangi', 'Bumi Manusia', 'Negeri 5 Menara',
            'Pulang', 'Laut Bercerita', 'Filosofi Teras',
            'Atomic Habits', 'Sapiens', 'Hujan', 'Dilan 1990'
        ];

        // Pastikan folder storage/app/public/books sudah ada
        if (!Storage::disk('public')->exists('books')) {
            Storage::disk('public')->makeDirectory('books');
        }

        foreach ($titles as $index => $title) {
            $imageNumber = $index + 1; // 1, 2, 3... sesuai nama file foto
            $fileName = "cover-{$imageNumber}.jpg"; // Nama baru di storage

            // Logika: Ambil file dari public/init-images lalu copy ke storage/app/public/books
            $sourcePath = public_path("init-images/{$imageNumber}.jpg");

            if (File::exists($sourcePath)) {
                File::copy($sourcePath, storage_path("app/public/books/{$fileName}"));
                $dbPath = "books/{$fileName}"; // Jalur yang disimpan di database
            } else {
                $dbPath = null;
            }

            Book::create([
                'title'       => $title,
                'author'      => $faker->name,
                'isbn'        => $faker->numerify('978-###-###-####-#'),
                'category'    => $categories->random()->name,
                'genre'       => [$faker->randomElement($genres), $faker->randomElement($genres)],
                'publisher'   => $faker->company,
                'pages'       => $faker->numberBetween(50, 205),
                'year'        => $faker->year(),
                'stock'       => $faker->numberBetween(5, 25),
                'description' => $faker->paragraph(3),
                'cover'       => $dbPath,
                'status'      => 'Active'
            ]);
        }
    }
}
