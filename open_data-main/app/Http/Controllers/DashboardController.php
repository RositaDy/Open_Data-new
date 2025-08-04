<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\RiwayatUnduh;
use App\Models\Visitors;
use DB;

class DashboardController extends Controller
{
    // Fungsi untuk mendapatkan judul dari API berdasarkan 'name'
    private function getApiTitle($entity, $name)
    {
        $response = Http::get('https://opendata.surabaya.go.id/api/3/action/' . $entity . '_show?id=' . $name);
        if ($response->ok()) {
            $title = $response->json()['result']['title'];
            return $title;
        } else {
            return 'Unknown';
        }
    }
    public function getDashboard()
    {
        //get total Pengunjung
        $jumlah_pengunjung = Visitors::all()->count();

        // GET DATA LIST DATASET ORGANISASI DAN KATEGORI
        // Mengambil informasi organisasi
        $packageResponse = Http::get('https://opendata.surabaya.go.id/api/3/action/package_list');
        $packageData = $packageResponse->json();
        $packageCount = count($packageData['result']);
        // Mengambil informasi organisasi
        $organizationResponse = Http::get('https://opendata.surabaya.go.id/api/3/action/organization_list');
        $organizationData = $organizationResponse->json();
        $organizationCount = count($organizationData['result']);
        // Mengambil informasi group
        $groupResponse = Http::get('https://opendata.surabaya.go.id/api/3/action/group_list');
        $groupData = $groupResponse->json();
        $groupCount = count($groupData['result']);
        // END GET DATA LIST PACKAGE ORGANISASI DAN KATEGORI

        // GET DATA LIST DASHBOARD DATASET
        // Mendapatkan lima data terbanyak
        $packageDownloads = RiwayatUnduh::select('package_title')
        ->selectRaw('COUNT(*) as download_count')
        ->groupBy('package_title')
        ->orderByDesc('download_count')
        ->take(5)
        ->get();

        // Menghitung total unduhan lima terbanyak
        $totalTopDownloads = $packageDownloads->sum('download_count');

        // Mendapatkan daftar package_title lima terbanyak
        $topDownloadTitles = $packageDownloads->pluck('package_title');

        // Menghitung total unduhan untuk data "Lainnya"
        $otherDownloads = RiwayatUnduh::whereNotIn('package_title', $topDownloadTitles)
        ->count();

        // Menambahkan data "Lainnya" ke dalam array packageDownloads
        $otherRow = new \stdClass();
        $otherRow->package_title = 'Lainnya';
        $otherRow->download_count = $otherDownloads;
        $packageDownloads->push($otherRow);

        // Total unduhan = Total unduhan lima terbanyak + Total unduhan "Lainnya"
        $totalPackageDownloads = $totalTopDownloads + $otherDownloads;
        // END GET DATA LIST DASHBOARD DATASET

        // GET DATA LIST DASHBOARD KATEGORI
        // Mendapatkan data unduhan per group_id, namun tidak termasuk yang memiliki group_id null
        $groupDownloads = RiwayatUnduh::select('group_id', 'group_name', 'group_title')
                                ->selectRaw('COUNT(*) as download_count')
                                ->whereNotNull('group_id') // Menambahkan kondisi untuk memastikan group_id tidak null
                                ->groupBy('group_id', 'group_name', 'group_title')
                                ->orderBy('download_count', 'desc') 
                                ->get();
                                
        // Menghitung nilai maksimum download count dari groupDownloads
        $maxDownloadCount = $groupDownloads->isEmpty() ? 1 : $groupDownloads->max('download_count');
        // END GET DATA LIST DASHBOARD KATEGORI
        
        // GET DATA LIST DASHBOARD ORGANISASI
        // Mendapatkan data unduhan per organization_id
        $organizationDownloads = RiwayatUnduh::select('organization_title')
                                            ->selectRaw('COUNT(*) as download_count')
                                            ->groupBy('organization_title')
                                            ->orderByDesc('download_count')
                                            ->take(10) // Ambil 10 organisasi dengan unduhan tertinggi
                                            ->get();

        // Menghitung total unduhan organisasi selain 10 teratas
        $otherOrganizationDownloads = RiwayatUnduh::selectRaw('organization_title, COUNT(*) as download_count')
                                            ->whereNotIn('organization_title', $organizationDownloads->pluck('organization_title'))
                                            ->groupBy('organization_title')
                                            ->get()
                                            ->sum('download_count');

        // Menambahkan data "Lainnya" ke dalam array organizationDownloads
        $otherRowOrg = new \stdClass();
        $otherRowOrg->organization_name = 'Lainnya';
        $otherRowOrg->download_count = $otherOrganizationDownloads;
        $organizationDownloads->push($otherRowOrg);

        // Menghitung total unduhan keseluruhan
        $totalOrganizationDownloads = $organizationDownloads->sum('download_count');

        // Menghitung nilai maksimum download count dari groupDownloads
        $maxOrgDownloadCount = $organizationDownloads->isEmpty() ? 1 : $organizationDownloads->max('download_count');
        // END GET DATA LIST DASHBOARD ORGANISASI
    
        

        // Menginisialisasi counter
        $counter = 1;
        $percentageMale = 0;
        $percentageFemale = 0;

        // GET DATA LIST DASHBOARD JENIS KELAMIN
        // HITUNG GENDER
        // Mendapatkan data jenis kelamin dari database
        $genderData = RiwayatUnduh::select('jenis_kelamin')
        ->whereNotNull('jenis_kelamin')
        ->get();

        // Menghitung jumlah total laki-laki dan perempuan
        $totalMale = (int) $genderData->where('jenis_kelamin', 'Laki-laki')->count();
        $totalFemale = (int) $genderData->where('jenis_kelamin', 'Perempuan')->count();

        // Menghitung persentase laki-laki dan perempuan
        if ($totalMale != 0 && $genderData->count() != 0) {
            $percentageMale = ($totalMale / $genderData->count()) * 100;
        }
        if ($totalFemale != 0 && $genderData->count() != 0) {
            $percentageFemale = ($totalFemale / $genderData->count()) * 100;
        }
        
        // Menyiapkan data untuk pie chart
        $genderChartData = [
            [
                'name' => 'Laki-laki',
                'y' => $percentageMale,
            ],
            [
                'name' => 'Perempuan',
                'y' => $percentageFemale,
            ],
        ];
        // END GET DATA LIST DASHBOARD JENIS KELAMIN

        // GET DATA LIST DASHBOARD KEPERLUAN
        // Menghitung total unduhan per keperluan
        $keperluanDownloads = RiwayatUnduh::select('keperluan')
        ->selectRaw('COUNT(*) as total')
        ->groupBy('keperluan')
        ->get();

    // Menentukan warna untuk setiap keperluan
    $colors = [
        'Riset dan Penelitian' => '#E066FF',
        'Pengolahan Data' => '#D486FF',
        'Pengetahuan' => '#C9ADEE',
        'Pengembangan Aplikasi' => '#BDC9EB',
        'Evaluasi Kinerja' => '#B2E5E8',
        'Pengambilan Keputusan' => '#A6F1E5'
    ];

    // Inisialisasi untuk "Lainnya"
    $otherDownloadsCount = 0;

    // Pisahkan dan gabungkan kategori ke dalam "Lainnya"
    foreach ($keperluanDownloads as $key => $download) {
        if (!array_key_exists($download->keperluan, $colors)) {
            $otherDownloadsCount += $download->total;
            unset($keperluanDownloads[$key]);
        } else {
            $download->color = $colors[$download->keperluan];
        }

    // Tambahkan data "Lainnya" jika ada
    if ($otherDownloadsCount > 0) {
        $keperluanDownloads->push((object)[
            'keperluan' => 'Lainnya',
            'total' => $otherDownloadsCount,
            'color' => '#9BFDE2'
        ]);
    }
        // END GET DATA LIST DASHBOARD KEPERLUAN

        // GET DATA LIST DASHBOARD ASAL KOTA
        // Mengambil data asal kota dan jumlah unduhan paket dari masing-masing asal kota
        $asalKotaDownloads = RiwayatUnduh::select('asal_kota')
            ->selectRaw('COUNT(*) as download_count')
            ->groupBy('asal_kota')
            ->orderByDesc('download_count')
            ->take(10) // Ambil 10 kota teratas
            ->get();

        // Mengambil data unduhan dari masing-masing asal kota
        $asalKotaPackages = [];
        foreach ($asalKotaDownloads as $item) {
            $packages = RiwayatUnduh::where('asal_kota', $item->asal_kota)->pluck('package_title')->toArray();
            $asalKotaPackages[$item->asal_kota] = $packages;
        }

        // Menyiapkan data untuk chart
        $chartData = [];
        foreach ($asalKotaDownloads as $download) {
            $chartData[] = [
                'name' => $download->asal_kota,
                'y' => $download->download_count,
            ];
        }
        // END GET DATA LIST DASHBOARD ASAL KOTA

        return view('fixed_code.dashboard', compact(
            'jumlah_pengunjung',
            'packageDownloads', 
            'groupDownloads', 
            'organizationDownloads', 
            'maxOrgDownloadCount', 
            'totalOrganizationDownloads',
            'otherOrganizationDownloads',
            'maxDownloadCount', 
            'totalPackageDownloads', 
            'counter', 
            'packageCount', 
            'organizationCount', 
            'groupCount', 
            'genderChartData', 
            'keperluanDownloads', 
            'chartData', 
            'asalKotaDownloads', 
            'asalKotaPackages'
        ));
        return view('fixed_code.dashboard', compact('packageDownloads', 'groupDownloads', 'organizationDownloads', 'maxOrgDownloadCount', 'totalOrganizationDownloads',
        'otherOrganizationDownloads','maxDownloadCount', 'totalPackageDownloads', 'counter', 'packageCount', 
        'organizationCount', 'groupCount', 'genderChartData', 'keperluanDownloads', 'chartData', 'asalKotaDownloads', 'asalKotaPackages'));
    }
    }
    // Controller method untuk mendapatkan daftar package_title berdasarkan kota
public function getPackageListByCity($cityName)
{
    // Ambil daftar package_title dari database berdasarkan kota
    $packageList = RiwayatUnduh::where('asal_kota', $cityName)
        ->pluck('package_title')
        ->unique()
        ->toArray();

    // Mengembalikan daftar package_title dalam respons JSON
    return response()->json(['packageList' => $packageList]);
}

public function queryData(Request $request)
{
 // Retrieve the city name from the request
 $city = $request->input('city');

 // Query the database to get data for the specified city
 $cityData = RiwayatUnduh::select('package_title', DB::raw('count(*) as download_count'))
     ->where('asal_kota', $city)
     ->groupBy('package_title')
     ->get();

 return response()->json($cityData);
}

    // public function getDashboard()
    // {
    //     // Mendapatkan data unduhan per package_id
    //     $packageDownloads = RiwayatUnduh::select('package_id', 'package_name', 'package_title')
    //                         ->selectRaw('COUNT(*) as download_count')
    //                         ->groupBy('package_id', 'package_name', 'package_title')
    //                         ->get();

    //     // Mengubah package_id menjadi nama package menggunakan API
    //     // foreach ($packageDownloads as $download) {
    //     //     $download->package_name = $this->getApiTitle('package', $download->package_id);
    //     // }

    //     // Mendapatkan data unduhan per group_id
    //     $groupDownloads = RiwayatUnduh::select('group_id', 'group_name','group_title' )
    //                         ->selectRaw('COUNT(*) as download_count')
    //                         ->groupBy('group_id', 'group_name', 'group_title')
    //                         ->orderBy('download_count', 'desc') 
    //                         ->get();

    //     // Mengubah group_id menjadi nama group menggunakan API
    //     // foreach ($groupDownloads as $download) {
    //     //     $download->group_name = $this->getApiTitle('group', $download->group_id);
    //     // }

    //     // Mendapatkan data unduhan per organization_id
    //     $organizationDownloads = RiwayatUnduh::select('organization_id', 'organization_name', 'organization_title')
    //                                 ->selectRaw('COUNT(*) as download_count')
    //                                 ->groupBy('organization_id', 'organization_name', 'organization_title')
    //                                 ->orderBy('download_count', 'desc') 
    //                                 ->get();

    //     // Mengubah organization_id menjadi nama organization menggunakan API
    //     // foreach ($organizationDownloads as $download) {
    //     //     $download->organization_name = $this->getApiTitle('organization', $download->organization_id);
    //     // }
    //     $maxDownloadCount = $groupDownloads->isEmpty() ? 1 : $groupDownloads->max('download_count');

    //     return view('dashboard', compact('packageDownloads', 'groupDownloads', 'organizationDownloads','maxDownloadCount'));
    // }
}
