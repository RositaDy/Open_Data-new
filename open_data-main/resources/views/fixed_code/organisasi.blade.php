@extends('layouts.app')

@section('content')

    <!-- start header -->
    <section
      id="headerOrganisasi"
      style="
        background-image: url({{asset('assets/img/background-header.png')}});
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
              <input type="text" placeholder="Cari Organisasi" class="w-100" id="searchInput" />
              <img src="{{ asset('assets/icon/search.png') }}" alt="Search"/>
              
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
              @if(count($organizationDetails) == 0)
                <p></p>
              @else
                <p>Terdapat {{ $totalData }} organisasi ditemukan untuk pencarian "{{ $searchQuery }}".</p>
            @endif
              @endif
              @foreach ($organizationDetails as $organization)
                <div class="card mt-4" style="width: 18rem;">
                  <a href="{{ route('organisasi.detail', ['id' => $organization['name']]) }}" style="text-decoration: none;">
                    <!-- @if(file_exists(public_path('assets/img/organisasi/foto-opd/'.$organization['name'].'.jpg'))) 
                      <img src="{{ asset('assets/img/organisasi/foto-opd/'.$organization['name'].'.jpg')}}" class="card-img-top" alt="..." style="padding-top: 15px;" height="190">
                    @else
                      <img src="{{ asset('assets/img/organisasi/gedung-pemkot.jpg')}}" class="card-img-top" alt="..." style="padding-top: 15px;">
                    @endif -->
                    @if($organization["image_display_url"] != '' || $organization["image_display_url"] != null) 
                      <img src="{{ $organization['image_display_url'] }}" class="card-img-top" alt="..." style="padding-top: 15px;" height="190">
                    @else
                      <img src="{{ asset('assets/img/organisasi/gedung-pemkot.jpg')}}" class="card-img-top" alt="..." style="padding-top: 15px;">
                    @endif
                    <div class="card-body">
                      <h4 class="c-grey py-2">{{ $organization['package_count'] }} Dataset</h4>
                      @if (strlen($organization['title']) > 35)
                          <h5 class="c-blue py-2">{{ substr($organization['title'], 0, 32) }}...</h5>
                      @else
                          <h5 class="c-blue py-2">{{ $organization['title'] }}</h5>
                      @endif
                      
                    </div>
                  </a>
                </div>
              @endforeach
              <div class="row">
                @if($isSearching)
                @if(count($organizationDetails) == 0)
                  <p class="text-center">Tidak ada organisasi yang ditemukan untuk pencarian "{{ $searchQuery }}"</p>
                  @else
                  <section class="justify-content-center col-12 d-flex mt-5">
                    <ul class="pagination pagination-lg">
                      {{-- Loop through the pages --}}
                      @foreach($pagination as $page)
                        @if($page == 1 || $page == $pagination[count($pagination) - 1] || ($page >= $currentPage - 2 && $page <= $currentPage + 2))
                          <li class="page-item {{ $currentPage == $page ? 'active' : '' }}">
                            <a class="page-link" href="{{ url('/organisasi/search') }}?q={{ urlencode($searchQuery) }}&page={{ $page }}">{{ $page }}</a>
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
                          <a class="page-link" href="{{ url('/organisasi') }}?page={{ $page }}">{{ $page }}</a>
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

<script>
  document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.querySelector('.search input');
        
        function doSearch() {
            const query = searchInput.value.trim();
            if (query !== '') {
                window.location.href = '{{ url("/")}}'+`/organisasi/search?q=${encodeURIComponent(query)}`;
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
  console.log('{{ $currentPage }}');
</script>

@endsection