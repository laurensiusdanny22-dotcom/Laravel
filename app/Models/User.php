<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * Kolom yang bisa diisi (fillable)
     */
    protected $fillable = [
        'nim',
        'fullname',
        'place_of_birth',
        'date_of_birth',
        'photo',
        'email',
        'password',
    ];

    /**
     * Kolom yang disembunyikan saat di-serialize
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Tipe data casting otomatis
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];
}
