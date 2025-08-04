@extends('layouts.app')

@section('custom-css')

<link rel="stylesheet" href="{{ asset('plugins/datatables-bootstrap/dataTables.bootstrap5.min.css') }}">
<style type="text/css">
    tr:hover {
        background-color: #a2d2ff;
        cursor: pointer;
    }
</style>
@endsection

@section('content')

<!-- start header -->
<section id="headerKategori" style="background-image: url({{ asset('assets/img/background-header.png')}}); background-size: cover; background-position: center center; height: 250px;">
    <div class="container pt-4 mt-md-0">
        <div class="row justify-content-around">
            <div class="col-12 col-md-6 align-self-center text-white">
                <h1 class="fw-bold text-center">Statistik Sektoral</h1>
                <p class="py-3 text-center">
                    Statistik Sektoral Kota Surabaya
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
                    <div class="col-md-4">
                        <div class="d-flex float-end">
                            <h4><strong>Dokumen Statistik Sektoral</strong></h4>
                        </div>

                        <table class="table table-bordered table-striped">
                            <tbody>
                                <tr>
                                    <td onclick="load_data(2019)">Tahun 2019</td>
                                </tr>
                                <tr>
                                    <td onclick="load_data(2020)">Tahun 2020</td>
                                </tr>
                                <tr>
                                    <td onclick="load_data(2021)">Tahun 2021</td>
                                </tr>
                                <tr>
                                    <td onclick="load_data(2022)">Tahun 2022</td>
                                </tr>
                                <tr>
                                    <td onclick="load_data(2023)">Tahun 2023</td>
                                </tr>
                                <tr>
                                    <td onclick="load_data(2024)">Tahun 2024</td>
                                </tr>
                                <tr>
                                    <td onclick="load_data(2025)">Tahun 2025</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="col-md-1"></div>
                    <div class="col-md-7">
                        <table class="table table-bordered table-striped" id="ayr-table">
                            <thead>
                                <tr>
                                    <th width="10%">No</th>
                                    <th width="90%">Judul</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                        <br>
                        <b><i>Rencana terbit : <span id="rencana-terbit"></span></i></b>
                        <br>
                        <b><i>Tanggal terbit : <span id="tanggal-terbit"></span></i></b>
                    </div>
                </div>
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

<script>
    var url = "{{ url('statistik-sektoral') }}";
    function load_data(tahun) {
        
        fetch(url+'/get-list-by-year/'+tahun)
        .then((response) => {
            return response.json();
        })
        .then((data) => {
            let authors = data;
            console.log(data[0].url_1)
            $('#ayr-table').find('tbody').empty();
            if (data[0].url_1 != null) {
                $('#ayr-table').find('tbody').append('<tr><td>1</td><td><a href="'+data[0].url_1+'">Keadaan Geografis</td></tr>');
            }
            if (data[0].url_2 != null) {
                $('#ayr-table').find('tbody').append('<tr><td>2</td><td><a href="'+data[0].url_2+'">Pemerintahan dan Ketahanan</td></tr>');
            }
            if (data[0].url_3 != null) {
                $('#ayr-table').find('tbody').append('<tr><td>3</td><td><a href="'+data[0].url_3+'">Penduduk dan Tenaga Kerja</td></tr>');
            }
            if (data[0].url_4 != null) {
                $('#ayr-table').find('tbody').append('<tr><td>4</td><td><a href="'+data[0].url_4+'">Sosial dan Budaya</td></tr>');
            }
            if (data[0].url_5 != null) {
                $('#ayr-table').find('tbody').append('<tr><td>5</td><td><a href="'+data[0].url_5+'">Pertanian</td></tr>');
            }
            if (data[0].url_6 != null) {
                $('#ayr-table').find('tbody').append('<tr><td>6</td><td><a href="'+data[0].url_6+'">Industri</td></tr>');
            }
            if (data[0].url_7 != null) {
                $('#ayr-table').find('tbody').append('<tr><td>7</td><td><a href="'+data[0].url_7+'">Perdagangan</td></tr>');
            }
            if (data[0].url_8 != null) {
                $('#ayr-table').find('tbody').append('<tr><td>8</td><td><a href="'+data[0].url_8+'">Transportasi dan Pariwisata</td></tr>');
            }
            if (data[0].url_9 != null) {
                $('#ayr-table').find('tbody').append('<tr><td>9</td><td><a href="'+data[0].url_9+'">Keuangan</td></tr>');
            }
            
            if (data[0].rencana_terbit != null) {
                $('#rencana-terbit').html(data[0].rencana_terbit);
            }else{
                $('#rencana-terbit').html('-');
            }

            if (data[0].tanggal_terbit != null) {
                $('#tanggal-terbit').html(data[0].tanggal_terbit);
            }else{
                $('#tanggal-terbit').html('-');
            }
        })
    }
</script>

@endsection