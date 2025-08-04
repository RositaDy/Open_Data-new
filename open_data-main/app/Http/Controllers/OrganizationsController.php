<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class OrganizationsController extends Controller
{
    public function org()
    {
        $packageListResponse = Http::retry(3, 500)->get('https://ckan.surabaya.go.id/api/3/action/package_list');

        if ($packageListResponse->successful()) {
            $packageIds = $packageListResponse->json()['result'];

            // Inisialisasi array untuk menyimpan jumlah package per organisasi
            $organizationCounts = [];

            foreach ($packageIds as $packageId) {
                // Ambil detail package berdasarkan package ID
                $packageDetailResponse = Http::retry(3, 500)->get("https://ckan.surabaya.go.id/api/3/action/package_show?id={$packageId}");

                if ($packageDetailResponse->successful()) {
                    $package = $packageDetailResponse->json()['result'];
                    $organizationTitle = $package['organization']['title'];

                    if (!isset($organizationCounts[$organizationTitle])) {
                        $organizationCounts[$organizationTitle] = 0;
                    }

                    // Inkremen jumlah package untuk organisasi ini
                    $organizationCounts[$organizationTitle]++;
                }
            }

            // Mengurutkan array berdasarkan jumlah package dalam urutan descending
            arsort($organizationCounts);

            // Kembalikan data ini sebagai response dengan array yang sudah diurutkan
            return view('org', ['organizations' => $organizationCounts]);
        }

        // Jika response gagal, kembalikan pesan error
        return response()->json(['error' => 'Unable to retrieve data from the API'], 500);
    }
}
