<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Genre;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class GenreController extends Controller
{
    public function index() {
        $genres = Genre::latest()->get();
        return view('pages.backend.genre.index', compact('genres'));
    }

    public function store(Request $request) {
        $request->validate(['name' => 'required|unique:genres,name']);
        Genre::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name)
        ]);
        return back()->with('success', 'Genre berhasil ditambah');
    }

    public function update(Request $request, Genre $genre) {
        $request->validate(['name' => 'required|unique:genres,name,'.$genre->id]);
        $genre->update([
            'name' => $request->name,
            'slug' => Str::slug($request->name)
        ]);
        return back()->with('success', 'Genre berhasil diubah');
    }

    public function destroy(Genre $genre) {
        $genre->delete();
        return back()->with('success', 'Genre dihapus');
    }
}
