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

        // Daftar judul dasar untuk variasi (bisa ditambah atau biarkan faker yang buat sisanya)
        $baseTitles = [
            'Laskar Pelangi', 'Bumi Manusia', 'Negeri 5 Menara', 'Pulang',
            'Laut Bercerita', 'Filosofi Teras', 'Atomic Habits', 'Sapiens',
            'Hujan', 'Dilan 1990', 'Cantik Itu Luka', 'Garis Waktu',
            'Perahu Kertas', 'Ronggeng Dukuh Paruk', 'Madre'
        ];

        // Pastikan folder storage/app/public/books sudah ada
        if (!Storage::disk('public')->exists('books')) {
            Storage::disk('public')->makeDirectory('books');
        }

        for ($i = 1; $i <= 100; $i++) {
            // Logika Gambar: Misal kamu punya 10 foto di init-images (1.jpg s/d 10.jpg)
            // Kita gunakan modulus agar foto berputar (1,2..10, 1,2..10)
            $imageSourceNumber = ($i % 10) == 0 ? 10 : ($i % 10);
            $sourcePath = public_path("init-images/{$imageSourceNumber}.jpg");

            $fileName = "cover-{$i}.jpg"; // Nama unik untuk setiap record
            $dbPath = null;

            if (File::exists($sourcePath)) {
                // Copy file asli ke storage dengan nama baru yang unik
                File::copy($sourcePath, storage_path("app/public/books/{$fileName}"));
                $dbPath = "books/{$fileName}";
            }

            // Ambil judul dari list atau buat judul random jika list habis
            $title = $i <= count($baseTitles)
                     ? $baseTitles[$i-1]
                     : $faker->sentence(3);

            Book::create([
                'title'       => rtrim($title, '.'), // Hilangkan titik di akhir jika dari faker
                'author'      => $faker->name,
                'isbn'        => $faker->unique()->numerify('978-###-###-####-#'),
                'category'    => $categories->random()->name,
                // Mengambil 1-2 genre secara acak
                'genre'       => $faker->randomElements($genres, rand(1, 2)),
                'publisher'   => $faker->company,
                'pages'       => $faker->numberBetween(100, 500),
                'year'        => $faker->year(),
                'stock'       => $faker->numberBetween(2, 50),
                'description' => $faker->paragraph(4),
                'cover'       => $dbPath,
                'status'      => 'Active'
            ]);
        }
    }
}
