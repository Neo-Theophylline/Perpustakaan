<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\User;
use App\Models\Borrowing;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Hitung total data
        $totalBooks = Book::count();
        $totalMembers = User::where('role', 'member')->count();
        $activeBorrowings = Borrowing::where('status', 'dipinjam')->count();
        $totalFines = Borrowing::sum('fine');

        // 2. Buku Terpopuler (diambil dari subquery count borrowing)
        $popularBooks = Book::withCount('borrowings')
            ->orderBy('borrowings_count', 'desc')
            ->take(5)
            ->get();

        // 3. Buku Stok Kritis
        $lowStockBooks = Book::where('stock', '<=', 3)->get();

        // FIX: Arahkan ke folder yang benar (pages.backend.dashboard.index)
        return view('pages.backend.index', compact(
            'totalBooks',
            'totalMembers',
            'activeBorrowings',
            'totalFines',
            'popularBooks',
            'lowStockBooks'
        ));
    }
}
