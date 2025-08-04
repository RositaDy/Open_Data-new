<?php

namespace App\Http\Controllers\JalurDalam;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\URL;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Yajra\DataTables\Facades\DataTables;
use App\Models\CkanOrganization;
use DB;

class OrganizationController extends Controller
{
    public function index()
    {
        try {

            $response = Http::retry(3, 5000)->get('https://opendata.surabaya.go.id/api/3/action/organization_list');
    
            if ($response->successful())
            {
                $data = $response->json();

                $organizations = $data['result'];

                $count=1;

                foreach ($organizations as $organization) {
                    // echo $organization;

                    //get organization by id
                    $organization_data = Http::retry(3, 5000)->get('https://opendata.surabaya.go.id/api/3/action/organization_show?id='.$organization);

                    if ($organization_data->successful())
                    {
                        $this_organization = $organization_data->json();

                        if ($this_organization['result']['state'] == 'active') {                            
                            $ckan_organizations = array(
                                'ckan_organization_id'    => $this_organization['result']['id'],
                                'ckan_display_name'       => $this_organization['result']['name'],
                                'ckan_image_display_url'  => $this_organization['result']['image_display_url'],
                                'ckan_organization_name'  => $this_organization['result']['display_name']
                            );
                            DB::table("ckan_organizations")->insert($ckan_organizations);
                        }
                    }
                    $count++;
                }
            }
            else
            {
            }
        } catch (\Throwable $th) {
            //throw $th;
        }
    }
}
