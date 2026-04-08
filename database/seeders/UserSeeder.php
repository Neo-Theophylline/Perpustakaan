<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Pastikan folder storage/app/public/users sudah ada
        if (!Storage::disk('public')->exists('users')) {
            Storage::disk('public')->makeDirectory('users');
        }

        $users = [
            ['name' => 'Admin Perpus', 'email' => 'admin@gmail.com', 'role' => 'admin', 'address' => 'Kantor Utama Perpustakaan'],
            ['name' => 'Petugas Perpus 1', 'email' => 'petugas1@gmail.com', 'role' => 'petugas', 'address' => 'Ruang Staf Perpus'],
            ['name' => 'Petugas Perpus 2', 'email' => 'petugas2@gmail.com', 'role' => 'petugas', 'address' => 'Ruang Staf Perpus'],
            ['name' => 'Rehan Anggota 1', 'email' => 'member1@gmail.com', 'role' => 'member', 'address' => 'Jl. Contoh No. 123'],
            ['name' => 'Farhan Anggota 2', 'email' => 'member2@gmail.com', 'role' => 'member', 'address' => 'Jl. Contoh No. 456'],
            ['name' => 'Siti Anggota 3', 'email' => 'member3@gmail.com', 'role' => 'member', 'address' => 'Jl. Merdeka No. 10'],
        ];

        foreach ($users as $index => $userData) {
            $imageNumber = $index + 1;
            $dbPath = null;

            // Cari file dengan angka tersebut di public/pp-image/ (bisa .jpg, .jpeg, atau .png)
            $files = File::glob(public_path("pp-image/{$imageNumber}.*"));

            if (!empty($files)) {
                $sourcePath = $files[0]; // Ambil path file pertama yang ditemukan
                $extension = File::extension($sourcePath); // Ambil ekstensi aslinya
                $fileName = "user-{$imageNumber}.{$extension}";

                // Copy ke storage/app/public/users/
                File::copy($sourcePath, storage_path("app/public/users/{$fileName}"));
                $dbPath = "users/{$fileName}";
            }

            User::create([
                'name'     => $userData['name'],
                'email'    => $userData['email'],
                'password' => Hash::make('password'),
                'role'     => $userData['role'],
                'phone'    => '0812345678' . $index,
                'address'  => $userData['address'],
                'foto'     => $dbPath,
            ]);
        }
    }
}
