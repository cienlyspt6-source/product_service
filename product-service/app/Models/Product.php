<?php
// product-service/app/Models/Product.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Model Product — merepresentasikan tabel 'products' di database products_db.
 */
class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'description',
        'price',
        'stock',
    ];

    /**
     * Cast otomatis agar tipe data sesuai saat dikembalikan sebagai JSON.
     */
    protected $casts = [
        'price' => 'float',
        'stock' => 'integer',
    ];
}