@extends('produsen-data.layouts.app')

@section('datatables-css')
<link href="{{ asset('bo/plugins/dataTables/css/jquery.dataTables.min.css') }}" rel="stylesheet" type="text/css">
<link href="{{ asset('bo/plugins/dataTables/css/dataTables.bootstrap.css') }}" rel="stylesheet" type="text/css">    
@endsection

@section('content')

<div class="panel widget light-widget">
    <div class="panel-body">

        <div class="ayr-div">
            <div class="row">
                <div class="col-md-9">
                    <h2 class="vd_blue">
                        <strong>
                            {{ $resource->name }}
                        </strong>
                    </h2>
                </div>
                <div class="col-md-3">
                    <h5>Perhatian :</h5>
                    <p>Anda dapat melakukan upload berita acara jika data ini sudah diverifikasi oleh Walidata. Silahkan download format berita acara <strong><a href="#">di sini.</a></strong> <span style="color: red;" id="status-validasi"></span></p>
                    <br>
                    <div class="row">
                        <div class="col-md-5">
                            <button class="btn btn-sm vd_btn vd_btn-bevel vd_bg-green font-semibold pull-right">Validasi Data</button>
                        </div>
                        <div class="col-md-7">
                            <button class="btn btn-sm vd_btn vd_btn-bevel vd_bg-yellow font-semibold">Upload Berita Acara</button>
                        </div>
                    </div>
                </div>
            </div>

            <br>
            <h5><strong>{{ $resource->description }}</strong></h5>
            <br>

            <h5 class="vd_red" id="notif-resource-error" style="display: none;">( Tidak dapat menampilkan data Resource karena format data tidak sesuai. Silahkan kunjungi <a href="#">Link ini</a> ini untuk melakukan pembaruan. )</h5>

            <div class="table-responsive">
                @if(count($data_resource) > 0)
                    <table class="table table-striped table-hover table-bordered no-head-border">
                        <thead class="vd_bg-blue vd_white">
                            <tr id="ayr-header-table">
                            @for($i = 0; $i < count($kolom_data); $i++)
                            <th>{{ $kolom_data[$i] }}</th>
                            @endfor
                            </tr>
                        </thead>
                        <tbody id="ayr-body-table">
                        
                        @for($j = 0; $j < count($data_resource); $j++)
                        <tr>

                            @for($k = 0; $k < count($kolom_data); $k++)
                            <td>{{ $data_resource[$j][$kolom_data[$k]] }}</td>
                            @endfor
                            
                        </tr>
                        @endfor

                        </tbody>
                    </table>
                @else
                    <h5 id="notif-resource-error" style="color: red;">
                        Data tidak bisa ditampilkan karena kesalahan format pada saat melakukan upload. Silahkan kunjungi <a href="https://opendata.surabaya.go.id/dataset/{{ $resource->package_name }}/resource/{{ $resource->id }}" target="_blank">link ini</a> untuk melakukan perbaikan data.
                    </h5>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@section('datatables-js')
<script type="text/javascript" src="{{ asset('bo/plugins/dataTables/jquery.dataTables.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('bo/plugins/dataTables/dataTables.bootstrap.js') }}"></script>

<script type="text/javascript">
	$(document).ready(function() {
        "use strict";

        $('#status-validasi').html('<strong>(Belum divalidasi)</strong>');
        $('#status-validasi').css('color', 'green');
    });
</script>
@endsection