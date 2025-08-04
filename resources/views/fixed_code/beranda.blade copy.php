<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Beranda | Open Data</title>
    <link rel="stylesheet" href="{{ asset('css/all.css') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
  <link
    rel="shortcut icon"
    sizes="16x16 32x32 48x48"
    href="{{asset('assets/img/logo-web.png')}}"
  />
    <link rel="stylesheet" href="{{asset('bootstrap/bootstrap.min.css')}}">
        <link rel="stylesheet" href="{{asset('plugins/owl-carousel/owl.carousel.min.css')}}">
      <link rel="stylesheet" href="{{asset('plugins/fontawesome-free/css/all.min.css')}}">
    <link rel="stylesheet" href="{{asset('css/style.css')}}">
  </head>
  <body>
    <nav class="navbar navbar-expand-lg">
      <div class="container-fluid">
        <a class="navbar-brand" href="{{ url('/beranda') }}"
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
            <a class="nav-link active" aria-current="page" href="{{ url('/beranda') }}">Beranda</a>
            <a class="nav-link" href="{{ url('/kumpulan_dataset') }}">Kumpulan Data</a>
            <a class="nav-link" href="{{ url('/organisasi') }}">Organisasi</a>
            <a class="nav-link" href="{{ url('/kategori') }}">Kategori</a>
            <a class="nav-link" href="{{ url('/tentang') }}">Tentang</a>
            {{-- <a class="nav-link login" href="{{ url('login') }}">Log in</a> --}}
          </div>
        </div>
      </div>
    </nav>

    <!-- start header -->
    <section id="header">
      <div class="container pt-4 mt-md-0">
        <div class="row">
          <div class="col-12 col-md-6 align-self-center">
            {{ url('') }}
            <h1 class="fw-bold">
              Satu Data Surabaya
              <span class="c-blue">Website Resmi Pemerintah Kota Surabaya</span>
            </h1>
            <p class="py-3">
              Jelajahi kumpulan data terbuka di Surabaya untuk meningkatkan
              aksesibilitas informasi dan mempromosikan transparansi dengan
              menyediakan akses ke data yang relevan dan penting untuk
              masyarakat.
            </p>
            <div class="search">
              <input type="text" placeholder="Temukan Data" id="searchInput" />
              <img id="searchButton" src="{{asset('assets/icon/search.png')}}" alt="Search" style="cursor:pointer;"/>
            </div>
          </div>
          <div class="col-12 col-md-6">
            <img src="{{asset('assets/img/header.png')}}" class="w-100" alt="" />
          </div>
        </div>
      </div>
    </section>
    <!-- end header -->

    <!-- total count  -->
    <div id="count">
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-12 col-md-8 box-shadow radius-2 row pt-4 py-3 justify-content-center bg-white">
            <div class="col-12 col-md-4 text-center">
              <a href="{{ route('kumpulan_dataset') }}" class="c-blue fw-bold" style="text-decoration: none;">
                <h1>{{ $packageCount }}</h1>
              </a>
              <p class="c-blue">Dataset</p>
            </div>
            <div class="col-12 col-md-4 text-center">
              <a href="{{ route('organisasi.index') }}" class="c-blue fw-bold" style="text-decoration: none;">
                <h1>{{ $organizationCount }}</h1>
              </a>
              <p class="c-blue">Organisasi</p>
            </div>
            <div class="col-12 col-md-4 text-center">
              <a href="{{ route('kategori.index') }}" class="c-blue fw-bold" style="text-decoration: none;">
                <h1>{{ $groupCount }}</h1>
              </a>
              <p class="c-blue">Kategori</p>
            </div>
          </div>
        </div>
      </div>
    </div>    
    <!-- end total count -->

    <!-- start about-->
    <div id="about">
      <div class="container">
        <div class="row">
          <div class="col-12 col-md-6">
            <h6 class="c-blue">OPEN DATA SURABAYA</h6>
            <h2 class="fw-bold">Apa itu Open Data?</h2>
            <p class="py-2">
              Website Open Data Surabaya adalah portal yang menyediakan akses ke
              berbagai dataset terbuka yang berkaitan dengan berbagai aspek
              kehidupan di Kota Surabaya, seperti pemerintahan, lingkungan,
              transportasi, pendidikan, dan lain-lain. Melalui website ini,
              masyarakat dapat mengakses data secara gratis dan menggunakan
              informasi tersebut untuk berbagai tujuan, termasuk riset,
              pengembangan aplikasi, pengambilan keputusan, dan lainnya.
            </p>
            <a href="{{ route('kategori.index') }}" class="text-decoration-none" style="text-decoration: none;">
              <div class="col-12 col-md-10 row box-shadow my-4 radius-1 p-3">
                <div class="col-2 align-self-center">
                  <img src="{{asset('assets/icon/category.png')}}" class="w-100" alt="" />
                </div>
                <div class="col-10 align-self-center">
                  <h3 class="c-blue">Kategori</h3>
                  <p>Lihat Kategori Dataset</p>
                </div>
              </div>
            </a>
            <a href="{{ route('organisasi.index') }}" class="text-decoration-none" style="text-decoration: none;">
              <div class="col-12 col-md-10 row box-shadow my-4 radius-1 p-3">
                <div class="col-2 align-self-center">
                  <img src="{{asset('assets/icon/organisasi.png')}}" class="w-100" alt="" />
                </div>
                <div class="col-10 align-self-center">
                  <h3 class="c-blue">Organisasi</h3>
                  <p>Lihat Daftar Organisasi Pemerintahan Kota Surabaya</p>
                </div>
              </div>
            </a>
          </div>
          <div class="col-12 col-md-6">
            <img src="{{asset('assets/img/whyus.png')}}" class="w-100" alt="" />
          </div>
        </div>
      </div>
    </div>    
    <!-- end about -->

    <!-- start dataset -->
    <div id="dataset">
      <div class="container">
          <div class="row">
              <div class="col-12">
                  <h6 class="c-blue">DATASET</h6>
                  <h2 class="fw-bold">Lihat Dataset Terbaru</h2>
              </div>
              <div class="col-12">
                  <div class="owl-carousel owl-theme">
                      @foreach ($packageDetails as $package)
                      <div class="item">
                          <a class="linkberanda" href="/kumpulan_dataset/{{ $package['id'] }}">
                              <img src="{{asset('assets/img/dataset/data.png')}}" class="img-thumbnail" style="border-width: 3px;" alt="" />
                              <h5>{{ $package['title'] }}</h5>
                              @if(empty($package['notes']) || $package['notes'] === 'No Description')
                              {{ $package['title'] }}
                              @else
                              {{ $package['notes'] }}
                              @endif
                          </a>
                      </div>
                      @endforeach
                  </div>
              </div>
          </div>
          <div class="row justify-content-center pt-3">
              <a href="/kumpulan_dataset" class="btn-main">Selengkapnya</a>
          </div>
      </div>
  </div>  
    <!-- end dataset -->

    <!-- start organisasi -->
    <div id="organisasi">
      <div class="container">
        <div class="row">
          <div class="col-12 mb-3">
            <h6 class="c-blue">ORGANISASI</h6>
            <h2 class="fw-bold">
              Dataset Dari Organisasi Pemerintah Kota Surabaya
            </h2>
          </div>
          <div class="col-12 row">
            <div class="col-12 col-md-4 radius-3 mt-3 banner-image">
              <a href="{{url('/organisasi/dinkes')}}">
              <div class="image">
                  <img
                  src="{{asset('assets/img/organisasi/dinas kesehatan.png')}}"
                  width="100%"
                  height="300px"
                />
              </div>
              <div class="caption ml-4 mr-4">
                <h1 class="text-white">{{ $firstOrganization['package_count'] }}</h1>
                <span class="text-white">Dataset</span>
                <p class="fw-bold text-white">
                  {{ $firstOrganization['title'] }}
                </p>
              </div>
            </a>
            </div>
            <div class="col-12 col-md-4 radius-3 mt-3 banner-image">
              <a href="{{url('/organisasi/dispendik')}}">
              <div class="image">
                  <img
                  src="{{asset('assets/img/organisasi/dinas pendidikan.png')}}"
                  width="100%"
                  height="300px"
                />
                
              </div>
              <div class="caption ml-4 mr-4">
                <h1 class="text-white">{{ $secondOrganization['package_count'] }}</h1>
                <span class="text-white">Dataset</span>
                <p class="fw-bold text-white">{{ $secondOrganization['title'] }}</p>
              </div>
            </a>
            </div>
            <div class="col-12 col-md-4 radius-3 mt-3 banner-image">
              <a href="{{url('/organisasi/dispendukcapil')}}">
              <div class="image">
                  <img
                  src="{{asset('assets/img/organisasi/disdukcapil.png')}}"
                  width="100%"
                  height="300px"
                />
                
              </div>
              <div class="caption ml-4 mr-4">
                <h1 class="text-white">{{ $thirdOrganization['package_count'] }}</h1>
                <span class="text-white">Dataset</span>
                <p class="fw-bold text-white">
                  {{ $thirdOrganization['title'] }}
                </p>
              </div>
            </a>
            </div>
          </div>
          <div class="col-12 row">
            <div class="col-12 col-md-5 radius-3 mt-3 banner-image">
              <a href="{{url('/organisasi/dlh')}}">
              <div class="image">
                  <img
                  src="{{asset('assets/img/organisasi/lingkungan hidup.png')}}"
                  width="100%"
                  height="300px"
                />
                
              </div>
              <div class="caption ml-4 mr-4">
                <h1 class="text-white">{{ $fourthOrganization['package_count'] }}</h1>
                <span class="text-white">Dataset</span>
                <p class="fw-bold text-white">{{ $fourthOrganization['title'] }}</p>
              </div>
            </a>
            </div>
            <div class="col-12 col-md-7 radius-3 mt-3 banner-image">
              <a href="{{url('/organisasi/dp5a')}}">
              <div class="image">
                  <img
                  src="{{asset('assets/img/organisasi/Dinas Pemberdayaan Perempuan.png')}}"
                  width="100%"
                  height="300px"
                />
                
              </div>
              <div class="caption ml-4 mr-4">
                <h1 class="text-white">{{ $fifthOrganization['package_count'] }}</h1>
                <span class="text-white">Dataset</span>
                <p class="fw-bold text-white">
                  {{ $fifthOrganization['title'] }}
                </p>
              </div>
            </a>
            </div>
          </div>
        </div>
        <div class="row justify-content-center pt-3">
          <a href="{{url('/organisasi')}}" class="btn-main">Selengkapnya</a>
      </div>
      </div>
    </div>

    <!-- end organisasi -->

    <footer class="bg-blue text-white">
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
    <script>
      document.addEventListener('DOMContentLoaded', function() {
          const searchInput = document.querySelector('.search input');
          
          function doSearch() {
              const query = searchInput.value.trim();
              if (query !== '') {
                  window.location.href = `/kumpulan_dataset/search?q=${encodeURIComponent(query)}`;
              }
          }
          
          searchInput.addEventListener('keypress', function(e) {
              if (e.key === 'Enter') {
                  doSearch();
              }
          });
          
          document.querySelector('.search img').addEventListener('click', function() {
              doSearch();
          });
      });
  </script>
  
  </body>
</html>
