<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Http;
use App\Models\RiwayatUnduh;
use App\Models\Provinsi;
use App\Models\Kabupaten;
use App\Models\BatasKecamatan;
use PhpOffice\PhpSpreadsheet\IOFactory;

class ResourceController extends Controller
{
    public function showPackagesAndResources()
    {
        $client = new Client();

        // Permintaan untuk mendapatkan daftar paket (packages)
        $packageUrl = 'https://ckan.surabaya.go.id/api/3/action/package_list';
        $packageResponse = $client->get($packageUrl);
        $packages = json_decode($packageResponse->getBody(), true)['result'];

        // Loop melalui setiap paket untuk mendapatkan daftar resource ID di dalamnya
        $packageResources = [];
        foreach ($packages as $package) {
            $packageInfoUrl = 'https://ckan.surabaya.go.id/api/3/action/package_show?id=' . $package;
            $packageInfoResponse = $client->get($packageInfoUrl);
            $packageInfo = json_decode($packageInfoResponse->getBody(), true)['result'];

            // Ambil resource ID dari setiap paket
            $resources = [];
            foreach ($packageInfo['resources'] as $resource) {
                $resources[] = $resource['id'];
            }

            $packageResources[$package] = $resources;
        }

        // Mengembalikan view dengan data daftar paket dan resource yang terkandung di dalamnya
        return view('resource', compact('packageResources'));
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

    public function detailResourceGraph(Request $request, $id_package, $id_resource)
    {
        $list_resources = array();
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

                            $list_resources = $this->preview_in_graph($resource['id']);
                            
                            return view('fixed_code.detail_resource_graph', [
                                'provinsis' => $provinsis, 
                                'resourceDetails' => $resourceDetails, 
                                'list_resources' => $list_resources,
                                'columnNames' => $columnNames, 
                                'firstTenRows' => $firstTenRows]);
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

    public function detailResourceGraphJson(Request $request, $id_package, $id_resource)
    {
        $list_resources = array();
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
                            
                            return view('fixed_code.detail_resource_graph_json', [
                                'provinsis' => $provinsis, 
                                'resourceDetails' => $resourceDetails, 
                                'list_resources' => $list_resources,
                                'columnNames' => $columnNames, 
                                'firstTenRows' => $firstTenRows]);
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

    public function preview_in_graph($resource_id)
    {
        // header('Content-Type: application/json');
        $return_api = $data_api = $list_kolom = $default_x_axis = $default_y_axis = $series = array();
        try {
            $url    = 'https://ckan.surabaya.go.id/api/3/action/datastore_search'.'?resource_id='.$resource_id;
            $token  = 'f51f1c19-5aae-4b93-8820-22a13c039c3e';

            $headers = [
                'Content-Type'      => 'application/json',
                'Authorization'     => $token
            ];

            $client = new Client([
                'headers' => $headers,
                'verify' => false
            ]);
            
            $params = array(
                'query' => array(
                    'resource_id' => $resource_id,
                    'limit' => 1000
                )
            );

            $r = $client->request('GET', $url, $params);

            $response = $r->getBody()->getContents();

            $data_api = json_decode($response);

            if ($data_api->success) {
                $rows_data = $data_api->result->records;

                //get kolom
                $columns    = array_keys((array)$rows_data[0]);

                //kolom huruf kecil
                $list_kolom = array_map('strtolower', $columns);

                //memilih index kolom kecamatan sbg x axis
                $index_x_axis_value = array_search('kecamatan', $list_kolom);

                //memasukkan nilai dari kecamatan dan jadikan unique
                $list_value_kecamatan = array();
                $list_value_tahun = array();

                for ($i=0; $i < count($rows_data); $i++) {
                    $rows_data[$i] = json_decode(json_encode($rows_data[$i]), true);
                    array_push($list_value_kecamatan, $rows_data[$i]['kecamatan']);
                    array_push($list_value_tahun, $rows_data[$i]['tahun']);
                }

                $default_x_axis     = array_values(array_unique($list_value_kecamatan));

                // var_dump($default_x_axis);
                
                $list_unique_tahun  = array_values(array_unique($list_value_tahun));
                // var_dump($list_unique_tahun);
                
                $jumlah_data = 0;

                //get series untuk chart (tahun)
                for ($tahun_ind=0; $tahun_ind < count($list_unique_tahun); $tahun_ind++) { //loop tahun
                    $series[$list_unique_tahun[$tahun_ind]] = array();
                    for ($kec_ind=0; $kec_ind < count($default_x_axis); $kec_ind++) { //loop kecamatan
                        for ($j=0; $j < count($rows_data); $j++) { //loop all data
                            if ($list_unique_tahun[$tahun_ind] === $rows_data[$j]['tahun'] && $default_x_axis[$kec_ind] === $rows_data[$j]['kecamatan']) { //jika tahun dan kecamatan sama
                                array_push($series[$list_unique_tahun[$tahun_ind]],$rows_data[$j]['jumlah_posyandu']);
                            }
                        }
                    }
                }

                // var_dump($series);
            }

            $return_api = array(
                'default_x_axis' => $default_x_axis,
                'default_y_axis' => $series
            );
            
            return $return_api;
        } catch (\Throwable $th) {
            //throw $th;

            echo $th;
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
}
