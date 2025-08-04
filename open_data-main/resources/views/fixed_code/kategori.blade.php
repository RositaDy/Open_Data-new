@extends('layouts.app')

@section('content')
    <!-- start header -->
    <section
      id="headerKategori"
      style="
        background-image: url({{ asset('assets/img/background-header.png')}});
        background-size: cover;
        background-position: center center;
      "
    >
      <div class="container pt-4 mt-md-0">
        <div class="row justify-content-around">
          <div class="col-12 col-md-6 align-self-center text-white">
            <h1 class="fw-bold text-center">Kategori</h1>
            <p class="py-3 text-center">
              Halaman berikut adalah daftar kategori dari dataset yang tersedia.
            </p>
            <div class="search justify-content-center">
              <form id="searchForm">
                <input type="text" placeholder="Cari Kategori" class="w-100" id="searchInput" />
                <button type="submit" class="search-button" id="searchButton">
                    <img src="{{ asset('assets/icon/search.png') }}" alt="Search" />
                </button>
              </form>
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
          <div class="col-12 col-md-12 box-shadow radius-2 row pt-4 py-3 justify-content-around bg-white">
            @if($isSearching)
              @if(count($groupDetails) == 0)
                <p></p>
              @else
                <p>Terdapat {{ $totalData }} kategori ditemukan untuk pencarian "{{ $searchQuery }}".</p>
            @endif
              @endif
              @foreach ($groupDetails as $group)
              <a href="{{ route('kategori.detail', ['id' => $group['name']]) }}" class="col-12 col-md-4 p-4 radius-2 my-4" style="border: 2px solid #173368; width: 250px; margin: 10px 6px !important; text-decoration: none">
                  <div>
                      <img src="{{ asset($group['image_url']) }}" alt="" />
                      <h5 class="c-blue py-2">{{ $group['title'] }}</h5>
                      <p class="d-inline c-grey"><img src="{{ asset('assets/icon/data.png')}}" alt="" /></p>
                      <p class="d-inline c-grey">{{ $group['package_count'] }} Dataset </p>
                      <!-- Jika diperlukan, tambahkan informasi lainnya di sini -->
                  </div>
              </a>
              @endforeach
              <div class="row">
                @if($isSearching)
                @if(count($groupDetails) == 0)
                  <p class="text-center">Tidak ada kategori yang ditemukan untuk pencarian "{{ $searchQuery }}"</p>
                  @else
                  <section class="justify-content-center col-12 d-flex mt-5">
                    <ul class="pagination pagination-lg">
                      {{-- Loop through the pages --}}
                      @foreach($pagination as $page)
                        @if($page == 1 || $page == $pagination[count($pagination) - 1] || ($page >= $currentPage - 2 && $page <= $currentPage + 2))
                          <li class="page-item {{ $currentPage == $page ? 'active' : '' }}">
                            <a class="page-link" href="{{ url('/kategori/search') }}?q={{ urlencode($searchQuery) }}&page={{ $page }}">{{ $page }}</a>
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
                          <a class="page-link" href="{{ url('/kategori') }}?page={{ $page }}">{{ $page }}</a>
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
  </div>
</div>

@endsection
