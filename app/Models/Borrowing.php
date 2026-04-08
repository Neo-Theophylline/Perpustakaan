<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Borrowing extends Model
{
    // 1. Kolom yang boleh diisi
    protected $fillable = [
        'user_id',
        'book_id',
        'borrow_date',
        'return_date',
        'actual_return_date',
        'fine',
        'status'
    ];

    // 2. Daftarkan fungsi denda agar terbaca oleh sistem
    protected $appends = ['fine_amount'];

    // 3. Fungsi hitung denda otomatis
public function getFineAmountAttribute()
{
    if ($this->status == 'dikembalikan') {
        // Gunakan abs agar nilai minus di DB tadi dipaksa jadi positif saat tampil
        return abs((int) $this->fine);
    }

    $hari_ini = \Carbon\Carbon::now()->startOfDay();
    $tenggat  = \Carbon\Carbon::parse($this->return_date)->startOfDay();

    if ($hari_ini->gt($tenggat)) {
        // abs memastikan selisih harinya positif
        $selisih_hari = abs($hari_ini->diffInDays($tenggat));
        return $selisih_hari * 2000;
    }

    return 0;
}



    // 4. Relasi
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function book()
    {
        return $this->belongsTo(Book::class);
    }
}
