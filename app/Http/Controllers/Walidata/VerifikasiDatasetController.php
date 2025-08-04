<?php

namespace App\Http\Controllers\Walidata;

use App\Http\Controllers\WalidataController;
use Illuminate\Support\Facades\URL;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Auth;
use GuzzleHttp\Client;
use App\Models\CkanOrganization;
use DB;

class VerifikasiDatasetController extends WalidataController
{
    public function index(Request $request)
    {
        $this_page  = 'Validasi Dataset';
        $this_menu  = $this->current_menu;
        $list_menus = $this->list_menu;

        //$get user organization
        $ckan_organization_id = Auth::user()->ckan_organization_id;

        $ckan_organization_data = CkanOrganization::find($ckan_organization_id);

        $datasets  =   DB::connection('pgsql2')
                    ->table("package")
                    ->select('package.*')
                    ->selectRaw('EXTRACT(EPOCH FROM (NOW()::timestamp - metadata_modified::timestamp)) AS difference')
                    ->where('state', 'active')
                    ->orderBy('metadata_modified','desc')
                    ->paginate(10);

        return view('walidata.verifikasi-data.index', compact(
            'this_page',
            'this_menu',
            'datasets',
            'list_menus'
        ));
    }

    public function detail($name)
    {
        $this_page  = 'Validasi Dataset';
        $this_menu  = $this->current_menu;
        $list_menus = $this->list_menu;
        
        $dataset    =   DB::connection('pgsql2')
                        ->table("package")
                        ->select('package.*')
                        ->where('name', $name)
                        ->first();

        return view('walidata.verifikasi-data.detail', compact(
            'this_page',
            'this_menu',
            'dataset'
        ));
    }
}
