<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Detail Kategori | Open Data</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link
      rel="shortcut icon"
      sizes="16x16 32x32 48x48"
      href="{{ asset('assets/img/logo-web.png')}}"
    />
    <link rel="stylesheet" href="{{asset('bootstrap/bootstrap.min.css')}}">
        <link rel="stylesheet" href="{{asset('plugins/owl-carousel/owl.carousel.min.css')}}">
        <link rel="stylesheet" href="{{asset('plugins/fontawesome-free/css/all.min.css')}}">
 <link rel="stylesheet" href="{{asset('css/style.css')}}">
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
            <a class="nav-link" href="{{ url('beranda') }}">Beranda</a>
            <a class="nav-link active" href="{{ url('kumpulan_ataset') }}">Kumpulan Data</a>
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
        background-image: url({{ asset('assets/img/background-header.png')}});
        background-size: cover;
        background-position: center center;
      "
    >
      <div class="container pt-4 mt-md-0">
        <div class="row justify-content-around">
          <div class="col-12 col-md-6 align-self-center text-white">
            <h1 class="fw-bold text-center">Daftar Kategori Dataset</h1>
            <p class="py-3 text-center">
              Pada halaman ini Anda dapat menemukan kumpulan data yang secara spesifik 
               sesuai dengan kategorinya dan terpublish dari suatu organisasi pemerintahan yang ada di Surabaya.
            </p>
          </div>
        </div>
      </div>
    </section>
    <!-- end header -->

    <!-- total count  -->
    <div id="count">
      <div class="container">
        <div class="row justify-content-center position-relative">
          <div
            class="col-12 col-md-12 box-shadow radius-2 row pt-4 py-3 justify-content-around position-absolute bg-white" style="top: -80px; z-index: 50;"
          >
          <div class="body" style="display: flex; justify-content: space-between; align-items: center;">
            <div class="dataset">
              <h2>{{ $group['title']}}</h2>
              <div style="justify-content: flex-end;">
                <img src="url({{ asset($group['image_url']) }})" alt="" />
              </div>
              <p class="d-inline c-grey">
                 <img src="{{ asset('assets/icon/data.png')}}" alt="" />
              </p>
              <p class="d-inline c-grey">
                {{ $group['package_count']}} Dataset
              </p>
              </div>
              <div>
                <img src="{{ asset('assets/img/logo-dinas 1.png')}}" alt="" style="display: block; width: 150px; filter: grayscale(100%); opacity: 0.2;"/>
              </div>
            </div>

            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- end total count -->

    <!-- content -->
    <section id="content" style="padding-top: 3rem;">
      <div class="container">
        @foreach($group['packages'] as $package)
       <a href="{{ url('kumpulan_dataset/'.$package['id']) }}" class="dataset_detail"style="text-decoration: none;">
        <div class="row p-3">
          <div class="col-3 col-md-1 align-self-center">
            <img
              src="{{ asset('assets/img/dataset/badan-perencanaan.png')}}"
              class="w-100"
              alt=""
            />
          </div>
          <div class="col-9 col-md-11 align-self-center">
            <h6>{{ $package['title'] }}</h6>
            <p class="text-secondary mb-2">                
          @if(empty($package['notes']) || $package['notes'] === 'No Description')
              {{ $package['title'] }}
          @else
              {{ $package['notes'] }}
          @endif</p>
          <p class="d-inline text-dark">
            <img src="{{ asset('assets/icon/tabler_clock.png')}}" alt="" />
            @if(empty($packageDetails['dateModified']) || $package['dateModified'] === 'Data tidak memiliki tanggal modifikasi')
            {{ $package['dateCreated'] }}
        @else
            {{ $package['dateModified'] }}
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
            <img src="{{ asset('assets/icon/bi_building.png')}}" alt="" /> {{ $package['organization'] }}
          </p>
          </div>
        </div>
        </a>
    @endforeach
        </div>
      </div>
    </section>
    <!-- end content -->

    <!-- Pagination -->
    <div class="row">
      <section class="justify-content-center col-12 d-flex mt-5">
        <ul class="pagination pagination-lg">
          {{-- Loop through the pages --}}
          @foreach($pagination as $page)
            @if($page == 1 || $page == $pagination[count($pagination) - 1] || ($page >= $currentPage - 2 && $page <= $currentPage + 2))
              <li class="page-item {{ $currentPage == $page ? 'active' : '' }}">
                <!-- Mengubah link href dengan menambahkan query parameter 'page' -->
                <a class="page-link" href="{{ url('/kategori') }}/{{ $group['name'] }}?page={{ $page }}">{{ $page }}</a>
              </li>
            @elseif($page == $currentPage - 3 || $page == $currentPage + 3)
              <li class="page-item disabled"><span class="page-link">...</span></li>
            @endif
          @endforeach
        </ul>
      </section>
    </div>
    <footer class="bg-blue text-white">
      <div class="container py-5">
        <div class="row">
          <div class="col-12 col-md-4">
            <img src="{{ asset('assets/img/logo-web.png')}}" alt="" />
            <p class="pt-4">Open Data Pemerintah Kota Surabaya</p>
            <ul style="list-style: none; padding: 0; line-height: 40px">
              
              <li>
                <a href="{{ url('beranda') }}" style="text-decoration: none; color: white"
                  >Beranda</a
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
    <script
    src="{{asset("bootstrap/bootstrap.bundle.min.js")}}"></script>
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
  </body>
</html>
