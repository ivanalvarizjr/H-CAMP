<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    use HasFactory;

    protected $fillable = ['nama_kategori'];

    // Relasi ke produk
    public function index()
    {
        $kategoris = Kategori::all();
        dd($kategoris);
    }

    public function produk()
    {
        return $this->hasMany(Produk::class);
    }

    public function scopeWithProducts($query)
    {
        return $query->with('produk');
    }
}
