<?php

namespace App\Models;

use App\Models\Kategori;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Produk extends Model
{
    use HasFactory;
    
    protected $fillable = ['nama_produk', 'kategori_id', 'deskripsi', 'harga', 'stok'];
    protected $guarded = ['id'];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function scopeFilter($query, array $filters)
    {
        $query->when($filters['search'] ?? false, function($query, $search){
            return $query->where('nama_produk', 'like', '%' . $search . '%')
                        ->orWhere('keterangan', 'like', '%' . $search . '%');
        });

        $query->when($filters['kategori'] ?? false, function ($query, $kategori) {
            return $query->whereHas('kategori', function ($query) use ($kategori) {
                $query->where('nama_kategori', $kategori);
            });
        });
    }

    public function detail_pesanan()
    {
        return $this->hasMany(DetailPesanan::class);
    }

    public function images()
    {
        return $this->hasMany(Image::class, 'produk_id', 'id');
    }

    public function mainImage()
    {
        return $this->images()->where('is_main', 1)->first();
    }

    public static function boot()
    {
        parent::boot();
        static::deleting(function ($produk) {
            $images = $produk->images;
            foreach ($images as $image) {
                $image->delete();
            }

            parent::boot();

            // Menambahkan event untuk updating
            static::updating(function ($produk) {
                // Memastikan stok tidak kurang dari 0
                if ($produk->stok < 0) {
                    $produk->stok = 0;
                }
            });
        });
    }
    

}
