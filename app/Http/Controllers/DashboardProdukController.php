<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use App\Models\Image;
use App\Models\Kategori;
use App\Models\Produk;


class DashboardProdukController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * 
     */
    public function index()
    {
        return view('dashboard.produk.index', [
            'produks' => Produk::latest()->get(),
            'kategoris' => Kategori::all(),
            'title' => "PRODUK"
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * 
     */
    public function create()
    {
        return view('dashboard.produk.create', [
            'kategoris' => Kategori::all(),
            'title' => "PRODUK"
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * 
     */
    public function store(Request $request)
    {
        $validate = $request->validate([
            'nama_produk' => 'required',
            'kategori_id' => 'required',
            'harga' => 'required',
            'stok' => 'required',
            // 'gambar1' => 'required|file|max:2048',
            'keterangan' => 'required'
        ]);

        // if($request->file('gambar1')) {
        //     $validate['gambar1'] = $request->file('gambar1')->store('produk-image');
        // }

        $new_product = Produk::create($validate);

        if($request->has('images')) {
            $images = $request->file('images');
            $is_main = true;
            foreach( $images as $image){
                $imageName = $validate['nama_produk'].'_image'.time().rand(1,1000).'.'.$image->extension();
                $path = $image->storeAs('public/produk-image', $imageName);
                // dd($image);
                Image::create([
                    'produk_id' => $new_product->id,
                    'gambar' => $path,
                    'is_main' => $is_main
                ]);
                $is_main = false;
            }
        }
        return redirect('/dashboard/produk')->with('succes', 'Data Berhasil Ditambahkan');

    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * 
     */
    public function show($id)
    {
        $produk = Produk::find($id);
        if(!$produk) abort(404);
        $images = $produk->images;

        $title = "View";
        return view('dashboard/produk/show', compact('produk', 'images', 'title'));
    }
    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * 
     */
    public function update(Request $request, $id)
    {
        // Temukan produk
        $produk = Produk::find($id);
        if (!$produk) {
            return redirect()->back()->with('error', 'Produk tidak ditemukan');
        }

        // Validasi input
        $validate = $request->validate([
            'nama_produk' => 'required',
            'kategori_id' => 'required',
            'harga' => 'required',
            'stok' => 'required',
            'keterangan' => 'required',
        ]);

        // Update data produk
        $produk->update($validate);

        // Proses gambar baru (jika ada)
        if ($request->hasFile('images')) {
            foreach ($produk->images as $image) {
                Storage::delete($image->image);
                $image->delete();
            }

            $images = $request->file('images');
            $is_main = true;
            foreach ($images as $image) {
                $imageName = $validate['nama_produk'] . '_image' . time() . rand(1, 1000) . '.' . $image->extension();
                $path = $image->storeAs('public/produk-image', $imageName);
                Image::create([
                    'produk_id' => $produk->id,
                    'gambar' => $path,
                    'is_main' => $is_main,
                ]);
                $is_main = false;
            }
        }

        return redirect('/dashboard/produk')->with('succes', 'Data Berhasil Diedit');
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * 
     */
    public function edit(Request $request ,Produk $produk)
    {
        return view('/dashboard/produk/edit', [
            'kategoris' => Kategori::all(),
            'title' => "PRODUK",
            'produk' => $produk
        ]);
    }

    
    
    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * 
     */
    public function destroy(Produk $produk)
    {
        // if($produk->gambar1){
        //     Storage::delete($produk->gambar1);
        // }
        // Hapus gambar terkait
        foreach ($produk->images as $image) {
            Storage::delete($image->image);
            $image->delete();
        }

        // Hapus produk
        $produk->forceDelete();

        return redirect()->back()->with('succes', 'Data Berhasil Dihapus');

    }
}
