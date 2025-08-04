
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
        <div class="collapse navbar-collapse justify-content-end" id="navbarNavAltMarkup">
          <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
            <li class="nav-item">
              <a class="nav-link {{ Request::is('beranda') ? 'active' : '' }}" aria-current="page" href="{{ url('/beranda') }}">Beranda</a>
            </li>
            
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                Dataset
              </a>
              <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="{{ url('/kumpulan_dataset') }}">Kumpulan Data</a></li>
                <li><a class="dropdown-item" href="{{ url('/kategori') }}">Kategori</a></li>
                <li><a class="dropdown-item" href="{{ url('/organisasi') }}">Organisasi</a></li>
              </ul>
            </li>

            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                Integrasi SDI
              </a>
              <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="https://data.go.id/dataset?currentPage=0&facet.field=organization,kategori,prioritas_tahun,tags,res_format&facet.limit=500&rows=20&include_private=true&resetFilter=true&kategori=&sort=prioritas_tahun%20desc&start=0&organization=kota*surabaya" target="_blank">SDI Pusat</a></li>
                <li><a class="dropdown-item" href="https://opendata.jatimprov.go.id/frontend/organisasi/237" target="_blank">SDI Jatim</a></li>
              </ul>
            </li>

            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                Publikasi
              </a>
              <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="{{ url('/rencana-terbit') }}">Rencana Terbit</a></li>
                <li><a class="dropdown-item" href="{{ url('/statistik-sektoral') }}">Buku Statistik Sektoral</a></li>
              </ul>
            </li>
            

            <li class="nav-item">
              <a class="nav-link {{ Request::is('kategori') ? 'active' : '' }}" href="{{ url('/user_guide_open_data.pdf') }}">Panduan</a>
            </li>
            <li class="nav-item">
              <a class="nav-link {{ Request::is('tentang') ? 'active' : '' }}" href="{{ url('/tentang') }}">Tentang</a>
            </li>
          </ul>
        </div>
      </div>
    </nav>