<?php

namespace App\Http\Controllers;

use App\Models\Province;
use App\Models\Regency;
use App\Models\District;
use App\Models\Village;

class WilayahController extends Controller
{
    public function getProvinsi()
    {
        $provinces = Province::all();
        return response()->json($provinces);
    }

    public function getKabupaten($provinsiId)
    {
        $kabupaten = Regency::where('province_id', $provinsiId)->get();
        return response()->json($kabupaten);
    }

    public function getKecamatan($kabupatenId)
    {
        $kecamatan = District::where('regency_id', $kabupatenId)->get();
        return response()->json($kecamatan);
    }

    public function getDesa($kecamatanId)
    {
        $desa = Village::where('district_id', $kecamatanId)->get();
        return response()->json($desa);
    }
}


