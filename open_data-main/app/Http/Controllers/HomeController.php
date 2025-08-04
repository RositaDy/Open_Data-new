<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class HomeController extends Controller
{
    public function home()
    {
                // Ambil data kategori
                $categories = $this->getCategories();

                // Ambil data organisasi
                $organizations = $this->getOrganizations();
        try {
            $response = $response = Http::retry(3, 5000)->get('https://opendata.surabaya.go.id/api/3/action/package_list');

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
                        $detailResponse = Http::get('https://opendata.surabaya.go.id/api/3/action/package_show?id=' . $package);
                        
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
                    return view('org', compact('packageDetails', 'categories', 'organizations'));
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
    public function sidebar()
    {


        return view('org', compact());
    }

    private function getOrganizationList()
    {
        $response = Http::retry(3, 500)->get('https://opendata.surabaya.go.id/api/3/action/organization_list');
        
        if ($response->successful()) {
            return $response->json()['result'];
        }

        // Jika response gagal, kembalikan array kosong
        return [];
    }

    private function getOrganizationDetail($organizationId)
    {
        $response = Http::retry(3, 500)->get("http://opendata.surabaya.go.id/api/3/action/organization_show?id={$organizationId}");

        if ($response->successful()) {
            return $response->json()['result'];
        }

        // Jika response gagal, kembalikan null
        return null;
    }

    private function getOrganizations()
    {
        $organizationIds = $this->getOrganizationList();
        $organizationCounts = [];

        foreach ($organizationIds as $organizationId) {
            $organizationDetail = $this->getOrganizationDetail($organizationId);

            if ($organizationDetail) {
                $organizationTitle = $organizationDetail['title'];
                $packageCount = $organizationDetail['package_count'];

                $organizationCounts[$organizationTitle] = $packageCount;
            }
        }

        arsort($organizationCounts);
        return $organizationCounts;
    }

    private function getGroupList()
    {
        $groupListResponse = Http::retry(3, 500)->get('https://opendata.surabaya.go.id/api/3/action/group_list');
        
        if ($groupListResponse->successful()) {
            return $groupListResponse->json()['result'];
        }

        // Jika response gagal, kembalikan array kosong
        return [];
    }

    private function getGroupShow($groupId)
    {
        $groupDetailResponse = Http::retry(3, 500)->get("http://opendata.surabaya.go.id/api/3/action/group_show?id={$groupId}");

        if ($groupDetailResponse->successful()) {
            return $groupDetailResponse->json()['result'];
        }

        // Jika response gagal, kembalikan null
        return null;
    }

    private function getCategories()
    {
        $groupIds = $this->getGroupList();
        $categoryCounts = [];

        foreach ($groupIds as $groupId) {
            $group = $this->getGroupShow($groupId);

            if ($group) {
                $categoryTitle = $group['display_name'];
                $packageCount = $group['package_count'];

                // Gunakan display_name dan package_count dari response
                $categoryCounts[$categoryTitle] = $packageCount;
            }
        }

        arsort($categoryCounts);
        return $categoryCounts;
    }
}


