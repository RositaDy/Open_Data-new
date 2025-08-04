<?php

namespace App\Http\Controllers\Administrator;

use App\Http\Controllers\AdminController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Yajra\DataTables\Facades\DataTables;
use App\Models\IkoStatistikSektorals;
use App\Models\IkoStatistikSektoralCollects;
use DB;

class IkoStatistikSektoralController extends AdminController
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

            $data   =   DB::select("SELECT iko.*,
                                        opd.nama_opd,
                                        -- ikod.jumlah_resourc,
                                        COALESCE(ikod.jumlah_resourc, 0 ) as jumlah_resourc
                                    FROM iko_statistik_sektorals iko 
                                    LEFT JOIN m_opds opd ON opd.ID = iko.id_opd
                                    LEFT JOIN (SELECT iko_statistik_sektoral_id, COUNT ( * ) as jumlah_resourc FROM	iko_statistik_sektoral_collects GROUP BY iko_statistik_sektoral_id) ikod on iko.id = ikod.iko_statistik_sektoral_id
                                    WHERE iko.tahun = '".date('Y')."' ".$param.";");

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

        return view('administrator.iko-statistik-sektoral.index',
                compact([
                    'this_menu',
                    'iko_opds'
                ])
            );
    }

    public function getListResource($id_package)
    {
        $this_page = 'Dashboard IKO';
        $this_menu = $this->current_menu;

        try {
            $this_iko_package = IkoStatistikSektorals::where('link_upload', 'like', '%'.$id_package)->first();

            $this_package = DB::connection('pgsql2')->table("package")->where('name', '=' , $id_package)->first();
            
            $resources  =   DB::connection('pgsql2')->table("resource")
                            ->where('package_id', $this_package->id)
                            ->where('state', 'active')
                            ->whereYear('created', date('Y'))
                            ->get();

            return view('administrator.iko-statistik-sektoral.list-resource',
                compact([
                    'this_menu',
                    'id_package'
                ])
            );
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }

    public function getListResourceAjax(Request $request)
    {
        if ($request->ajax()) {
            $data   =   DB::connection('pgsql2')->table("resource")
                        ->where('package_id', $this_package->id)
                        ->where('state', 'active')
                        ->whereYear('created', date('Y'))
                        ->get();
            
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function($row){
                    $url = url('admin/');
                    $actionBtn = '<a href="#" class="edit btn btn-success btn-xs" target="_blank"><i class="fa fa-pencil"></i></a>';
                    return $actionBtn;
                })
                ->rawColumns(['action'])
                ->make(true);
        }
    }

    public function getResource($id_package)
    {
        $this_iko_package = IkoStatistikSektorals::where('link_upload', 'like', '%'.$id_package)->first();

        $this_package = DB::connection('pgsql2')->table("package")->where('name', '=' , $id_package)->first();

        // var_dump($this_package);
        
        $resources  =   DB::connection('pgsql2')->table("resource")
                        ->where('package_id', $this_package->id)
                        ->where('state', 'active')
                        ->whereYear('created', date('Y'))
                        ->get();

        dd($resources);

        foreach ($resources as $resource) {
            $this_resource = IkoStatistikSektoralCollects::where('resource_id', '=', $resource->id)->first();
            
                if ($this_resource === null) {
                    // resource doesn't exist
                    echo "Resource Belum Ada => ".$resource->id;
                    // $iko_statistik_sektoral_collect = new IkoStatistikSektoralCollects;
                    // $iko_statistik_sektoral_collect->iko_statistik_sektoral_id = $this_iko_package->id;
                    // $iko_statistik_sektoral_collect->resource_id = $resource->id;
                    // $iko_statistik_sektoral_collect->download_at = date('Y-m-d H:i:s');
                    // $iko_statistik_sektoral_collect->save();
                }
                else
                {
                    echo "Resource Ada => ".$resource->id;
                }
            
        }
    }

    public function testDB()
    {
        $users = DB::connection('pgsql2')->table("package")->limit(10)->get();

        dd($users);
    }
}
