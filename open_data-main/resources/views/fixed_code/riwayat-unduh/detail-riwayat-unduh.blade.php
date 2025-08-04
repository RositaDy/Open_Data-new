<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Unduh</title>
    <meta charset="utf-8" />
    {{-- CSS OPENDATA --}}
    <link rel="stylesheet" href="{{ asset('css/all.css') }}">
  <link
    rel="shortcut icon"
    sizes="16x16 32x32 48x48"
    href="{{asset('assets/img/logo-web.png')}}"
  />
    <link rel="stylesheet" href="{{asset('bootstrap/bootstrap.min.css')}}">
        <link rel="stylesheet" href="{{asset('plugins/owl-carousel/owl.carousel.min.css')}}">
    <link rel="stylesheet" href="{{asset('plugins/font-awesome/all.min.css')}}">
 <link rel="stylesheet" href="{{asset('css/style.css')}}">
 <link rel="stylesheet" href="{{asset('plugins/datatables-bootstrap/dataTables.bootstrap5.min.css')}}">
    <script src="https://code.highcharts.com/highcharts.js"></script>
    {{-- END CSS OPENDATA --}}
    {{-- CSS ADMINLTE --}}
      <!-- Google Font: Source Sans Pro -->
      <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
      <!-- Font Awesome -->
      <link rel="stylesheet" href="{{asset('plugins/fontawesome-free/css/all.min.css')}}">
      <!-- Ionicons -->
      <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
      <!-- Tempusdominus Bootstrap 4 -->
      <link rel="stylesheet" href="{{asset('plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css')}}">
      <!-- iCheck -->
      <link rel="stylesheet" href="{{asset('plugins/icheck-bootstrap/icheck-bootstrap.min.css')}}">
      <!-- JQVMap -->
      <link rel="stylesheet" href="{{asset('plugins/jqvmap/jqvmap.min.css')}}">
      <!-- Theme style -->
      <link rel="stylesheet" href="{{asset('dist/css/adminlte.min.css')}}">
      <!-- overlayScrollbars -->
      <link rel="stylesheet" href="{{asset('plugins/overlayScrollbars/css/OverlayScrollbars.min.css')}}">
      <!-- Daterange picker -->
      <link rel="stylesheet" href="{{asset('plugins/daterangepicker/daterangepicker.css')}}">
      <!-- summernote -->
      <link rel="stylesheet" href="{{asset('plugins/summernote/summernote-bs4.min.css')}}">
    {{-- END CSS ADMINLTE --}}
    <style>
      .modal-body {
          max-height: 500px;
          overflow-y: auto;
      }
      .dataTables_length {
    display: none;
}
.meta-data-heading {
        background-color: #eaeaea !important;
        color: #fff;
        padding: 10px;
        font-size: 24px !important;
        font-weight: bold !important;
      }
  </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
          <a class="navbar-brand" href="{{ url('beranda') }}"
            ><img src="{{asset('assets/img/logo-web.png')}}" class="logo-web" alt=""
          /></a>
          <button
            class="navbar-toggler border-none"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarNavAltMarkup"
            aria-controls="navbarNavAltMarkup"
            aria-expanded="false"
            aria-label="Toggle navigation"
          >
            <svg
              width="39"
              height="34"
              viewBox="0 0 39 34"
              fill="none"
              xmlns="http://www.w3.org/2000/svg"
            >
              <path
                d="M2.5 2.5H22.5"
                stroke="white"
                stroke-width="4"
                stroke-linecap="round"
                stroke-linejoin="round"
              />
              <path
                d="M2.5 17H36.5"
                stroke="white"
                stroke-width="4"
                stroke-linecap="round"
                stroke-linejoin="round"
              />
              <path
                d="M3 32H23"
                stroke="white"
                stroke-width="4"
                stroke-linecap="round"
                stroke-linejoin="round"
              />
            </svg>
          </button>
          <div
            class="collapse navbar-collapse justify-content-end"
            id="navbarNavAltMarkup"
          >
            <div class="navbar-nav">
              <a class="nav-link" aria-current="page" href="{{ url('/') }}">Kunjungi Open Data</a>
              <a class="nav-link active" aria-current="page" href="{{ url('dashboard') }}">Dashboard</a>
              <!-- <a class="nav-link" aria-current="page" href="{{ url('validasi') }}">Validasi</a> -->
              <a class="nav-link">
                <form action="/logout" method="post">
                  @csrf
                  <!-- Tambahkan properti background-color ke dalam class tombol -->
                  <button type="submit" class="dropdown-item" href="#" style="color: white; background-color: #173368;">
                    <i class="bi bi-box-arrow-right bi-warning"></i>
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="white" class="bi bi-box-arrow-right bi-warning" viewBox="0 0 16 16">
                      <path fill-rule="evenodd" d="M10 12.5a.5.5 0 0 1-.5.5h-8a.5.5 0 0 1-.5-.5v-9a.5.5 0 0 1 .5-.5h8a.5.5 0 0 1 .5.5v2a.5.5 0 0 0 1 0v-2A1.5 1.5 0 0 0 9.5 2h-8A1.5 1.5 0 0 0 0 3.5v9A1.5 1.5 0 0 0 1.5 14h8a1.5 1.5 0 0 0 1.5-1.5v-2a.5.5 0 0 0-1 0v2z"/>
                      <path fill-rule="evenodd" d="M15.854 8.354a.5.5 0 0 0 0-.708l-3-3a.5.5 0 0 0-.708.708L14.293 7.5H5.5a.5.5 0 0 0 0 1h8.793l-2.147 2.146a.5.5 0 0 0 .708.708l3-3z"/>
                    </svg> Logout
                  </button>
                </form>
              </a>
            </div>
          </div>
        </div>
      </nav>
  <!-- Content Wrapper. Contains page content -->


    <!-- Main content -->
    <section class="content mb-5 p-5">
      <div class="container">
        <!-- <div class="row justify-content-center mb-4">
          <div class="col-4">
            <label for="organisasiFilter" class="form-label">Filter Organisasi:</label>
            <select class="form-select" id="organisasiFilter">
                <option value="">Semua Organisasi</option>
            </select>
          </div>
          
          <div class="col-4">
              <label for="kategoriFilter" class="form-label">Filter Kategori:</label>
              <select class="form-select" id="kategoriFilter">
                  <option value="">Semua Kategori</option>
              </select>
          </div>
        </div> -->
        <table id="datasetTable" class="display table table-striped table-bordered" style="width:100%">
            <thead>
                <tr>
                    <th>ID Dataset</th>
                    <!-- <th>ID Resource</th> -->
                    <th>Judul Dataset</th>
                    <th>Organisasi</th>
                    <th>Kategori</th>
                    <th>Nama</th>
                    <th>Asal Provinsi</th>
                    <th>Asal Kota</th>
                    <th>Jenis Kelamin</th>
                    <th>Pekerjaan</th>
                    <th>Keperluan</th>
                </tr>
            </thead>
        </table>
    </div>

  
    </section>
    <!-- /.content -->
  </div>

  <div class="modal fade" id="datasetDetailModal" tabindex="-1" role="dialog" aria-labelledby="datasetDetailLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="datasetDetailLabel">Detail Dataset</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p><strong>Judul:</strong> <span id="datasetTitle"></span></p>
                <p><strong>Kategori:</strong> <span id="datasetCategory"></span></p>
                <p><strong>Organisasi:</strong> <span id="datasetOrganization"></span></p>
                <p><strong>Tanggal Publish:</strong> <span id="datasetPublishDate"></span></p>
                <p><strong>Tanggal Update:</strong> <span id="datasetUpdateDate"></span></p>
                <h5 class="meta-data-heading text-dark mb-2 mt-4">Data and Resource</h5>
                <div id="datasetResources"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

{{-- Modal Detail Resource --}}
<div class="modal fade" id="resourceDetailModal" tabindex="-1" role="dialog" aria-labelledby="resourceDetailLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
      <div class="modal-content">
          <div class="modal-header">
              <h5 class="modal-title" id="resourceDetailLabel">Detail Resource</h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
              </button>
          </div>
          <div class="modal-body">
            <h5 class="meta-data-heading text-dark mb-2">Data Explorer</h5>
            <div class="table-responsive">
              <table class="table" id="resourceTable">
                <thead>
                    <!-- Tempat untuk header tabel -->
                </thead>
                <tbody>
                    <!-- Tempat untuk baris-baris tabel -->
                </tbody>
            </table>
              </div>
              <h5 class="meta-data-heading text-dark mb-2 mt-4">
                Informasi Dataset</h5>
              <p><strong>Nama:</strong> <span id="resourceName"></span></p>
              <p><strong>Ukuran:</strong> <span id="resourceSize"></span></p>
              <p><strong>Format:</strong> <span id="resourceFormat"></span></p>
              <p><strong>Dibuat:</strong> <span id="resourceCreated"></span></p>
              <p><strong>Terakhir Diubah:</strong> <span id="resourceLastModified"></span></p>
              <p><strong>Deskripsi:</strong> <span id="resourceDescription"></span></p>
              <p><strong>Organisasi:</strong> <span id="resourceOrganization"></span></p>
              <p><strong>Satuan:</strong> <span id="resourceSatuan"></span></p>
          </div>
          <div class="modal-footer">
            <a id="downloadResourceButton" class="btn btn-primary" href="#" target="_blank">Download</a>
              <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
          </div>
      </div>
  </div>
</div>


  <!-- /.content-wrapper -->
{{-- FOOTER --}}
<footer class="text-white mt-5" style="background-color: #173368;">
    <div class="container py-5">
      <div class="row">
        <div class="col-12 col-md-4">
          <img src="{{asset('assets/img/logo-web.png')}}" alt="" />
          <p class="pt-4">Open Data Pemerintah Kota Surabaya</p>
          <ul style="list-style: none; padding: 0; line-height: 40px">
            <li>
              <img src="{{asset('assets/icon/phone.png')}}" alt="" />
              <p class="d-inline">(031) 5312144</p>
            </li>
            <li>
              <img src="{{asset('assets/icon/email.png')}}" alt="" />
              <p class="d-inline">opendata@surabaya.go.id</p>
            </li>
          </ul>
        </div>
        <div class="col-12 col-md-4">
          <h3 class="pb-4">Link Website</h3>
          <ul style="list-style: none; padding: 0; line-height: 40px">
            <li>
              <a href="/beranda" style="text-decoration: none; color: white"
                >Beranda</a
              >
            </li>
            <li>
              <a
                href="/kategori"
                style="text-decoration: none; color: white"
                >Kategori Data</a
              >
            </li>

            <li>
              <a
                href="/organisasi"
                style="text-decoration: none; color: white"
                >Organisasi</a
              >
            </li>
            <li>
              <a
                href="/tentang"
                style="text-decoration: none; color: white"
                >Tentang</a
              >
            </li>
          </ul>
        </div>
        <div class="col-12 col-md-4">
          <h3 class="pb-4">Hubungi Kami</h3>
          <ul style="list-style: none; padding: 0; line-height: 40px">
            <li>
              <a
                href="https://www.facebook.com/sapawargakotasurabaya"
                style="text-decoration: none; color: white"
                ><span><i class="fab fa-facebook"></i></span
                >&nbsp;&nbsp;Sapawarga Kota Surabaya</a
              >
            </li>
            <li>
              <a
                href="https://www.youtube.com/user/MediaCenterPemkotSby"
                style="text-decoration: none; color: white"
                ><span><i class="fab fa-youtube"></i></span
                >&nbsp;&nbsp;Sapawarga Kota Surabaya</a
              >
            </li>

            <li>
              <a
                href="https://twitter.com/SapawargaSby"
                style="text-decoration: none; color: white"
                ><span><i class="fab fa-twitter"></i></span
                >&nbsp;&nbsp;Sapawargasby</a
              >
            </li>
            <li>
              <a
                href="https://www.instagram.com/sapawargasby/"
                style="text-decoration: none; color: white"
                ><span><i class="fab fa-instagram"></i></span
                >&nbsp;&nbsp;Sapawargasby</a
              >
            </li>
          </ul>
        </div>
      </div>
    </div>
</footer>
<div class="row bg-dark text-white m-0 px-5">
    <div class="col-12 col-md-6 pt-4 pb-3">
      <p>© 2024 Open Data Surabaya – All rights reserved</p>
    </div>
    <div class="col-12 col-md-6 pt-4">
      <ul class="d-flex justify-content-around" style="list-style: none">
        <li>
          <a href="#" style="text-decoration: none; color: white"
            >Terms and Conditions</a
          >
        </li>
        <li>
          <a href="#" style="text-decoration: none; color: white"
            >Privacy Policy</a
          >
        </li>
        <li>
          <a href="#" style="text-decoration: none; color: white"
            >Disclaimer</a
          >
        </li>
      </ul>
    </div>
</div>



<script src="{{asset('plugins/jquery/jquery.min.js')}}"></script>
<script src="{{asset('plugins/jquery-ui/jquery-ui.min.js')}}"></script>
<script src="{{asset('plugins/datatables-bootstrap/jquery.dataTables.min.js')}}"></script>
<script src="{{asset('plugins/datatables-bootstrap/dataTables.bootstrap5.min.js')}}"></script>
<script>
   $(document).ready(function() {
      
    var table = $('#datasetTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            "url": "{{ url('detail-riwayat-unduh') }}",
            "type": "POST",
            "data": {
                "package_id": '{{ Request::segment(2) }}',
                _token: '{{ csrf_token() }}'
            }
        },
        columns: [
            {data: 'DT_RowIndex', 'orderable': false, 'searchable': false },
            //{data: 'resource_id', name: 'resource_id'},
            {data: 'package_title', name: 'package_title'},
            {data: 'organization_title', name: 'organization_title'},
            {data: 'group_title', name: 'group_title'},
            {data: 'nama', name: 'nama'},
            {data: 'asal_provinsi', name: 'asal_provinsi'},
            {data: 'asal_kota', name: 'asal_kota'},
            {data: 'jenis_kelamin', name: 'jenis_kelamin'},
            {data: 'pekerjaan', name: 'pekerjaan'},
            {data: 'keperluan', name: 'keperluan'},
            // {data: 'action', name: 'action', orderable: false, searchable: false},
        ],
    });
      
  });
</script>
<script>
  $.widget.bridge('uibutton', $.ui.button)
</script>
<script src="{{asset('plugins/bootstrap/js/bootstrap.bundle.min.js')}}"></script>

<script src="{{asset('plugins/chart.js/Chart.min.js')}}"></script>

<script src="{{asset('plugins/sparklines/sparkline.js')}}"></script>

<script src="{{asset('plugins/jqvmap/jquery.vmap.min.js')}}"></script>
<script src="{{asset('plugins/jqvmap/maps/jquery.vmap.usa.js')}}"></script>

<script src="{{asset('plugins/jquery-knob/jquery.knob.min.js')}}"></script>
<script src="{{asset('plugins/moment/moment.min.js')}}"></script>
<script src="{{asset('plugins/daterangepicker/daterangepicker.js')}}"></script>
<script src="{{asset('plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js')}}"></script>
<script src="{{asset('plugins/summernote/summernote-bs4.min.js')}}"></script>
<script src="{{asset('plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js')}}"></script>
<script src="{{asset('dist/js/adminlte.js')}}"></script>
</body>
</html>
