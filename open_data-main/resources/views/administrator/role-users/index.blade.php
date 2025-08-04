@extends('administrator.layouts.app')

@section('datatables-css')
<link href="{{ asset('bo/plugins/dataTables/css/jquery.dataTables.min.css') }}" rel="stylesheet" type="text/css">
<link href="{{ asset('bo/plugins/dataTables/css/dataTables.bootstrap.css') }}" rel="stylesheet" type="text/css">    
@endsection

@section('content')

<div class="panel widget">
    <div class="panel-heading vd_bg-green">
        <h3 class="panel-title">
            <span class="menu-icon">
                <i class="fa fa-bar-chart-o"></i>
            </span>
            {{ $this_page }}
        </h3>
    </div>
    <div class="panel-body">
        <table class="table table-striped table-hover table-bordered" id="ResourceTable" >
            <thead class="vd_bg-grey vd_white">
                <tr>
                    <th width="5%">No</th>
                    <th width="30%">Nama Role</th>
                    <th width="10%">Alias</th>
                    <th width="10%">Jumlah User</th>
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
        
        var table = $('#ResourceTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ url('admin/role-users') }}",
            columns: [
                {data: 'DT_RowIndex', 'orderable': false, 'searchable': false },
                {data: 'role_name', name: 'role_name'},
                {data: 'alias', name: 'alias'},
                {data: 'jumlah', name: 'jumlah'},
                {data: 'action', name: 'action', orderable: false, searchable: false},
            ],
            order: [
                [2, 'DESC']
            ]
        });
    });
</script>
@endsection