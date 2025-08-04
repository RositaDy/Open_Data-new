<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ValidateController extends Controller
{
    private const API_BASE_URL = 'https://ckan.surabaya.go.id/api/3/action/';
    private const ITEMS_PER_PAGE = 10;

    private function formatDateTime($timestamp)
    {
        return $timestamp ? date("Y-m-d H:i:s", strtotime($timestamp)) : 'Data tidak ditemukan';
    }

    private function fetchCategories()
    {
        $categories = [];
        $categoryResponse = Http::retry(3, 5000)->get(self::API_BASE_URL . 'group_list');
        if ($categoryResponse->successful()) {
            $categoryIds = $categoryResponse->json()['result'];
            foreach ($categoryIds as $categoryId) {
                $detailResponse = Http::retry(3, 5000)->get(self::API_BASE_URL . 'group_show?id=' . $categoryId);
                if ($detailResponse->successful()) {
                    $detailData = $detailResponse->json()['result'];
                    $categories[] = [
                        'name' => $detailData['name'],
                        'title' => $detailData['title']
                    ];
                }
            }
        }
        return $categories;
    }

    private function fetchOrganizations()
    {
        $organizations = [];
        $organizationResponse = Http::retry(3, 5000)->get(self::API_BASE_URL . 'organization_list');
        if ($organizationResponse->successful()) {
            $organizationIds = $organizationResponse->json()['result'];
            foreach ($organizationIds as $organizationId) {
                $detailResponse = Http::retry(3, 5000)->get(self::API_BASE_URL . 'organization_show?id=' . $organizationId);
                if ($detailResponse->successful()) {
                    $detailData = $detailResponse->json()['result'];
                    $organizations[] = [
                        'name' => $detailData['name'],
                        'title' => $detailData['title']
                    ];
                }
            }
        }
        return $organizations;
    }

    public function index(Request $request)
    {
        $pagination = [];
        $page = $request->input('page', 1); // Default to page 1 if not specified
        $limit = 10; // Limit items per page
        $offset = ($page - 1) * $limit;

        $packageDetails = [];

        $categories = $this->fetchCategories();
        $organizations = $this->fetchOrganizations();

        try {
            $response = Http::retry(3, 5000)->get(self::API_BASE_URL . 'package_list');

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
                $packages = $data['result'];
                $topPackages = array_slice($packages, $offset, $limit);

                foreach ($topPackages as $package) {
                    $detailResponse = Http::get(self::API_BASE_URL . 'package_show?id=' . $package);

                    if ($detailResponse->successful()) {
                        $detailData = $detailResponse->json()['result'];
                        $packageId = $detailData['name'] ?? 'ID data tidak ditemukan';

                        $packageDetails[$packageId] = [
                            'dateCreated' => $this->formatDateTime($detailData['metadata_created'] ?? null),
                            'dateModified' => $this->formatDateTime($detailData['metadata_modified'] ?? null),
                            'id' => $packageId,
                            'title' => $detailData['title'] ?? 'Data tidak memiliki judul',
                            'notes' => $detailData['notes'] ?? 'No Description',
                            'nama organisasi' => $detailData['organization']['title'] ?? 'No Organization',
                            'nama kategori' => $detailData['groups'][0]['title'] ?? 'No Category',
                            'resources' => $detailData['resources'] ?? []
                        ];
                    }
                }

                $isSearching = false;
                $searchQuery = '';

                return view('validasi', compact('packageDetails', 'currentPage','pagination', 'page', 'totalData', 'isSearching', 'searchQuery', 'categories', 'organizations'));
            } else {
                throw new \Exception("Failed to fetch package list from Surabaya Open Data API.");
            }
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function searchPackages(Request $request)
    {
        $query = $request->input('q', '');
        $category = $request->input('category', '');
        $organization = $request->input('organization', '');
        $pagination = [];
        $limit = 10; 
        $page = $request->input('page', 1); // Initialize currentPage
        $offset = ($page - 1) * $limit; // The total limit of the page
        $packageDetails = [];
        $categories = $this->fetchCategories();
        $organizations = $this->fetchOrganizations();

        try {
            $searchParams = [];
            if ($query) {
                $searchParams[] = "title:$query";
            }
            if ($category) {
                $searchParams[] = "groups:$category";
            }
            if ($organization) {
                $searchParams[] = "organization:$organization";
            }
            $searchString = implode(' AND ', $searchParams);

            $searchResponse = Http::retry(3, 5000)->get(self::API_BASE_URL . "package_search?q=$searchString");

            if ($searchResponse->successful()) {
                $searchDatas = $searchResponse->json();
                $totalData = $searchDatas['result']['count'] ?? 0; 
                $searchResponses = Http::retry(3, 5000)->get(self::API_BASE_URL . "package_search?q=$searchString&rows=$totalData");
                $searchData = $searchResponses->json();
                $packages = $searchData['result']['results'] ?? [];
                $totalPages = ceil($totalData / $limit);
                $currentPage = $request->query('page', 1);
                $pagination = range(1, $totalPages);
                $currentPageItems = array_slice($packages, $offset, $limit); // Use $packages here
        

                foreach ($currentPageItems as $package) {
                    $packageDetails[] = [
                        'dateCreated' => $this->formatDateTime($package['metadata_created'] ?? null),
                        'dateModified' => $this->formatDateTime($package['metadata_modified'] ?? null),
                        'id' => $package['name'] ?? 'ID data tidak ditemukan',
                        'title' => $package['title'] ?? 'Data tidak memiliki judul',
                        'notes' => $package['notes'] ?? 'No Description',
                        'nama organisasi' => $package['organization']['title'] ?? 'No Organization',
                        'nama kategori' => $package['groups'][0]['title'] ?? 'No Category'
                    ];
                }

                $isSearching = true;
                $searchQuery = $query;

                return view('validasi', compact('packageDetails', 'pagination', 'currentPage', 'totalData', 'isSearching', 'searchQuery', 'categories', 'organizations'));
            } else {
                throw new \Exception("Failed to fetch data from Surabaya Open Data API.");
            }
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    public function getData(Request $request)
    {
        $page = $request->input('start', 0);
        $limit = $request->input('length', 20); 
     $offset = floor($page / $limit) * $limit;
     $draw = $request->input('draw', 1); 
    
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
    
                if (isset($data['result']) && is_array($data['result'])) {
                    $packages = $data['result'];
                    $totalRecords = count($packages);
                    // Slice the packages array based on pagination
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
                                        'organisasi' => $detailData['result']['organization']['title'] ?? 'No Description',
                                        'resources' => [], // Inisialisasi array resources,
                                        'kategori' => $detailData['result']['groups'][0]['title'] ?? 'No Category',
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
    
                    $packageDetails = array_values($packageDetails);
    
                    return response()->json([
                        'draw' => $draw,
                        'recordsTotal' => $totalRecords,
                        'recordsFiltered' => $totalRecords,
                        'data' => $packageDetails,
                    ]);
                } 
                else {
                    throw new \Exception("Invalid response from Surabaya Open Data API.");
                }
            } else {
                throw new \Exception("Failed to fetch package list from Surabaya Open Data API.");
            }
        } catch (Exception $e) {
            return $e->getMessage();
        }
    }
    
    
        public function show($id)
        {
            function formatDateTime($timestamp) {
                if (!$timestamp) {
                    return 'Data tidak ditemukan';
                }
                
                return date("Y-m-d H:i:s", strtotime($timestamp));
            }
            $detailResponse = Http::get('https://ckan.surabaya.go.id/api/3/action/package_show?id=' . $id);
            $detailData = $detailResponse->json();
    
                        // Masukkan detail paket ke dalam array $packageDetails
                        $packageDetails = [
                            'dateCreated' => $detailData['result']['metadata_created'] = formatDateTime($detailData['result']['metadata_created'] ?? null),
                            'dateModified' => $detailData['result']['metadata_modified'] = formatDateTime($detailData['result']['metadata_modified'] ?? null),
                            'id' => $id,
                            'title' => $detailResponse['result']['title'] ?? 'Data tidak memiliki judul',
                            'notes' => $detailResponse['result']['notes'] ?? 'No Description',
                            'organisasi' => $detailResponse['result']['organization']['title'] ?? 'No Description',
                            'resources' => [], // Inisialisasi array resources,
                            'kategori' => $detailResponse['result']['groups'][0]['title'] ?? 'No Category',
                        ];
                foreach ($detailData['result']['resources'] as $resource) {
                    $packageDetails['resources'][] = [
                        'id' => $resource['id'] ?? 'ID Resource Tidak Tersedia',
                        'name' => $resource['name'] ?? 'Judul Resource Tidak Tersedia',
                        'url' => $resource['url'] ?? 'URL Resource Tidak Ditemukan',
                        'description' => $resource['description'] ?? 'No description',
                        'size' => $resource['size'] ?? 'Ukuran Resource Tidak Diketahui',
                    ];
                }
                
           
            return response()->json($packageDetails);
        }
    
        public function detailResource(Request $request, $id_package, $id_resource)
    {
        try {
            $response = Http::retry(3, 5000)->get("https://ckan.surabaya.go.id/api/3/action/package_show?id={$id_package}");
            function formatDateTime($timestamp) {
                if (!$timestamp) {
                    return 'Data tidak ditemukan';
                }
                
                return date("Y-m-d H:i:s", strtotime($timestamp));
            }
            if ($response->successful()) {
                $data = $response->json();
                if (isset($data['result']) && is_array($data['result']['resources'])) {
                    foreach ($data['result']['resources'] as $resource) {
                        if ($resource['id'] == $id_resource) {
                            $resourceDetails = [
                                'name' => $resource['name'] ?? 'Judul Resource Tidak Tersedia',
                                'size' => $resource['size'] ?? 'Ukuran Resource Tidak Diketahui',
                                'id' => $resource['id'] ?? 'ID tidak ada',
                                'url' => $resource['url'] ?? 'URL Resource Tidak Ditemukan',
                                'created' => $resource['created'] = formatDateTime($resource['created'] ?? null),
                                'last_modified' =>$resource['last_modified'] = formatDateTime($resource['last_modified'] ?? null),
                                'organization' => $data['result']['organization']['title']?? 'Data tidak nama organsisasi',
                                'description' => $resource['description'] ?? 'No description',
                                'package_id' => $resource['package_id'] ?? null,///package ID yang asli
                                'package_name' => $id_package ?? null, //package name yang fungsinya sebagai package ID
                                'package_title' => $data['result']['title'] ?? null,///package judul dataset
                                'group_id' => $data['result']['groups'][0]['id'] ?? null,
                                'group_name' => $data['result']['groups'][0]['name'] ?? null,   
                                'group_title' => $data['result']['groups'][0]['title'] ?? null,                          
                                'organization_id' => $data['result']['organization']['id'] ?? null, 
                                'organization_name' => $data['result']['organization']['name'] ?? null, 
                                'organization_title' => $data['result']['organization']['title'] ?? null, 
                                'format' => $resource['format'] ?? 'Format tidak diketahui',
                                'satuan' => null // Default value for 'satuan'
                            ];
                            // Cari nilai 'Satuan' dalam array 'extras' dan tambahkan ke dalam $resourceDetails
                            if (isset($data['result']['extras']) && is_array($data['result']['extras'])) {
                                foreach ($data['result']['extras'] as $extra) {
                                    if ($extra['key'] === 'Satuan') {
                                        $resourceDetails['satuan'] = $extra['value'];
                                        break; // Keluar dari loop setelah menemukan nilai 'Satuan'
                                    }
                                }
                            }
                            $resourceData = $this->getFirstTenRows($resourceDetails['url']);
                            $columnNames = $resourceData['columnNames'];
                            $firstTenRows = $resourceData['data'];
    
                            // Tambahkan columnNames dan firstTenRows ke dalam $resourceDetails
                            $resourceDetails['columnNames'] = $columnNames;
                            $resourceDetails['firstTenRows'] = $firstTenRows;
    
                            return response()->json($resourceDetails);
                        }
                    }
    
                    throw new \Exception("Resource dengan ID yang diberikan tidak ditemukan.");
                } else {
                    throw new \Exception("Invalid response from Surabaya Open Data API.");
                }
            } else {
                throw new \Exception("Failed to fetch package details from Surabaya Open Data API.");
            }
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    
    
    public function getFirstTenRows($url)
    {
        // Determine file type based on URL
        $extension = pathinfo(parse_url($url, PHP_URL_PATH), PATHINFO_EXTENSION);
        
        // Check if the file is CSV or XLSX
        if ($extension === 'csv') {
            // Detect delimiter
            $delimiter = $this->detectDelimiter($url);
    
            // Read file contents
            $fileContents = file_get_contents($url);
            
            // Explode rows based on delimiter
            $rows = explode("\n", $fileContents);
            
            // Initialize column names and data array
            $columnNames = str_getcsv(array_shift($rows), $delimiter);
            $data = [];
    
            // Convert CSV rows into an array
            foreach ($rows as $row) {
                $data[] = str_getcsv($row, $delimiter);
            }
        } elseif ($extension === 'xlsx') {
            $reader = IOFactory::createReader('Xlsx');
            $spreadsheet = $reader->load($url);
            $worksheet = $spreadsheet->getActiveSheet();
            $columnNames = [];
            $rows = [];
            $i = 0;
            foreach ($worksheet->getRowIterator() as $row) {
                $cellIterator = $row->getCellIterator();
                $cellIterator->setIterateOnlyExistingCells(false);
                $rowData = [];
                foreach ($cellIterator as $cell) {
                    if ($i === 0) {
                        $columnNames[] = $cell->getValue(); // Get column names from first row
                    } else {
                        $rowData[] = $cell->getValue();
                    }
                }
                if ($i !== 0) {
                    $rows[] = $rowData;
                }
                $i++;
                if ($i >= 11) break; // Get first 10 rows
            }
        } else {
            // Unsupported file type
            return ['columnNames' => [], 'data' => []];
        }
        
        return ['columnNames' => $columnNames, 'data' => $data];
    }
    
    private function detectDelimiter($url)
    {
        // Read the first few lines of the file
        $handle = fopen($url, "r");
        $firstFewLines = [];
        for ($i = 0; $i < 5; $i++) {
            $line = fgets($handle);
            $firstFewLines[] = $line;
        }
        fclose($handle);
    
        // Count occurrences of common delimiters
        $delimiters = [',', ';', '\t'];
        $delimiterCounts = [];
        foreach ($delimiters as $delimiter) {
            $delimiterCounts[$delimiter] = 0;
            foreach ($firstFewLines as $line) {
                $delimiterCounts[$delimiter] += substr_count($line, $delimiter);
            }
        }
    
        // Choose the delimiter with the highest count
        $highestCount = 0;
        $detectedDelimiter = ',';
        foreach ($delimiterCounts as $delimiter => $count) {
            if ($count > $highestCount) {
                $highestCount = $count;
                $detectedDelimiter = $delimiter;
            }
        }
    
        return $detectedDelimiter;
    }
    
}
