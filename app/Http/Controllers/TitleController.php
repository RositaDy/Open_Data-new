<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class TitleController extends Controller
{
    public function fetchData()
    {
        $response = Http::get('https://ckan.surabaya.go.id/api/3/action/package_list');
        $data = $response->json();

        return view('data-view', ['data' => $data['result']]);
    }
}
