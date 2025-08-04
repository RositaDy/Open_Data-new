@extends('layouts.app')

@section('content')

    <!-- start header -->
    <section
      id="headerOrganisasi"
      style="
        background-image: url({{ asset('assets/img/background-header.png') }});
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
              dipublikasikan dari berbagai organisasi pemerintahan di Surabaya.
            </p>
            <div class="search justify-content-center">
              <input type="text" placeholder="Cari Judul Dataset" id="searchInput" class="w-100" />
              <img id="searchButton" src="{{asset('assets/icon/search.png')}}" alt="Search" style="cursor:pointer;" />
          </div>
          </div>
        </div>
      </div>
    </section>
    <!-- end header -->

    <!-- total count  -->
    {{-- <div id="count">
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
                <img src="{{ asset('assets/icon/filter.png') }}" alt="" />Filter
              </button>
            </div>
          </div>
        </div>
      </div>
    </div> --}}
    <!-- end total count -->

    <!-- content -->
    <section id="content">
      <div class="container">
          @if(!empty($packageDetails))
            @if(isset($totalData))
            <div style="padding-left: 30px; padding-top: 30px">
              <h4><strong>{{ $totalData ? $totalData : 0 }} data ditemukan</strong></h4>
            </div>
                
            @endif
          @endif

              @foreach ($packageDetails as $package)
                  <a class="row p-3" href="{{ url('kumpulan_dataset/'.$package['id']) }}">
                      <div class="col-3 col-md-1 align-self-center">
                          <img src="{{ asset('assets/img/dataset/data.png') }}" class="w-100" alt=""/>
                      </div>
                      <div class="col-9 col-md-11 align-self-center">
                          <h6>{{ $package['title'] }}</h6>
                          <p class="text-secondary mb-2">
                              @if(empty($package['notes']) || $package['notes'] === 'No Description')
                                 {{"-"}}
                              @else
                                  {{ $package['notes'] }}
                              @endif
                          </p>
                          <p class="d-inline text-dark">
                            <img src="{{ asset('assets/icon/tabler_clock.png')}}" alt="" />
                            @if(empty($package['dateModified']) || $package['dateModified'] === 'Data tidak memiliki tanggal modifikasi')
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
                            <img src="{{ asset('assets/icon/bi_building.png')}}" alt="" /> {{ $package['nama organisasi'] }}
                          </p>
                      </div>
                  </a>
              @endforeach
          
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
                    <a class="page-link" href="{{ url('/kumpulan_dataset/search') }}?q={{ urlencode($searchQuery) }}&page={{ $page }}">{{ $page }}</a>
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
                  <a class="page-link" href="{{ url('kumpulan_dataset?page='.$page) }}">{{ $page }}</a>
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

  <script>
    document.addEventListener('DOMContentLoaded', function() {
          const searchInput = document.querySelector('.search input');
          
          function doSearch() {
              const query = searchInput.value.trim();
              if (query !== '') {
                  window.location.href = '{{ url("/")}}'+`/kumpulan_dataset/search?q=${encodeURIComponent(query)}`;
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

  <!-- end content -->
  @endsection