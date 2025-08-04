<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use GuzzleHttp\Client;

class CKANController extends Controller
{
    public function getDataFromCKAN()
    {
        $client = new Client();
        $response = $client->request('GET', 'https://opendata.surabaya.go.id/api/3/action/package_list');
        $data = json_decode($response->getBody(), true);

        // Lakukan sesuatu dengan data yang diterima
        return $data;
    }

    public function index()
    {
        $packages = $this->getDataFromCKAN();

        return view('ckan.index', compact('packages'));
    }

    function add_new_package()
    {
        $url = 'https://opendata.surabaya.go.id/api/3/action/package_create';

        $my_token = '10fbcc0c-4b82-4bdd-9b90-83942fdd0fa0';

        //var for body
        $title      = 'Dataset uji coba lagi HAHAHA';
        $name       = strtolower(str_replace(' ', '-', $title));
        $notes      = "Deskripsinya apa saja boleh tes lagi";
        $owner_org  = 'diskominfo';
        $private    = true;

        /* initiate for API */

        $headers = [
            'Content-Type'      => 'application/json',
            'Authorization'     => $my_token
        ];

        $client = new Client([
            'headers'   => $headers,
            'verify'    => false
        ]);
        
        $body   =   [
                        'name'      => $name,
                        'title'     => $title,
                        'notes'     => $notes,
                        'owner_org' => $owner_org,
                        'private'   => $private
        ];

        $r = $client->request('POST', $url, [
            'form_params' => $body
        ]);

        $response = $r->getBody()->getContents();

        // return $response;

        echo var_dump($response);
    }

    function add_new_resource()
    {
        $url = 'https://opendata.surabaya.go.id/api/3/action/resource_create';

        $my_token = '10fbcc0c-4b82-4bdd-9b90-83942fdd0fa0';

        //var for body
        // $title      = 'Dataset uji coba lagi HAHAHA';
        $package_id = '';
        $upload      = "https://raw.githubusercontent.com/frictionlessdata/test-data/master/files/csv/100kb.csv";
        $name  = 'diskominfo';

        /* initiate for API */

        $headers = [
            'Content-Type'      => 'application/json',
            'Authorization'     => $my_token
        ];

        $client = new Client([
            'headers'   => $headers,
            'verify'    => false
        ]);
        
        $body   =   [
                        'name'          => $name,
                        'package_id'    => $package_id,
                        // 'upload'     => $upload,
                        // 'owner_org' => $owner_org,
                        'upload'        => $upload
        ];

        $r = $client->request('POST', $url, [
            'form_params' => $body
        ]);

        $response = $r->getBody()->getContents();

        // return $response;

        echo var_dump($response);
    }
}
