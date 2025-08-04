<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\AdminController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\RiwayatUnduh;
use App\Models\Visitors;
use App\Models\IkoStatistikSektorals;
use DB;

class DashboardController extends AdminController
{
    public function index()
    {
        $this_page = 'Dashboard';
        $this_menu = $this->current_menu;

        return view('administrator.dashboard', compact(
            'this_menu'
        ));
    }

    public function iko(Request $request)
    {
        $this_page = 'Dashboard IKO';
        $this_menu = $this->current_menu;
            
        $date = getdate();
        
        $current_day = $date['mday'];
        $current_month = $date['mon'];
        $current_year = $date['year'];

        if ($request->input('tipe') == 'tabel')
        {
            //get list opd yg ada punya iko
            $opds   =   DB::select("
                                    SELECT
                                        iko.id_opd,
                                        opd.nama_opd,
                                        b.iko_bulanan,
                                        tri.iko_triwulan,
                                        thn.iko_tahunan,
                                        COUNT ( * ) as total
                                    FROM
                                        iko_statistik_sektorals iko
                                        JOIN m_opds opd ON opd.ID = iko.id_opd 
                                        Left JOIN (SELECT id_opd,	COUNT ( * ) as iko_bulanan FROM	iko_statistik_sektorals WHERE tipe_iko = 'Bulanan' AND tahun = 2025 GROUP BY id_opd) b on b.id_opd = iko.id_opd
                                        LEFT JOIN (SELECT id_opd,	COUNT ( * ) as iko_triwulan FROM iko_statistik_sektorals WHERE tipe_iko = 'Triwulan' AND tahun = 2025 GROUP BY id_opd) tri on tri.id_opd = iko.id_opd
                                        LEFT JOIN (SELECT id_opd,	COUNT ( * ) as iko_tahunan FROM	iko_statistik_sektorals WHERE tipe_iko = 'Tahunan' AND tahun = 2025 GROUP BY id_opd) thn on thn.id_opd = iko.id_opd
                                        WHERE iko.tahun = 2025
                                    GROUP BY
                                        iko.id_opd,
                                        opd.nama_opd,
                                        iko_bulanan,
                                        tri.iko_triwulan,
                                        thn.iko_tahunan
                                    ORDER BY
                                        nama_opd
                                ");

            return view('administrator.dashboard-iko-tabel',
                compact([
                    'this_menu',
                    'opds',
                    'current_day',
                    'current_month'
                ])
            );
        } else {
            //get list opd yg ada punya iko
            $opds   =   IkoStatistikSektorals::select('id_opd')
                                                ->selectRaw('count(id) as jumlah')
                                                ->selectRaw('sum(jumlah_resource) as total_resource')
                                                ->groupBy('id_opd')->get();

            //get sum resource

            foreach ($opds as $opd) {
                $title = str_replace('https://opendata.surabaya.go.id/dataset/','',$opd->link_upload);
            }

            return view('administrator.dashboard-iko',
                compact([
                    'this_menu',
                    'opds',
                    'current_day',
                    'current_month'
                ])
            );
        }
    }

    public function get_sum_resource($title)
    {
        try {
            $packageResponse = Http::retry(3, 5000)->get('https://opendata.surabaya.go.id/api/3/action/package_show?id='.$title);

            if ($packageResponse->successful()) {
                $packageData = $packageResponse->json();
    
                // Mengambil jumlah list package
                $packageCount = $packageData['result']['resources'];

                dd($packageCount);
            } else {
                throw new \Exception("Failed to fetch package list from Surabaya Open Data API.");
            }
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }
}
