<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PackageController extends Controller
{
    public function getPackageList()
    {
        // Lakukan permintaan ke API CKAN untuk mendapatkan daftar package
        $response = Http::get('https://ckan.surabaya.go.id/api/3/action/package_list');

        // Periksa apakah permintaan berhasil
        if ($response->successful()) {
            // Ambil daftar package dari respons
            $packages = $response->json()['result'];

            // Untuk setiap package, ambil daftar sumber daya
            $packageResources = [];
            foreach ($packages as $packageId) {
                // Lakukan permintaan ke API CKAN untuk mendapatkan informasi package
                $packageResponse = Http::get("https://ckan.surabaya.go.id/api/3/action/package_show?id=$packageId");

                if ($packageResponse->successful()) {
                    // Ambil daftar sumber daya dari informasi package
                    $resources = $packageResponse->json()['result']['resources'];
                    $packageResources[$packageId] = $resources;
                } else {
                    // Tampilkan pesan jika permintaan untuk mendapatkan informasi package gagal
                    $packageResources[$packageId] = [];
                }
            }

            // Tampilkan tampilan 'package_list' dan kirimkan data packageResources ke tampilan
            return view('package_list', compact('packageResources'));
        } else {
            // Tampilkan pesan jika permintaan untuk mendapatkan daftar package gagal
            return "Failed to fetch package list from CKAN API.";
        }
    }
}
