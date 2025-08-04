@extends('layouts.app')

@section('content')
<style>
    table tr {
        height: 35px;
    }
    table th {
        font-weight: 600 !important; 
        font-size: 0.9rem;            
    }

    table td {
        font-weight: 400;            
        font-size: 0.9rem;           
    }

    h4 {
        font-weight: 600;            
    }
</style>

<div class="container py-4">
    <h4 class="fw-bold text-uppercase text-center mb-4">Detail Metadata Statistik Variabel</h4>

    <div class="table-responsive">
        <table class="table table-bordered table-striped table-sm mx-auto" style="width: 85%;">
            <tbody class="align-middle">
                <tr>
                    <th style="width: 30%;">Nama Variabel</th>
                    <td>{{ $data->nama_variabel ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Alias</th>
                    <td>{{ $data->alias ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Definisi</th>
                    <td>{{ $data->definisi ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Referensi Waktu</th>
                    <td>{{ $data->referensi_waktu ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Ukuran</th>
                    <td>{{ $data->ukuran ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Satuan</th>
                    <td>{{ $data->satuan ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Tipe Data</th>
                    <td>{{ $data->tipe_data ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Kalimat Pertanyaan</th>
                    <td>{{ $data->kalimat_pertanyaan ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Apakah variabel dapat diakses umum</th>
                    <td>{{ $data->apakah_variabel_bisa_diakses_umum === 'true' ? 'Ya' : 'Tidak' }}</td>
                </tr>
                <tr>
                    <th>Produsen Data</th>
                    <td>{{ $data->produsen_data_name ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Kegiatan Statistik</th>
                    <td>
                        @if ($data->judul_kegiatan && $data->kegiatan_id)
                            <a href="{{ route('metadata.kegiatan.show', $data->kegiatan_id) }}">
                                {{ $data->judul_kegiatan }}
                            </a>
                        @else
                            -
                        @endif
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection