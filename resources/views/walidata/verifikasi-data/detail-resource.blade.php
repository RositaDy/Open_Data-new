@extends('walidata.layouts.app')

@section('datatables-css')
<link href="{{ asset('bo/plugins/dataTables/css/jquery.dataTables.min.css') }}" rel="stylesheet" type="text/css">
<link href="{{ asset('bo/plugins/dataTables/css/dataTables.bootstrap.css') }}" rel="stylesheet" type="text/css">    
@endsection

@section('content')

<div class="panel widget light-widget">
    <div class="panel-body">

        <div class="ayr-div">
            <h2 class="vd_blue">
                <strong>
                    {{ $resource->name }}
                </strong>
            </h2>

            <br>
            <h5><strong>{{ $resource->description }}</strong></h5>
            <br>

            <table class="table table-striped table-hover table-bordered no-head-border">
                <thead class="vd_bg-green vd_white">
                    <tr>
                        @foreach($resource_data->fields as $kolom)
                        <th>{{ $kolom->id }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>

                @foreach($resource_data->records as $record)
                    <tr>
                        @foreach($record as $data)
                        <td>{{ $data }}</td>
                        @endforeach
                    </tr>
                @endforeach
                
                </tbody>
            </table>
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
    });
</script>
@endsection