<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Borrowing extends Model
{
    protected $fillable = [
        'user_id', 'book_id', 'borrow_date', 'return_date',
        'actual_return_date', 'fine', 'status', 'proof_payment'
    ];

    protected $casts = [
        'borrow_date' => 'date',
        'return_date' => 'date',
        'actual_return_date' => 'date',
    ];

    protected $appends = ['fine_amount'];

    public function getFineAmountAttribute()
    {
        if (in_array($this->status, ['dikembalikan', 'menunggu_verifikasi'])) {
            return abs((int) $this->fine);
        }

        if ($this->status == 'dipinjam' && $this->return_date) {
            $today = Carbon::now()->startOfDay();
            $due   = Carbon::parse($this->return_date)->startOfDay();

            if ($today->gt($due)) {
                return abs($today->diffInDays($due)) * 5000;
            }
        }
        return 0;
    }
    

    // Tambahkan withTrashed agar data tidak hilang di tampilan riwayat
    public function user() { return $this->belongsTo(User::class)->withTrashed(); }
    public function book() { return $this->belongsTo(Book::class)->withTrashed(); }
}
