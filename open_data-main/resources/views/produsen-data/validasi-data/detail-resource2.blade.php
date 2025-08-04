@extends('produsen-data.layouts.app')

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

            <h5 class="vd_red" id="notif-resource-error" style="display: none;">( Tidak dapat menampilkan data Resource karena format data tidak sesuai. Silahkan kunjungi <a href="#">Link ini</a> ini untuk melakukan pembaruan. )</h5>

            <div class="table-responsive">
                <table class="table table-striped table-hover table-bordered no-head-border">
                    <thead class="vd_bg-green vd_white">
                        <tr id="ayr-header-table">
                        </tr>
                    </thead>
                    <tbody id="ayr-body-table">
                    
                    </tbody>
                </table>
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
                        console.log('a')
        var data = {
            resource_id: "{{ $resource->id }}", // resource existing
            // resource_id: '6f48f9d7-e4cd-4d1c-ab10-bdd7287419a3', // resource yasir
        };

        $.ajax({
            url: 'https://opendata.surabaya.go.id/api/3/action/datastore_search',
            type: 'post',
            data: data,
            headers: {
                'Authorization' : 'f51f1c19-5aae-4b93-8820-22a13c039c3e'
            },
            success: function(data) {
                // console.log(data.result)

                var resource_data = data.result.records;

                //get key of data
                var kolom = Object.keys(resource_data[0]);
                let str_kolom = ``;

                for (let kolom_index = 0; kolom_index < kolom.length; kolom_index++) {
                    str_kolom += `<th>`+kolom[kolom_index]+`</th>`;
                }

                $('#ayr-header-table').html(str_kolom);

                console.log(str_kolom);
                
                let str_data = ``;
                for (let index = 0; index < resource_data.length; index++) {
                    str_data += `<tr>`;
                    str_data += `<td>`+resource_data[index].nama_fasilitas_kesehatan+`</td>`;
                    str_data += `</tr>`;
                }
                $('#ayr-body-table').html(str_data);
            }
        });
    });
</script>
@endsection