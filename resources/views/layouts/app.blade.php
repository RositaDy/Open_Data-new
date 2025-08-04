<!DOCTYPE html>
<html lang="en">
  <head>
    <style>
    /* Pagination wrapper */
    .pagination {
        font-family: 'Segoe UI', sans-serif;
        font-size: 0.95rem;
        gap: 4px;
    }

    /* Default page link */
    .pagination .page-link {
        color: #0056b3 !important;
        background-color: #ffffff !important;
        border: 1px solid #dee2e6 !important;
        border-radius: 6px !important;
        padding: 0.35rem 0.75rem !important;
        font-weight: 500;
        box-shadow: none !important;
    }

    /* Active page link */
    .pagination .page-item.active .page-link {
        font-weight: 700 !important;
        color: #000 !important;
        background-color: #fff !important;
        border: 2px solid #0056b3 !important;
    }

    /* Disabled (First, Last) */
    .pagination .page-item.disabled .page-link {
        color: #aaa !important;
        background-color: #f8f9fa !important;
        border-color: #e0e0e0 !important;
    }

    /* Hover effect */
    .pagination .page-link:hover {
        background-color: #f1f1f1 !important;
        color: #0a58ca !important;
    }

    /* Active focus */
    .pagination .page-link:focus {
        box-shadow: none !important;
    }
  </head>
</style>

    <style>
    .pagination .page-link {
        color: #000;
        background-color: #fff;
        border: 1px solid #ccc;
        font-weight: 500;
    }

    .pagination .page-item.active .page-link {
        background-color: #333;
        color: #fff;
        border-color: #333;
    }

    .pagination .page-item.disabled .page-link {
        color: #999;
        background-color: #f8f9fa;
        border-color: #ddd;
    }

    .pagination .page-link:hover {
        background-color: #e9e9e9;
        color: #000;
    }

    .pagination {
        font-size: 14px;
    }
</style>

    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Beranda | Open Data</title>
    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="{{ asset('css/all.css') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

<link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
  <link
    rel="shortcut icon"
    sizes="16x16 32x32 48x48"
    href="{{asset('assets/img/icon3.png')}}"
  />
    <link rel="stylesheet" href="{{asset('bootstrap/bootstrap.min.css')}}">
        <link rel="stylesheet" href="{{asset('plugins/owl-carousel/owl.carousel.min.css')}}">
      <link rel="stylesheet" href="{{asset('plugins/fontawesome-free/css/all.min.css')}}">
    <link rel="stylesheet" href="{{asset('css/style.css')}}">

    @yield('custom-css')

  </head>
  <body>
    
  <input type="hidden" name="current_client_ip" id="current_client_ip" value="">
  <input type="hidden" name="visitor_latlong" id="visitor_latlong" value="">
  <input type="hidden" name="visitor_city" id="visitor_city" value="">
  <input type="hidden" name="visitor_region" id="visitor_region" value="">
  <input type="hidden" name="visitor_country" id="visitor_country" value="">

    @include('layouts.header')
    @yield('content')

    <footer class="bg-blue text-white">
      <div class="container py-5">
        <div class="row">
          <div class="col-12 col-md-3">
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
          <div class="col-12 col-md-2">
            <h5 class="pb-4 pt-3">Link Website</h5>
            <ul style="list-style: none; padding: 0; line-height: 40px">
              <li>
                <a href="{{ url('beranda') }}" style="text-decoration: none; color: white"
                  >Beranda</a
                >
              </li>
              <li>
                <a
                  href="{{ url('kumpulan_dataset') }}"
                  style="text-decoration: none; color: white"
                  >Kumpulan Data</a
                >
              </li>
              <li>
                <a
                  href="{{ url('kategori') }}"
                  style="text-decoration: none; color: white"
                  >Kategori Data</a
                >
              </li>

              <li>
                <a
                  href="{{ url('organisasi') }}"
                  style="text-decoration: none; color: white"
                  >Organisasi</a
                >
              </li>
              <li>
                <a
                  href="{{ url('tentang') }}"
                  style="text-decoration: none; color: white"
                  >Tentang</a
                >
              </li>
            </ul>
          </div>
          <div class="col-12 col-md-3">
            <h5 class="pb-4 pt-3">Hubungi Kami</h5>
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
          <div class="col-12 col-md-4">
            <h5 class="pb-4 pt-3">Statistik Pengunjung</h5>
              <ul style="list-style: none; padding: 0; line-height: 40px">
                <li>
                  <div class="row">
                    <div class="col-md-7">Pengunjung Online</div>
                    <div class="col-md-5" id="pengunjung_online"></div>
                  </div>
                </li>
                <li>
                  <div class="row">
                    <div class="col-md-7">Pengunjung Hari ini</div>
                    <div class="col-md-5" id="pengunjung_hari_ini"></div>
                  </div>
                </li>
                <li>
                  <div class="row">
                    <div class="col-md-7">Pengunjung Kemarin</div>
                    <div class="col-md-5" id="pengunjung_kemarin"></div>
                  </div>
                </li>
                <li>
                  <div class="row">
                    <div class="col-md-7">Total Pengunjung</div>
                    <div class="col-md-5" id="total_pengunjung"></div>
                  </div>
                </li>
              </ul>
              <!-- <div class="col-md-8">Pengunjung Online</div>
              <div class="col-md-4"></div>
              <div class="col-md-8">Pengunjung Hari ini</div>
              <div class="col-md-4"></div>
              <div class="col-md-8">Pengunjung Kemarin</div>
              <div class="col-md-4"></div>
              <div class="col-md-8">Total Pengunjung</div>
              <div class="col-md-4"></div> -->
            </div>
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
    <script
    src="{{asset('bootstrap/bootstrap.bundle.min.js')}}"></script>
    <script src="{{asset('plugins/owl-carousel/owl.carousel.min.js')}}"></script>
    <script>
      $(".owl-carousel").owlCarousel({
        loop: true,
        margin: 10,
        nav: false,
        autoplay: true,
        smartSpeed: 2000,
        autoplayTimeout: 2000,
        autoplayHoverPause: true,
        responsive: {
          0: {
            items: 1,
          },
          600: {
            items: 3,
          },
          1000: {
            items: 4,
          },
        },
      });
    </script>
    <script>
      // document.addEventListener('DOMContentLoaded', function() {
      //     const searchInput = document.querySelector('.search input');
          
      //     function doSearch() {
      //         const query = searchInput.value.trim();
      //         if (query !== '') {
      //             window.location.href = '{{ url("/")}}'+/kumpulan_dataset/search?q=${encodeURIComponent(query)};
      //         }
      //     }
          
      //     searchInput.addEventListener('keypress', function(e) {
      //         if (e.key === 'Enter') {
      //             doSearch();
      //         }
      //     });
          
      //     document.querySelector('.search img').addEventListener('click', function() {
      //         doSearch();
      //     });
      // });
  </script>
  
@yield('custom-js')

<script type="application/javascript">
  // $( document ).ready(function() {
  function getIP(json) {
    // console.log(json.ip)
    $('#current_client_ip').val(json.ip);
    $('#visitor_latlong').val(json.loc);
    $('#visitor_city').val(json.city);
    $('#visitor_region').val(json.region);
    $('#visitor_country').val(json.country);
    
  }

  $(this).delay(3000).queue(function() {

    let current_client_ip = $('#current_client_ip').val();
    let visitor_latlong = $('#visitor_latlong').val();
    let visitor_city = $('#visitor_city').val();
    let visitor_region = $('#visitor_region').val();
    let visitor_country = $('#visitor_country').val();

    $.ajax({
      url: '{{ route("set-ip-address-client") }}',
      type: 'POST',
      dataType: 'json',
      data: {
          _token: '{{ csrf_token() }}',
          current_client_ip: current_client_ip,
          visitor_latlong: visitor_latlong,
          visitor_city: visitor_city,
          visitor_region: visitor_region,
          visitor_country: visitor_country
      },
      type: 'POST',
      async: false,
      success: function(data) {
        // console.log(data);
      }
    });
  
  });

  // });

  function cekOnline() {
    let current_client_ip = $('#current_client_ip').val();
    
    $.ajax({
      url: '{{ route("is-client-online") }}',
      type: 'POST',
      dataType: 'json',
      data: {
          _token: '{{ csrf_token() }}',
          current_client_ip: current_client_ip
      },
      // async: false,
      success: function(data) {
        // console.log(data);
        // console.log(current_client_ip)
      }
    });
  }

  function setVisitors() {

    fetch('{{ route("get-sum-visitors") }}')
    .then(response => response.json())
    .then(data => {
        // console.log(data);
        $('#pengunjung_online').html(": "+data.online_visitors);
        $('#pengunjung_hari_ini').html(": "+data.today_visitors);
        $('#pengunjung_kemarin').html(": "+data.yesterday_visitors);
        $('#total_pengunjung').html(": "+data.all_visitors);
    });
  }

  setInterval(() => {
    cekOnline();
  }, 10000);

  setInterval(() => {
    setVisitors();
    // alert('Test');
  }, 5000);

  var pURL = $(location).attr("href");
  // console.log(pURL);

  let this_page = "{{ Request::segment(1) }}";

  if(this_page === "")
  {
    document.title = "Beranda";
  }
  else
  {
    document.title = "{{ ucwords(str_replace('-',' ',str_replace('_',' ',Request::segment(1)))) }}";
  }

  // console.log("{{ Request::is('') }}")
  
</script>
<script type="application/javascript" src="https://ipinfo.io/?format=jsonp&callback=getIP"></script>
<script>
  fetch('https://ipapi.co/json/')
  .then(response => response.json())
  .then(data => {
    console.log('Your Public IP Address:', data);
  })
  .catch(error => {
    console.error('Error fetching IP:', error);
  });
</script>
  </body>
</html>

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
@endpush

@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script>
    $(document).ready(function () {
        $('#kegiatanTable').DataTable();
    });
</script>
@endpush