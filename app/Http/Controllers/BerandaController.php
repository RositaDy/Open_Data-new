<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\DownloadLog;

class BerandaController extends Controller
{
    public function beranda(Request $request)
    {
        // echo "Tes beranda";
        try {
            // Mengambil informasi package
            $packageResponse = Http::retry(3, 5000)->get('https://ckan.surabaya.go.id/api/3/action/package_search?sort=metadata_modified%20desc&rows=5');
    
            if ($packageResponse->successful()) {
                $packageData = $packageResponse->json();
    
                // Mengambil jumlah list package
                $packageCount = $packageData['result']['count'];
    
                if (isset($packageData['result']) && is_array($packageData['result']['results'])) {
                    $packages = $packageData['result']['results'];
                    $packageDetails = [];
    
                    foreach ($packages as $package) {
                        $packageId = $package['id'];
                        $detailResponse = Http::get("https://ckan.surabaya.go.id/api/3/action/package_show?id={$packageId}");
    
                        if ($detailResponse->successful()) {
                            $detailData = $detailResponse->json();
    
                            if (isset($detailData['result']) && is_array($detailData['result'])) {
                                $packageDetails[] = [
                                    'id' => $detailData['result']['id'] ?? 'ID data tidak ditemukan',
                                    'title' => $detailData['result']['title'] ?? 'Data tidak memiliki judul',
                                    'notes' => $detailData['result']['notes'] ?? 'No Description',
                                    'nama organisasi' => $detailData['result']['organization']['title'] ?? 'No Description'
                                ];
                            }
                        }
                    }
    
                    // Mengambil informasi organisasi
                    $organizationResponse = Http::get('https://ckan.surabaya.go.id/api/3/action/organization_list');
                    $organizationData = $organizationResponse->json();
                    $organizationCount = count($organizationData['result']);
                    $organizationIds = $organizationData['result'];
            
                    // Mengambil informasi lima organisasi tertinggi
                    $topOrganizations = [];
                    foreach ($organizationIds as $organizationId) {
                        $orgResponse = Http::retry(3, 5000)->get("https://ckan.surabaya.go.id/api/3/action/organization_show?id=".$organizationId);
                        $orgData = $orgResponse->json();
                        if ($orgResponse->successful()) {
                            $topOrganizations[] = [
                                'title' => $orgData['result']['title'] ?? 'No Title',
                                'package_count' => $orgData['result']['package_count'] ?? 0,
                            ];
                        } else {
                            throw new \Exception("Failed to fetch organization details from Surabaya Open Data API.");
                        }
                    }
                    // Mengurutkan organisasi berdasarkan package_count dari terbesar ke terkecil
                    usort($topOrganizations, function($a, $b) {
                        return $b['package_count'] - $a['package_count'];
                    });
            
                    // Mendefinisikan variabel yang sesuai dengan setiap organisasi tertinggi
                    $firstOrganization = isset($topOrganizations[0]) ? $topOrganizations[0] : null;
                    $secondOrganization = isset($topOrganizations[1]) ? $topOrganizations[1] : null;
                    $thirdOrganization = isset($topOrganizations[2]) ? $topOrganizations[2] : null;
                    $fourthOrganization = isset($topOrganizations[3]) ? $topOrganizations[3] : null;
                    $fifthOrganization = isset($topOrganizations[4]) ? $topOrganizations[4] : null;
    
                    // Mengambil informasi group
                    $groupResponse = Http::get('https://ckan.surabaya.go.id/api/3/action/group_list');
                    $groupData = $groupResponse->json();
                    $groupCount = count($groupData['result']);
    
                    return view('fixed_code.beranda', compact('packageDetails', 'packageCount', 'organizationCount', 'groupCount',
                    'firstOrganization', 'secondOrganization', 'thirdOrganization', 'fourthOrganization', 'fifthOrganization'));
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
    

        public function detail_package(Request $request, $id_package)
    {
        try {
            $response = Http::retry(3, 5000)->get("https://ckan.surabaya.go.id/api/3/action/package_show?id={$id_package}");

            if ($response->successful()) {
                $data = $response->json();
                if (isset($data['result']) && is_array($data['result']['resources'])) {
                    $packageDetails = [
                        'num_resources' => $data['result']['num_resources'] ?? 0,
                        'resources' => [],
                    ];

                    foreach ($data['result']['resources'] as $resource) {
                        $packageDetails['resources'][] = [
                            'id' => $resource['id'] ?? 'ID Resource Tidak Tersedia',
                            'name' => $resource['name'] ?? 'Judul Resource Tidak Tersedia',
                            'url' => $resource['url'] ?? 'URL Resource Tidak Ditemuakn',
                            'description' => $resource['description'] ?? 'Deskripsi Resource Tidak Ada',
                            'size' => $resource['size'] ?? 'Ukuran Resource Tidak Diketahui',
                        ];
                    }

                    return view('detail_package', ['packageDetails' => $packageDetails]);
                } else {
                    throw new \Exception("Invalid response from Surabaya Open Data API.");
                }
            } else {
                throw new \Exception("Failed to fetch package details from Surabaya Open Data API.");
            }
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }

    public function organization(Request $request)
    {
        try {
            // Mengambil informasi organisasi
            $organizationResponse = Http::get('https://ckan.surabaya.go.id/api/3/action/organization_list');
            $organizationData = $organizationResponse->json();
    
            // Mengurutkan organisasi berdasarkan package_count dari terbesar ke terkecil
            usort($organizationData['result'], function($a, $b) {
                return $b['package_count'] - $a['package_count'];
            });
    
            // Mengambil informasi lima organisasi tertinggi
            $topOrganizations = [];
            foreach (array_slice($organizationData['result'], 0, 5) as $organization) {
                $orgResponse = Http::get("https://ckan.surabaya.go.id/api/3/action/organization_show?id={$organization['id']}");
                if ($orgResponse->successful()) {
                    $orgData = $orgResponse->json();
                    $topOrganizations[] = [
                        'title' => $orgData['result']['title'] ?? 'No Title',
                        'package_count' => $orgData['result']['package_count'] ?? 0,
                    ];
                } else {
                    throw new \Exception("Failed to fetch organization details from Surabaya Open Data API.");
                }
            }
    
            // Mendefinisikan variabel yang sesuai dengan setiap organisasi tertinggi
            $firstOrganization = isset($topOrganizations[0]) ? $topOrganizations[0] : null;
            $secondOrganization = isset($topOrganizations[1]) ? $topOrganizations[1] : null;
            $thirdOrganization = isset($topOrganizations[2]) ? $topOrganizations[2] : null;
            $fourthOrganization = isset($topOrganizations[3]) ? $topOrganizations[3] : null;
            $fifthOrganization = isset($topOrganizations[4]) ? $topOrganizations[4] : null;
    
            return view('organization', compact('firstOrganization', 'secondOrganization', 'thirdOrganization', 'fourthOrganization', 'fifthOrganization'));
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }
    
}
