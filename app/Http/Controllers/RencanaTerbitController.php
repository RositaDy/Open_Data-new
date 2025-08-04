<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\URL;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Auth;
use GuzzleHttp\Client;
use App\Models\RencanaTerbit;
use DB;

class RencanaTerbitController extends Controller
{
    public function index(Request $request)
    {
        $myPage = '';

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

            $terbit_bulan = $terbit_tahun = '';

            if($request->has('iko_bulan')){
                if ($request->iko_bulan != '-') {
                    $terbit_bulan .= " AND bulan = '".date($request->iko_bulan)."'";
                }
            }
            else
            {
                $terbit_bulan .= " AND bulan = '".date('m', strtotime('last month'))."'";
            }

            if($request->has('iko_tahun')){
                if ($request->iko_tahun != '-') {
                    $terbit_tahun .= " AND tahun = '".date($request->iko_tahun)."'";
                    $param .= " AND iko.tahun = '".date($request->iko_tahun)."'";
                }
            }
            else {
                $terbit_tahun .= " AND tahun = '".date('Y')."'";
                $param .= " AND iko.tahun = '".date('Y')."'";
            }

            $data   =   DB::select("SELECT iko.*,
                                        opd.nama_opd,
                                        tanggal_rilis,
                                        bulan_rilis,
                                        tahun_rilis,
                                        COALESCE(status_rilis, 'belum rilis') as status_rilis
                                    FROM iko_statistik_sektorals iko 
                                    LEFT JOIN m_opds opd ON opd.ID = iko.id_opd
                                    LEFT JOIN (SELECT iko_statistik_sektoral_id, bulan as bulan_rilis, tahun as tahun_rilis, tanggal_rilis, status_rilis 
                                        FROM iko_rencana_terbits 
                                        WHERE 1=1 ".$terbit_bulan." ".$terbit_tahun.") rilis 
                                    ON rilis.iko_statistik_sektoral_id = iko.id
                                    WHERE 1 = 1 ".$param.";");

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function($row){
                    $url = url('admin/');
                    $package_id = str_replace('https://ckan.surabaya.go.id/dataset/','',$row->link_upload);
                    $actionBtn = '<a href="'.$url.'/get-iko-resource/'.$package_id.'" class="edit btn btn-success btn-xs" target="_blank"><i class="fa fa-pencil"></i></a>';
                    $actionBtn .= '<a href="'.$url.'/data-iko-statistik-sektoral/list-resource/'.$package_id.'" class="edit btn btn-primary btn-xs" target="_blank" style="margin-left: 5px;"><i class="fa fa-eye"></i></a>';
                    return $actionBtn;
                })
                ->addColumn('periode', function($row){
                    $url = url('admin/');
                    $package_id = str_replace('https://ckan.surabaya.go.id/dataset/','',$row->link_upload);
                    $nama_bulan = '';

                    switch ($row->bulan_rilis) {
                        case '01':
                            $nama_bulan = 'Januari';
                            break;
                        case '02':
                            $nama_bulan = 'Februari';
                            break;
                        case '03':
                            $nama_bulan = 'Maret';
                            break;
                        case '04':
                            $nama_bulan = 'April';
                            break;
                        case '05':
                            $nama_bulan = 'Mei';
                            break;
                        case '06':
                            $nama_bulan = 'Juni';
                            break;
                        case '07':
                            $nama_bulan = 'Juli';
                            break;
                        case '08':
                            $nama_bulan = 'Agustus';
                            break;
                        case '09':
                            $nama_bulan = 'September';
                            break;
                        case '10':
                            $nama_bulan = 'Oktober';
                            break;
                        case '11':
                            $nama_bulan = 'November';
                            break;
                        case '12':
                            $nama_bulan = 'Desember';
                            break;
                        
                        default:
                            # code...
                            break;
                    }
                    $periode = $nama_bulan.' '.$row->tahun_rilis;
                    return $periode;
                })
                ->editColumn('status_rilis', function($row){
                    return ucwords(strtolower($row->status_rilis));
                })
                ->rawColumns(['periode','action'])
                ->make(true);
        }

        return view('fixed_code.rencana-terbit.index',
                compact('myPage')
            );
    }
}