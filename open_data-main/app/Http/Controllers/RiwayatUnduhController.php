<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Yajra\DataTables\Facades\DataTables;
use App\Models\RiwayatUnduh;
use App\Models\Visitors;
use DB;

class RiwayatUnduhController extends Controller
{
    function index(Request $request) {
        $my_data = 1;

        if ($request->ajax()) {
            /* $data = RiwayatUnduh::select('group_id', 'group_name', 'group_title')
                                ->selectRaw('COUNT(*) as download_count')
                                ->whereNotNull('group_id') // Menambahkan kondisi untuk memastikan group_id tidak null
                                ->groupBy('group_id', 'group_name', 'group_title')
                                ->orderBy('download_count', 'desc') 
                                ->get(); */

            // $data = RiwayatUnduh::all();
            $data   =   RiwayatUnduh::select('package_id', 'package_name', 'package_title','organization_title','group_title')
                        ->selectRaw('COUNT(*) as download_count')
                        ->groupBy('package_id', 'package_name', 'package_title','organization_title','group_title')
                        ->orderBy('download_count', 'desc')
                        ->get();

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function($row){
                    $url = url('detail-riwayat-unduh/');
                    $actionBtn = '<a href="'.$url.'/'.$row->package_id.'" class="edit btn btn-success btn-sm"><i class="fa fa-eye"></i></a>';
                    return $actionBtn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('fixed_code.riwayat-unduh.index', compact(
            'my_data'
        ));
    }

    public function getData(Request $request)
    {
        $page = $request->input('start', 0);
        $limit = $request->input('length', 20); 
        $offset = floor($page / $limit) * $limit;
        $draw = $request->input('draw', 1);

        try {
            $data = RiwayatUnduh::all();
            $totalRecords = count($data);
            
            $topPackages = array_slice($packages, $offset, $limit);
            $packageDetails = [];

            return response()->json([
                'draw' => $draw,
                'recordsTotal' => $totalRecords,
                'recordsFiltered' => $totalRecords,
                'data' => $data,
            ]);
        } catch (Exception $e) {
            return $e->getMessage();
        }
    }

    function getById($id) {
        $my_data = array();
        return view('fixed_code.riwayat-unduh.detail-riwayat-unduh', compact(
            'my_data'
        ));
    }

    function getDataDetail(Request $request){
        if ($request->ajax()) {
            /* $data = RiwayatUnduh::select('group_id', 'group_name', 'group_title')
                                ->selectRaw('COUNT(*) as download_count')
                                ->whereNotNull('group_id') // Menambahkan kondisi untuk memastikan group_id tidak null
                                ->groupBy('group_id', 'group_name', 'group_title')
                                ->orderBy('download_count', 'desc') 
                                ->get(); */

            // $data = RiwayatUnduh::all();
            $data   =   RiwayatUnduh::select('package_id', 'package_name', 'package_title','organization_title','group_title','nama', 'asal_provinsi', 'asal_kota', 'jenis_kelamin', 'pekerjaan', 'keperluan','created_at')
                        ->where('package_id', $request->package_id)
                        ->orderBy('nama', 'asc')
                        ->get();

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function($row){
                    $url = url('detail-riwayat-unduh/');
                    $actionBtn = '<a href="'.$url.'/'.$row->package_id.'" class="edit btn btn-success btn-sm"><i class="fa fa-eye"></i></a>';
                    return $actionBtn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
    }
}
