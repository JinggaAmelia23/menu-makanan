<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    // Kolom yang boleh diisi dari form
    protected $fillable = ['nama', 'kategori', 'harga', 'deskripsi'];
}
