<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\RiwayatUnduh;
use App\Models\Provinsi;
use App\Models\Kabupaten;
use PhpOffice\PhpSpreadsheet\IOFactory;

class ValidateController extends Controller
{
    public function index(Request $request)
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
            $response = Http::retry(3, 5000)->get('https://ckan.surabaya.go.id/api/3/action/package_list');
    
            if ($response->successful()) {
                $data = $response->json();
                // Hitung jumlah halaman
                $totalData = count($data['result']);
                $perPage = 10;
                $totalPages = ceil($totalData / $perPage);
    
                // Ambil nomor halaman dari URL
                $currentPage = $request->query('page', 1);
    
                // Buat tombol-tombol pagination
                $pagination = range(1, $totalPages);
    
                if (isset($data['result']) && is_array($data['result'])) {
                    $packages = $data['result'];
                    $topPackages = array_slice($packages, $offset, $limit);
                    $packageDetails = [];
    
                    foreach ($topPackages as $package) {
                        $detailResponse = Http::get('https://ckan.surabaya.go.id/api/3/action/package_show?id=' . $package);
                                            
                        if ($detailResponse->successful()) {
                            $detailData = $detailResponse->json();
                            
                            if (isset($detailData['result']) && is_array($detailData['result'])) {
                                $packageId = $detailData['result']['name'] ?? 'ID data tidak ditemukan';
                                
                                // Memastikan paket hanya dimasukkan satu kali
                                if (!isset($packageDetails[$packageId])) {
                                    // Masukkan detail paket ke dalam array $packageDetails
                                    $packageDetails[$packageId] = [
                                        'dateCreated' => $detailData['result']['metadata_created'] = formatDateTime($detailData['result']['metadata_created'] ?? null),
                                        'dateModified' => $detailData['result']['metadata_modified'] = formatDateTime($detailData['result']['metadata_modified'] ?? null),
                                        'id' => $packageId,
                                        'title' => $detailData['result']['title'] ?? 'Data tidak memiliki judul',
                                        'notes' => $detailData['result']['notes'] ?? 'No Description',
                                        'nama organisasi' => $detailData['result']['organization']['title'] ?? 'No Organization',
                                        'nama kategori' => $detailData['result']['groups'][0]['title'] ?? 'No Category',
                                        'resources' => [], // Inisialisasi array resources
                                    ];
                                }
                    
                                // Ambil semua sumber daya (resources) untuk setiap paket
                                $resources = $detailData['result']['resources'] ?? [];
                    
                                // Masukkan semua sumber daya kae dalam packageDetails
                                foreach ($resources as $resource) {
                                    // Tambahkan sumber daya ke detail paket
                                    $packageDetails[$packageId]['resources'][] = $resource;
                                }
                            }
                        }
                    }
                    $isSearching = false; // Tidak dalam mode pencarian
                    $searchQuery = ''; // Tidak ada query pencarian
                    return view('validasi', compact('packageDetails', 'pagination', 'currentPage','totalData', 'isSearching', 'searchQuery'));
                } 
                else {
                    throw new \Exception("Invalid response from Surabaya Open Data API.");
                }
            } else {
                throw new \Exception("Failed to fetch package list from Surabaya Open Data API.");
            }
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }
    
    public function totalItems()
    {
        $perPage = 10;
        $packages = Package::paginate($perPage);
        return response()->json([
            'packageDetails' => $packages->items(),
            'totalItems' => $packages->total(),
        ]);
    }

public function searchPackages(Request $request)
{
    $pagination = [];
    $limit = 10; 
    $query = $request->input('q', ''); // Get the search query from request
    $page = $request->input('page', 1); // Initialize currentPage
    $offset = ($page - 1) * $limit; // The total limit of the page
    function formatDateTime($timestamp) {
        if (!$timestamp) {
            return 'Data tidak ditemukan';
        }
        
        return date("Y-m-d H:i:s", strtotime($timestamp));
    }
    // Assume $response is fetched successfully from the API
    $responses = Http::retry(3, 5000)->get("https://ckan.surabaya.go.id/api/3/action/package_search?q=title:$query&fl=total");

    if ($responses->successful()) {
        $datas = $responses->json();
        $totalData = $datas['result']['count'] ?? 0; // Count the total of the data
        $response = Http::retry(3, 5000)->get("https://ckan.surabaya.go.id/api/3/action/package_search?q=title:$query&start=0&rows=$totalData");
        if ($response->successful()) {
        $data = $response->json();
        $packages = $data['result']['results'] ?? []; // Assign retrieved data to $packages
        $totalPages = ceil($totalData / $limit);

        $currentPage = $request->query('page', 1);

        $pagination = range(1, $totalPages);

        $currentPageItems = array_slice($packages, $offset, $limit); // Use $packages here

        $packageDetails = [];
        foreach ($currentPageItems as $package) {
            // Transform $package to your packageDetails format
            $packageDetails[] = [
                'dateCreated' => $package['metadata_created'] = formatDateTime($package['metadata_created'] ?? null),
                'dateModified' => $package['metadata_modified'] = formatDateTime($package['metadata_modified'] ?? null),
                'id' => $package['name'] ?? 'ID data tidak ditemukan',
                'title' => $package['title'] ?? 'Data tidak memiliki judul',
                'notes' => $package['notes'] ?? 'No Description',
                'nama organisasi' => $package['organization']['title'] ?? 'No Organization',
                'nama kategori' => $package['groups'][0]['title'] ?? 'No Category',
            ];
        }
        // Tambahkan variabel untuk menandakan mode pencarian dan query yang digunakan
        $isSearching = true; // Anda dalam mode pencarian
        $searchQuery = $query; // Query pencarian yang digunakan
    } else {
        return "Failed to fetch data";
    }
        return view('validasi', compact('packageDetails', 'pagination', 'currentPage', 'totalData', 'isSearching', 'searchQuery'));
    } else {
        return "Failed to fetch data";
    }
}

    }    