<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Detail Dataset | Open Data</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link
      rel="shortcut icon"
      sizes="16x16 32x32 48x48"
      href="{{ asset('assets/img/logo-web.png')}}"
    />
    <link rel="stylesheet" href="{{asset('bootstrap/bootstrap.min.css')}}">
    <link rel="stylesheet" href="{{asset('plugins/font-awesome/all.min.css')}}">
 <link rel="stylesheet" href="{{asset('css/style.css')}}">
 <link rel="stylesheet" href="{{asset('plugins/fontawesome-free/css/all.min.css')}}">   
 <link rel="stylesheet" href="{{asset('plugins/datatables-bootstrap/dataTables.bootstrap5.min.css')}}">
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
        <a class="navbar-brand" href="/beranda"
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
            <a class="nav-link" href="{{ url('/beranda') }}">Beranda</a>
            <a class="nav-link active" href="{{ url('/kumpulan_dataset') }}">Kumpulan Data</a>
            <a class="nav-link" href="{{ url('/organisasi') }}">Organisasi</a>
            <a class="nav-link" href="{{ url('/kategori') }}">Kategori</a>
            <a class="nav-link" href="{{ url('/tentang') }}">Tentang</a>
            {{-- <a class="nav-link login" href="/login">Log in</a> --}}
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
            <h1 class="fw-bold text-center c-purple">
                {{ $packageDetails['title'] }}
            </h1>
            <div class="text-center my-3">
              <p class="d-inline text-dark">
                <img src="{{ asset('assets/icon/tabler_clock.png')}}" alt="" />
                @if(empty($packageDetails['dateModified']) || $packageDetails['dateModified'] === 'Data tidak memiliki tanggal modifikasi')
                {{ $packageDetails['dateCreated'] }}
            @else
                {{ $packageDetails['dateModified'] }}
            @endif
            &nbsp;
              </p>
              {{-- <p class="d-inline text-dark">
                <img src="{{ asset('assets/icon/view.png')}}" alt="" /> 1500x &nbsp;
              </p>
              <p class="d-inline text-dark">
                <img src="{{ asset('assets/icon/download.png')}}" alt="" /> 150x &nbsp;
              </p> --}}
              <p class="d-inline text-dark">
                <img src="{{ asset('assets/icon/bi_building.png')}}" alt="" /> {{ $packageDetails['organization'] }}
              </p>
            </div>

            <div class="row justify-content-center">
              <div class="col-2 col-lg-1 align-self-center">
                <img
                  src="{{ asset('assets/img/dataset/dinas-kesehatan.png')}}"
                  class="w-100"
                  alt=""
                />
              </div>
              <div class="col-7 col-lg-4 text-dark pt-3">
                <h6 class="mb-0">{{ $packageDetails['organization'] }}</h6>
              </div>
            </div>
            <div class="row justify-content-center">
              <!-- <div class="col-lg-5 col-10"> -->
                <a href="#" id="btnBack" class="btn btn-secondary col-lg-2 col-2 mt-3">
                  <i class="far fa-arrow-alt-circle-left"></i>&nbsp;Kembali
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- end header -->

    <!-- content -->
    <section id="detailDataset">
      <div class="container mt-5">
        <h3>Deskripsi Dataset</h3>
        <p>
            @if(empty($packageDetails['notes']) || $packageDetails['notes'] === 'No Description')
            {{ $packageDetails['title'] }}
        @else
            {{ $packageDetails['notes'] }}
        @endif
        </p>
      </div>
    </section>
    <!-- end content -->

    <!-- content datatable -->
    <section id="dataResource">
      <div class="container mt-5">

        @php ($array_icons = ['csv','shp','xls','xlsx','pdf'])

        <div class="meta-data-heading text-dark mb-3">Data and Resource</div>
        @if(count($packageDetails['resources']) > 0)
          @for ($i = count($packageDetails['resources'])-1; $i >= 0; $i--)
            <div class="row">
              <div class="col-3 col-md-1 align-self-center">
                @if(in_array(strtolower($packageDetails['resources'][$i]['format']), $array_icons))
                  <img src="{{ asset('assets/img/icons/'.strtolower($packageDetails['resources'][$i]['format']).'.png')}}" class="w-100" alt="" />
                @else
                  <img src="{{ asset('assets/img/icons/document.png')}}" class="w-100" alt="" />
                @endif
                
              </div>
              <div class="col-9 col-md-9">
                <h6 class="mt-3">{{ $packageDetails['resources'][$i]['name'] }}</h6>
                <p class="text-secondary">
                    @if(empty($packageDetails['resources'][$i]['description']) || $packageDetails['resources'][$i]['description'] === 'No Description')
                        {{ $packageDetails['resources'][$i]['name'] }}
                    @else
                        {{ $packageDetails['resources'][$i]['description'] }}
                    @endif
                </p>
              </div>
              <div class="col-12 col-md-2 align-self-center">
                <a href="{{ route('detail_resource', ['id_package' => $packageDetails['id'], 'id_resource' => $packageDetails['resources'][$i]['id']]) }}" class="btn btn-success w-100">
                    Explore</a>
              </div>
            </div>
            <hr />
          @endfor
        @endif

        <table class="table">
          <tbody>
            <tr>
              <th scope="row" colspan="2" class="meta-data-heading">
                Meta Data
              </th>
            </tr>
            @foreach($packageDetails['metadatas'] as $metadata)
            <tr>
              <th scope="row">{{ $metadata['key'] }}</th>
              <td>{{ $metadata['value'] }}</td>
            </tr>
            @endforeach
            <!-- <tr>
                <th scope="row">Jumlah Resource</th>
                <td>{{ $packageDetails['num_resources'] }}</td>
              </tr>
            <tr>
              <th scope="row">Dataset Dibuat</th>
              <td>{{ $packageDetails['dateCreated'] }}</td>
            </tr>
            <tr>
              <th scope="row">Dataset Dimodifikasi</th>
              <td>{{ $packageDetails['dateModified'] }}</td>
            </tr>
            <tr>
              <th scope="row">Sumber Dataset</th>
              <td>{{ $packageDetails['organization'] }}</td>
            </tr> -->
          </tbody>
        </table>
      </div>
    </section>

    <footer class="bg-blue text-white">
      <div class="container py-5">
        <div class="row">
          <div class="col-12 col-md-4">
            <img src="{{ asset('assets/img/logo-web.png')}}" alt="" />
            <p class="pt-4">Open Data Pemerintah Kota Surabaya</p>
            <ul style="list-style: none; padding: 0; line-height: 40px">
              <li>
                <img src="{{ asset('assets/icon/phone.png')}}" alt="" />
                <p class="d-inline">(031) 5312144 </p>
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
                <a href="/BERANDA" style="text-decoration: none; color: white"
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
    <script>
      var btnBack = document.getElementById('btnBack');
      btnBack.addEventListener('click', function(event) {
        event.preventDefault();
        window.history.back();
      });
    </script>
    <script
    src="{{asset("bootstrap/bootstrap.bundle.min.js")}}"></script>
    <script src="{{asset('plugins/datatables-bootstrap/jquery.dataTables.min.js')}}"></script>
        <script src="{{asset('plugins/datatables-bootstrap/dataTables.bootstrap5.min.js')}}"></script>
  </body>
</html>
