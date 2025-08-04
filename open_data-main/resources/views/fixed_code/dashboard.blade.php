<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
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
</head>
<body>
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
          <a class="navbar-brand" href="/beranda"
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
              <a class="nav-link" aria-current="page" href="/">Kunjungi Open Data</a>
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
<div class="container-fluid" >
  <div class="row" style="background-color: #C4D5DC;">
   <!-- Content Header (Page header) -->
<div class="content" style="margin-top: -15px; margin-bottom: -15px;">
  <div class="container-fluid">
    <div class="col-md-12">
      <div class="row mb-2 mt-4">
        <div class="card" style="background-color: #173368; color: white;">
          <div class="row">
            <div class="col-md-9">
              <h3 class="m-2" style="color: white;">Dashboard Open Data Surabaya</h3>
            </div>
            <div class="col-md-3 mt-3 text-right">
              <h5>Total Pengunjung : {{ $jumlah_pengunjung }}</h5>
            </div>
          </div>
          
        </div><!-- /.col -->
      </div><!-- /.row -->      
    </div><!-- /.container-fluid -->
  </div>
</div>
<!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <!-- Small boxes (Stat box) -->
        <div class="row">
          <div class="col-lg-3 col-6">
            <!-- small box -->
            <div class="small-box" style="background-color: #3638b1; color: white; height: 143px;">
                <div class="inner">
                    <h3 style="color: white;">{{ $totalPackageDownloads }}<sup style="font-size: 20px"></sup></h3>
                    <p style="color: white;">Jumlah Data Diunduh</p>
                </div>
                <div class="icon">
                    <i class="ion ion-stats-bars"></i>
                </div>
                <a href="{{ url('riwayat-unduh') }}" class="small-box-footer" style="color: white;">Lihat halaman <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>        
          <!-- ./col -->
          <div class="col-lg-3 col-6">
            <!-- small box -->
            <div class="small-box" style="background-color: #1E90FF; color: white;">
                <div class="inner">
                    <h3 style="color: white;">{{ $packageCount }}</h3>
                    <p style="color: white;">Jumlah Seluruh Dataset</p>
                </div>
                <div class="icon">
                    <i class="ion ion-bag"></i>
                </div>
                <a href="{{ url('kumpulan_dataset') }}" class="small-box-footer" style="color: white;">Lihat halaman <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>        
          <!-- ./col -->
          <div class="col-lg-3 col-6">
            <!-- small box -->
            <div class="small-box" style="background-color: #4169E1; color: white;">
                <div class="inner">
                    <h3 style="color: white;">{{ $organizationCount }}</h3>
                    <p style="color: white;">Jumlah Organisasi</p>
                </div>
                <div class="icon">
                    <i class="ion ion-person-add" style="color: rgba(255, 255, 255, 0.8);"></i>
                </div>
                <a href="{{ url('organisasi') }}" class="small-box-footer" style="color: white;">Lihat halaman <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>        
          <!-- ./col -->
          <div class="col-lg-3 col-6">
            <!-- small box -->
            <div class="small-box" style="background-color: #000080; color: white;">
                <div class="inner">
                    <h3 style="color: white;">{{ $groupCount }}</h3>
                    <p style="color: white;">Jumlah Kategori</p>
                </div>
                <div class="icon">
                    <i class="ion ion-pie-graph" style="color: rgba(255, 255, 255, 0.8);"></i>
                </div>
                <a href="{{ url('kategori') }}" class="small-box-footer" style="color: white;">Lihat halaman <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>        
          <!-- ./col -->
        </div>
        <!-- /.row -->
        <!-- Main row -->
        <div class="row" style="margin-top: -10px;">
          <div class="col-md-12">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title" style="font-size: 20px; font-weight: bold; color: black;">Statistik Unduhan Dataset</h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body p-0">
                <table class="table">
                  <thead>
                    <tr>
                      <th style="width: 10px">No</th>
                      <th  style="width: 600px">Judul Dataset</th>
                      <th style="width: 150px">Jumlah Unduhan</th>
                      <th >Statistik</th>
                      <th style="width: 80px">Persentase<th>
                    </tr>
                  </thead>
                  <tbody>
                    @php
                
                        // Array of colors in the desired order
                        $colors = ['#E066FF' ,'#D486FF' , '#C9ADEE' ,'#BDC9EB' ,'#B2E5E8' , '#9BFDE2']; // Ganti warna kuning dengan coklat (#8B4513)
                    @endphp
                    
                    @php
                        $otherPercentage = ($packageDownloads->last()->download_count / $totalPackageDownloads) * 100;
                    @endphp
                    
                    @foreach($packageDownloads as $index => $download)
                        @php
                            // Get the color based on the index
                            $colorIndex = $index % count($colors);
                            $randomColor = $colors[$colorIndex];
                    
                            // Calculate percentage relative to maximum value
                            $percentage = ($download->download_count / $totalPackageDownloads) * 100;
                        @endphp
                        {{-- <tr>
                            <td>{{ $counter++ }}</td>
                            <td>{{ $download->package_title }}</td>
                            <td>{{ $download->download_count }}</td>
                            <td>
                                <div class="progress progress-xs">
                                    <div class="progress-bar progress-bar-danger" style="width: {{ $percentage }}%; background-color: {{ $randomColor }}"></div>
                                </div>
                            </td>
                            <td><span class="badge" style="background-color: {{ $randomColor }}; color: black;",>{{ number_format($percentage, 2) }}%</span></td>
                        </tr> --}}
                        <tr>
                          <td>{{ $counter++ }}</td>
                          <td>{{ $download->package_title }}</td>
                          <td>{{ $download->download_count }}</td>
                          <td class="py-4">
                              <div class="progress progress-xs">
                                  <div class="progress-bar progress-bar-danger" style="width: {{ $percentage }}%; background-color: #3bb2fa;"></div>
                              </div>
                          </td>
                          <td><span class="badge" style="background-color: #3bb2fa; color: black;",>{{ number_format($percentage, 2) }}%</span></td>
                      </tr>
                    @endforeach
                </tbody>        
                </table>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
          <div class="row m-0 p-0">
            <div class="col-12 col-lg-4">
              <div class="header bg-main text-white p-3 mb-0">
                <h6 class="mb-0">Persebaran Pengunduhan Data Menurut Keperluan</h6>
              </div>
              <div id="containerKeperluan" style="height: 400px"></div> 
            </div>
            <div class="col-12 col-lg-4">
              <div class="header bg-main text-white p-3 mb-0">
                <h6 class="mb-0">Pemetaan Asal Kota Pengunduh</h6>
              </div>
                <div id="containerAsalKota" style=" height: 400px;"></div>
            </div>
            <div class="col-12 col-lg-4">
              <div class="header bg-main text-white p-3 mb-0">
                <h6 class="mb-0">Persebaran Jenis Kelamin</h6>
              </div>
              <div id="containerJenisKelamin" style="height: 400px;"></div>
            </div>
          </div>

          <div class="row my-3 pb-4 mx-0 px-0">
            <div class="col-12 col-lg-6">
              <div class="header bg-main text-white p-3 mb-0">
                <h6 class="mb-0">Jumlah Unduhan per Organisasi</h6>
              </div>
                <div id="containerOrganization" style="height: 400px;"></div>
            </div>
            <div class="col-12 col-lg-6">
              <div class="header bg-main text-white p-3 mb-0">
                <h6 class="mb-0">Jumlah Unduhan Per Kategori</h6>
              </div>
            <div id="containerKategori" style="height: 400px"></div></div>

          </div>
        </div>
        </div>
          <!-- /.col -->
        </div>
        <!-- /.row (main row) -->
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
{{-- FOOTER --}}
<footer class="text-white mt-0" style="background-color: #173368;">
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


<div class="modal fade" id="cityDataModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabelKota" aria-hidden="true">
  <div class="modal-dialog" role="document">
      <div class="modal-content">
          <div class="modal-header">
              <h5 class="modal-title" id="exampleModalLabelKota">Asal Kota </h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
              </button>
          </div>
          <div class="modal-body">
              <table class="table" id="cityDataTable">
                  <!-- Data will be dynamically added here -->
              </table>
          </div>
          <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
          </div>
      </div>
  </div>
</div>


<script>
  // Persiapkan data untuk chart
  var organizationData = [
      @foreach($organizationDownloads as $index => $download)
          {
              name: '{{ $download->organization_name }}',
              y: {{ $download->download_count }},
              color: 'rgba(23, 51, 104, {{ $download->download_count / $maxDownloadCount }})' // Warna biru dengan opasitas yang berbeda
          },
          // Hentikan iterasi setelah 10 data
          @if($index == 9)
              {
                  name: 'Lainnya',
                  y: {{ $otherOrganizationDownloads }},
                  color: 'rgba(23, 51, 104, 0.5)' // Warna biru dengan opasitas yang lebih rendah untuk kategori "Lainnya"
              }
              @break
          @endif
      @endforeach
  ];

  // Tampilkan chart menggunakan Highcharts
  Highcharts.chart('containerOrganization', {
      chart: {
          type: 'column'
      },
      credits: {
          enabled: false
      },
      title: {
          text: 'Jumlah Unduhan per Organisasi'
      },
      xAxis: {
          type: 'category',
          labels: {
              rotation: -45,
              style: {
                  fontSize: '13px',
                  fontFamily: 'Verdana, sans-serif',
                  overflow: 'justify'
              }
          }
      },
      yAxis: {
          min: 0,
          title: {
              text: 'Jumlah Unduhan'
          }
      },
      legend: {
          enabled: false
      },
      tooltip: {
          pointFormat: 'Jumlah Unduhan: <b>{point.y:.0f}</b>'
      },
      series: [{
          name: 'Jumlah Unduhan',
          data: organizationData,
          dataLabels: {
              enabled: true,
              rotation: -90,
              color: '#FFFFFF',
              inside: true,
              verticalAlign: 'top',
              format: '{point.y:.0f}', // format integer
              y: 10, // 10 pixels down from the top
              style: {
                  fontSize: '13px',
                  fontFamily: 'Verdana, sans-serif'
              }
          }
      }]
  });
</script>

</script>
<script>
  Highcharts.chart('containerPackage', {
      chart: {
          type: 'column'
      },
      credits: {
              enabled: false
          },
      title: {
          text: 'Jumlah Unduhan per Package'
      },
      xAxis: {
          type: 'category',
          labels: {
              rotation: -45,
              style: {
                  fontSize: '13px',
                  fontFamily: 'Montserrat, sans-serif',
                  overflow: 'justify'
              }
          }
      },
      yAxis: {
          min: 0,
          title: {
              text: 'Jumlah Unduhan'
          }
      },
      legend: {
          enabled: false
      },
      tooltip: {
          pointFormat: 'Jumlah Unduhan: <b>{point.y:.0f}</b>'
      },
      series: [{
          name: 'Jumlah Unduhan',
          data: [
              @foreach($packageDownloads as $download)
                  {
                      name: '{{ $download->package_title }}',
                      y: {{ $download->download_count }},
                      color: 'rgba(23, 51, 104, {{ $download->download_count / $maxDownloadCount }})' // Warna biru dengan opasitas yang berbeda
                  },
              @endforeach
          ],
          dataLabels: {
              enabled: true,
              rotation: -90,
              color: '#FFFFFF',
              inside: true,
              verticalAlign: 'top',
              format: '{point.y:.0f}', // integer format
              y: 10, // 10 pixels down from the top
              style: {
                  fontSize: '13px',
                  fontFamily: 'Montserrat, sans-serif'
              }
          }
      }]
  });
</script>
<script>
  Highcharts.chart("containerJenisKelamin", {
      chart: {
          type: "pie",
      },
      credits: {
                enabled: false
            },
      title: {
          text: "",
      },
      tooltip: {
          pointFormat: "{series.name}: <b>{point.percentage:.1f}%</b>",
      },
      accessibility: {
          point: {
              valueSuffix: "%",
          },
      },
      plotOptions: {
          pie: {
              allowPointSelect: true,
              cursor: "pointer",
              dataLabels: {
                  enabled: true,
                  format: "<b>{point.name}</b>: {point.percentage:.1f} %", // Menampilkan persentase
                  style: {
                      color: (Highcharts.theme && Highcharts.theme.contrastTextColor) || "black",
                  },
              },
              showInLegend: true, // Opsional untuk menampilkan legenda
          },
      },
      colors: ['#544ec3','#3bb2fa'],
      series: [
          {
              name: "Jumlah",
              colorByPoint: true,
              data: {!! json_encode($genderChartData) !!}, // Data dinamis dari controller
          },
      ],
  });
</script>
<script>
  Highcharts.chart('containerKeperluan', {
      chart: {
          type: 'pie',
          // width: 490, // Tentukan lebar chart
          // height: 400, // Tentukan tinggi chart
      },
      credits: {
          enabled: false
      },
      title: {
          text: ''
      },
      plotOptions: {
          pie: {
              innerSize: '40%', // Mengatur ukuran lubang dalam (donut)
              dataLabels: {
                  enabled: true,
                  format: '{point.name}: {point.percentage:.1f}%' // Format label persentase
              }
          }
      },
      colors: ['#CC66E8', '#D46BEF', '#B95DDA', '#A454C8', '#934BB6', '#8233A3', '#722A91'], 
      series: [{
          name: 'Kategori Keperluan',
          data: [
              @foreach($keperluanDownloads as $download)
                  {
                      name: '{{ $download->keperluan }}',
                      y: {{ $download->total }},
                  },
              @endforeach
          ]
      }],
      legend: {
          align: 'center',
          verticalAlign: 'bottom',
          layout: 'horizontal' // Menjadikan tata letak legend menjadi horizontal
      }
  });
</script>
<script>
  Highcharts.chart('containerKategori', {
      chart: {
          type: 'bar',
          marginBottom: 50
      },
      credits: {
          enabled: false
      },
      title: {
          text: ''
      },
      xAxis: {
          categories: [
              @foreach($groupDownloads as $groupDownload)
                  '{{ $groupDownload->group_title }}',
              @endforeach
          ],
          title: {
              text: 'Nama Kategori'
          }
      },
      yAxis: {
          title: {
              text: 'Jumlah Unduhan'
          }
      },
      plotOptions: {
          series: {
              colorByPoint: true 
          }
      },
      colors: ['#F59E0B'], 
      series: [{
          name: 'Jumlah Unduhan',
          data: [
              @foreach($groupDownloads as $groupDownload)
                  {{ $groupDownload->download_count }},
              @endforeach
          ],
          showInLegend: false 
      }]
  });
  </script>  
<script src="plugins/chart.js/Chart.min.js"></script>
<script>
    var chartData = <?php echo json_encode($chartData); ?>;
  // Buat pie chart dengan Highcharts
  var chart = Highcharts.chart('containerAsalKota', {
    chart: {
        type: 'pie'
    },
    credits: {
            enabled: false
        },
    title: {
        text: 'Persentase Asal Kota di Indonesia'
    },
    series: [{
        showInLegend: true, // Menghilangkan keterangan series
        name: 'Jumlah',
        data: chartData
    }],
    plotOptions: {
      pie: {
        allowPointSelect: true,
        cursor: 'pointer',
        dataLabels: {
          enabled: true,
          format: '<b>{point.name}</b>: {point.percentage:.1f} %'
        },
        showInLegend: true,
        point: {
              events: {
                  click: function () {
                      var cityName = this.name;
                      $('#exampleModalLabelKota').html('Asal Kota '+cityName);
                      $.ajax({
                          type: 'GET',
                          url: '/dashboard/query/data-city', // Replace with your backend route for querying data
                          data: { city: cityName },
                          success: function (response) {
                                            // Populate modal with queried data
                            var modalBody = $('#cityDataTable');
                            modalBody.empty();

                            var tableHeaders = '<tr class="bg-main text-white">';
                            tableHeaders += '<th>Judul Dataset</th>';
                            tableHeaders += '<th>Jumlah Unduhan</th>';
                            tableHeaders += '</tr>';
                            modalBody.append(tableHeaders);

                            response.forEach(function (data) {
                                modalBody.append('<tr><td>' + data.package_title + '</td><td>' + data.download_count + '</td></tr>');
                            });

                            // Open the modal
                            $('#cityDataModal').modal('show');
                          },
                          error: function () {
                              alert('Error fetching data');
                          }
                      });
                  }
              }
          }
      },
    
    },
    colors: ['#C92025','#EE8776'],

    series: [{
        showInLegend: true, // Menghilangkan keterangan series
        name: 'Jumlah',
        data: chartData
    }]
  });

</script>
<script src="{{asset('plugins/jquery/jquery.min.js')}}"></script>
<script src="{{asset('plugins/jquery-ui/jquery-ui.min.js')}}"></script>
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
