@extends('layouts.app')

@section('custom-css')

<!-- <link href="{{ asset('bo/plugins/fullcalendar/fullcalendar.css') }}" rel="stylesheet" type="text/css">
<link href="{{ asset('bo/plugins/fullcalendar/fullcalendar.print.css') }}" rel="stylesheet" type="text/css">
<link href="{{ asset('bo/plugins/introjs/css/introjs.min.css') }}" rel="stylesheet" type="text/css"> -->

<script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.17/index.global.min.js'></script>

@endsection

@section('content')

<!-- start header -->
<section id="headerKategori" style="background-image: url({{ asset('assets/img/background-header.png')}}); background-size: cover; background-position: center center; height: 250px;">
    <div class="container pt-4 mt-md-0">
        <div class="row justify-content-around">
            <div class="col-12 col-md-6 align-self-center text-white">
                <h1 class="fw-bold text-center">Rencana Terbit</h1>
                <p class="py-3 text-center">
                    Daftar jadwal penerbitan Data Statistik Sektoral Kota Surabaya
                </p>
            </div>
        </div>
    </div>
</section>
<!-- end header -->


<div id="count">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-12 col-md-12 box-shadow radius-2 row pt-4 py-3 justify-content-around bg-white">
            <div class="col-md-3">
                <div class="d-flex">
                    <button type="button" class="btn btn-primary">Bulan Ini</button>
                    <div class="btn-group" role="group" aria-label="Basic example" style="margin-left: 10px;">
                        <button type="button" class="btn btn-primary">
                            <i class="fa fa-chevron-left"></i>
                        </button>
                        <button type="button" class="btn btn-primary">
                        <i class="fa fa-chevron-right"></i>
                        </button>
                    </div>
                </div>
            </div>
            <div class="col-md-6 text-center">
                <div id="keterangan-tabel">
                    <h3><strong>Juni 2025</strong></h3>
                </div>
            </div>
            <div class="col-md-3">
                <div class="btn-group float-end" role="group" aria-label="Basic example">
                    <button type="button" class="btn btn-primary">
                        Bulanan
                    </button>
                    <button type="button" class="btn btn-primary">
                        Tahunan
                    </button>
                    <button type="button" class="btn btn-primary">
                        List
                    </button>
                </div>
            </div>
            <br>
            <div id="calendar"></div>
        </div>
    </div>
</div>
</div>

@endsection

@section('custom-js')

<!-- <script type="text/javascript" src="{{ asset('bo/plugins/moment/moment.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('bo/plugins/jquery-ui/jquery-ui.custom.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('bo/plugins/fullcalendar/fullcalendar.min.js') }}"></script>
<script type="text/javascript" src="{{ asset('bo/custom/ayr-fullcalendar.js') }}"></script> -->

<script type="text/javascript">
    document.addEventListener('DOMContentLoaded', function() {
        const calendarEl = document.getElementById('calendar')
        const calendar = new FullCalendar.Calendar(calendarEl, {
          initialView: 'dayGridMonth',
          dayMaxEventRows: true, // for all non-TimeGrid views
  views: {
    timeGrid: {
      dayMaxEventRows: 3 // adjust to 6 only for timeGridWeek/timeGridDay
    }
  },
          events: [
    {
      id: 'a',
      title: 'my event',
      start: '2025-06-01'
    },
    {
      id: 'a',
      title: 'my event',
      start: '2025-06-01'
    },
    {
      id: 'a',
      title: 'my event',
      start: '2025-06-01'
    },
    {
      id: 'a',
      title: 'my event',
      start: '2025-06-01'
    },
    {
      id: 'a',
      title: 'my event',
      start: '2025-06-01'
    },
    {
      id: 'a',
      title: 'my event',
      start: '2025-06-01'
    },
    {
      id: 'a',
      title: 'my event',
      start: '2025-06-01'
    }
  ]
        })
        calendar.render()
      })
</script>

@endsection