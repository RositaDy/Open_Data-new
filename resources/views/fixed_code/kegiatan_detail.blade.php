@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-uppercase m-0">Detail Metadata Statistik Kegiatan</h3>
        <div>
            <div class="btn-group">
                <button class="btn btn-success dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-download"></i> Ekspor Metadata
                </button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="#">Ekspor ke PDF</a></li>
                    <li><a class="dropdown-item" href="#">Ekspor ke Excel</a></li>
                </ul>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-3">
            <div class="list-group" id="list-tab" role="tablist">
                <a class="list-group-item list-group-item-action active" id="list-umum-list" data-bs-toggle="list" href="#list-umum" role="tab">Informasi Umum</a>
                <a class="list-group-item list-group-item-action" id="list-perencanaan-list" data-bs-toggle="list" href="#list-perencanaan" role="tab">Perencanaan</a>
                <a class="list-group-item list-group-item-action" id="list-desain-list" data-bs-toggle="list" href="#list-desain" role="tab">Desain</a>
                <a class="list-group-item list-group-item-action" id="list-pengumpulan-list" data-bs-toggle="list" href="#list-pengumpulan" role="tab">Pengumpulan Data</a>
                <a class="list-group-item list-group-item-action" id="list-disseminasi-list" data-bs-toggle="list" href="#list-disseminasi" role="tab">Pengolahan dan Diseminasi</a>
            </div>
        </div>

        <div class="col-md-9">
            <div class="tab-content" id="nav-tabContent" style="font-size: 14px;">
                {{-- Informasi Umum --}}
                <div class="tab-pane fade show active" id="list-umum" role="tabpanel">
                    <h5 class="fw-bold">Judul Kegiatan</h5>
                    <p>{{ $data->judul_kegiatan }}</p>

                    <h5 class="fw-bold">Tahun Kegiatan</h5>
                    <p>{{ $data->tahun }}</p>

                    <h5 class="fw-bold">Cara Pengumpulan Data</h5>
                    <p>{{ $data->cara_pengumpulan_data }}</p>

                    <h5 class="fw-bold">Sektor Kegiatan</h5>
                    <p>{{ $data->sektor_kegiatan }}</p>

                    <h5 class="fw-bold">Jenis Kegiatan Statistik</h5>
                    <p>{{ $data->jenis_statistik }}</p>

                    <h5 class="fw-bold">Identitas Rekomendasi</h5>
                    <p>{{ $data->identitas_rekomendasi }}</p>

                    <h5 class="mt-4 fw-bold text-uppercase">Penyelenggara</h5>
                    <h6 class="fw-bold">Instansi Penyelenggara</h6>
                    <p>{{ $data->instansi_penyelanggara }}</p>

                    <h6 class="fw-bold">Alamat Lengkap Instansi Penyelenggara</h6>
                    <p>{{ $data->alamat_penyelanggara }}</p>

                    <div class="row">
                        <div class="col-md-4 fw-bold">Telepon</div>
                        <div class="col-md-8">: {{ $data->telepon_penyelanggara }}</div>

                        <div class="col-md-4 fw-bold">Faksimile</div>
                        <div class="col-md-8">: {{ $data->faksimile_penyelanggara }}</div>

                        <div class="col-md-4 fw-bold">Email</div>
                        <div class="col-md-8">: {{ $data->email_penyelanggara }}</div>
                    </div>

                    <h5 class="mt-4 fw-bold text-uppercase">Penanggung Jawab</h5>
                    <h6 class="fw-bold">Unit Eselon Penanggung Jawab</h6>
                    <div class="row">
                        <div class="col-md-4">Eselon 1</div>
                        <div class="col-md-8">: {{ $data->eselon1 }}</div>

                        <div class="col-md-4">Eselon 2</div>
                        <div class="col-md-8">: {{ $data->eselon2 }}</div>
                    </div>

                    <h6 class="fw-bold mt-3">Penanggung Jawab Teknis</h6>
                    <div class="row">
                        <div class="col-md-4">Nama</div>
                        <div class="col-md-8">: {{ $data->nama_penanggung_jawab_teknis }}</div>

                        <div class="col-md-4">Jabatan</div>
                        <div class="col-md-8">: {{ $data->jabatan_penanggung_jawab_teknis }}</div>

                        <div class="col-md-4">Alamat</div>
                        <div class="col-md-8">: {{ $data->alamat_penanggung_jawab_teknis }}</div>

                        <div class="col-md-4">Telepon</div>
                        <div class="col-md-8">: {{ $data->telepon_penanggung_jawab_teknis }}</div>

                        <div class="col-md-4">Faksimile</div>
                        <div class="col-md-8">: {{ $data->faksimile_penanggung_jawab_teknis }}</div>

                        <div class="col-md-4">Email</div>
                        <div class="col-md-8">: {{ $data->email_penanggung_jawab_teknis }}</div>
                    </div>
                </div>

                {{-- Perencanaan --}}
                <div class="tab-pane fade" id="list-perencanaan" role="tabpanel">
                    <h5 class="fw-bold">Perencanaan dan Persiapan</h5>
                    <p><strong>Latar Belakang Kegiatan</strong><br>
                        Sebagaimana diamanatkan dalam UU Nomor 7 Tahun 2014... (isi lengkap sesuai permintaanmu sebelumnya).
                    </p>
                    <p><strong>Tujuan Kegiatan:</strong><br>
                        Menyediakan informasi yang akuran dan reliabel tentang harga komoditas barang pokok.
                    </p>
                    <p><strong>Rencana Jadwal Kegiatan:</strong><br>
                        <ul>
                            <li>Perencanaan: 2025-01-01 s.d. 2025-04-30</li>
                            <li>Desain: 2025-01-01 s.d. 2025-04-30</li>
                            <li>Pengumpulan Data: 2025-05-01 s.d. 2025-12-31</li>
                            <li>Pengolahan Data: 2025-05-01 s.d. 2025-12-31</li>
                            <li>Analisis: 2025-05-01 s.d. 2025-12-31</li>
                            <li>Diseminasi Hasil: 2025-05-01 s.d. 2025-12-31</li>
                            <li>Evaluasi: 2025-05-01 s.d. 2025-12-31</li>
                        </ul>
                    </p>
                    <p><strong>Variabel (Karakteristik) yang Dikumpulkan:</strong></p>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Nama Variabel</th>
                                <th>Konsep</th>
                                <th>Definisi</th>
                                <th>Referensi Waktu</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Harga Barang Pokok</td>
                                <td>Harga</td>
                                <td>Harga jual pedagang eceran yang dipilih sebagai responden</td>
                                <td>Harian (5 hari kerja dalam 1 minggu...)</td>
                            </tr>
                            <tr>
                                <td>Jenis Komoditi</td>
                                <td>Komoditi</td>
                                <td>Nama dan jenis komoditi sesuai dengan merk yang ada di Kabupaten Gunungkidul</td>
                                <td>Harian (5 hari kerja dalam 1 minggu...)</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                {{-- Tab lainnya --}}
                <div class="tab-pane fade" id="list-desain" role="tabpanel">
                    <p>Isi tab Desain</p>
                </div>
                <div class="tab-pane fade" id="list-pengumpulan" role="tabpanel">
                    <p>Isi tab Pengumpulan Data</p>
                </div>
                <div class="tab-pane fade" id="list-disseminasi" role="tabpanel">
                    <p>Isi tab Diseminasi</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection