<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PackageListController extends Controller
{
    public function index()
    {
        try {
            $response = $response = Http::retry(3, 5000)->get('https://ckan.surabaya.go.id/api/3/action/package_list');

            if ($response->successful()) {
                $data = $response->json();

                if (isset($data['result']) && is_array($data['result'])) {
                    $packages = $data['result'];

                    // Batasi ke 5 paket teratas saja
                    $topPackages = array_slice($packages, 0, 5);

                    // Siapkan array untuk menyimpan data paket termasuk judul dan deskripsi
                    $packageDetails = [];

                    // Iterasi melalui setiap paket teratas dan ambil judul dan deskripsi
                    foreach ($topPackages as $package) {
                        // Untuk setiap paket, lakukan request kedua untuk mendapatkan detailnya
                        $detailResponse = Http::get('https://ckan.surabaya.go.id/api/3/action/package_show?id=' . $package);
                        
                        if ($detailResponse->successful()) {
                            $detailData = $detailResponse->json();
                            
                            if (isset($detailData['result']) && is_array($detailData['result'])) {
                                // Tambahkan judul dan deskripsi ke array packageDetails
                                $packageDetails[] = [
                                    'title' => $detailData['result']['title'] ?? 'No Title',
                                    'notes' => $detailData['result']['notes'] ?? 'No Description'
                                ];
                            }
                        }
                    }

                    // Pass the package details data to the view
                    return view('test', compact('packageDetails'));
                } else {
                    throw new \Exception("Invalid response from Surabaya Open Data API.");
                }
            } else {
                throw new \Exception("Failed to fetch package list from Surabaya Open Data API.");
            }
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }
}