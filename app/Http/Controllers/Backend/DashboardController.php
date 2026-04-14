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
    $totalBooks = Book::count();
    $totalMembers = User::where('role', 'member')->count();
    $activeBorrowings = Borrowing::where('status', 'dipinjam')->count();

    // HAPUS filter where('fine', '>', 0) agar angka minus ikut dijumlahkan
    $totalFines = Borrowing::sum('fine');

    $popularBooks = Book::withCount('borrowings')
        ->orderBy('borrowings_count', 'desc')
        ->take(5)
        ->get();

    $lowStockBooks = Book::where('stock', '<=', 3)
        ->orderBy('stock', 'asc')
        ->get();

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
