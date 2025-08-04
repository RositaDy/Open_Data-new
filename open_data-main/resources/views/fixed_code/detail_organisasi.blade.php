@extends('layouts.app')

@section('content')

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
            <h1 class="fw-bold text-center">Daftar Dataset Organisasi</h1>
            <p class="py-3 text-center">
              Pada halaman ini Anda dapat menemukan kumpulan data yang secara spesifik 
              terpublish dari suatu organisasi pemerintahan yang ada di Surabaya.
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
              <h2>{{ $organization['title']}}</h2>
              <div style="justify-content: flex-end;">
                <img src="{{ asset('assets/img/logo-dinas.png')}}" alt="" />
              </div>
              <p class="d-inline c-grey">
              <img src="{{ asset('assets/icon/data.png')}}" alt="" />
              </p>
              <p class="d-inline c-grey">
                {{ $organization['package_count']}} Dataset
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
        @foreach($organization['packages'] as $package)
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
                <a class="page-link" href="{{ url('/organisasi') }}/{{ $organization['name'] }}?page={{ $page }}">{{ $page }}</a>
              </li>
            @elseif($page == $currentPage - 3 || $page == $currentPage + 3)
              <li class="page-item disabled"><span class="page-link">...</span></li>
            @endif
          @endforeach
        </ul>
      </section>
    </div>
@endsection
