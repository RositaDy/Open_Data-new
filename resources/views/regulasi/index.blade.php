@extends('layouts.app')

@section('content')
<div class="container my-5">
    <h4 class="fw-bold mb-4">Regulasi Satu Data Kota Surabaya:</h4>
    <div class="list-group">
        <a href="{{ asset('pdf\regulasi\perpres nomor 39 tahun 2019.pdf') }}" target="_blank" class="list-group-item list-group-item-action">
            Peraturan Presiden (Perpres) Nomor 39 Tahun 2019
        </a>
        <a href="{{ asset('pdf\regulasi\pergub nomor 81 tahun 2020.pdf') }}" target="_blank" class="list-group-item list-group-item-action">
            Peraturan Gubernur Jawa Timur Nomor 81 Tahun 2020
        </a>
        <a href="{{ asset('pdf\regulasi\perwali nomor 126 tahun 2021.pdf') }}" target="_blank" class="list-group-item list-group-item-action">
            Peraturan Walikota Surabaya Nomor 126 Tahun 2021
        </a>
        <a href="{{ asset('pdf\regulasi\sk no 186 tahun 2022.pdf') }}" target="_blank" class="list-group-item list-group-item-action">
            Keputusan Walikota Surabaya Nomor 186 Tahun 2022
        </a>
        <a href="{{ asset('pdf\regulasi\sk no 206 tahun 2022.pdf') }}" target="_blank" class="list-group-item list-group-item-action">
            Keputusan Walikota Surabaya Nomor 206 Tahun 2022
        </a>
        <a href="{{ asset('pdf\regulasi\permendagri nomor 5 tahun 2024.pdf') }}" target="_blank" class="list-group-item list-group-item-action">
            Peraturan Kementerian Dalam Negeri Nomor 5 Tahun 2024
        </a>
    </div>
</div>
@endsection
