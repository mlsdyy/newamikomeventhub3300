<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    // Mengizinkan kolom-kolom ini untuk diisi secara mass-assignment
    protected $fillable = [
        'category_id', 
        'title', 
        'description', 
        'image', 
        'location', 
        'event_date', 
        'price', 
        'stock'
    ];

    // Relasi ke Category (Setiap event masuk ke dalam satu kategori)
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Relasi ke Cart (Satu event bisa dimasukkan ke banyak keranjang user)
    public function carts() 
    {
        return $this->hasMany(Cart::class);
    }
}