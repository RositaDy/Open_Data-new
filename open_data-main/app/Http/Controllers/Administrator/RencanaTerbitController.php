<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\AdminController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Yajra\DataTables\Facades\DataTables;
use App\Models\IkoStatistikSektorals;
use DB;

class RencanaTerbitController extends AdminController
{
    public function index(Request $request)
    {
        $this_page = 'Dashboard IKO';
        $this_menu = $this->current_menu;

        $iko_opds = DB::select("SELECT iko.id_opd,
                                        opd.nama_opd
                                    FROM iko_statistik_sektorals iko 
                                    LEFT JOIN m_opds opd ON opd.ID = iko.id_opd
                                    GROUP BY iko.id_opd,
                                        opd.nama_opd
                                    ORDER BY opd.nama_opd;");

        if ($request->ajax()) {
            $param  = '';

            if($request->has('id_opd')){
                if ($request->id_opd != '-') {
                    $param .= " AND id_opd = ".$request->id_opd;
                }
            }

            if($request->has('tipe_iko')){
                if ($request->tipe_iko != '-') {
                    $param .= " AND tipe_iko = '".$request->tipe_iko."'";
                }
            }

            // if($request->has('iko_bulan')){
            //     if ($request->iko_bulan != '-') {
            //         $param .= " AND iko.bulan = '".$request->iko_bulan."'";
            //     }
            // }

            if($request->has('iko_tahun')){
                if ($request->iko_tahun != '-') {
                    $param .= " AND iko.tahun = ".$request->iko_tahun;
                }
            }

            $data   =   DB::select("SELECT iko.*,
                                        opd.nama_opd,
                                        status_rilis
                                    FROM iko_statistik_sektorals iko 
                                    LEFT JOIN m_opds opd ON opd.ID = iko.id_opd
                                    LEFT JOIN (SELECT iko_statistik_sektoral_id, status_rilis FROM iko_rencana_terbits WHERE bulan = '".$request->iko_bulan."' and tahun = '".$request->iko_tahun."') rilis ON rilis.iko_statistik_sektoral_id = iko.id
                                    WHERE 1 = 1 ".$param.";");

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function($row){
                    $url = url('admin/');
                    $package_id = str_replace('https://opendata.surabaya.go.id/dataset/','',$row->link_upload);
                    $actionBtn = '<a href="'.$url.'/get-iko-resource/'.$package_id.'" class="edit btn btn-success btn-xs" target="_blank"><i class="fa fa-pencil"></i></a>';
                    $actionBtn .= '<a href="'.$url.'/data-iko-statistik-sektoral/list-resource/'.$package_id.'" class="edit btn btn-primary btn-xs" target="_blank" style="margin-left: 5px;"><i class="fa fa-eye"></i></a>';
                    return $actionBtn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('administrator.rencana-terbit-iko.index',
                compact([
                    'this_menu',
                    'iko_opds'
                ])
            );
    }
}
