<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RegulasiController extends Controller
{
   public function index()
{
    $regulasi = [
        [
            'judul' => 'Peraturan Presiden (Perpres) Nomor 39 Tahun 2019',
            'file' => 'perpres_nomor_39_tahun.pdf',
        ],
        [
            'judul' => 'Peraturan Gubernur Jawa Timur Nomor 81 Tahun 2020',
            'file' => 'pergub_81_2020.pdf',
        ],
        [
            'judul' => 'Peraturan Walikota Surabaya Nomor 126 Tahun 2021',
            'file' => 'perwali_126_2021.pdf',
        ],
        [
            'judul' => 'Keputusan Walikota Surabaya Nomor 186 Tahun 2022',
            'file' => 'kepwal_186_2022.pdf',
        ],
        [
            'judul' => 'Keputusan Walikota Surabaya Nomor 206 Tahun 2022',
            'file' => 'kepwal_206_2022.pdf',
        ],
        [
            'judul' => 'Peraturan Kementerian Dalam Negeri Nomor 5 Tahun 2024',
            'file' => 'permendagri_5_2024.pdf',
        ],
    ];

    return view('regulasi.index', compact('regulasi'));
}

}
