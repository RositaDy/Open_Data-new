@extends('administrator.layouts.app')

@section('datatables-css')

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
        <div class="vd_panel-menu">
            <a href="{{ Str::replace('/tambah', '', url()->current()) }}" class="btn btn-default ayr-btn">Kembali</a>
        </div>
    </div>
    <div class="panel-body">
        <form class="form-horizontal" method="post" action="{{ Str::replace('tambah', 'create', url()->current()) }}" role="form" id="ayr-form-data">
            <input type="hidden" name="_token" value="{{ csrf_token() }}">
            <div class="form-group">
                <label class="col-sm-4 control-label">Username</label>
                <div class="col-sm-7 controls">
                    <input type="text" placeholder="small" name="username" id="username">
                </div>
            </div>
            <div class="form-group">
                <label class="col-sm-4 control-label">Nama</label>
                <div class="col-sm-7 controls">
                <input type="text" placeholder="small" name="nama" id="nama">
                </div>
            </div>
            <div class="form-group">
                <label class="col-sm-4 control-label">Role</label>
                <div class="col-sm-7 controls">
                    <select name="role_id" id="role_id">
                        <option value="0">Pilih Role User</option>
                        @foreach($roles as $role)
                        <option value="{{ $role->id }}">{{ $role->role_name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label class="col-sm-4 control-label">Nama OPD</label>
                <div class="col-sm-7 controls">
                    <select name="ckan_organization_id" id="ckan_organization_id">
                        <option value="0">Pilih OPD</option>
                        @foreach($ckan_opds as $ckan_opd)
                        <option value="{{ $ckan_opd->id }}">{{ $ckan_opd->ckan_organization_name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label class="col-sm-4 control-label">No Telp</label>
                <div class="col-sm-7 controls">
                <input type="text" placeholder="small" name="notelp" id="notelp">
                </div>
            </div>
            <div class="form-group">
                <label class="col-sm-4 control-label">Email</label>
                <div class="col-sm-7 controls">
                <input type="email" placeholder="small" name="email" id="email">
                </div>
            </div>
            <div class="form-group">
                <label class="col-sm-4 control-label">Password</label>
                <div class="col-sm-7 controls">
                <input type="password" placeholder="small" name="password" id="password">
                </div>
            </div>
            <div class="form-group">
                <label class="col-sm-4 control-label">Konfirmasi Password</label>
                <div class="col-sm-7 controls">
                <input type="password" placeholder="small" name="konfirmasi_password" id="konfirmasi_password">
                </div>
            </div>
            <div class="form-group form-actions">
                <div class="col-sm-4"> </div>
                <div class="col-sm-7">
                    <button class="btn vd_btn vd_bg-green vd_white" type="button" id="save-btn"><i class="icon-ok"></i> Simpan</button>
                    <button class="btn btn-danger" type="button">Batal</button>
                </div>
            </div>
        </form>
    </div>
</div>

@endsection

@section('datatables-js')
@endsection

@section('custom-js')
<script type="text/javascript">
    $(window).load(function() {
        "use strict";

        $('#save-btn').on('click', function(params) {
            var password = $('#password').val();
            var konfirmasi_password = $('#konfirmasi_password').val();

            if (password == konfirmasi_password) {
                $('#ayr-form-data').submit();
            }
        });
    });
</script>
@endsection