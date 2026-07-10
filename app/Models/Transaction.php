<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    // Mengizinkan kolom transaksi diisi secara mass-assignment
    protected $fillable = ['user_id', 'order_id', 'total_amount', 'status', 'snap_token'];

    // Relasi balik ke User (Transaksi ini dilakukan oleh siapa)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke Ticket (Satu transaksi bisa menghasilkan banyak tiket)
    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }
}