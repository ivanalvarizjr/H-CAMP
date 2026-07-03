<?php

namespace App\Http\Controllers;

use App\Imports\ProdukImport;
use App\Models\DetailPesanan;
use App\Models\Kategori;
use App\Models\Pesanan;
use App\Models\Produk;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;


class ProduksController extends Controller
{
    public function allProducts()
    {
        // Ambil semua kategori beserta produk terkait
        $kategori = Kategori::with('produk')->get();

        // Produk tanpa kategori
        $produkTanpaKategori = Produk::whereNull('kategori_id')->get();

        return view('produk.all', [
            'kategori' => $kategori,
            'produkTanpaKategori' => $produkTanpaKategori
        ]);
    }
    public function index()
    {
        $title = "";
        if (request('kategori')) {
            $kategori = Kategori::firstWhere('nama_kategori', request('kategori'));
            $title = ' Categori : ' . $kategori->nama_kategori;
        }
        return view('products', [
            'title' => "ALL PRODUCT" . $title,
            'produks' => Produk::latest()->filter(request(['search', 'kategori']))->get()
        ]);
    }

    public function show(Produk $produk)
    {
        // Memuat relasi 'images' bersamaan dengan produk
        $produk->load('images');

        $images = $produk->images;
        
        return view('product', [
            'title' => 'Single Product',
            'relate' => 'Relate Product',
            'produk' => $produk,
            'images' => $images,
            'produks' => Produk::with(['kategori', 'images', 'detail_pesanan'])->paginate(6),
        ]);
    }

    public function import(Request $request)
    {
        $this->validate($request, [
            'file' => 'required|mimes:csv,xls,xlsx',
        ]);

        // menangkap file excel
        $file = $request->file('file');

        // membuat nama file unik
        $nama_file = rand() . $file->getClientOriginalName();

        // upload ke folder file_siswa di dalam folder public
        $file->move('file', $nama_file);

        // import data
        Excel::import(new ProdukImport(), public_path('/file/' . $nama_file));

        // alihkan halaman kembali
        return redirect('/dashboard/produk')->with('succes', 'Import Has Been Succes');
    }
    public function update(Request $request, $id)
    {
        // Validasi input
        $validated = $request->validate([
            'nama_produk' => 'required|string|max:255',
            'stok' => 'required|integer|min:0', // Pastikan stok adalah angka
            'harga' => 'required|numeric|min:0', // Misal harga juga perlu divalidasi
        ]);

        // Cari produk berdasarkan id
        $produk = Produk::find($id);

        // Jika produk ditemukan, lakukan update
        if ($produk) {
            // Periksa data stok yang diterima
            dd($request->all());  // Cek apakah stok ada di sini

            // Update produk dengan data baru
            $produk->update([
                'nama_produk' => $validated['nama_produk'],
                'stok' => $validated['stok'],
                'harga' => $validated['harga'],
            ]);

            return redirect()->route('produk.index')->with('success', 'Produk berhasil diperbarui.');
        }

        return redirect()->route('produk.index')->with('error', 'Produk tidak ditemukan.');
    }

}
