<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Borrowing;
use App\Models\Book;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class BorrowingController extends Controller
{
    public function index()
    {
        $borrowings = Borrowing::with(['user', 'book'])->latest()->get();
        $users = User::where('role', 'member')->get();
        $books = Book::where('stock', '>', 0)->get();
        return view('pages.backend.borrowing.index', compact('borrowings', 'users', 'books'));
    }

    public function approve(Borrowing $borrowing)
    {
        try {
            DB::beginTransaction();
            $borrowing->update([
                'status' => 'dipinjam',
                'borrow_date' => now(),
                'return_date' => now()->addDays(7), 
            ]);
            $borrowing->book->decrement('stock');
            DB::commit();
            return back()->with('success', 'Peminjaman disetujui!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal: ' . $e->getMessage());
        }
    }

    public function store(Request $request)
    {
        $request->validate(['book_id' => 'required|exists:books,id']);
        $user_id = Auth::id() ?? $request->user_id;

        Borrowing::create([
            'user_id' => $user_id,
            'book_id' => $request->book_id,
            'status'  => 'pending'
        ]);
        return redirect()->back()->with('success', 'Permintaan berhasil dikirim!');
    }

    public function returnBook(Borrowing $borrowing)
    {
        $totalFine = $borrowing->fine_amount; 
        try {
            DB::beginTransaction();
            if ($totalFine > 0) {
                $borrowing->update(['actual_return_date' => now(), 'fine' => $totalFine]);
                DB::commit();
                return back()->with('warning', "Terlambat! Denda Rp " . number_format($totalFine) . " tercatat.");
            }
            $borrowing->update(['actual_return_date' => now(), 'status' => 'dikembalikan']);
            $borrowing->book->increment('stock');
            DB::commit();
            return back()->with('success', 'Buku dikembalikan tepat waktu!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal: ' . $e->getMessage());
        }
    }

    public function uploadFinePayment(Request $request, Borrowing $borrowing)
    {

        if ($request->hasFile('proof_payment')) {
            if ($borrowing->proof_payment) {
                Storage::disk('public')->delete($borrowing->proof_payment);
            }
            $path = $request->file('proof_payment')->store('assets/proof_payments', 'public');
            $borrowing->update([
                'proof_payment' => $path,
                'fine' => $borrowing->fine_amount, 
                'status' => 'menunggu_verifikasi'
            ]);
        }
        return back()->with('success', 'Bukti terkirim! Menunggu verifikasi.');
    }

    public function verifyFinePayment(Borrowing $borrowing)
    {
        $borrowing->update(['status' => 'dikembalikan']);
        $borrowing->book->increment('stock');
        return back()->with('success', 'Pembayaran sah! Buku kembali ke stok.');
    }

    
}
