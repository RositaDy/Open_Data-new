<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Dataset | Open Data</title>
    <link rel="stylesheet" href="{{ asset('css/kd.css') }}">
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
            <a class="nav-link active" href="dataset.html">Kumpulan Data</a>
            <a class="nav-link" href="organisasi.html">Organisasi</a>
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
            <h1 class="fw-bold text-center">Dataset</h1>
            <p class="py-3 text-center">
              Pada halaman ini Anda dapat menemukan kumpulan data yang
              terpublish dari berbagai organisasi pemerintahan di Surabaya.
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
            <div class="col-12 mb-3 col-md-3">
              <label for="topik" class="form-label">Topik</label>
              <input
                type="text"
                class="form-control"
                placeholder="Cari Topik"
                id="topik"
              />
            </div>
            <div class="col-12 mb-3 col-md-4">
              <label for="organisasi" class="form-label">Organisasi</label>
              <input
                type="text"
                class="form-control mt-0"
                placeholder="Cari Organisasi"
                id="organisasi"
              />
            </div>
            <div class="col-12 mb-3 col-md-3">
              <label for="kategori" class="form-label">Kategori</label>
              <input
                type="text"
                class="form-control"
                placeholder="Cari Kategori"
                id="kategori"
              />
            </div>
            <div class="col-12 mb-3 col-md-2 align-self-end">
              <button type="submit" class="btn btn-primary">
                <img src="{{asset('assets/icon/filter.png')}}" alt="" />Filter
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- end total count -->

    <!-- content -->
    <section id="content">
      <div class="container">
        <div class="row p-3">
          <div class="col-3 col-md-1 align-self-center">
            <img
              src="{{asset('assets/img/dataset/dinas-kesehatan.png')}}"
              class="w-100"
              alt=""
            />
          </div>
          <div class="col-9 col-md-11 align-self-center">
            <h6>
              Banyaknya Puskesmas dan Puskesmas Pembantu per Kecamatan Tahun
              2023
            </h6>
            <p class="text-secondary mb-2">
              Puskesmas dan Puskesmas Pembantu Tahun 2023
            </p>
             <p class="d-inline c-grey">
              <img src="{{asset('assets/icon/tabler_clock.png')}}" alt="" /> 09:34:14, 05 Des
              2023 &nbsp;
            </p>
            <p class="d-inline c-grey">
              <img src="{{asset('assets/icon/view.png')}}" alt="" /> 1500x &nbsp;
            </p>
            <p class="d-inline c-grey">
              <img src="{{asset('assets/icon/download.png')}}" alt="" /> 150x &nbsp;
            </p>
            <p class="d-inline c-grey">
              <img src="{{asset('assets/icon/bi_building.png')}}" alt="" /> Dinas Kesehatan
            </p>
          </div>
        </div>
        <div class="row p-3">
          <div class="col-3 col-md-1 align-self-center">
            <img
              src="{{asset('assets/img/dataset/dinas-pendidikan.png')}}"
              class="w-100"
              alt=""
            />
          </div>
          <div class="col-9 col-md-11 align-self-center">
            <h6>Jumlah SMP yang terakreditasi B</h6>
            <p class="text-secondary mb-2">This dataset has no description</p>
            <p class="d-inline c-grey">
              <img src="{{asset('assets/icon/tabler_clock.png')}}" alt="" /> 09:34:14, 05 Des
              2023 &nbsp;
            </p>
            <p class="d-inline c-grey">
              <img src="{{asset('assets/icon/view.png')}}" alt="" /> 1500x &nbsp;
            </p>
            <p class="d-inline c-grey">
              <img src="{{asset('assets/icon/download.png')}}" alt="" /> 150x &nbsp;
            </p>
            <p class="d-inline c-grey">
              <img src="{{asset('assets/icon/bi_building.png')}}" alt="" /> Dinas Pendidikan
            </p>
          </div>
        </div>
        <div class="row p-3">
          <div class="col-3 col-md-1 align-self-center">
            <img
              src="{{asset('assets/img/dataset/dinas-kesehatan-1.png')}}"
              class="w-100"
              alt=""
            />
          </div>
          <div class="col-9 col-md-11 align-self-center">
            <h6>
              Banyaknya Penerbitan Kartu Keluarga Baru per Kecamatan Tahun 2024
            </h6>
            <p class="text-secondary mb-2">
              Banyaknya Penerbitan Kartu Keluarga Baru per Kecamatan Tahun 2024
            </p>
             <p class="d-inline c-grey">
              <img src="{{asset('assets/icon/tabler_clock.png')}}" alt="" /> 09:34:14, 05 Des
              2023 &nbsp;
            </p>
            <p class="d-inline c-grey">
              <img src="{{asset('assets/icon/view.png')}}" alt="" /> 1500x &nbsp;
            </p>
            <p class="d-inline c-grey">
              <img src="{{asset('assets/icon/download.png')}}" alt="" /> 150x &nbsp;
            </p>
            <p class="d-inline c-grey">
              <img src="{{asset('assets/icon/bi_building.png')}}" alt="" /> Dinas Kesehatan
            </p>
          </div>
        </div>

        <div class="row p-3">
          <div class="col-3 col-md-1 align-self-center">
            <img
              src="{{asset('assets/img/dataset/dinas-lingkungan-hidup.png')}}"
              class="w-100"
              alt=""
            />
          </div>
          <div class="col-9 col-md-11 align-self-center">
            <h6>
              Jumlah Taman Kota dan Luasnya yang Dikelola Oleh Pemerintah Tahun
              2023
            </h6>
            <p class="text-secondary mb-2">
              Jumlah dan Luasan Taman Kota Surabaya
            </p>
            <p class="d-inline c-grey">
              <img src="{{asset('assets/icon/tabler_clock.png')}}" alt="" /> 09:34:14, 05 Des
              2023 &nbsp;
            </p>
            <p class="d-inline c-grey">
              <img src="{{asset('assets/icon/view.png')}}" alt="" /> 1500x &nbsp;
            </p>
            <p class="d-inline c-grey">
              <img src="{{asset('assets/icon/download.png')}}" alt="" /> 150x &nbsp;
            </p>
            <p class="d-inline c-grey">
              <img src="{{asset('assets/icon/bi_building.png')}}" alt="" /> Dinas Lingkungan
              Hidup
            </p>
          </div>
        </div>
        <div class="row p-3">
          <div class="col-3 col-md-1 align-self-center">
            <img
              src="{{asset('assets/img/dataset/badan-perencanaan.png')}}"
              class="w-100"
              alt=""
            />
          </div>
          <div class="col-9 col-md-11 align-self-center">
            <h6>Jumlah dokumen perencanaan pembangunan daerah yang disusun</h6>
            <p class="text-secondary mb-2">This dataset has no description</p>
            <p class="d-inline c-grey">
              <img src="{{asset('assets/icon/tabler_clock.png')}}" alt="" /> 09:34:14, 05 Des
              2023 &nbsp;
            </p>
            <p class="d-inline c-grey">
              <img src="{{asset('assets/icon/view.png')}}" alt="" /> 1500x &nbsp;
            </p>
            <p class="d-inline c-grey">
              <img src="{{asset('assets/icon/download.png')}}" alt="" /> 150x &nbsp;
            </p>
            <p class="d-inline c-grey">
              <img src="{{asset('assets/icon/bi_building.png')}}" alt="" /> Badan Perencanaan
              Pembangunan
            </p>
          </div>
        </div>

        <div class="row p-3">
          <div class="col-3 col-md-1 align-self-center">
            <img
              src="{{asset('assets/img/dataset/dinas-kesehatan.png')}}"
              class="w-100"
              alt=""
            />
            </div> 
            <div class="col-9 col-md-11 align-self-center">
              <h6>
                Banyaknya Fasilitas Kesehatan menurut Jenisnya per Kecamatan
                Tahun 2023
              </h6>
              <p class="text-secondary mb-2">This dataset has no description</p>
              <p class="d-inline c-grey">
                <img src="{{asset('assets/icon/tabler_clock.png')}}" alt="" /> 09:34:14, 05
                Des 2023 &nbsp;
              </p>
              <p class="d-inline c-grey">
                <img src="{{asset('assets/icon/view.png')}}" alt="" /> 1500x &nbsp;
              </p>
              <p class="d-inline c-grey">
                <img src="{{asset('assets/icon/download.png')}}" alt="" /> 150x &nbsp;
              </p>
              <p class="d-inline c-grey">
                <img src="{{asset('assets/icon/bi_building.png')}}" alt="" /> Dinas Kesehatan
              </p>
            </div>
          </div>

          <div class="row p-3">
            <div class="col-3 col-md-1 align-self-center">
              <img
                src="{{asset('assets/img/dataset/badan-perencanaan.png')}}"
                class="w-100"
                alt=""
              />
            </div> 
          <div class="col-9 col-md-11 align-self-center">
            <h6>Nilai Perencanaan Kinerja dalam penilaian SAKIP</h6>
            <p class="text-secondary mb-2">This dataset has no description</p>
            <p class="d-inline c-grey">
              <img src="{{asset('assets/icon/tabler_clock.png')}}" alt="" /> 09:34:14, 05 Des
              2023 &nbsp;
            </p>
            <p class="d-inline c-grey">
              <img src="{{asset('assets/icon/view.png')}}" alt="" /> 1500x &nbsp;
            </p>
            <p class="d-inline c-grey">
              <img src="{{asset('assets/icon/download.png')}}" alt="" /> 150x &nbsp;
            </p>
            <p class="d-inline c-grey">
              <img src="{{asset('assets/icon/bi_building.png')}}" alt="" /> Badan Perencanaan
              Pembangunan
            </p>
          </div>
          </div>

          <div class="row p-3">
            <div class="col-3 col-md-1 align-self-center">
              <img
                src="{{asset('assets/img/dataset/dinas-lingkungan-hidup.png')}}"
                class="w-100"
                alt=""
              />
            </div> 
          <div class="col-9 col-md-11 align-self-center">
            <h6>Jumlah peserta yang paham materi lingkungan hidup</h6>
            <p class="text-secondary mb-2">This dataset has no description</p>
            <p class="d-inline c-grey">
              <img src="{{asset('assets/icon/tabler_clock.png')}}" alt="" /> 09:34:14, 05 Des
              2023 &nbsp;
            </p>
            <p class="d-inline c-grey">
              <img src="{{asset('assets/icon/view.png')}}" alt="" /> 1500x &nbsp;
            </p>
            <p class="d-inline c-grey">
              <img src="{{asset('assets/icon/download.png')}}" alt="" /> 150x &nbsp;
            </p>
            <p class="d-inline c-grey">
              <img src="{{asset('assets/icon/bi_building.png')}}" alt="" /> Dinas Lingkungan
              Hidup
            </p>
          </div>
          </div>

          <div class="row p-3">
            <div class="col-3 col-md-1 align-self-center">
              <img
                src="{{asset('assets/img/dataset/dinas-sosial.png')}}"
                class="w-100"
                alt=""
              />
            </div> 
          <div class="col-9 col-md-11 align-self-center">
            <h6>
              Jumlah Penyandang Disabilitas Terlantar Berdasarkan Jenis Kelamin
              dan Kecamatan
            </h6>
            <p class="text-secondary mb-2">This dataset has no description</p>
            <p class="d-inline c-grey">
              <img src="{{asset('assets/icon/tabler_clock.png')}}" alt="" /> 09:34:14, 05 Des
              2023 &nbsp;
            </p>
            <p class="d-inline c-grey">
              <img src="{{asset('assets/icon/view.png')}}" alt="" /> 1500x &nbsp;
            </p>
            <p class="d-inline c-grey">
              <img src="{{asset('assets/icon/download.png')}}" alt="" /> 150x &nbsp;
            </p>
            <p class="d-inline c-grey">
              <img src="{{asset('assets/icon/bi_building.png')}}" alt="" /> Dinas Sosial
            </p>
          </div>
          </div>
        </div>
      </div>
    </section>
    <!-- end content -->

    <div class="row">
      <seciton class="justify-content-center col-12 d-flex mt-5">
        <ul class="pagination pagination-lg">
          <li class="page-item active" aria-current="page">
            <span class="page-link">1</span>
          </li>
          <li class="page-item"><a class="page-link" href="dataset2.html">2</a></li>
          <li class="page-item"><a class="page-link" href="#">3</a></li>
        </ul>
      </seciton>
    </div>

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
