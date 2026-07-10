<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    // Mengizinkan kolom ini diisi saat membuat atau memperbarui data keranjang
    protected $fillable = ['user_id', 'event_id', 'qty'];

    // Relasi balik ke User (Keranjang ini milik siapa)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi balik ke Event (Keranjang ini berisi event apa)
    public function event()
    {
        return $this->belongsTo(Event::class);
    }
}