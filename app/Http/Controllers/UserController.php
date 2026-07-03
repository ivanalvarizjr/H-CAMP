<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function editAlamat(Request $request)
    {
        // Validasi data yang dikirim oleh form
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'no_hp' => 'required|numeric|digits_between:10,15',
            //'alamat' => 'required|string',
            'alamat_detail' => 'required|string|max:255',
        ]);

        $validated['email'] = Auth::user()->email;
        // dd($validate);

        User::where('id', Auth::id())
            ->update($validated);

        return redirect()->back()->with('success', "Alamat Berhasil Ditambahakan");
    }

    public function profile()
    {
        return view('profile', [
            'title' => 'Profile'
        ]);
    }
}
