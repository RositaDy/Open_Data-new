<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Models\StatistikSektoral;

class StatistikSektoralController extends Controller
{
    public function index(Request $request)
    {
        $tahun_statistik_sektorals = array();
        return view('static-pages.statistik-sektoral', [
            'tahun_statistik_sektorals' => $tahun_statistik_sektorals
        ]);
    }

    public function getListByYear($tahun)
    {
        $data = StatistikSektoral::where('tahun', $tahun)->get();

        if ($data[0]->rencana_terbit != '' || $data[0]->rencana_terbit != null) {
            $data[0]->rencana_terbit = $this->tgl_indo($data[0]->rencana_terbit);
        }

        if ($data[0]->tanggal_terbit != '' || $data[0]->tanggal_terbit != null) {
            $data[0]->tanggal_terbit = $this->tgl_indo($data[0]->tanggal_terbit);
        }

        return json_encode($data);
    }

	public function tgl_indo($tanggal){
		$bulan = array (
			1 =>   'Januari',
			'Februari',
			'Maret',
			'April',
			'Mei',
			'Juni',
			'Juli',
			'Agustus',
			'September',
			'Oktober',
			'November',
			'Desember'
		);
		$pecahkan = explode('-', $tanggal);
	 
		return $pecahkan[2] . ' ' . $bulan[ (int)$pecahkan[1] ] . ' ' . $pecahkan[0];
	}
}
