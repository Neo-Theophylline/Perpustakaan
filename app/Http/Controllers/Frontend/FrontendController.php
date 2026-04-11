<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use App\Models\Genre;
use App\Models\Borrowing; // Tambahkan ini agar tidak error Class Not Found
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FrontendController extends Controller
{
    public function index()
    {
        $trendingBooks = Book::withCount('borrowings')
            ->orderBy('borrowings_count', 'desc')
            ->take(8)
            ->get();

        return view('pages.frontend.index', compact('trendingBooks'));
    }

    public function kategori(Request $request)
    {
        $query = Book::query();

        // 1. FILTER PENCARIAN
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', "%{$request->search}%")
                    ->orWhere('author', 'like', "%{$request->search}%");
            });
        }

        // 2. FILTER KATEGORI
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // 3. FILTER GENRE
        if ($request->filled('genre')) {
            $query->where('genre', 'like', "%{$request->genre}%");
        }

        $allBooks = $query->latest()->paginate(24);

        // RESPONS UNTUK AJAX (TANPA RELOAD)
        if ($request->ajax()) {
            return response()->json([
                'html' => view('pages.frontend.partials.book_list', compact('allBooks'))->render(),
                'pagination' => $allBooks->links('pagination::bootstrap-5')->render(),
                'total' => $allBooks->total()
            ]);
        }

        $categories = Category::orderBy('name', 'asc')->get();
        $genres = Genre::orderBy('name', 'asc')->get();

        return view('pages.frontend.kategori', compact('allBooks', 'categories', 'genres'));
    }

    public function populer()
    {
        // Ambil 30 buku dengan peminjaman terbanyak
        $populerBooks = Book::withCount('borrowings')
            ->orderBy('borrowings_count', 'desc')
            ->take(30)
            ->get();

        return view('pages.frontend.populer', compact('populerBooks'));
    }

    /**
     * Menampilkan halaman profil user di sisi Frontend
     */
    public function profile()
    {
        $user = Auth::user();
        return view('pages.frontend.profile', compact('user'));
    }

    /**
     * Detail Buku
     */
    public function detailBuku($id)
    {
        $book = Book::findOrFail($id);

        $relatedBooks = Book::where('category', $book->category)
            ->where('id', '!=', $id)
            ->take(4)
            ->get();

        return view('pages.frontend.detail_buku', compact('book', 'relatedBooks'));
    }

    /**
     * Proses Peminjaman
     */
    public function storeLending(Request $request, $id)
    {
        $book = Book::findOrFail($id);
        $now = Carbon::now();

        // 1. Cek Stok
        if ($book->stock <= 0) {
            return back()->with('error', 'Maaf, stok buku sedang habis.');
        }

        // 2. CEK KETERLAMBATAN
        $hasLateBooks = Borrowing::where('user_id', auth()->id())
            ->where('status', 'borrowed')
            ->where('return_date', '<', $now->toDateString())
            ->exists();

        if ($hasLateBooks) {
            return back()->with('error', 'Gagal! Anda memiliki tanggungan buku yang terlambat dikembalikan. Silakan kembalikan buku tersebut terlebih dahulu.');
        }

        // 3. Cek apakah user sudah meminjam buku yang sama dan belum tuntas
        $alreadyBorrowed = Borrowing::where('user_id', auth()->id())
            ->where('book_id', $id)
            ->whereIn('status', ['pending', 'borrowed'])
            ->exists();

        if ($alreadyBorrowed) {
            return back()->with('error', 'Anda sudah mengajukan atau sedang meminjam buku ini.');
        }

        // 4. Proses Simpan Peminjaman
        Borrowing::create([
            'user_id' => auth()->id(),
            'book_id' => $id,
            'borrow_date' => $now,
            'return_date' => $now->copy()->addDays(7), // Pinjam 7 hari
            'status' => 'pending'
        ]);

        // 5. Kurangi Stok
        $book->decrement('stock');

        return back()->with('success', 'Pengajuan berhasil! Silakan ambil buku di perpustakaan.');
    }
}
