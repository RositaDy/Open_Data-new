<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Pagination\LengthAwarePaginator; // Mengimpor LengthAwarePaginator
use App\Models\group; // Mengimpor model group

class KategoriController extends Controller
{   
    public function index(Request $request)
    {
        function formatDateTime($timestamp) {
            if (!$timestamp) {
                return 'Data tidak ditemukan';
            }
            
            return date("Y-m-d H:i:s", strtotime($timestamp));
        }
        $pagination = [];
        $limit = 16; // Limit items per page
    
        // Retrieve group IDs from the API
        $response = Http::retry(3, 5000)->get('https://ckan.surabaya.go.id/api/3/action/group_list');
        $responseData = $response->json();
        $groupIds = $responseData['result'];
    
        // Retrieve details for each group and calculate package_count
        $data = [];
        foreach ($groupIds as $groupId) {
            // Retrieve group details for each group ID
            $groupDetailResponse = Http::retry(3, 5000)->get("https://ckan.surabaya.go.id/api/3/action/group_show?id=".$groupId);
            $groupDetails = $groupDetailResponse->json()['result'];
            $totalgroup = $groupDetails['package_count'];
            // if ($totalgroup > 0) {
            // Check if the group has packages
            if (isset($groupDetails['package_count'])) {
                $data[] = [
                    'title' => $groupDetails['title'],
                    'package_count' => $groupDetails['package_count'],
                    'name' => $groupDetails['name'],
                    'image_url' => $groupDetails['image_display_url'],
                ];
            }
        // }
    }
    
        // Pagination
        $page = $request->input('page', 1);
        $totalData = count($data);
        $totalPages = ceil($totalData / $limit);
        $pagination = range(1, $totalPages);
        $offset = ($page - 1) * $limit;
        $currentPageData = array_slice($data, $offset, $limit);

        $isSearching = false; 
        $searchQuery = '';
    
        // Send data to the view
        return view('fixed_code.kategori', [
            'groupDetails' => $currentPageData,
            'pagination' => $pagination,
            'currentPage' => $page,
            'isSearching' => $isSearching,
            'searchQuery' => $searchQuery,
        ]);
    }

    public function search(Request $request)
    {
        function formatDateTime($timestamp) {
            if (!$timestamp) {
                return 'Data tidak ditemukan';
            }
            
            return date("Y-m-d H:i:s", strtotime($timestamp));
        }
        // Pagination
        $pagination = [];
        $limit = 16; // Limit items per page
        $page = $request->input('page', 1);
        $offset = ($page - 1) * $limit;
        
        $keyword = $request->input('q'); // Ambil keyword pencarian dari permintaan
        $response = Http::retry(3, 5000)->get('https://ckan.surabaya.go.id/api/3/action/group_list');
        $groups = $response->json()['result'];
    
        $groupDetails = [];
        foreach ($groups as $group) {
            $groupDetailResponse = Http::retry(3, 5000)->get("https://ckan.surabaya.go.id/api/3/action/group_show?id={$group}");
            $groupDetail = $groupDetailResponse->json()['result']; // Use a different variable name here
            $totalgroup = $groupDetail['package_count'];
            if ($totalgroup > 0 && stripos($groupDetail['title'], $keyword) !== false) {
                $groupDetails[] = [
                    'id' => $groupDetail['id'],
                    'title' => $groupDetail['title'],
                    'package_count' => $groupDetail['package_count'],
                    'name' => $groupDetail['name'] ?? 'ID data tidak tersedia',
                    'image_url' => $groupDetail['image_display_url'],
                ];
            }
        }

        
        // Pagination
        $totalData = count($groupDetails);
        $totalPages = ceil($totalData / $limit);
        $pagination = range(1, $totalPages);
        $currentPageData = array_slice($groupDetails, $offset, $limit);
    
        // Menentukan apakah sedang dalam proses pencarian
        $isSearching = true; 
        $searchQuery = $keyword;
    
        // Return view with data
        return view('fixed_code.kategori', [
            'groupDetails' => $currentPageData,
            'pagination' => $pagination,
            'currentPage' => $page,
            'isSearching' => $isSearching,
            'searchQuery' => $searchQuery,
            'totalData' => $totalData
        ]);
    }
    
    public function detail(Request $request, $id)
{
    function formatDateTime($timestamp) {
        if (!$timestamp) {
            return 'Data tidak ditemukan';
        }
        
        return date("Y-m-d H:i:s", strtotime($timestamp));
    }
    $pagination = [];
    $page = $request->input('page', 1); // Default to page 1 if not specified
    $limit = 10; // Limit items per page
    $offset = ($page - 1) * $limit;

    try {
        $groupResponse = Http::retry(3, 5000)->get("https://ckan.surabaya.go.id/api/3/action/group_show?id={$id}");
        $group = $groupResponse->json()['result'];

        $totalgroup = $group['package_count'];
        $packagesResponse = Http::retry(3, 5000)->get("https://ckan.surabaya.go.id/api/3/action/package_search?q=groups:{$id}&start={$offset}&rows={$limit}");
        $packages = $packagesResponse->json()['result']['results'];

        $totalData = $totalgroup; // Total data available
        $totalPages = ceil($totalData / $limit); // Total pages

        // Ambil nomor halaman dari URL
        $currentPage = $request->query('page', 1);

        // Buat tombol-tombol pagination
        $pagination = range(1, $totalPages);

        $packagesData = [];
        foreach ($packages as $package) {
            $packagesData[] = [
                'id' => $package['name'] ?? 'ID data tidak tersedia',
                'title' => $package['title'] ?? 'Data tidak memiliki judul',
                'organization' => $package['organization']['title'] ?? 'Data tidak memiliki judul organisasi',
                'notes' => $package['notes'] ?? 'No Description',
                'package_count' => $package['package_count'] ?? 'No Package',
                'dateCreated' => $package['metadata_created'] = formatDateTime($package['metadata_created'] ?? null),
                'dateModified' => $package['metadata_modified'] = formatDateTime($package['metadata_modified'] ?? null),
            ];
        }

        $group['packages'] = $packagesData;

        return view('fixed_code.detail_kategori', compact('group', 'pagination', 'currentPage', 'totalData'));
    } catch (\Exception $e) {
        return $e->getMessage();
    }
}

}
