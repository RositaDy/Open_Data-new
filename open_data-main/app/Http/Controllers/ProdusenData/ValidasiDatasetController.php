<?php

namespace App\Http\Controllers\ProdusenData;

use App\Http\Controllers\ProdusenDataController;
use Illuminate\Support\Facades\URL;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Auth;
use GuzzleHttp\Client;
use App\Models\CkanOrganization;
use DB;

class ValidasiDatasetController extends ProdusenDataController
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
                    ->where('owner_org', $ckan_organization_data->ckan_organization_id)
                    ->where('state', 'active')
                    ->orderBy('metadata_modified','desc')
                    ->paginate(10);

        return view('produsen-data.validasi-data.index', compact(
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
                        ->where('name', $name)
                        ->first();

        $resources  =   DB::connection('pgsql2')
                        ->table("resource")
                        ->where('package_id', $dataset->id)
                        ->get();

        //melakukan cross data antara tabel resource (ckan) dan tabel validation_resources (buku tamu)

        return view('produsen-data.validasi-data.detail', compact(
            'this_page',
            'this_menu',
            'list_menus',
            'dataset',
            'resources'
        ));
    }

    public function detailResource($name, $resource_id)
    {
        $this_page  = 'Validasi Dataset';
        $this_menu  = $this->current_menu;
        $list_menus = $this->list_menu;

        $data_resource = array();
        $kolom_data = array();

        $resource   =   DB::connection('pgsql2')
                        ->table("resource")
                        ->select('resource.*', 'package.name as package_name')
                        ->join('package', 'package.id', '=', 'resource.package_id')
                        ->where('resource.id', $resource_id)
                        ->first();

        $resource_validation = 0;

        try {
            // $url = 'https://opendata.surabaya.go.id/datastore/dump/'.$resource_id.'?format=json';
            $url = 'https://opendata.surabaya.go.id/api/3/action/datastore_search';
            $key = 'f51f1c19-5aae-4b93-8820-22a13c039c3e';
            
            $headers = [
                'Content-Type'      => 'application/json',
                'Authorization'     => $key
            ];
            
            $client = new Client([
                'headers' => $headers,
                // 'verify' => false
            ]);
    
            $body = array('resource_id' => $resource->id );
    
            $r = $client->request('POST', $url, ['form_params' => $body]);
    
            $response = $r->getBody()->getContents();
    
            $resource_data = json_decode($response, true);
    
            // var_dump($resource_data['result']['records']);
            $data_resource = $resource_data['result']['records'];
    
            //list kolom
            $kolom_data = array_keys($data_resource[0]);
            // var_dump($kolom_data);
    
            return view('produsen-data.validasi-data.detail-resource2', compact(
                    'this_page',
                    'this_menu',
                    'list_menus',
                    'resource',
                    'kolom_data',
                    'data_resource'
                ));
        } catch (\Throwable $th) {
            //throw $th;

            return view('produsen-data.validasi-data.detail-resource2', compact(
                'this_page',
                'this_menu',
                'list_menus',
                'resource',
                'kolom_data',
                'data_resource'
            ));
        }
    }
}
