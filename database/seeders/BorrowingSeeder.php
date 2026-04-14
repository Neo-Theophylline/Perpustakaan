<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Faker\Factory as Faker;

class BorrowingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        // Ambil semua ID user dan buku agar tidak error foreign key
        $userIds = DB::table('users')->pluck('id')->toArray();
        $bookIds = DB::table('books')->pluck('id')->toArray();

        if (empty($userIds) || empty($bookIds)) {
            $this->command->info('Tambahkan data di tabel users dan books terlebih dahulu!');
            return;
        }

        $borrowings = [];
        $statuses = ['pending', 'dipinjam', 'ditolak', 'menunggu_verifikasi', 'dikembalikan'];

        for ($i = 0; $i < 100; $i++) {
            $status = $faker->randomElement($statuses);

            // Logika tanggal berdasarkan status
            $borrowDate = null;
            $returnDate = null;
            $actualReturnDate = null;
            $fine = 0;

            if (in_array($status, ['dipinjam', 'menunggu_verifikasi', 'dikembalikan'])) {
                $borrowDate = Carbon::now()->subDays(rand(10, 30));
                $returnDate = Carbon::parse($borrowDate)->addDays(7);
            }

            if ($status === 'dikembalikan') {
                $actualReturnDate = Carbon::parse($returnDate)->addDays(rand(-2, 5));
                // Hitung denda jika telat (contoh: 5000 per hari)
                if ($actualReturnDate > $returnDate) {
                    $daysLate = $actualReturnDate->diffInDays($returnDate);
                    $fine = $daysLate * 5000;
                }
            }

            $borrowings[] = [
                'user_id' => $faker->randomElement($userIds),
                'book_id' => $faker->randomElement($bookIds),
                'borrow_date' => $borrowDate,
                'return_date' => $returnDate,
                'actual_return_date' => $actualReturnDate,
                'fine' => $fine,
                'proof_payment' => ($fine > 0) ? 'proofs/payment_' . $i . '.jpg' : null,
                'status' => $status,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        DB::table('borrowings')->insert($borrowings);
    }

    
}
