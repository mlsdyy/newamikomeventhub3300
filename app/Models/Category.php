<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    // Mengizinkan kolom 'name' untuk diisi secara mass-assignment
    protected $fillable = ['name'];

    // Relasi One-to-Many: Satu kategori memiliki banyak Event
    public function events()
    {
        return $this->hasMany(Event::class);
    }
}