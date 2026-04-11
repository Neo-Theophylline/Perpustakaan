<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Borrowing;
use App\Models\Book;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BorrowingController extends Controller
{
    public function index()
    {
        // Tambahkan ->get()->each->setAppends(['fine_amount']) jika perlu,
        // tapi coba yang standar dulu:
        $borrowings = Borrowing::with(['user', 'book'])->latest()->get();

        $users = User::where('role', 'member')->get();
        $books = Book::where('stock', '>', 0)->get();

        return view('pages.backend.borrowing.index', compact('borrowings', 'users', 'books'));
    }



    public function create()
    {
        // Hanya ambil member (anggota) saja, bukan admin/petugas
        $users = User::where('role', 'member')->get();
        // Hanya ambil buku yang stoknya lebih dari 0
        $books = Book::where('stock', '>', 0)->get();

        return view('pages.backend.borrowing.create', compact('users', 'books'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'book_id' => 'required|exists:books,id',
            'borrow_date' => 'required|date',
            'return_date' => 'required|date|after_or_equal:borrow_date',
        ]);

        // 1. CEK LIMIT PINJAM (Contoh: Maksimal 3 buku)
        $jumlahPinjam = Borrowing::where('user_id', $request->user_id)
            ->where('status', 'dipinjam')
            ->count();

        if ($jumlahPinjam >= 3) {
            return back()->with('error', 'Member ini sudah mencapai batas maksimal peminjaman (3 buku).');
        }

        // 2. CEK APAKAH ADA BUKU YANG TERLAMBAT
        $adaTerlambat = Borrowing::where('user_id', $request->user_id)
            ->where('status', 'dipinjam')
            ->where('return_date', '<', now()->format('Y-m-d'))
            ->exists();

        if ($adaTerlambat) {
            return back()->with('error', 'Member ini dilarang meminjam karena masih memiliki tanggungan buku yang TERLAMBAT.');
        }

        // --- LANJUT KE LOGIKA PINJAM SEPERTI BIASA ---
        try {
            DB::beginTransaction();
            $book = Book::findOrFail($request->book_id);

            if ($book->stock <= 0) {
                return back()->with('error', 'Stok buku habis!');
            }

            Borrowing::create([
                'user_id' => $request->user_id,
                'book_id' => $request->book_id,
                'borrow_date' => $request->borrow_date,
                'return_date' => $request->return_date,
                'status' => 'dipinjam'
            ]);

            $book->decrement('stock');
            DB::commit();

            return redirect()->route('borrowing.index')->with('success', 'Peminjaman berhasil!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal: ' . $e->getMessage());
        }
    }


    public function returnBook(Request $request, Borrowing $borrowing)
    {
        // Jika ada denda yang belum dibayar di transaksi ini
        if ($borrowing->fine_amount > 0 && !$request->has('confirm_payment')) {
            return back()->with('pay_fine', [
                'id' => $borrowing->id,
                'amount' => $borrowing->fine_amount
            ]);
        }

        try {
            DB::beginTransaction();

            $borrowing->update([
                'actual_return_date' => now(),
                'fine' => $borrowing->fine_amount, // Kunci denda saat ini
                'status' => 'dikembalikan'
            ]);

            $borrowing->book->increment('stock');

            DB::commit();
            return back()->with('success', 'Buku dikembalikan dan denda lunas!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal: ' . $e->getMessage());
        }
    }
}
