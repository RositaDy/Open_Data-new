@extends('layouts.app')

@section('content')

    <!-- start header -->
    <section id="header" style="background-color: white">
      <div class="container pt-5 mt-5 mt-md-0">
        <div class="row">
          <div class="col-12 col-md-6 align-self-center">
            <h1 class="fw-bold">Tentang Satu Data Surabaya</h1>
            <p class="py-3 c-blue">
              Satu Data adalah kebijakan tata kelola data pemerintah yang bertujuan untuk menciptakan data berkualitas, mudah diakses, dan dapat dibagipakaikan antar instansi pusat serta daerah. <strong>Kebijakan ini secara nasional tertuang dalam Peraturan Presiden Nomor 39 Tahun 2019 Tentang Satu Data Indonesia.</strong>
              <br /><br />
              <strong>Implementasi Satu Data Kota Surabaya diatur dalam Peraturan Walikota Surabaya Nomor 126 Tahun 2021 Tentang Satu Data Indonesia Tingkat Kota Surabaya.</strong> Melalui Satu Data, pemerintah Kota Surabaya berupaya untuk membangun tata kelola data yang baik demi terwujudnya transparansi dan akuntabilitas pemerintahan, serta mendukung pembangunan nasional.
              <br /><br />
              Open Data merupakan bagian dari sistem Satu Data Kota Surabaya. Open Data menyediakan data tentang Kota Surabaya untuk dapat diakses oleh masyarakat secara terbuka. <strong>Melalui Open Data, masyarakat dapat mencari, melihat, dan mengunduh data yang telah disediakan.</strong>
            </p>
          </div>
          <div class="col-12 col-md-6">
            <img src="{{asset('assets/img/header.png')}}" class="w-100" alt="" />
          </div>
        </div>
      </div>
    </section>
    <!-- end header -->

@endsection
