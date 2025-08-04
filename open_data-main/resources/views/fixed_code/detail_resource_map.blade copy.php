<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Detail Resource | Open Data</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="shortcut icon" sizes="16x16 32x32 48x48" href="{{ asset('assets/img/logo-web.png')}}"/>
    <link rel="stylesheet" href="{{asset('plugins/fontawesome-free/css/all.min.css')}}">
    <link rel="stylesheet" href="{{asset('bootstrap/bootstrap.min.css')}}">
    <link rel="stylesheet" href="{{asset('plugins/font-awesome/all.min.css')}}">
    
 <link rel="stylesheet" href="{{asset('css/style.css')}}">
    <link rel="stylesheet" href="{{asset('plugins/datatables-bootstrap/dataTables.bootstrap5.min.css')}}">
    <style>
      #headerOrganisasi {
        height: 70vh;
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
          ><img src="{{ asset('assets/img/logo-web.png')}}" class="logo-web" alt=""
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
            <a class="nav-link" href="{{ url('beranda') }}">Beranda</a>
            <a class="nav-link active" href="{{ url('kumpulan_dataset') }}">Kumpulan Data</a>
            <a class="nav-link" href="{{ url('organisasi') }}">Organisasi</a>
            <a class="nav-link" href="{{ url('kategori') }}">Kategori</a>
            <a class="nav-link" href="{{ url('tentang') }}">Tentang</a>
          </div>
        </div>
      </div>
    </nav>

    <!-- start header -->
    <section
      id="headerOrganisasi"
      style="
        background-image: url({{ asset('assets/img/background-header-white.png')}});
        background-size: cover;
        background-position: center center;
      "
    >
      <div class="container pt-4 mt-md-0">
        <div class="row justify-content-around">
          <div class="col-12 col-md-9 align-self-center text-white">
            <h1 class="fw-bold text-center c-purple">Detail Resource</h1>
            <h3 class="text-center c-purple my-3">
              {{ $resourceDetails['name'] }}
            </h2>
            <p class="text-dark text-center">
            @if(empty($resourceDetails['description']) || $resourceDetails['description'] === 'No Description')
                {{ $resourceDetails['name'] }}
            @else
                {{ $resourceDetails['description'] }}
            @endif
            </p>
            <div class="row justify-content-center">
              <div class="col-lg-5 col-10">
                <a href="#" id="btnBack" class="btn btn-secondary col-lg-5 col-5 mt-3">
                  <i class="far fa-arrow-alt-circle-left"></i>&nbsp;Kembali
                </a>
                <a
                  href="#"
                  class="btn btn-success col-lg-5 offset-1 col-5 mt-3"
                  data-bs-toggle="modal"
                  data-bs-target="#downloadModal"
                >
                  <i class="fas fa-download"></i>&nbsp;Download
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- end header -->
    
    <div class="container mt-5">
      <h1 class="mb-3">Detail Resource Map</h1>
  
      <div class="mb-4">
          <h6 class="mt-3">
              {{ $resourceDetails['name'] }}
          </h6>
          <p class="text-secondary">
              @if(empty($resourceDetails['description']) || $resourceDetails['description'] === 'No Description')
                  {{ $resourceDetails['name'] }}
              @else
                  {{ $resourceDetails['description'] }}
              @endif
          </p>
      </div>
  
      <div>
        <div class="meta-data-heading text-dark mb-3 mt-4">Peta Dataset</div>
        <!-- <p>Peta berikut ini</p> -->
         <div class="row">
          <div class="col-md-9">
            <div id='map' style="position:relative; width:100%;height:75vh;"></div>
          </div>
          <div class="col-md-3"></div>
         </div>
      </div>

      <!-- Additional Information Section -->
      <table class="table mt-4">
        <tbody>
          <tr class="mb-3">
            <th scope="row" colspan="2" class="meta-data-heading">
              Informasi Dataset
            </th>
          </tr>
          <tr>
            <th scope="row">Ukuran Dataset</th>
            <td>{{ round($resourceDetails['size']/1000) }} kb</td>
          </tr>
          <tr>
            <th scope="row">Dataset Dibuat</th>
            <td>{{ $resourceDetails['created'] }}</td>
          </tr>
          <tr>
            <th scope="row">Tanggal Diperbarui</th>
            <td>{{ $resourceDetails['last_modified'] }}</td>
          </tr>
          <tr>
            <th scope="row">Organisasi</th>
            <td>{{ $resourceDetails['organization'] }}</td>
          </tr>
          <tr>
            <th scope="row">Format Dataset</th>
            <td>{{ $resourceDetails['format'] }}</td>
          </tr>
          <tr>
            <th scope="row">Satuan</th>
            <td>{{ $resourceDetails['satuan'] }}</td>
          </tr>
        </tbody>
      </table>

    <!-- content datatable -->
    </div>
  </div>

    <footer class="bg-blue text-white">
      <div class="container py-5">
        <div class="row">
          <div class="col-12 col-md-4">
            <img src="{{ asset('assets/img/logo-web.png')}}" alt="" />
            <p class="pt-4">Open Data Pemerintah Kota Surabaya</p>
            <ul style="list-style: none; padding: 0; line-height: 40px">
              <li>
                <img src="{{ asset('assets/icon/phone.png')}}" alt="" />
                <p class="d-inline">(031) 5312144
                </p>
              </li>
              <li>
                <img src="{{ asset('assets/icon/email.png')}}" alt="" />
                <p class="d-inline">opendata@surabaya.go.id</p>
              </li>
            </ul>
          </div>
          <div class="col-12 col-md-4">
            <h3 class="pb-4">Link Website</h3>
            <ul style="list-style: none; padding: 0; line-height: 40px">
              <li>
                <a href="/index" style="text-decoration: none; color: white"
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
    <script src='{{asset("bootstrap/bootstrap.bundle.min.js")}}'></script>
    <script src="{{asset('plugins/datatables-bootstrap/jquery.dataTables.min.js')}}"></script>
    <script src="{{asset('plugins/datatables-bootstrap/dataTables.bootstrap5.min.js')}}"></script>

    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyD1bR21CZHgMMeXPlmLUox4FJjSTf7XeqI">
    </script>
    <script>
      let map;
      const styles = {
            default: [],
            hide: [{
                    featureType: "poi",
                    stylers: [{
                        visibility: "off"
                    }],
                },
                {
                    featureType: "poi.government",
                    elementType: "labels.icon",
                    stylers: [{
                        visibility: "true"
                    }],
                },
                {
                    featureType: "poi.medical",
                    elementType: "labels.icon",
                    stylers: [{
                        visibility: "true"
                    }],
                },
                {
                    featureType: "transit",
                    elementType: "labels.icon",
                    stylers: [{
                        visibility: "off"
                    }],
                },
                {
                    featureType: "landscape",
                    elementType: "labels.icon",
                    stylers: [{
                        visibility: "off"
                    }],
                }
            ],
        };

      function initMap() {
          var mapCanvas = document.getElementById('map');
          var start_point = new google.maps.LatLng(-7.2574719, 112.7520883);
          var mapOptions = {
              center: start_point,
              zoom: 12,
              // mapTypeId: 'satellite',
              styles: styles["hide"]
          };
          map = new google.maps.Map(mapCanvas, mapOptions);

          var coor_kec = [];
          var poly_kec = [];
          var latlong;
          var count_kec = 0;

          @foreach ($batas_kecamatans as $batas_kecamatan) //loop for kec
          
            coor_kec[count_kec] = [];
            poly_kec[count_kec] = [];

            @foreach ($batas_kecamatan->geom as $geom) //loop for geom
              // console.log("{{ $geom[0] }}");
              latlong = {
                lat: {{ $geom[0] }},
                lng: {{ $geom[1] }}
              };
              coor_kec[count_kec].push(latlong);
            @endforeach
            
            poly_kec[count_kec] = new google.maps.Polygon({
              paths: coor_kec[count_kec],
              strokeColor: "#FF0000",
              strokeOpacity: 0.8,
              strokeWeight: 2,
              fillColor: "#FF0000",
              fillOpacity: 0.35,
            });

            poly_kec[count_kec].setMap(map);

            // Define the LatLng coordinates for the polygon's path.
            // const triangleCoords = [
            //   { lat: -7.2528717, lng: 112.7483861 },
            //   { lat: -7.2624449, lng: 112.7408437 },
            //   { lat: -7.2456685, lng: 112.7251865 },
            // ];

            // // Construct the polygon.
            // const bermudaTriangle = new google.maps.Polygon({
            //   paths: triangleCoords,
            //   strokeColor: "#FF0000",
            //   strokeOpacity: 0.8,
            //   strokeWeight: 2,
            //   fillColor: "#FF0000",
            //   fillOpacity: 0.35,
            // });

            // bermudaTriangle.setMap(map);

            count_kec++;
          
          @endforeach
      }

      google.maps.event.addDomListener(window, 'load', initMap);
    </script>
  </body>
</html>
