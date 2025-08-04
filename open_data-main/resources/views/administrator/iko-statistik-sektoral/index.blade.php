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
                                            <div class="col-md-1">
                                                <h5 style="margin-top: 7px;"><strong>Nama OPD</strong></h5>
                                            </div>
                                            <div class="col-md-4 controls">
                                                <select class="form-control" id="iko-list-opd">
                                                    <option value="-">Semua</option>
                                                    @foreach($iko_opds as $iko_opd)
                                                    
                                                    <option value="{{ $iko_opd->id_opd }}">{{ $iko_opd->nama_opd }}</option>

                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md-1"></div>
                                            <div class="col-md-1">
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
                                        <table class="table table-striped table-hover table-bordered" id="IkoTable" >
                                            <thead class="vd_bg-grey vd_white">
                                                <tr>
                                                    <th width="5%">No</th>
                                                    <th width="30%">Nama OPD</th>
                                                    <th width="30%">IKO Statistik Sektoral</th>
                                                    <th width="10%">Jenis IKO</th>
                                                    <th width="5%">Tahun</th>
                                                    <th width="5%">Link Upload</th>
                                                    <th width="5%">Jumlah Resource</th>
                                                    <th width="10%">Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody>

                                            </tbody>
                                        </table>
                                    </div>
                                </div>

@endsection

@section('datatables-js')
<script type="text/javascript" src="{{ asset('bo/plugins/dataTables/jquery.dataTables.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('bo/plugins/dataTables/dataTables.bootstrap.js') }}"></script>
@endsection

@section('custom-js')
<script type="text/javascript">
    $(window).load(function() {
        "use strict";
        
        var table, current_opd, current_tipe_iko;
        reload_table('-','-');

        $('#iko-list-opd').on('change', function (event) {
            current_opd = $('#iko-list-opd').val();
            current_tipe_iko = $('#iko-list-tipe').val();
            
            $('#IkoTable').DataTable().clear();
            $('#IkoTable').DataTable().destroy();
            reload_table(current_opd, current_tipe_iko);
        });

        $('#iko-list-tipe').on('change', function (event) {
            current_opd = $('#iko-list-opd').val();
            current_tipe_iko = $('#iko-list-tipe').val();
            
            $('#IkoTable').DataTable().clear();
            $('#IkoTable').DataTable().destroy();
            reload_table(current_opd, current_tipe_iko);
        });
        
    });

    function reload_table(id_opd, tipe_iko) {
        table = $('#IkoTable').DataTable({
            processing: true,
            serverSide: true,
            ajax:   {
                        url: "{{ url('admin/data-iko-statistik-sektoral') }}",
                        data: {
                            id_opd: id_opd,
                            tipe_iko: tipe_iko
                        }
                    },
            columns: [
                {data: 'DT_RowIndex', 'orderable': false, 'searchable': false },
                {data: 'nama_opd', name: 'nama_opd'},
                {data: 'nama_iko', name: 'nama_iko'},
                {data: 'tipe_iko', name: 'tipe_iko'},
                {data: 'tahun', name: 'tahun'},
                {data: 'link_upload', name: 'link_upload'},
                {data: 'jumlah_resourc', name: 'jumlah_resourc'},
                {data: 'action', name: 'action', orderable: false, searchable: false},
            ],
            order: [
                [6, 'DESC']
            ]
        });
    }
</script>
@endsection