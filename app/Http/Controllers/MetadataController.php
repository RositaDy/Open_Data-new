<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MetadataController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->get('per_page', 10);
        $search  = $request->get('search');

        // Tab Kegiatan
        $kegiatan = DB::table('metadata.ms_kegiatans')
            ->when($search, function ($query, $search) {
                $query->where('judul_kegiatan', 'ILIKE', "%{$search}%")
                      ->orWhere('sektor_kegiatan', 'ILIKE', "%{$search}%")
                      ->orWhere('jenis_statistik', 'ILIKE', "%{$search}%")
                      ->orWhere('instansi_penyelanggara', 'ILIKE', "%{$search}%");
            })
            ->orderBy('tahun', 'desc')
            ->paginate($perPage, ['*'], 'kegiatan_page');

        // Tab Indikator dengan relasi ke judul kegiatan
        $indikator = DB::table('metadata.ms_indikators as i')
            ->leftJoin('metadata.ms_kegiatans as k', 'i.id_ms_kegiatan_indah', '=', 'k.id_indah')
            ->select('i.*', 'k.judul_kegiatan', 'k.id as kegiatan_id')

            ->when($search, function ($query, $search) {
                $query->where('i.nama_indikator', 'ILIKE', "%{$search}%")
                      ->orWhere('i.definisi', 'ILIKE', "%{$search}%")
                      ->orWhere('i.interpretasi', 'ILIKE', "%{$search}%")
                      ->orWhere('i.produsen_data_name', 'ILIKE', "%{$search}%")
                      ->orWhere('k.judul_kegiatan', 'ILIKE', "%{$search}%");
            })
            ->paginate($perPage, ['*'], 'indikator_page');

        // Tab Variabel dengan relasi ke judul kegiatan
        $variabel = DB::table('metadata.ms_variabels as v')
            ->leftJoin('metadata.ms_kegiatans as k', 'v.id_ms_kegiatan_indah', '=', 'k.id_indah')

            ->select('v.*', 'k.judul_kegiatan', 'k.id as kegiatan_id')

            ->when($search, function ($query, $search) {
                $query->where('v.nama_variabel', 'ILIKE', "%{$search}%")
                      ->orWhere('v.alias', 'ILIKE', "%{$search}%")
                      ->orWhere('v.definisi', 'ILIKE', "%{$search}%")
                      ->orWhere('k.judul_kegiatan', 'ILIKE', "%{$search}%");
            })
            ->paginate($perPage, ['*'], 'variabel_page');

        return view('fixed_code.metadata', compact('kegiatan', 'indikator', 'variabel'));
    }

    public function showKegiatan($id)
    {
        $data = DB::table('metadata.ms_kegiatans')->where('id', $id)->first();
        if (!$data) abort(404, 'Kegiatan tidak ditemukan.');
        return view('fixed_code.kegiatan_detail', compact('data'));
    }

    public function showIndikator($id)
    {
        $data = DB::table('metadata.ms_indikators as i')
            ->leftJoin('metadata.ms_kegiatans as k', 'i.id_ms_kegiatan_indah', '=', 'k.id_indah')

            ->select('i.*', 'k.judul_kegiatan', 'k.id as kegiatan_id') 
            
            ->where('i.id', $id)
            ->first();

        if (!$data) abort(404, 'Indikator tidak ditemukan.');
        return view('fixed_code.indikator_detail', compact('data'));
    }


    public function showVariabel($id)
    {
        $data = DB::table('metadata.ms_variabels as v')
            ->leftJoin('metadata.ms_kegiatans as k', 'v.id_ms_kegiatan_indah', '=', 'k.id_indah')

            ->select('v.*', 'k.judul_kegiatan', 'k.id as kegiatan_id')
            
            ->where('v.id', $id)
            ->first();

        if (!$data) abort(404, 'Variabel tidak ditemukan.');
        return view('fixed_code.variabel_detail', compact('data'));
    }
}