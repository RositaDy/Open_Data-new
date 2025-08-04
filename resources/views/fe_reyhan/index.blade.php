<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Home | Open Data</title>
  <link
    rel="shortcut icon"
    sizes="16x16 32x32 48x48"
    href="{{asset('assets/img/logo-web.png')}}"
  />
    <link rel="stylesheet" href="{{asset('bootstrap/bootstrap.min.css')}}">
        <link rel="stylesheet" href="{{asset('plugins/owl-carousel/owl.carousel.min.css')}}">
    <link rel="stylesheet" href="{{asset('plugins/font-awesome/all.min.css')}}">
    <link rel="stylesheet" href="{{ asset('css/all.css') }}" />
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
            <a class="nav-link active" aria-current="page" href="/">Beranda</a>
            <a class="nav-link" href="dataset.html">Kumpulan Data</a>
            <a class="nav-link" href="organisasi.html">Organisasi</a>
            <a class="nav-link" href="kategori.html">Kategori</a>
            <a class="nav-link" href="tentang.html">Tentang</a>
            <a class="nav-link login" href="/login">Log in</a>
          </div>
        </div>
      </div>
    </nav>

    <!-- start header -->
    <section id="header">
      <div class="container pt-4 mt-md-0">
        <div class="row">
          <div class="col-12 col-md-6 align-self-center">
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
              <input type="text" placeholder="Temukan Data" />
            <img src="{{asset('assets/icon/search.png')}}" alt="" />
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
          <div
            class="col-12 col-md-8 box-shadow radius-2 row pt-4 py-3 justify-content-center bg-white"
          >
            <div class="col-12 col-md-4 text-center">
              <h1 class="c-blue fw-bold">1066</h1>
              <p class="c-blue">Dataset</p>
            </div>
            <div class="col-12 col-md-4 text-center">
              <h1 class="c-blue fw-bold">68</h1>
              <p class="c-blue">Organisasi</p>
            </div>
            <div class="col-12 col-md-4 text-center">
              <h1 class="c-blue fw-bold">16</h1>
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
            <div class="col-12 col-md-10 row box-shadow my-4 radius-1 p-3">
              <div class="col-2 align-self-center">
                <img src="{{asset('assets/icon/category.png')}}" class="w-100" alt="" />
              </div>
              <div class="col-10 align-self-center">
                <h3 class="c-blue">Kategori</h3>
                <p>Lihat Kategori Dataset</p>
              </div>
            </div>
            <div class="col-12 col-md-10 row box-shadow my-4 radius-1 p-3">
              <div class="col-2 align-self-center">
                <img src="{{asset('assets/icon/organisasi.png')}}" class="w-100" alt="" />
              </div>
              <div class="col-10 align-self-center">
                <h3 class="c-blue">Organisasi</h3>
                <p>Lihat Daftar Organisasi Pemenerintahan Kota Surabaya</p>
              </div>
            </div>
          </div>
          <div class="col-12 col-md-6">
            <img src="{{asset('assets/img/whyus.png')}}" class="w-100" alt="" />
          </div>
        </div>
      </div>
    </div>
    <!-- end about -->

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
              <div class="item">
                <a class="linkberanda" href="/kumpulan_dataset">
                <img src="{{asset('assets/img/dataset/Rectangle 18.png')}}" alt="" />
                <h5>Jumlah Peserta KB Aktif</h5>
                <p>This dataset has no description</p>
              </a>
              </div>
              <div class="item">
                <img src="{{asset('assets/img/dataset/Rectangle 19.png')}}" alt="" />
                <h5>Total PDRB ADHK</h5>
                <p>This dataset has no description</p>
              </div>
              <div class="item">
                <img src="{{asset('assets/img/dataset/Rectangle 20.png')}}" alt="" />
                <h5>
                  Jumlah Taman Kota dan Luasnya yang Dikelola Oleh Pemerintah
                  Tahun 2023
                </h5>
                <p>This dataset has no description</p>
              </div>
              <div class="item">
                <img src="{{asset('assets/img/dataset/Rectangle 18.png')}}" alt="" />
                <h5>Jumlah pasangan usia subur</h5>
                <p>This dataset has no description</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- end dataset -->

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
            <div class="col-12 col-md-4 radius-3 banner-image">
              <div class="image">
                <img
                  src="{{asset('assets/img/organisasi/Rectangle 17.png')}}"
                  width="100%"
                  height="300px"
                />
              </div>
              <div class="caption ml-4 mr-4">
                <h1 class="text-white">12</h1>
                <span class="text-white">Dataset</span>
                <p class="fw-bold text-white">
                  Badan Penanggulangan Bencana Daerah
                </p>
              </div>
            </div>
            <div class="col-12 col-md-4 radius-3 banner-image">
              <div class="image">
                <img
                  src="{{asset('assets/img/organisasi/Rectangle 25.png')}}"
                  width="100%"
                  height="300px"
                />
              </div>
              <div class="caption ml-4 mr-4">
                <h1 class="text-white">4</h1>
                <span class="text-white">Dataset</span>
                <p class="fw-bold text-white">Bagian Organisasi</p>
              </div>
            </div>
            <div class="col-12 col-md-4 radius-3 banner-image">
              <div class="image">
                <img
                  src="{{asset('assets/img/organisasi/Rectangle 26.png')}}"
                  width="100%"
                  height="300px"
                />
              </div>
              <div class="caption ml-4 mr-4">
                <h1 class="text-white">8</h1>
                <span class="text-white">Dataset</span>
                <p class="fw-bold text-white">
                  Dinas Komunikasi dan Informatika
                </p>
              </div>
            </div>
          </div>
          <div class="col-12 row">
            <div class="col-12 col-md-5 radius-3 banner-image">
              <div class="image">
                <img
                  src="{{asset('assets/img/organisasi/Rectangle 27.png')}}"
                  width="100%"
                  height="300px"
                />
              </div>
              <div class="caption ml-4 mr-4">
                <h1 class="text-white">35</h1>
                <span class="text-white">Dataset</span>
                <p class="fw-bold text-white">Dinas Lingkungan Hidup</p>
              </div>
            </div>
            <div class="col-12 col-md-7 radius-3 banner-image">
              <div class="image">
                <img
                  src="{{asset('assets/img/organisasi/Rectangle 28.png')}}"
                  width="100%"
                  height="300px"
                />
              </div>
              <div class="caption ml-4 mr-4">
                <h1 class="text-white">15</h1>
                <span class="text-white">Dataset</span>
                <p class="fw-bold text-white">
                  Dinas Koperasi Usaha Kecil dan menengah dan Perdagangan
                </p>
              </div>
            </div>
          </div>
        </div>
        <div class="row justify-content-center pt-3">
          <a href="organisasi.html" class="btn-main">Selengkapnya</a>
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
                  href="kategori.html"
                  style="text-decoration: none; color: white"
                  >Kategori Data</a
                >
              </li>

              <li>
                <a
                  href="organisasi.html"
                  style="text-decoration: none; color: white"
                  >Organisasi</a
                >
              </li>
              <li>
                <a
                  href="tentang.html"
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
