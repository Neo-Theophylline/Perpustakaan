<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Borrowing;
use App\Models\User;
use App\Models\Category;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBooks = Book::count();
        $totalMembers = User::where('role', 'member')->count();

        $activeBorrowings = Borrowing::where('status', 'dipinjam')->count();
        $totalFines = Borrowing::sum('fine');

        $popularBooks = Book::withCount('borrowings')
            ->orderBy('borrowings_count', 'desc')
            ->take(5)
            ->get();

        // 4. Buku yang Stoknya Kritis (Kurang dari 3)
        $lowStockBooks = Book::where('stock', '<=', 3)->get();

        return view('index', compact(
            'totalBooks',
            'totalMembers',
            'activeBorrowings',
            'totalFines',
            'popularBooks',
            'lowStockBooks'
        ));
    }
}
