<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use GuzzleHttp\Client;

class VariabelController extends Controller
{
    public function getPackageInfo($packageId)
    {
        $client = new Client();

        // Permintaan untuk mendapatkan informasi paket berdasarkan package ID
        $packageUrl = 'http://ckan.surabaya.go.id/api/3/action/package_show?id=' . $packageId;
        $packageResponse = $client->get($packageUrl);
        $packageInfo = json_decode($packageResponse->getBody(), true)['result'];

        // Variabel apa saja yang ada di dalam paket
        $variables = array_keys($packageInfo);

        // Mengembalikan view dengan data variabel yang ada di dalam paket
        return view('package_info', compact('variables'));
    }
}
