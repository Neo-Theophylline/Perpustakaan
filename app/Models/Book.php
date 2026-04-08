<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'title',
        'author',
        'isbn',
        'category',
        'publisher',
        'year',
        'pages',
        'stock',
        'description',
        'cover',
        'genre',
        'status'
    ];

    protected $casts = [
        'genre' => 'array',
    ];

    public function borrowings() { return $this->hasMany(Borrowing::class); }

}
