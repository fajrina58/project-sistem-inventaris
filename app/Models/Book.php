<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'judul',
        'penulis',
        'penerbit',
        'category_id',
        'harga',
        'stok',
    ];

    // Relasi: Satu buku milik satu kategori
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Relasi: Satu buku memiliki banyak histori pergerakan stok
    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class);
    }
}