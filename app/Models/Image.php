<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Kategori;

class Image extends Model
{
    use HasFactory;
    //mencegah kolom id diisi manual
    protected $guarded = ['id'];
    
    protected $table = 'images';

    public function produk()
    {
        return $this->belongsTo(Produk::class, 'produk_id', 'id');
    }
}
