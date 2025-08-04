@extends('layouts.app')

@section('content')
<style>
    .custom-pagination-wrapper {
        background-color: transparent !important;
        padding: 10px 0;
        text-align: center;
    }

    .custom-pagination-wrapper nav,
    .custom-pagination-wrapper .pagination,
    .custom-pagination-wrapper .page-item,
    .custom-pagination-wrapper .page-link {
        background-color: transparent !important;
        box-shadow: none !important;
    }

    .custom-pagination-wrapper .page-link {
        color: #0056b3 !important;
        background-color: #fff !important;
        border: 1px solid #dee2e6 !important;
        border-radius: 6px !important;
        padding: 0.35rem 0.75rem !important;
        font-weight: 500;
    }

    .custom-pagination-wrapper .page-item.active .page-link {
        font-weight: 700;
        color: #000 !important;
        background-color: #fff !important;
        border: 2px solid #0056b3 !important;
    }

    .custom-pagination-wrapper .page-item.disabled .page-link {
        color: #aaa !important;
        background-color: #f8f9fa !important;
    }

    .custom-pagination-wrapper .page-link:hover {
        background-color: #f1f1f1 !important;
        color: #0a58ca !important;
    }
</style>


<div class="container mt-4">

    <!-- Tabs navigasi -->
    <ul class="nav nav-tabs" id="metadataTabs" role="tablist">
        <li class="nav-item">
            <a class="nav-link {{ request('tab', 'kegiatan') === 'kegiatan' ? 'active' : '' }}"
               href="{{ route('metadata.index', array_merge(request()->except('page'), ['tab' => 'kegiatan'])) }}">
                Metadata Statistik Kegiatan
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request('tab') === 'variabel' ? 'active' : '' }}"
               href="{{ route('metadata.index', array_merge(request()->except('page'), ['tab' => 'variabel'])) }}">
                Metadata Statistik Variabel
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request('tab') === 'indikator' ? 'active' : '' }}"
               href="{{ route('metadata.index', array_merge(request()->except('page'), ['tab' => 'indikator'])) }}">
                Metadata Statistik Indikator
            </a>
        </li>
    </ul>

    <!-- Baris bawah tab: Tampilkan per halaman + Filter -->
    <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2">
        <!-- Per page dropdown -->
        <form method="GET" action="{{ route('metadata.index') }}" class="d-flex align-items-center gap-2">
            <label for="per_page" class="form-label mb-0">Tampilkan</label>
            <select name="per_page" id="per_page" onchange="this.form.submit()" class="form-select form-select-sm w-auto">
                @foreach([10, 25, 50, 100] as $limit)
                    <option value="{{ $limit }}" {{ request('per_page', 10) == $limit ? 'selected' : '' }}>
                        {{ $limit }}
                    </option>
                @endforeach
            </select>
            <span class="mb-0"></span>
            <input type="hidden" name="tab" value="{{ request('tab', 'kegiatan') }}">
            @if(request('search'))
                <input type="hidden" name="search" value="{{ request('search') }}">
            @endif
        </form>

        <!-- Filter input -->
        <form method="GET" action="{{ route('metadata.index') }}" class="d-flex gap-2">
            <input type="text" name="search" class="form-control form-control-sm" placeholder="Filter..." value="{{ request('search') }}">
            <input type="hidden" name="tab" value="{{ request('tab', 'kegiatan') }}">
            <button type="submit" class="btn btn-outline-secondary btn-sm">Cari</button>
            @if(request('search'))
                <a href="{{ route('metadata.index', array_merge(request()->except('search'), ['tab' => request('tab', 'kegiatan')])) }}" class="btn btn-outline-danger btn-sm">Reset</a>
            @endif
        </form>
    </div>

    <!-- Isi tab -->
    <div class="tab-content mt-3">
        <div class="tab-pane fade {{ request('tab', 'kegiatan') === 'kegiatan' ? 'show active' : '' }}">
            @include('fixed_code.partials.kegiatan_table', ['kegiatan' => $kegiatan])
        </div>
        <div class="tab-pane fade {{ request('tab') === 'variabel' ? 'show active' : '' }}">
            @include('fixed_code.partials.variabel_table', ['variabel' => $variabel])
        </div>
        <div class="tab-pane fade {{ request('tab') === 'indikator' ? 'show active' : '' }}">
            @include('fixed_code.partials.indikator_table', ['indikator' => $indikator])
        </div>
    </div>
</div>
@endsection