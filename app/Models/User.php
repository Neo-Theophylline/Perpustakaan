<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes; // Tambahan

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes; // Tambahan SoftDeletes

    protected $fillable = [
        'name', 'email', 'password', 'role', 'phone', 'address', 'foto',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];
}
