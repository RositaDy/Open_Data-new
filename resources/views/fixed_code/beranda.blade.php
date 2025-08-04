@extends('layouts.app')

@section('content')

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
                          <a class="linkberanda" href="{{ url('kumpulan_dataset/'.$package['id']) }}">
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
              <a href="{{ url('kumpulan_dataset') }}" class="btn-main">Selengkapnya</a>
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
@endsection