<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Pagination\LengthAwarePaginator; // Mengimpor LengthAwarePaginator
use App\Models\Organization; // Mengimpor model Organization

class OrganisasiController extends Controller
{   
    public function index(Request $request)
    {
        $pagination = [];
        $limit = 12; // Limit items per page
    
        // Retrieve organization IDs from the API
        $response = Http::retry(3, 5000)->get('https://ckan.surabaya.go.id/api/3/action/organization_list');
        $responseData = $response->json();
        $organizationIds = $responseData['result'];
    
        // Retrieve details for each organization and calculate package_count
        $data = [];
        foreach ($organizationIds as $organizationId) {
            // Retrieve organization details for each organization ID
            $orgDetailResponse = Http::retry(3, 5000)->get("https://ckan.surabaya.go.id/api/3/action/organization_show?id=".$organizationId);
            $orgDetails = $orgDetailResponse->json()['result'];
            $totalOrg = $orgDetails['package_count'];
            // if ($totalOrg > 0) {
            // Check if the organization has packages
            if (isset($orgDetails['package_count'])) {
                $data[] = [
                    'title' => $orgDetails['title'],
                    'package_count' => $orgDetails['package_count'],
                    'name' => $orgDetails['name'],
                    'image_display_url' => $orgDetails['image_display_url']
                ];
            // }
        }
    }
    
        // Sort data based on 'package_count' from largest to smallest
        usort($data, function ($item1, $item2) {
            return $item2['package_count'] - $item1['package_count'];
        });
    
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
        return view('fixed_code.organisasi', [
            'organizationDetails' => $currentPageData,
            'pagination' => $pagination,
            'currentPage' => $page,
            'isSearching' => $isSearching,
            'searchQuery' => $searchQuery,
        ]);
    }
    public function tes(Request $request)
    {
        $pagination = [];
        $limit = 12; // Limit items per page
    
        // Retrieve organization IDs from the API
        $response = Http::retry(3, 5000)->get('https://ckan.surabaya.go.id/api/3/action/organization_list');
        $responseData = $response->json();
        $organizationIds = $responseData['result'];
    
        // Retrieve details for each organization and calculate package_count
        $data = [];
        foreach ($organizationIds as $organizationId) {
            // Retrieve organization details for each organization ID
            $orgDetailResponse = Http::retry(3, 5000)->get("https://ckan.surabaya.go.id/api/3/action/organization_show?id=".$organizationId);
            $orgDetails = $orgDetailResponse->json()['result'];
            $totalOrg = $orgDetails['package_count'];
            // if ($totalOrg > 0) {
            // Check if the organization has packages
            if (isset($orgDetails['package_count'])) {
                $data[] = [
                    'title' => $orgDetails['title'],
                    'package_count' => $orgDetails['package_count'],
                    'name' => $orgDetails['name']
                ];
            // }
        }
    }
    
        // Sort data based on 'package_count' from largest to smallest
        usort($data, function ($item1, $item2) {
            return $item2['package_count'] - $item1['package_count'];
        });
    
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
        return view('fixed_code.organisasi2', [
            'organizationDetails' => $currentPageData,
            'pagination' => $pagination,
            'currentPage' => $page,
            'isSearching' => $isSearching,
            'searchQuery' => $searchQuery,
        ]);
    }
    public function search(Request $request)
    {
        // Pagination
        $pagination = [];
        $limit = 12; // Limit items per page
        $page = $request->input('page', 1);
        $offset = ($page - 1) * $limit;
        
        $keyword = $request->input('q'); // Ambil keyword pencarian dari permintaan
        $response = Http::retry(3, 5000)->get('https://ckan.surabaya.go.id/api/3/action/organization_list');
        $organizations = $response->json()['result'];
    
        $organizationDetails = [];
        foreach ($organizations as $organization) {
            $orgDetailResponse = Http::retry(3, 5000)->get("https://ckan.surabaya.go.id/api/3/action/organization_show?id={$organization}");
            $orgDetails = $orgDetailResponse->json()['result'];
            $totalOrg = $orgDetails['package_count'];
            if ($totalOrg > 0 && stripos($orgDetails['title'], $keyword) !== false) {
                $organizationDetails[] = [
                    'id' => $orgDetails['id'],
                    'title' => $orgDetails['title'],
                    'package_count' => $orgDetails['package_count'],
                    'name' => $orgDetails['name'] ?? 'ID data tidak tersedia',
                    'image_display_url' => $orgDetails['image_display_url']
                ];
            }
        }
    
        // Mengurutkan data berdasarkan 'package_count' dari yang terbesar ke yang terkecil
        usort($organizationDetails, function ($item1, $item2) {
            return $item2['package_count'] - $item1['package_count'];
        });
        
        // Pagination
        $totalData = count($organizationDetails);
        $totalPages = ceil($totalData / $limit);
        $pagination = range(1, $totalPages);
        $currentPageData = array_slice($organizationDetails, $offset, $limit);
    
        // Menentukan apakah sedang dalam proses pencarian
        $isSearching = true; 
        $searchQuery = $keyword;
    
        // Return view with data
        return view('fixed_code.organisasi', [
            'organizationDetails' => $currentPageData,
            'pagination' => $pagination,
            'currentPage' => $page,
            'isSearching' => $isSearching,
            'searchQuery' => $searchQuery,
            'totalData' => $totalData
        ]);
    }
    
    public function detail(Request $request, $id)
{
    $pagination = [];
    $page = $request->input('page', 1); // Default to page 1 if not specified
    $limit = 10; // Limit items per page
    $offset = ($page - 1) * $limit;
    function formatDateTime($timestamp) {
        if (!$timestamp) {
            return 'Data tidak ditemukan';
        }
        
        return date("Y-m-d H:i:s", strtotime($timestamp));
    }

    try {
        $organizationResponse = Http::retry(3, 5000)->get("https://ckan.surabaya.go.id/api/3/action/organization_show?id={$id}");
        $organization = $organizationResponse->json()['result'];

        $totalorganization = $organization['package_count'];
        $packagesResponse = Http::retry(3, 5000)->get("https://ckan.surabaya.go.id/api/3/action/package_search?q=organization:{$id}&start={$offset}&rows={$limit}");
        $packages = $packagesResponse->json()['result']['results'];

        $totalData = $totalorganization; // Total data available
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

        $organization['packages'] = $packagesData;

        return view('fixed_code.detail_organisasi', compact('organization', 'pagination', 'currentPage', 'totalData'));
    } catch (\Exception $e) {
        return $e->getMessage();
    }
}
}
