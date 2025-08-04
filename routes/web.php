<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\CKANController;
use App\Http\Controllers\KumpulanDatasetController;
use App\Http\Controllers\OrganisasiController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LoginUserController;
use App\Http\Controllers\WilayahController;
use App\Http\Controllers\ValidasiController;
use App\Http\Controllers\ValidateController;
use App\Http\Controllers\VisitorCounterController;
use App\Http\Controllers\RencanaTerbitController;
use App\Http\Controllers\ResourceController;
use App\Http\Controllers\RiwayatUnduhController;
use App\Http\Controllers\StatistikSektoralController;
use App\Http\Controllers\TestController;
use App\Http\Controllers\MyCrontabController;
use App\Http\Controllers\MetadataController;
use App\Http\Controllers\RegulasiController;
use App\Http\Controllers\LainlainController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
// routes/web.php

Route::get('/get-package-list/{cityName}', [WilayahController::class, 'getPackageListByCity']);

Route::get('/form-select-wilayah', [WilayahController::class, 'formSelectWilayah'])->name('form.select.wilayah');
Route::post('/select-kabupaten', [WilayahController::class, 'selectKabupaten'])->name('select.kabupaten');

Route::get('/get-kota/{id_provinsi}', [KumpulanDatasetController::class, 'getKota']);
Route::get('/get-kota-by-nama-provinsi/{nama_provinsi}', [KumpulanDatasetController::class, 'getKotaByNamaProvinsi']);

// Fixed Route
Route::get('/', [BerandaController::class, 'beranda']);

Route::get('beranda', [BerandaController::class, 'beranda']);
// Route::get('/', [BerandaController::class, 'beranda']);

// Route::get('/', function () {
//     return redirect('/beranda');
// });
Route::get('/metadata', [MetadataController::class, 'index'])->name('metadata.index');
// Detail metadata masing-masing
Route::get('/metadata/kegiatan/{id}', [MetadataController::class, 'showKegiatan'])->name('metadata.kegiatan.show');
Route::get('/metadata/indikator/{id}', [MetadataController::class, 'showIndikator'])->name('metadata.indikator.show');
Route::get('/metadata/variabel/{id}', [MetadataController::class, 'showVariabel'])->name('metadata.variabel.show');

Route::get('/regulasi', function () {
    return view('regulasi.index');
});

Route::get('/buku-pedoman', function () {
    return view('buku_pedoman.index');
});

Route::prefix('front')->group(function () {
    Route::get('home', [App\Http\Controllers\Front\HomeController::class, 'index']);
});

Route::get('/tentang', function () {
    return view('fixed_code.tentang');
});

//Route Kumpulan Dataset dan Resource
Route::get('kumpulan_dataset', [KumpulanDatasetController::class, 'index'])->name('kumpulan_dataset');
Route::get('kumpulan_dataset/search', [KumpulanDatasetController::class, 'searchPackages'])->name('search.packages');
Route::get('kumpulan_dataset/{id_package}', [KumpulanDatasetController::class, 'detail_package']);
Route::get('detail-resource/{id_package}/{id_resource}', [ResourceController::class, 'detailResource'])->name('detail_resource');
// Route::get('detail-resource/{id_package}/{id_resource}', [KumpulanDatasetController::class, 'detailResource'])->name('detail_resource');
Route::get('detail-resource-map/{id_package}/{id_resource}', [ResourceController::class, 'detailResourceMap'])->name('detail_resource_map');
// Route::get('detail-resource-map/{id_package}/{id_resource}', [KumpulanDatasetController::class, 'detailResourceMap'])->name('detail_resource_map');
Route::get('detail-resource-grafik/{id_package}/{id_resource}', [ResourceController::class, 'detailResourceGraph'])->name('detail_resource_grafik');
Route::get('detail-resource-grafik-json/{id_package}/{id_resource}', [ResourceController::class, 'detailResourceGraphJson'])->name('detail_resource_grafik_json');
Route::post('download/resource', [KumpulanDatasetController::class, 'store'])->name('download.store');

// Route Organisasi
Route::get('organisasi', [OrganisasiController::class, 'index'])->name('organisasi.index');
Route::get('organisasi/tes', [OrganisasiController::class, 'tes'])->name('organisasi.tes');
Route::get('organisasi/search', [OrganisasiController::class, 'search'])->name('organisasi.search');
Route::get('organisasi/{id}', [OrganisasiController::class, 'detail'])->name('organisasi.detail');

// Route Kategori
Route::get('kategori', [KategoriController::class, 'index'])->name('kategori.index');
Route::get('kategori/search', [KategoriController::class, 'search'])->name('kategori.search');
Route::get('kategori/{id}', [KategoriController::class, 'detail'])->name('kategori.detail');

// Route Rencana Terbit
Route::get('rencana-terbit', [RencanaTerbitController::class, 'index'])->name('tes-rencana-terbit');

Route::get('metadata', [MetadataController::class, 'index'])->name('metadata.index');

Route::get('statistik-sektoral', [StatistikSektoralController::class, 'index'])->name('statistik-sektoral');
Route::get('statistik-sektoral/get-list-by-year/{tahun}', [StatistikSektoralController::class, 'getListByYear'])->name('statistik-sektoral');

Route::get('regulasi', [RegulasiController::class, 'index'])->name('regulasi.index');
Route::get('buku-pedoman', [LainlainController::class, 'index'])->name('lain-lain.buku-pedoman');

// Authentication Routes
Route::get('registration', [LoginUserController::class, 'registration'])->name('registration');
Route::get('registrationsuccess', [LoginUserController::class, 'registrationsuccess'])->name('registrationsuccess');
Route::post('insertdata', [LoginUserController::class, 'insertdata'])->name('insertdata');

Route::get('/login', [LoginUserController::class, 'login'])->name('login');
Route::post('/proseslogin', [LoginUserController::class, 'proseslogin'])->name('proseslogin');
Route::get('/loginfailed', [LoginUserController::class, 'loginfailed'])->name('loginfailed');
Route::get('/loginakses', [LoginUserController::class, 'loginakses'])->name('loginakses');
Route::get('/logout', [LoginUserController::class, 'logout'])->name('logout');
Route::get('/admin', function () {return view('dashboard');});

// Protected Routes
Route::middleware(['auth'])->group(function () {

    Route::prefix('admin')->group(function () {
        Route::get('dashboard', [App\Http\Controllers\Administrator\DashboardController::class, 'index']);

        Route::get('dashboard-opd', [App\Http\Controllers\Administrator\DashboardController::class, 'iko']);

        //IKO Statistik sektoral
        Route::get('data-iko-statistik-sektoral', [App\Http\Controllers\Administrator\IkoStatistikSektoralController::class, 'index']);
        Route::get('data-iko-statistik-sektoral/list-resource/{resourceId}', [App\Http\Controllers\Administrator\IkoStatistikSektoralController::class, 'getListResource']);
        Route::get('data-iko-statistik-sektoral/get-list-resource', [App\Http\Controllers\Administrator\IkoStatistikSektoralController::class, 'getListResourceAjax']);
        Route::get('get-iko-resource/{resourceId}', [App\Http\Controllers\Administrator\IkoStatistikSektoralController::class, 'getResource']);
        

        //IKO Rencana terbit
        Route::get('rencana-terbit-iko', [App\Http\Controllers\Administrator\RencanaTerbitController::class, 'index']);
        Route::get('rencana-terbit-iko/tambah/', [App\Http\Controllers\Administrator\RencanaTerbitController::class, 'getListResource']);
        Route::get('rencana-terbit-iko/edit/{id}', [App\Http\Controllers\Administrator\RencanaTerbitController::class, 'getListResource']);

        //Role Users
        Route::get('role-users', [App\Http\Controllers\Administrator\RoleUsersController::class, 'index']);
        Route::get('role-users/tambah', [App\Http\Controllers\Administrator\RoleUsersController::class, 'add']);
        
        //Users
        Route::get('users', [App\Http\Controllers\Administrator\UsersController::class, 'index']);
        Route::get('users/tambah', [App\Http\Controllers\Administrator\UsersController::class, 'add']);
        Route::post('users/create', [App\Http\Controllers\Administrator\UsersController::class, 'create']);
        
        Route::get('test-db', [App\Http\Controllers\Administrator\IkoStatistikSektoralController::class, 'testDB']);
    });

    Route::prefix('walidata')->group(function () {
        Route::get('dashboard', [App\Http\Controllers\Walidata\DashboardController::class, 'index']);

        Route::get('verifikasi-data', [App\Http\Controllers\Walidata\VerifikasiDatasetController::class, 'index']);
        Route::get('verifikasi-data/detail/{name}', [App\Http\Controllers\Walidata\VerifikasiDatasetController::class, 'detail']);
    });

    Route::prefix('produsen-data')->group(function () {
        Route::get('dashboard', [App\Http\Controllers\ProdusenData\DashboardController::class, 'index']);

        Route::get('validasi-data', [App\Http\Controllers\ProdusenData\ValidasiDatasetController::class, 'index']);
        Route::get('validasi-data/detail/{name}', [App\Http\Controllers\ProdusenData\ValidasiDatasetController::class, 'detail']);
        Route::get('validasi-data/detail/{name}/resource/{id}', [App\Http\Controllers\ProdusenData\ValidasiDatasetController::class, 'detailResource']);
    });

    //Jalur Dalam
    Route::prefix('jalur-dalam')->group(function () {
        Route::get('organisasi', [App\Http\Controllers\JalurDalam\OrganizationController::class, 'index']);
    });

    //Lia route
    Route::get('/dashboard', [DashboardController::class, 'getDashboard']);
    Route::get('/dashboard/query/data-city', [DashboardController::class, 'queryData']);
    Route::get('/dashboard/{resourceId}', [DashboardController::class, 'getDashboard']);

    Route::get('/validasi', [ValidasiController::class, 'index']);
    Route::get('/validasi/data', [ValidasiController::class, 'getData']);
    Route::get('/validasi/dataset/{id}', [ValidasiController::class, 'show']);
    Route::get('/validasi/resource/{id_package}/{id_resource}', [ValidasiController::class, 'detailResource']);

    Route::get('/riwayat-unduh', [RiwayatUnduhController::class, 'index']);
    Route::get('/riwayat-unduh/data', [RiwayatUnduhController::class, 'getData']);
    Route::get('/detail-riwayat-unduh/{id}', [RiwayatUnduhController::class, 'getById']);
    Route::post('/detail-riwayat-unduh', [RiwayatUnduhController::class, 'getDataDetail'])->name('detail-riwayat-unduh');
});

Route::get('validate', [ValidateController::class, 'index'])->name('validate.index');
Route::get('validate/search', [ValidateController::class, 'searchPackages'])->name('validate.search');
Route::get('/validate/data', [ValidateController::class, 'getData']);
Route::get('/validate/dataset/{id}', [ValidateController::class, 'show']);
Route::get('/validate/resource/{id_package}/{id_resource}', [ValidateController::class, 'detailResource']);

use App\Http\Controllers\PasswordResetController;
Route::get('password/reset/{token}', [PasswordResetController::class, 'showResetForm'])->name('password.reset');
Route::post('password/reset', [PasswordResetController::class, 'resetPassword'])->name('password.update');
Route::post('password/email', [PasswordResetController::class, 'sendResetToken'])->name('password.email');
Route::get('forgot-password', [PasswordResetController::class, 'showForgotForm'])->name('password.request');

Route::get('/wilayah', [WilayahController::class, 'simpanData']);
Route::get('/test', [TestController::class, 'testData']);

Route::post('/set-ip-address-client', [VisitorCounterController::class, 'addNewVisitor'])->name('set-ip-address-client');
Route::post('/is-client-online', [VisitorCounterController::class, 'heartbeatVisitor'])->name('is-client-online');
Route::get('/get-sum-visitors', [VisitorCounterController::class, 'getSumVisitors'])->name('get-sum-visitors');

Route::get('test-mac-add', [TestController::class, 'testMacAdd']);
Route::get('test-url', [TestController::class, 'testUrl']);
Route::get('test-insiden/{date}', [TestController::class, 'testInsiden']);
Route::get('test-db-connect', [TestController::class, 'tesDbConnect']);
Route::get('test-crontab', [MyCrontabController::class, 'testCrontab']);

// Route::post('test-add-new-package', [CKANController::class, 'add_new_package'])->name('test-add-new-package');
Route::get('test-add-new-package', [CKANController::class, 'add_new_package']);
