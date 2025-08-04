@extends('administrator.layouts.app')

@section('datatables-css')
<link href="{{ asset('bo/plugins/dataTables/css/jquery.dataTables.min.css') }}" rel="stylesheet" type="text/css">
<link href="{{ asset('bo/plugins/dataTables/css/dataTables.bootstrap.css') }}" rel="stylesheet" type="text/css">    
@endsection

@section('content')

<div class="panel widget">
    <div class="panel-heading vd_bg-green">
        <h3 class="panel-title"> <span class="menu-icon"> <i class="fa fa-bar-chart-o"></i> </span> Data IKO Statistik Sektoral </h3>
    </div>
    <div class="panel-body">
        <div class="row">
            <div class="col-md-1 text-right">
                <h5 style="margin-top: 7px;"><strong>Nama OPD</strong></h5>
            </div>
            <div class="col-md-5 controls">
                <select class="form-control" id="iko-list-opd">
                    <option value="-">Semua</option>
                    @foreach($iko_opds as $iko_opd)
                    
                    <option value="{{ $iko_opd->id_opd }}">{{ $iko_opd->nama_opd }}</option>

                    @endforeach
                </select>
            </div>
            <div class="col-md-1 text-right">
                <h5 style="margin-top: 7px;"><strong>Bulan</strong></h5>
            </div>
            <div class="col-md-2 controls">
                <select class="form-control" id="iko-bulan">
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
            </div>
            <div class="col-md-1 text-right">
                <h5 style="margin-top: 7px;"><strong>Tahun</strong></h5>
            </div>
            <div class="col-md-2 controls">
                <select class="form-control" id="iko-tahun">
                @for ($i = (int) date('Y'); $i >= 2025; $i--)
                    <option value="{{ $i }}">{{ $i }}</option>
                @endfor
                </select>
            </div>
        </div>
        <div class="row">
            <div class="col-md-1 text-right">
                <h5 style="margin-top: 7px;"><strong>Jenis IKO</strong></h5>
            </div>
            <div class="col-md-2 controls">
                <select class="form-control" id="iko-list-tipe">
                    <option value="-">Semua</option>
                    <option value="Bulanan">Bulanan</option>
                    <option value="Tahunan">Tahunan</option>
                    <option value="Triwulan">Triwulan</option>
                </select>
            </div>
        </div>
        <br/>
        <div class="table-responsive">
            <table class="table table-striped table-hover table-bordered" id="IkoTable" >
                <thead class="vd_bg-grey vd_white">
                    <tr>
                        <th>No</th>
                        <th>Nama Data</th>
                        <th>OPD</th>
                        <th>Jenis IKO</th>
                        <th>Periode</th>
                        <th>Tanggal Rilis</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>

                </tbody>
            </table>
        </div>
        
    </div>
</div>

@endsection

@section('datatables-js')
<script type="text/javascript" src="{{ asset('bo/plugins/dataTables/jquery.dataTables.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('bo/plugins/dataTables/dataTables.bootstrap.js') }}"></script>
@endsection

@section('custom-js')
<script type="text/javascript">
    var table, current_opd, current_tipe_iko, current_month, current_year;
    
    $(window).load(function() {
        "use strict";

        $('#iko-bulan').val("{{ date('m') }}");
        
        reload_table();

        $('#iko-list-opd').on('change', function (event) {
            $('#IkoTable').DataTable().clear();
            $('#IkoTable').DataTable().destroy();
            reload_table();
        });

        $('#iko-list-tipe').on('change', function (event) {
            $('#IkoTable').DataTable().clear();
            $('#IkoTable').DataTable().destroy();
            reload_table();
        });

        $('#iko-bulan').on('change', function (event) {
            $('#IkoTable').DataTable().clear();
            $('#IkoTable').DataTable().destroy();
            reload_table();
        });

        $('#iko-tahun').on('change', function (event) {
            $('#IkoTable').DataTable().clear();
            $('#IkoTable').DataTable().destroy();
            reload_table();
        });
        
    });

    function reload_table() {
        current_opd         = $('#iko-list-opd').val();
        current_tipe_iko    = $('#iko-list-tipe').val();
        current_month       = $('#iko-bulan').val();
        current_year        = $('#iko-tahun').val();

        table = $('#IkoTable').DataTable({
            processing: true,
            serverSide: true,
            ajax:   {
                        url: "{{ url('admin/rencana-terbit-iko') }}",
                        data: {
                            id_opd: current_opd,
                            tipe_iko: current_tipe_iko,
                            iko_bulan: current_month,
                            iko_tahun: current_year
                        }
                    },
            columns: [
                {data: 'DT_RowIndex', 'orderable': false, 'searchable': false },
                {data: 'nama_opd', name: 'nama_opd'},
                {data: 'nama_iko', name: 'nama_iko'},
                {data: 'tipe_iko', name: 'tipe_iko'},
                {data: 'tipe_iko', name: 'tipe_iko'},
                {data: 'tahun', name: 'tahun'},
                {data: 'status_rilis', name: 'status_rilis'},
                {data: 'action', name: 'action', orderable: false, searchable: false},
            ],
            columnDefs: [
                { width: "5%", targets: 0 },
                { width: "25%", targets: 1 },
                { width: "20%", targets: 2 },
                { width: "8%", targets: 3 },
                { width: "8%", targets: 4 },
                { width: "8%", targets: 5 },
                { width: "6%", targets: 6 },
                { width: "10%", targets: 7 }
            ],
            fixedColumns: true,
            order: [
                [6, 'DESC']
            ]
        });
    }
</script>
@endsection