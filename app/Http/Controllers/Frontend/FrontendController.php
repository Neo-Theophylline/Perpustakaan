<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use App\Models\Genre;
use App\Models\Borrowing;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class FrontendController extends Controller
{
    /**
     * Halaman Utama
     */
    public function index()
    {
        $trendingBooks = Book::withCount('borrowings')
            ->orderBy('borrowings_count', 'desc')
            ->take(8)
            ->get();

        return view('pages.frontend.index', compact('trendingBooks'));
    }

    /**
     * Halaman Katalog / Kategori
     */
    public function kategori(Request $request)
    {
        $query = Book::query();

        // Filter Pencarian
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', "%{$request->search}%")
                    ->orWhere('author', 'like', "%{$request->search}%");
            });
        }

        // Filter Kategori
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // Filter Genre
        if ($request->filled('genre')) {
            $query->where('genre', 'like', "%{$request->genre}%");
        }

        $allBooks = $query->latest()->paginate(100);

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

    /**
     * Buku Populer
     */
    public function populer()
    {
        $populerBooks = Book::withCount('borrowings')
            ->orderBy('borrowings_count', 'desc')
            ->take(30)
            ->get();

        return view('pages.frontend.populer', compact('populerBooks'));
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
     * Proses Pengajuan Pinjam (Status Pending)
     */
    public function storeLending(Request $request, $id)
    {
        $book = Book::findOrFail($id);
        $user_id = Auth::id();

        if ($book->stock <= 0) {
            return back()->with('error', 'Maaf, stok buku sedang habis.');
        }

        $isLate = Borrowing::where('user_id', $user_id)
            ->where('status', 'dipinjam')
            ->where('return_date', '<', now()->toDateString())
            ->exists();

        if ($isLate) {
            return back()->with('error', 'Kamu punya denda/tanggungan buku terlambat!');
        }

        $alreadyRequested = Borrowing::where('user_id', $user_id)
            ->where('book_id', $id)
            ->whereIn('status', ['pending', 'dipinjam', 'menunggu_verifikasi'])
            ->exists();

        if ($alreadyBorrowed ?? $alreadyRequested) {
            return back()->with('error', 'Kamu sudah mengajukan buku ini.');
        }

        Borrowing::create([
            'user_id' => $user_id,
            'book_id' => $id,
            'status' => 'pending'
        ]);

        return back()->with('success', 'Pengajuan berhasil! Tunggu konfirmasi petugas.');
    }

    /**
     * Halaman Baru: Riwayat Pinjam Member
     */
    public function borrowingHistory()
    {
        $borrowings = Borrowing::with('book')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('pages.frontend.history', compact('borrowings'));
    }

    /**
     * Profil User
     */
    public function profile()
    {
        $user = Auth::user();
        return view('pages.frontend.profile', compact('user'));
    }
}
