<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\RiwayatUnduh;
use App\Models\Provinsi;
use App\Models\Kabupaten;
use App\Models\BatasKecamatan;
use PhpOffice\PhpSpreadsheet\IOFactory;

class KumpulanDatasetController extends Controller
{
    public function index2(Request $request)
    {
        $packageDetails = [];
        $pagination = [];
        try {
            $response = Http::retry(3, 5000)->get('https://ckan.surabaya.go.id/api/3/action/package_search');

            // $response = Http::retry(3, 5000)->get('https://ckan.surabaya.go.id/api/3/action/package_search?sort=metadata_modified%20desc');
    
            if ($response->successful()) {
                $data = $response->json();
                $limit = 10;

                // // Hitung jumlah halaman
                $totalData = count($data['result']['results']);

                // $totalPages = ceil($totalData/10);

                // $currentPage = $request->query('page', 1);
                // $offset = ($currentPage - 1) * $limit;
                // $pagination = range(1, $totalPages);

                // dd($data);

                echo '<br>total data = '.$totalData;
                // echo '<br>total halaman = '.$totalPages;
                // echo '<br>curr page = '.$currentPage;
                // echo '<br>limit = '.$limit;
                // echo '<br>offset = '.$offset;

                // return view('fixed_code.kumpulan_dataset', compact('packageDetails', 'pagination', 'currentPage','totalData'));
            } else {
                throw new \Exception("Failed to fetch package list from Surabaya Open Data API.");
            }
        } catch (\Exception $e) {
            return $e->getMessage();
        }
    }
    
    public function index(Request $request)
    {
        $pagination = [];
        $page = $request->input('page', 1); // Default to page 1 if not specified
        $myPage = $request->query('page', 1); // Default to page 1 if not specified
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

            // $response = Http::retry(3, 5000)->get('https://ckan.surabaya.go.id/api/3/action/package_search?sort=metadata_modified%20desc');
    
            if ($response->successful()) {
                $data = $response->json();
                // dd($data);

                // Hitung jumlah halaman
                $totalData = count($data['result']);
// 
                // $totalData = $data['result']['count'];

                $perPage = 10;
                $totalPages = ceil($totalData / $perPage);
    
                // Ambil nomor halaman dari URL
                $currentPage = $request->query('page', 1);
    
                // Buat tombol-tombol pagination
                $pagination = range(1, $totalPages);
    
                if (isset($data['result']) && is_array($data['result'])) {
                // if (isset($data['result']) && is_array($data['result']['results'])) {
                    $packages = $data['result'];
                    // $packages = $data['result']['results'];

                    // dd($packages);

                    $topPackages = array_slice($packages, $offset, $limit);
                    $packageDetails = [];
    
                    foreach ($topPackages as $package) {
                        // echo $package['id'];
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
                                        'nama organisasi' => $detailData['result']['organization']['title'] ?? 'No Description',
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

                    return view('fixed_code.kumpulan_dataset', compact('packageDetails', 'pagination', 'currentPage','totalData', 'isSearching', 'searchQuery', 'myPage'));
                } 
                else {
                    throw new \Exception("Invalid response from Surabaya Open Data API.");
                } 

                // echo $totalData;
            } else {
                throw new \Exception("Failed to fetch package list from Surabaya Open Data API.");
            }
        } catch (\Exception $e) {
            return $e->getMessage();
        }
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
        $limit = 12; // Limit items per page
        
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
                    'dateCreated' => $orgDetails['metadata_created'] = formatDateTime($orgDetails['metadata_created'] ?? null),
                    'dateModified' => $orgDetails['metadata_modified'] = formatDateTime($orgDetails['metadata_modified'] ?? null),
                    'id' => $orgDetails['id'],
                    'title' => $orgDetails['title'],
                    'package_count' => $orgDetails['package_count'],
                    'name' => $orgDetails['name'] ?? 'ID data tidak tersedia',
                ];
            }
        }
    
        // Mengurutkan data berdasarkan 'package_count' dari yang terbesar ke yang terkecil
        usort($organizationDetails, function ($item1, $item2) {
            return $item2['package_count'] - $item1['package_count'];
        });
        
        // Pagination
        $page = $request->input('page', 1);
        $totalData = count($organizationDetails);
        $totalPages = ceil($totalData / $limit);
        $pagination = range(1, $totalPages);
        $offset = ($page - 1) * $limit;
        $currentPageData = array_slice($organizationDetails, $offset, $limit);
    
        // Menentukan apakah sedang dalam proses pencarian
        $isSearching = true; 
        $searchQuery = $keyword;
    
        // Return view with data
        return view('search_kumpulan_dataset', [
            'organizationDetails' => $organizationDetails,
            'pagination' => $pagination,
            'currentPage' => $page,
            'isSearching' => $isSearching,
            'searchQuery' => $searchQuery,
            'totalData' => $totalData,
            'dateCreated' => $dateCreated,
            'dateModified' => $dateModified,
        ]);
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

        public function detail_package(Request $request, $id_package)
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
                    $packageDetails = [
                        'title' => $data['result']['title'] ?? 'Data tidak memiliki judul',
                        'description' => $data['result']['notes'] ?? 'No description',
                        'id' => $data['result']['name'] ?? 'Data tidak memiliki ID',
                        'dateCreated' => $data['result']['metadata_created'] = formatDateTime($data['result']['metadata_created'] ?? null),
                        'dateModified' => $data['result']['metadata_modified'] = formatDateTime($data['result']['metadata_modified'] ?? null),
                        'organization' => $data['result']['organization']['title']?? 'Data tidak nama organsisasi',
                        'orgDescription' => $data['result']['organization']['description']?? 'No description',
                        'num_resources' => $data['result']['num_resources'] ?? 0,
                        'resources' => [],
                        'metadatas' => $data['result']['extras']
                    ];

                    foreach ($data['result']['resources'] as $resource) {
                        $packageDetails['resources'][] = [
                            'id' => $resource['id'] ?? 'ID Resource Tidak Tersedia',
                            'name' => $resource['name'] ?? 'Judul Resource Tidak Tersedia',
                            'url' => $resource['url'] ?? 'URL Resource Tidak Ditemuakn',
                            'description' => $resource['description'] ?? 'No description',
                            'size' => $resource['size'] ?? 'Ukuran Resource Tidak Diketahui',
                            'format' => $resource['format'] ?? 'Format Resource Tidak Diketahui',
                        ];
                    }

                    return view('fixed_code.detail_dataset', ['packageDetails' => $packageDetails]);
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

    public function detailResource(Request $request, $id_package, $id_resource)
{
    $provinsis = Provinsi::orderBy('nama_provinsi')->get();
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
                        
                        return view('fixed_code.detail_resource', ['provinsis' => $provinsis, 'resourceDetails' => $resourceDetails, 'columnNames' => $columnNames, 'firstTenRows' => $firstTenRows]);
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
        return $e->getMessage();
    }
}

public function detailResourceMap(Request $request, $id_package, $id_resource)
{
    $provinsis = Provinsi::orderBy('nama_provinsi')->get();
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

                        $response_resource = Http::retry(3, 5000)->get("https://ckan.surabaya.go.id/api/3/action/datastore_search?resource_id=".$id_resource);
                        $data_resource = '';
                        if ($response_resource->successful()) {
                            $data_resource = $response_resource->json();
                        }

                        $batas_kecamatans = BatasKecamatan::select('gid','nama_kecamatan','kode','geometry')->get();
                        
                        //get key of array from first data
                        $keys_array = array_keys($data_resource['result']['records'][0]);

                        //resources list
                        $resources_list = $data_resource['result']['records'];
                        
                        return view('fixed_code.detail_resource_map', [
                            'provinsis' => $provinsis, 
                            'resourceDetails' => $resourceDetails, 
                            'columnNames' => $columnNames, 
                            'firstTenRows' => $firstTenRows, 
                            'detail_resources' => $response_resource,
                            'keys_arrays' => $keys_array,
                            'resources_lists' => $resources_list
                            // 'batas_kecamatans' => $batas_kecamatans
                        ]);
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
        return $e->getMessage();
    }
}

public function getFirstTenRows($url)
{
    
    $url = str_replace("opendata.surabaya","ckan.surabaya",$url);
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
        if (file_exists($reader->load($url))) {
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
    $url = str_replace("opendata.surabaya","ckan.surabaya",$url);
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

// public function getFirstTenRows($url)
// {
//     // Determine file type based on URL
//     $extension = pathinfo(parse_url($url, PHP_URL_PATH), PATHINFO_EXTENSION);
    
//     // Check if the file is CSV or XLSX
//     if ($extension === 'csv') {
//         $fileContents = file_get_contents($url);
//         $rows = explode("\n", $fileContents);
//         $columnNames = str_getcsv(array_shift($rows)); // Get column names
//         $rows = array_slice($rows, 0, 10); // Get first 10 rows
//         // Convert CSV rows into an array
//         $data = array_map('str_getcsv', $rows);
//     } elseif ($extension === 'xlsx') {
//         $reader = IOFactory::createReader('Xlsx');
//         $spreadsheet = $reader->load($url);
//         $worksheet = $spreadsheet->getActiveSheet();
//         $columnNames = [];
//         $rows = [];
//         $i = 0;
//         foreach ($worksheet->getRowIterator() as $row) {
//             $cellIterator = $row->getCellIterator();
//             $cellIterator->setIterateOnlyExistingCells(false);
//             $rowData = [];
//             foreach ($cellIterator as $cell) {
//                 if ($i === 0) {
//                     $columnNames[] = $cell->getValue(); // Get column names from first row
//                 } else {
//                     $rowData[] = $cell->getValue();
//                 }
//             }
//             if ($i !== 0) {
//                 $rows[] = $rowData;
//             }
//             $i++;
//             if ($i >= 11) break; // Get first 10 rows
//         }
//     } else {
//         // Unsupported file type
//         return ['columnNames' => [], 'data' => []];
//     }
    
//     return ['columnNames' => $columnNames, 'data' => $data];
// }

    public function getKotaByNamaProvinsi($nama_provinsi)
    {
        $id_provinsi = Provinsi::where('nama_provinsi', $nama_provinsi)->first()->id_provinsi;
        $kotas = Kabupaten::where('id_provinsi', $id_provinsi)->orderBy('nama_kabupaten')->get();
        // return response()->json($kotas);
        return $kotas;
    }

    public function store(Request $request)
{
    try {
        // Validasi data
        $validatedData = $request->validate([
            'nama' => 'required|string|max:255',
            'jenis_kelamin' => 'required|string|max:255',
            'pekerjaan' => 'required|string|max:255',
            'email' => 'required|string|max:255',
            'resourceUrl' => 'required|url',
            'asal_provinsi' => 'required|string|max:255',
            'asal_kota' => 'required|string|max:255',
            'resource_id'=>'required|string|max:255',
            'package_id'=> 'nullable|string|max:255',
            'package_name'=> 'nullable|string|max:255',
            'package_title'=> 'nullable|string|max:255',
            'group_id'=> 'nullable|string|max:255',
            'group_name'=> 'nullable|string|max:255',
            'group_title'=> 'nullable|string|max:255',
            'organization_id'=> 'nullable|string|max:255',
            'organization_name'=> 'nullable|string|max:255',
            'organization_title'=> 'nullable|string|max:255',
            'keperluanHidden' => 'required|string',
            'kepuasan' => 'required|string',
            'alasan_kepuasan' => 'nullable|string',
        ]);

        // Simpan data ke database
        $dataUnduhan = new RiwayatUnduh();
        $dataUnduhan->nama = $request->nama;
        $dataUnduhan->jenis_kelamin = $request->jenis_kelamin;
        $dataUnduhan->pekerjaan = $request->pekerjaan;
        $dataUnduhan->email = $request->email;
        $dataUnduhan->keperluan = $request->keperluanHidden;
        $dataUnduhan->resource_id = $request->resource_id;
        $dataUnduhan->resource_url = $request->resourceUrl;
        $dataUnduhan->package_id = $request->package_id;
        $dataUnduhan->package_name = $request->package_name;
        $dataUnduhan->package_title = $request->package_title;
        $dataUnduhan->group_id = $request->group_id ?? null;
        $dataUnduhan->group_name = $request->group_name;
        $dataUnduhan->group_title = $request->group_title;
        $dataUnduhan->organization_id = $request->organization_id;
        $dataUnduhan->organization_name = $request->organization_name;
        $dataUnduhan->organization_title = $request->organization_title;
        $dataUnduhan->asal_kota = $request->asal_kota;
        $dataUnduhan->asal_provinsi = $request->asal_provinsi;
        $dataUnduhan->kepuasan = $request->kepuasan;
        $dataUnduhan->alasan_kepuasan = $request->alasan_kepuasan;
        $dataUnduhan->save();

        // return redirect()->back()->with('success', 'Data berhasil disimpan.');

        // $msg = array(
        //     'msg' => 'success',
        //     'my_method' => 'direct'
        // );

        // return response()->json($msg);

    } catch (\Exception $e) {
        // Tangkap dan cetak pesan kesalahan
        dd($e->getMessage());
    }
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
                'nama organisasi' => $package['organization']['title'] ?? 'No Description'
            ];
        }
        // Tambahkan variabel untuk menandakan mode pencarian dan query yang digunakan
        $isSearching = true; // Anda dalam mode pencarian
        $searchQuery = $query; // Query pencarian yang digunakan
    } else {
        return "Failed to fetch data";
    }
        return view('fixed_code.kumpulan_dataset', compact('packageDetails', 'pagination', 'currentPage', 'totalData', 'isSearching', 'searchQuery'));
    } else {
        return "Failed to fetch data";
    }
}

    
    }    