<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Dataset | Open Data</title>
    <link rel="stylesheet" href="{{ asset('css/all.css') }}">
    <link
      rel="shortcut icon"
      sizes="16x16 32x32 48x48"
      href="{{ asset('assets/img/logo-web.png') }}"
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
          ><img src="{{ asset('assets/img/logo-web.png') }}" class="logo-web" alt=""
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
            <a class="nav-link" href="/">Kunjungi Open Data</a>
            <a class="nav-link" href="/dashboard">Dashboard</a>
            <a class="nav-link active" href="/validate">Validasi</a>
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

    <!-- start header -->
    <section id="content">
        <div class="container">
            <div class="search justify-content-center">
                <input type="text" placeholder="Cari Judul Dataset" id="searchInput" class="w-100" />
                <img id="searchButton" src="{{asset('assets/icon/search.png')}}" alt="Search" style="cursor:pointer;" />
              </div>
        </div>
    </section> 

    <!-- end header -->

    <!-- content -->
    <section id="content">
      <div class="container">
        @if($isSearching)
          @if(!empty($packageDetails))
              @if(isset($totalData))
                  <div class="row">
                      <div class="col">
                          <p>Terdapat {{ $totalData }} data ditemukan.</p>
                      </div>
                  </div>
              @endif
            @endif
          @endif
          <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Organisasi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($packageDetails as $package)
                <tr>
                    <td>{{ $package['id'] }}</td>
                    <td><a href="/kumpulan_dataset/{{ $package['id'] }}">{{ $package['title'] }}</a></td>
                    <td>{{ $package['nama kategori'] }}</td>
                    <td>{{ $package['nama organisasi'] }}</td>
                </tr>
                @endforeach
            </tbody>
        </table> 
      </section>
      <div class="row">
        @if($isSearching)
        @if(count($packageDetails) == 0)
          <p class="text-center">Tidak ada judul dataset yang ditemukan untuk pencarian "{{ $searchQuery }}"</p>
          @else
          <section class="justify-content-center col-12 d-flex mt-5">
            <ul class="pagination pagination-lg">
              {{-- Loop through the pages --}}
              @foreach($pagination as $page)
                @if($page == 1 || $page == $pagination[count($pagination) - 1] || ($page >= $currentPage - 2 && $page <= $currentPage + 2))
                  <li class="page-item {{ $currentPage == $page ? 'active' : '' }}">
                    <a class="page-link" href="{{ url('/validate/search') }}?q={{ urlencode($searchQuery) }}&page={{ $page }}">{{ $page }}</a>
                  </li>
                @elseif($page == $currentPage - 3 || $page == $currentPage + 3)
                  <li class="page-item disabled"><span class="page-link">...</span></li>
                @endif
              @endforeach
            </ul>
          </section>
        @endif
        @else
        <section class="justify-content-center col-12 d-flex mt-5">
          <ul class="pagination pagination-lg">
            {{-- Loop through the pages --}}
            @foreach($pagination as $page)
              @if($page == 1 || $page == $pagination[count($pagination) - 1] || ($page >= $currentPage - 2 && $page <= $currentPage + 2))
                <li class="page-item {{ $currentPage == $page ? 'active' : '' }}">
                  <a class="page-link" href="/validate?page={{ $page }}">{{ $page }}</a>
                </li>
              @elseif($page == $currentPage - 3 || $page == $currentPage + 3)
                <li class="page-item disabled"><span class="page-link">...</span></li>
              @endif
            @endforeach
          </ul>
        </section>
        @endif
      </div>     
      </div>
  </section>
    <!-- end content -->

    <footer class="bg-blue text-white">
      <div class="container py-5">
        <div class="row">
          <div class="col-12 col-md-4">
            <img src="{{ asset('assets/img/logo-web.png') }}" alt="" />
            <p class="pt-4">Open Data Pemerintah Kota Surabaya</p>
            <ul style="list-style: none; padding: 0; line-height: 40px">
              <li>
                <img src="{{ asset('assets/icon/phone.png') }}" alt="" />
                <p class="d-inline">08123456789</p>
              </li>
              <li>
                <img src="{{ asset('assets/icon/email.png') }}" alt="" />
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
                  href="/kategoril"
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
      </div>      <div class="col-12 col-md-6 pt-4">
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
                const searchInput = document.getElementById('searchInput');
                const searchButton = document.getElementById('searchButton');
            
                // Mendapatkan kata kunci pencarian dari URL jika ada
                const urlParams = new URLSearchParams(window.location.search);
                const query = urlParams.get('q');
                if (query) {
                    searchInput.value = query;
                }
            
                function doSearch() {
                    const query = searchInput.value;
                    window.location.href = `/validate/search?q=${encodeURIComponent(query)}`;
                }
            
                searchInput.addEventListener('keypress', function(e) {
                    if (e.key === 'Enter') {
                        doSearch();
                    }
                });
            
                searchButton.addEventListener('click', function() {
                    doSearch();
                });
            });
            </script>
  </body>
</html>
