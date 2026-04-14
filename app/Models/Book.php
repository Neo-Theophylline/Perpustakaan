<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes; // Tambahan

class Book extends Model
{
    use SoftDeletes; // Tambahan

    protected $fillable = [
        'title', 'author', 'isbn', 'category', 'publisher',
        'year', 'pages', 'stock', 'description', 'cover',
        'genre', 'status'
    ];

    protected $casts = [
        'genre' => 'array',
    ];

    public function borrowings() { return $this->hasMany(Borrowing::class); }
}
