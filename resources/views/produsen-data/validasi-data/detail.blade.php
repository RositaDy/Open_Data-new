@extends('produsen-data.layouts.app')

@section('datatables-css')
<link href="{{ asset('bo/plugins/dataTables/css/jquery.dataTables.min.css') }}" rel="stylesheet" type="text/css">
<link href="{{ asset('bo/plugins/dataTables/css/dataTables.bootstrap.css') }}" rel="stylesheet" type="text/css">    
@endsection

@section('content')

<div class="panel widget light-widget">
    <div class="panel-body">

        <div class="ayr-div">

        @if($dataset->private)
            <div class="row">
                <button class="btn btn-xs vd_btn ayr_private-label pull-right"><span class="append-icon"><i class="fa fa-lock"></i></span> PRIVATE</button>
            </div>
        @endif

            <div class="row">
                <div class="col-md-8">
                    <h2 class="vd_blue">
                        <strong>
                            {{ $dataset->title }}
                        </strong>
                    </h2>
                    
                    <br>

                    @if(Str::length($dataset->notes) == 0)
                        <p>
                            <strong>(Tidak ada deskripsi)</strong>
                        </p>
                    @else
                        <p>
                            <strong>{{ $dataset->notes }}</strong>
                        </p>
                    @endif
                </div>

                @php
                $is_verif = '';
                
                if(!$dataset->is_verif)
                {
                    $is_verif = 'disabled';
                }
                @endphp

                <div class="col-md-4">
                    <h5>Perhatian :</h5>
                    <p>Anda dapat melakukan upload berita acara jika data ini sudah diverifikasi oleh Walidata. Silahkan download format berita acara <strong><a href="#">di sini.</a></strong> </p>
                    <br>
                    <div class="row">
                        <div class="col-md-5">
                            <button class="btn btn-sm vd_btn vd_btn-bevel vd_bg-soft-blue font-semibold pull-right">Validasi Data</button>
                        </div>
                        <div class="col-md-7">
                            <button class="btn btn-sm vd_btn vd_btn-bevel vd_bg-soft-purple font-semibold"{{ $is_verif }}>Upload Berita Acara</button>
                        </div>
                    </div>
                    
                </div>
            </div>

            <div class="row">
                <div class="col-md-8">

                    <div class="panel widget ayr-panel">
                        <div class="panel-heading vd_bg-blue">
                            <h3 class="panel-title vd_white">
                                <span class="menu-icon"> <i class="icon-pie"></i> </span> Data dan Resource
                            </h3>
                        </div>
                        <div class="panel-body">
                            @foreach($resources as $resource)
                            <div class="row">
                                <div class="col-md-1">
                                <img src="{{ asset('assets/img/icons/csv.png') }}" width="70" alt=""></img>
                                </div>
                                <div class="col-md-9">
                                    @php
                                    if(strlen($resource->name) > 85)
                                    {
                                        echo "<h5>".substr($resource->name, 0, 85)."...</h5>";
                                    }
                                    else
                                    {
                                        echo "<h5>".$resource->name."</h5>";
                                    }
                                    @endphp
                                    
                                    <h6>{{ $resource->description }}</h6>
                                </div>
                                <div class="col-md-2">
                                    <a href="{{ url()->current().'/resource/'.$resource->id }}" class="btn btn-sm vd_btn vd_bg-blue pull-right"><span class="append-icon"><i class="fa fa-eye"></i></span> LIHAT</a>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    
                </div>
                <div class="col-md-4">
                    <div class="panel widget ayr-panel">
                        <div class="panel-heading vd_bg-blue">
                            <h3 class="panel-title vd_white">
                                Validasi & Verifikasi
                            </h3>
                        </div>
                        <div class="panel-body">
                            <table class="table table-striped table-hover table-bordered no-head-border">
                                <tr>
                                    <td width="50%">Terakhir Diperbarui</td>
                                    <td width="50%">: -</td>
                                </tr>
                                <tr>
                                    <td>Tanggal Validasi</td>
                                    <td>: -</td>
                                </tr>
                                <tr>
                                    <td>Tanggal Verifikasi</td>
                                    <td>: -</td>
                                </tr>
                                <tr>
                                    <td>Berita Acara</td>
                                    <td>: <a href="#">Tampilkan</a></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    <div class="panel widget ayr-panel">
                        <div class="panel-heading vd_bg-blue">
                            <h3 class="panel-title vd_white">
                                Metadata
                            </h3>
                        </div>
                        <div class="panel-body">
                        </div>
                    </div>
                </div>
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
    });
</script>
@endsection