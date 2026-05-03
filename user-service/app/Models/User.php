<?php
// user-service/app/Models/User.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

/**
 * Model User — merepresentasikan tabel 'users' di database users_db.
 * Mengextend Authenticatable agar kompatibel dengan sistem auth Laravel.
 */
class User extends Authenticatable
{
    use HasFactory;

    /**
     * Kolom yang boleh diisi secara massal (mass assignment).
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
    ];

    /**
     * Kolom yang disembunyikan saat serialisasi ke JSON.
     */
    protected $hidden = [
        'password',
        'remember_token',
        'created_at',
        'updated_at',
    ];
}