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

<div class="container py-3">
    <h4 class="fw-bold text-uppercase text-center mb-4">Detail Metadata Statistik Indikator</h4>

    <div class="table-responsive">
        <table class="table table-bordered table-striped table-sm mx-auto" style="width: 85%;" >
            <tbody class="align-middle" >
                <tr >
                    <th style="width: 30%;">Nama Indikator</th>
                    <td>{{ $data->nama_indikator ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Definisi</th>
                    <td>{{ $data->definisi ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Interpretasi</th>
                    <td>{{ $data->referensi_pemilihan ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Metode Perhitungan</th>
                    <td>{{ $data->metode_perhitungan?? '-' }}</td>
                </tr>
                <tr>
                    <th>Rumus</th>
                    <td>{{ $data->rumus?? '-' }}</td>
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
                    <th>Apakah Indikator Komposit</th>
                    <td>{{ $data->apakah_indikator_komposit ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Level Estimasi</th>
                    <td>{{ $data->level_estimasi ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Apakah indikator dapat diakses umum</th>
                    <td>{{ $data->apakah_indikator_bisa_diakses_umum === 'true' ? 'Ya' : 'Tidak' }}</td>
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
@endsection+