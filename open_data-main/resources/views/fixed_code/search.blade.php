<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dataset | Open Data</title>
    <!-- Existing CSS links -->
    <link rel="stylesheet" href="{{ asset('css/all.css') }}">
    <link rel="stylesheet" href="{{asset('bootstrap/bootstrap.min.css')}}">
    <!-- Add more CSS if needed -->
</head>
<body>

<div class="search justify-content-center">
    <input type="text" placeholder="Cari Dataset" id="searchInput" class="w-100" />
     <img id="searchButton" src="{{asset('assets/icon/search.png')}}" alt="Search" style="cursor:pointer;" />
</div>

<!-- Search Results and Pagination -->
<section id="content">
    <div class="container">
        <!-- Check if we have packageDetails -->
        @if(!empty($packageDetails))
            <!-- Display total items found if the variable exists -->
            @if(isset($totalData))
                <div class="row">
                    <div class="col">
                        <p>{{ $totalData }} packages found.</p>
                    </div>
                </div>
            @endif

            @foreach ($packageDetails as $package)
                <!-- Package Display -->
                <a class="row p-3" href="/cari/{{ $package['id'] }}">
                    <div class="col-3 col-md-1 align-self-center">
                        <img src="{{asset('assets/img/dataset/dinas-kesehatan.png')}}" class="w-100" alt=""/>
                    </div>
                    <div class="col-9 col-md-11 align-self-center">
                        <h6>{{ $package['title'] }}</h6>
                        <p class="text-secondary mb-2">
                            @if(empty($package['notes']) || $package['notes'] === 'No Description')
                                {{ $package['title'] }}
                            @else
                                {{ $package['notes'] }}
                            @endif
                        </p>
                        <!-- Example Static Data, replace or extend as needed -->
                        <p class="d-inline c-grey">
                            <img src="{{asset('assets/icon/bi_building.png')}}" alt="" /> {{ $package['nama organisasi'] }}
                        </p>
                    </div>
                </a>
            @endforeach

            <!-- Pagination -->
            <div class="row">
                <section class="justify-content-center col-12 d-flex mt-5">
                    <ul class="pagination pagination-lg">
                        {{-- Loop through the pages --}}
                        @foreach($pagination as $page)
                        @php
                            // Mengambil query pencarian yang sudah ada di URL
                            $searchQuery = request()->query('q');
                            // Mengonversi nomor halaman menjadi tautan dengan query pencarian
                            $pageLink = $searchQuery ? "/search?q=$searchQuery&page=$page" : "/cari?page=$page";
                        @endphp
                    
                        @if($page == 1 || $page == $pagination[count($pagination) - 1] || ($page >= $currentPage - 2 && $page <= $currentPage + 2))
                            <li class="page-item {{ $currentPage == $page ? 'active' : '' }}">
                                <a class="page-link" href="{{ $pageLink }}">{{ $page }}</a>
                            </li>
                        @elseif($page == $currentPage - 3 || $page == $currentPage + 3)
                            <li class="page-item disabled"><span class="page-link">...</span></li>
                        @endif
                    @endforeach
                    

                        @foreach($Allpagination as $page)
                            @if($page == 1 || $page == $pagination[count($pagination) - 1] || ($page >= $currentPage - 2 && $page <= $currentPage + 2))
                                <li class="page-item {{ $currentPage == $page ? 'active' : '' }}">
                                    <a class="page-link" href="/cari?page={{ $page }}">{{ $page }}</a>
                                </li>
                            @elseif($page == $currentPage - 3 || $page == $currentPage + 3)
                                <li class="page-item disabled"><span class="page-link">...</span></li>
                            @endif
                        @endforeach
                    </ul>
                </section>
            </div>
        @else
            <p>No packages found.</p>
        @endif
    </div>
</section>


<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const searchButton = document.getElementById('searchButton');

    function doSearch() {
        const query = searchInput.value;
        window.location.href = `/search?q=${encodeURIComponent(query)}`;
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
