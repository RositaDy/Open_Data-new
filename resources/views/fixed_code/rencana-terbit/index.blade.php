@extends('layouts.app')

@section('custom-css')

<link rel="stylesheet" href="{{ asset('plugins/datatables-bootstrap/dataTables.bootstrap5.min.css') }}">

@endsection

@section('content')

<!-- start header -->
<section id="headerKategori" style="background-image: url({{ asset('assets/img/background-header.png')}}); background-size: cover; background-position: center center; height: 250px;">
    <div class="container pt-4 mt-md-0">
        <div class="row justify-content-around">
            <div class="col-12 col-md-6 align-self-center text-white">
                <h1 class="fw-bold text-center">Rencana Terbit</h1>
                <p class="py-3 text-center">
                    Daftar jadwal penerbitan Data Statistik Sektoral Kota Surabaya
                </p>
            </div>
        </div>
    </div>
</section>
<!-- end header -->


<div id="count">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-md-12 box-shadow radius-2 pt-4 py-3 justify-content-around bg-white" id="ayr-container">
                <div class="row">
                    <div class="col-md-6">
                        <div id="keterangan-tabel">
                            <h3><strong>Juni 2025</strong></h3>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex float-end">
                            <select class="form-control" name="list_bulan" id="list_bulan" style="margin-right: 15px; width: 150px;">
                                <option value="01">Januari</option>
                                <option value="02">Februari</option>
                                <option value="03">Maret</option>
                                <option value="04">April</option>
                                <option value="05">Mei</option>
                                <option value="06">Juni</option>
                                <option value="07">Juli</option>
                                <option value="08">Agustus</option>
                                <option value="09">September</option>
                                <option value="10">Oktober</option>
                                <option value="11">November</option>
                                <option value="12">Desember</option>
                            </select>
                            <select class="form-control" name="list_tahun" id="list_tahun" style="margin-right: 15px; width: 100px;">
                            @for($i = (int) date('Y'); $i >= 2024; $i--)
                            <option value="{{ $i }}">{{ $i }}</option>
                            @endfor
                            </select>
                            <button type="button" class="btn btn-primary" onclick="filter_act()">Filter</button>
                        </div>
                    </div>
                </div>
        
                <br>

                <table class="table table-bordered table-striped" id="ayr-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Data</th>
                            <th>Jenis Data</th>
                            <th>Periode</th>
                            <th>Tanggal Rilis</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection

@section('custom-js')

<script src="{{ asset('plugins/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('plugins/jquery-ui/jquery-ui.min.js') }}"></script>
<script src="{{ asset('plugins/datatables-bootstrap/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('plugins/datatables-bootstrap/dataTables.bootstrap5.min.js') }}"></script>

<script type="text/javascript">
    var table, bulan, tahun,id_opd = '-', tipe_iko = '-', nama_bulan = '';
    $(window).ready(function() {
        "use strict";

        $('#list_bulan').val("{{ date('m') }}");

        reload_table(id_opd, tipe_iko);
    });

    function filter_act() {
        $('#ayr-table').dataTable().fnClearTable();
        $('#ayr-table').dataTable().fnDestroy();
        reload_table(id_opd, tipe_iko);
    }

    function reload_table(id_opd='', tipe_iko='') {
        bulan = $('#list_bulan').val();
        tahun = $('#list_tahun').val();

        nama_bulan = $("#list_bulan :selected").text();

        $('#keterangan-tabel').html(`<h3><strong>`+nama_bulan + ` ` + tahun+`</strong></h3>`);

        table = $('#ayr-table').DataTable({
            processing: true,
            serverSide: true,
            ajax:   {
                        url: "{{ url('rencana-terbit') }}",
                        data: {
                            id_opd: id_opd,
                            tipe_iko: tipe_iko,
                            iko_bulan: bulan,
                            iko_tahun: tahun
                        }
                    },
            columns: [
                {data: 'DT_RowIndex', 'orderable': false, 'searchable': false },
                {data: 'nama_iko', name: 'nama_iko'},
                {data: 'tipe_iko', name: 'tipe_iko'},
                {data: 'periode', name: 'periode'},
                {data: 'tanggal_rilis', name: 'tanggal_rilis'},
                {data: 'status_rilis', name: 'status_rilis'}
            ],
            columnDefs: [
                { width: "7%", targets: 0 },
                { width: "35%", targets: 1 },
                { width: "15%", targets: 2 },
                { width: "15%", targets: 3 },
                { width: "15%", targets: 4 },
                { width: "13%", targets: 5 }
            ],
            order: [
                [1, 'ASC']
            ]
        });
    }
</script>

@endsection