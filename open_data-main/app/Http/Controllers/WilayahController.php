<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\Provinsi;
use App\Models\Kabupaten;
use Illuminate\Support\Facades\View;

class WilayahController extends Controller
{
    public function simpanData()
    {
        // Ambil data dari URL JSON
        $response = Http::get('https://gist.githubusercontent.com/codenoid/a2f06c0f23fdb99e2a8a247ecfc59c16/raw/8f9f38640151f38b33c57ef943497f83819970b8/wilayah.json');
        
        // Decode JSON
        $data = $response->json();
        
        // Simpan data provinsi
        foreach ($data['provinsi'] as $id_provinsi => $nama_provinsi) {
            Provinsi::create([
                'id_provinsi' => $id_provinsi,
                'nama_provinsi' => $nama_provinsi
            ]);
        }

        // Simpan data kabupaten
        foreach ($data['kabupaten'] as $id_provinsi => $kabupaten) {
            foreach ($kabupaten as $id_kabupaten => $nama_kabupaten) {
                Kabupaten::create([
                    'id_provinsi' => $id_provinsi,
                    'nama_provinsi' => $nama_provinsi,
                    'id_kabupaten' => $id_kabupaten,
                    'nama_kabupaten' => $nama_kabupaten
                ]);
            }
        }

        return "Data provinsi dan kabupaten berhasil disimpan ke database.";
    }
    public function formSelectWilayah()
    {
        // Ambil semua data provinsi dari database
        $provinsis = Provinsi::all();
    
        // Inisialisasi array untuk menyimpan data kabupaten berdasarkan provinsi
        $kabupatens = [];
    
        // Ambil data kabupaten untuk setiap provinsi
        foreach ($provinsis as $provinsi) {
            $kabupatens[$provinsi->id_provinsi] = Kabupaten::where('id_provinsi', $provinsi->id_provinsi)->get();
        }
    
        // Pass data provinsi dan kabupaten ke view
        return view('fixed_code.detail_resource', compact('provinsis', 'kabupatens'));
    }
    

    public function selectKabupaten(Request $request)
    {
        // Ambil id provinsi dari request
        $id_provinsi = $request->input('provinsi');

        // Ambil data kabupaten berdasarkan id provinsi
        $kabupatens = Kabupaten::where('id_provinsi', $id_provinsi)->get();

        // Pass data kabupaten ke view
        return View::make('select_wilayah', ['kabupatens' => $kabupatens]);
    }
}
