<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use App\Models\Genre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;


class BookController extends Controller
{
public function index()
{
    $books = Book::latest()->get();

    // Hitung statistik untuk kartu
    $totalBooks = Book::count(); // Total judul koleksi
    $totalStock = Book::sum('stock');
    $activeBooks = Book::where('status', 'Active')->count();
    $lowStock = Book::where('stock', '<', 5)->count(); 
    return view('pages.backend.book.index', compact('books', 'totalBooks', 'totalStock', 'activeBooks', 'lowStock'));
}


    public function create()
    {
        $genres = Genre::orderBy('name', 'asc')->get();
        $categories = Category::orderBy('name', 'asc')->get();

        return view('pages.backend.book.create', compact('genres', 'categories'));
    }


    public function store(Request $request)
    {
        // Validasi data non-file dulu
        $validatedData = $request->validate([
            'title' => 'required',
            'author' => 'required',
            'isbn' => 'nullable',
            'category' => 'nullable',
            'publisher' => 'nullable',
            'year' => 'nullable',
            'pages' => 'nullable',
            'stock' => 'nullable',
            'genre' => 'nullable|array',
            'description' => 'nullable',
        ]);

        if ($request->has('genre')) {
            $data['genre'] = json_encode($request->genre);
        }

        // Proses File Cover secara manual
        if ($request->hasFile('cover')) {
            $path = $request->file('cover')->store('covers', 'public');
            $validatedData['cover'] = $path;
        }

        // Simpan ke Database
        Book::create($validatedData);

        return redirect()->route('book.index')->with('success', 'Buku ditambahkan');
    }

    public function edit(Book $book)
    {
        $categories = Category::all();
        $genres = Genre::all();

        return view('pages.backend.book.edit', compact('book', 'categories', 'genres'));
    }


    public function update(Request $request, Book $book)
    {
        // Tambahkan aturan validasi di dalam sini
        $data = $request->validate([
            'title'       => 'required',
            'author'      => 'required',
            'isbn'        => 'nullable',
            'category'    => 'nullable',
            'publisher'   => 'nullable',
            'year'        => 'nullable',
            'pages'       => 'nullable',
            'stock'       => 'nullable',
            'genre'       => 'nullable|array',
            'description' => 'nullable',
        ]);

        // Handle Upload Cover Baru
        if ($request->hasFile('cover')) {
            // 1. Hapus foto lama jika ada
            if ($book->cover) {
                Storage::disk('public')->delete($book->cover);
            }
            // 2. Simpan foto baru
            $data['cover'] = $request->file('cover')->store('covers', 'public');
        }

        // Update data ke Database
        $book->update($data);

        return redirect()->route('book.index')->with('success', 'Buku berhasil diperbarui!');
    }

    public function show(Book $book)
    {
        // Mengarahkan ke halaman edit yang baru kita buat
        return view('pages.backend.book.show', compact('book'));
    }

    public function destroy(Book $book)
    {
        // 1. Hapus file cover dari storage jika ada
        if ($book->cover) {
            Storage::disk('public')->delete($book->cover);
        }

        // 2. Hapus data dari database
        $book->delete();

        // 3. Redirect kembali dengan pesan sukses
        return redirect()->route('book.index')->with('success', 'Buku berhasil dihapus!');
    }
}
