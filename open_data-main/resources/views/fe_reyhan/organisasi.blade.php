<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Organisasi | Open Data</title>
  <link
    rel="shortcut icon"
    sizes="16x16 32x32 48x48"
    href="{{asset('assets/img/logo-web.png')}}"
  />
    <link rel="stylesheet" href="{{asset('bootstrap/bootstrap.min.css')}}">
        <link rel="stylesheet" href="{{asset('plugins/owl-carousel/owl.carousel.min.css')}}">
    <link rel="stylesheet" href="{{asset('plugins/font-awesome/all.min.css')}}">
 <link rel="stylesheet" href="{{asset('css/style.css')}}">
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
            <a class="nav-link" href="/beranda">Beranda</a>
            <a class="nav-link" href="dataset.html">Kumpulan Data</a>
            <a class="nav-link active" href="organisasi.html">Organisasi</a>
            <a class="nav-link" href="kategori.html">Kategori</a>
            <a class="nav-link" href="tentang.html">Tentang</a>
            <a class="nav-link login" href="/login">Log in</a>
          </div>
        </div>
      </div>
    </nav>

    <!-- start header -->
    <section
      id="headerOrganisasi"
      style="
        background-image: url(assets/img/background-header.png);
        background-size: cover;
        background-position: center center;
      "
    >
      <div class="container pt-4 mt-md-0">
        <div class="row justify-content-around">
          <div class="col-12 col-md-6 align-self-center text-white">
            <h1 class="fw-bold text-center">Organisasi</h1>
            <p class="py-3 text-center">
              Halaman berikut adalah daftar Organisasi dan Perangkat Daerah (PD)
              yang berkontribusi dalam membangun ekosistem data yang terbuka dan
              terpercaya melalui publikasi data di Kota Surabaya.
            </p>
            <div class="search justify-content-center">
              <input type="text" placeholder="Cari Organisasi" class="w-100" />
            <img src="{{asset('assets/icon/search.png')}}" alt="" />
            </div>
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
            class="col-12 col-md-12 box-shadow radius-2 row pt-4 py-3 justify-content-around bg-white"
          >
            <div
              class="col-12 col-md-3 p-4 mx-1 radius-2 my-4"
              style="border: 2px solid #173368"
            >
              <img src="{{asset('assets/img/logo-dinas.png')}}" alt="" />
              <h5 class="c-blue py-2">
                Badan Kepegawaian dan Pengembangan Sumber daya Manusia
              </h5>
              <p class="d-inline c-grey">
                1 <img src="{{asset('assets/icon/data.png')}}" alt="" />
              </p>
              <p class="d-inline c-grey">
                10x <img src="{{asset('assets/icon/view.png')}}" alt="" />
              </p>
              <p class="d-inline c-grey">
                2x <img src="{{asset('assets/icon/download.png')}}" alt="" />
              </p>
            </div>
            <div
              class="col-12 col-md-3 p-4 mx-2 radius-2 my-4"
              style="border: 2px solid #173368"
            >
              <img src="{{asset('assets/img/logo-dinas.png')}}" alt="" />
              <h5 class="c-blue py-2">Badan Kesatuan Bangsa dan Politik</h5>
              <p class="d-inline c-grey">
                1 <img src="{{asset('assets/icon/data.png')}}" alt="" />
              </p>
              <p class="d-inline c-grey">
                10x <img src="{{asset('assets/icon/view.png')}}" alt="" />
              </p>
              <p class="d-inline c-grey">
                2x <img src="{{asset('assets/icon/download.png')}}" alt="" />
              </p>
            </div>
            <div
              class="col-12 col-md-3 p-4 mx-2 radius-2 my-4"
              style="border: 2px solid #173368"
            >
              <img src="{{asset('assets/img/logo-dinas.png')}}" alt="" />
              <h5 class="c-blue py-2">Badan Penanggulangan Bencana Daerah</h5>
              <p class="d-inline c-grey">
                1 <img src="{{asset('assets/icon/data.png')}}" alt="" />
              </p>
              <p class="d-inline c-grey">
                10x <img src="{{asset('assets/icon/view.png')}}" alt="" />
              </p>
              <p class="d-inline c-grey">
                2x <img src="{{asset('assets/icon/download.png')}}" alt="" />
              </p>
            </div>

            <div
              class="col-12 col-md-3 p-4 mx-2 radius-2 my-4"
              style="border: 2px solid #173368"
            >
              <img src="{{asset('assets/img/logo-dinas.png')}}" alt="" />
              <h5 class="c-blue py-2">Badan Pendapatan Daerah</h5>
              <p class="d-inline c-grey">
                1 <img src="{{asset('assets/icon/data.png')}}" alt="" />
              </p>
              <p class="d-inline c-grey">
                10x <img src="{{asset('assets/icon/view.png')}}" alt="" />
              </p>
              <p class="d-inline c-grey">
                2x <img src="{{asset('assets/icon/download.png')}}" alt="" />
              </p>
            </div>
            <div
              class="col-12 col-md-3 p-4 mx-2 radius-2 my-4"
              style="border: 2px solid #173368"
            >
              <img src="{{asset('assets/img/logo-dinas.png')}}" alt="" />
              <h5 class="c-blue py-2">
                Badan Pengelolan keuangan dan Aset Daerah
              </h5>
              <p class="d-inline c-grey">
                1 <img src="{{asset('assets/icon/data.png')}}" alt="" />
              </p>
              <p class="d-inline c-grey">
                10x <img src="{{asset('assets/icon/view.png')}}" alt="" />
              </p>
              <p class="d-inline c-grey">
                2x <img src="{{asset('assets/icon/download.png')}}" alt="" />
              </p>
            </div>
            <div
              class="col-12 col-md-3 p-4 mx-2 radius-2 my-4"
              style="border: 2px solid #173368"
            >
              <img src="{{asset('assets/img/logo-dinas.png')}}" alt="" />
              <h5 class="c-blue py-2">Badan Kesatuan Bangsa dan Politik</h5>
              <p class="d-inline c-grey">
                1 <img src="{{asset('assets/icon/data.png')}}" alt="" />
              </p>
              <p class="d-inline c-grey">
                10x <img src="{{asset('assets/icon/view.png')}}" alt="" />
              </p>
              <p class="d-inline c-grey">
                2x <img src="{{asset('assets/icon/download.png')}}" alt="" />
              </p>
            </div>
            <div
              class="col-12 col-md-3 p-4 mx-2 radius-2 my-4"
              style="border: 2px solid #173368"
            >
              <img src="{{asset('assets/img/logo-dinas.png')}}" alt="" />
              <h5 class="c-blue py-2">Badan Penanggulangan Bencana Daerah</h5>
              <p class="d-inline c-grey">
                1 <img src="{{asset('assets/icon/data.png')}}" alt="" />
              </p>
              <p class="d-inline c-grey">
                10x <img src="{{asset('assets/icon/view.png')}}" alt="" />
              </p>
              <p class="d-inline c-grey">
                2x <img src="{{asset('assets/icon/download.png')}}" alt="" />
              </p>
            </div>
            <div
              class="col-12 col-md-3 p-4 mx-2 radius-2 my-4"
              style="border: 2px solid #173368"
            >
              <img src="{{asset('assets/img/logo-dinas.png')}}" alt="" />
              <h5 class="c-blue py-2">Badan Pendapatan Daerah</h5>
              <p class="d-inline c-grey">
                1 <img src="{{asset('assets/icon/data.png')}}" alt="" />
              </p>
              <p class="d-inline c-grey">
                10x <img src="{{asset('assets/icon/view.png')}}" alt="" />
              </p>
              <p class="d-inline c-grey">
                2x <img src="{{asset('assets/icon/download.png')}}" alt="" />
              </p>
            </div>
            <div
              class="col-12 col-md-3 p-4 mx-2 radius-2 my-4"
              style="border: 2px solid #173368"
            >
              <img src="{{asset('assets/img/logo-dinas.png')}}" alt="" />
              <h5 class="c-blue py-2">
                Badan Kepegawaian dan Pengembangan Sumber daya Manusia
              </h5>
              <p class="d-inline c-grey">
                1 <img src="{{asset('assets/icon/data.png')}}" alt="" />
              </p>
              <p class="d-inline c-grey">
                10x <img src="{{asset('assets/icon/view.png')}}" alt="" />
              </p>
              <p class="d-inline c-grey">
                2x <img src="{{asset('assets/icon/download.png')}}" alt="" />
              </p>
            </div>
            <div
              class="col-12 col-md-3 p-4 mx-2 radius-2 my-4"
              style="border: 2px solid #173368"
            >
              <img src="{{asset('assets/img/logo-dinas.png')}}" alt="" />
              <h5 class="c-blue py-2">Badan Penanggulangan Bencana Daerah</h5>
              <p class="d-inline c-grey">
                1 <img src="{{asset('assets/icon/data.png')}}" alt="" />
              </p>
              <p class="d-inline c-grey">
                10x <img src="{{asset('assets/icon/view.png')}}" alt="" />
              </p>
              <p class="d-inline c-grey">
                2x <img src="{{asset('assets/icon/download.png')}}" alt="" />
              </p>
            </div>
            <div
              class="col-12 col-md-3 p-4 mx-2 radius-2 my-4"
              style="border: 2px solid #173368"
            >
              <img src="{{asset('assets/img/logo-dinas.png')}}" alt="" />
              <h5 class="c-blue py-2">Badan Pendapatan Daerah</h5>
              <p class="d-inline c-grey">
                1 <img src="{{asset('assets/icon/data.png')}}" alt="" />
              </p>
              <p class="d-inline c-grey">
                10x <img src="{{asset('assets/icon/view.png')}}" alt="" />
              </p>
              <p class="d-inline c-grey">
                2x <img src="{{asset('assets/icon/download.png')}}" alt="" />
              </p>
            </div>
            <div
              class="col-12 col-md-3 p-4 mx-2 radius-2 my-4"
              style="border: 2px solid #173368"
            >
              <img src="{{asset('assets/img/logo-dinas.png')}}" alt="" />
              <h5 class="c-blue py-2">Badan Penanggulangan Bencana Daerah</h5>
              <p class="d-inline c-grey">
                1 <img src="{{asset('assets/icon/data.png')}}" alt="" />
              </p>
              <p class="d-inline c-grey">
                10x <img src="{{asset('assets/icon/view.png')}}" alt="" />
              </p>
              <p class="d-inline c-grey">
                2x <img src="{{asset('assets/icon/download.png')}}" alt="" />
              </p>
            </div>
            <div
              class="col-12 col-md-3 p-4 mx-2 radius-2 my-4"
              style="border: 2px solid #173368"
            >
              <img src="{{asset('assets/img/logo-dinas.png')}}" alt="" />
              <h5 class="c-blue py-2">
                Badan Kepegawaian dan Pengembangan Sumber daya Manusia
              </h5>
              <p class="d-inline c-grey">
                1 <img src="{{asset('assets/icon/data.png')}}" alt="" />
              </p>
              <p class="d-inline c-grey">
                10x <img src="{{asset('assets/icon/view.png')}}" alt="" />
              </p>
              <p class="d-inline c-grey">
                2x <img src="{{asset('assets/icon/download.png')}}" alt="" />
              </p>
            </div>
            <div
              class="col-12 col-md-3 p-4 mx-2 radius-2 my-4"
              style="border: 2px solid #173368"
            >
              <img src="{{asset('assets/img/logo-dinas.png')}}" alt="" />
              <h5 class="c-blue py-2">Badan Kesatuan Bangsa dan Politik</h5>
              <p class="d-inline c-grey">
                1 <img src="{{asset('assets/icon/data.png')}}" alt="" />
              </p>
              <p class="d-inline c-grey">
                10x <img src="{{asset('assets/icon/view.png')}}" alt="" />
              </p>
              <p class="d-inline c-grey">
                2x <img src="{{asset('assets/icon/download.png')}}" alt="" />
              </p>
            </div>
            <div
              class="col-12 col-md-3 p-4 mx-2 radius-2 my-4"
              style="border: 2px solid #173368"
            >
              <img src="{{asset('assets/img/logo-dinas.png')}}" alt="" />
              <h5 class="c-blue py-2">Badan Penanggulangan Bencana Daerah</h5>
              <p class="d-inline c-grey">
                1 <img src="{{asset('assets/icon/data.png')}}" alt="" />
              </p>
              <p class="d-inline c-grey">
                10x <img src="{{asset('assets/icon/view.png')}}" alt="" />
              </p>
              <p class="d-inline c-grey">
                2x <img src="{{asset('assets/icon/download.png')}}" alt="" />
              </p>
            </div>
            <div class="row">
              <seciton class="justify-content-center col-12 d-flex mt-5">
                <ul class="pagination pagination-lg">
                  <li class="page-item active" aria-current="page">
                    <span class="page-link">1</span>
                  </li>
                  <li class="page-item"><a class="page-link" href="#">2</a></li>
                  <li class="page-item"><a class="page-link" href="#">3</a></li>
                </ul>
              </seciton>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- end total count -->

    <footer class="bg-blue text-white">
      <div class="container py-5">
        <div class="row">
          <div class="col-12 col-md-4">
            <img src="{{asset('assets/img/logo-web.png')}}" alt="" />
            <p class="pt-4">Open Data Pemerintah Kota Surabaya</p>
            <ul style="list-style: none; padding: 0; line-height: 40px">
              <li>
                <img src="{{asset('assets/icon/phone.png')}}" alt="" />
                <p class="d-inline">08123456789</p>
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
