<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Kategori;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * 
     */
    public function run()
    {
        Kategori::create([
            'nama_kategori' => 'Tenda',
            'gambar' => 'tenda.png',
        ]);

        Kategori::create([
            'nama_kategori' => 'Sleeping Bag',
            'gambar' => 'slepping bag.png',
        ]);

        Kategori::create([
            'nama_kategori' => 'Backpacking',
            'gambar' => 'tas.png',
        ]);

        Kategori::create([
            'nama_kategori' => 'Alat Masak',
            'gambar' => 'alat_masak.png',
        ]);

        Kategori::create([
            'nama_kategori' => 'Aksesoris',
            'gambar' => 'penerangan.png',
        ]);
    }
}
