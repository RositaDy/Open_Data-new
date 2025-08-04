<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Dataset | Open Data</title>
    {{-- <link rel="stylesheet" href="{{ asset('css/all.css') }}"> --}}
    <link rel="shortcut icon" sizes="16x16 32x32 48x48" href="{{ asset('assets/img/logo-web.png') }}" />
    <link rel="stylesheet" href="{{asset('bootstrap/bootstrap.min.css')}}">
    <link rel="stylesheet" href="{{asset('plugins/owl-carousel/owl.carousel.min.css')}}">
    <link rel="stylesheet" href="{{asset('plugins/fontawesome-free/css/all.min.css')}}">
    <link rel="stylesheet" href="{{asset('css/style.css')}}">
    <style>
      table {
          width: 100%;
          border-collapse: collapse;
          padding-top:10px;
      }

      th, td {
          border: 1px solid #ddd;
          padding: 8px;
          text-align: left;
      }

      th {
          background-color: #f2f2f2;
      }

      tr:nth-child(even) {
          background-color: #f9f9f9;
      }

      tr:hover {
          background-color: #f1f1f1;
      }

      th, td {
          padding: 10px;
      }

      th, td:not(:last-child) {
          padding-right: 15px; /* Add space between columns */
      }

      .filter-container {
        display: flex;
        gap: 20px; /* Adjust the gap as needed */
        margin-bottom: 20px; /* Add some space between filters and search input */
        padding-top: 10px;
      }

      .filter-item {
        flex: 1; /* Ensures all filter items take equal space */
        display: flex;
        flex-direction: column;
        margin-bottom: 10px; /* Add some space between the label and input/select */
      }

      .filter-item label {
        margin-bottom: 5px;
        font-weight: bold;
      }

      .filter-item select,
      .filter-item input,
      #q {
        padding: 5px;
        border: 1px solid #ccc;
        border-radius: 4px;
        width: 100%; /* Ensures the width is 100% of the parent */
        box-sizing: border-box; /* Ensures padding and border are included in the width */
      }

      .button-container-cari {
        display: flex;
        justify-content: center;
        margin-top: 20px;
        padding-bottom: 10px;
      }

      .button-cari {
        padding: 10px 20px;
        background-color: #173368;
        color: white;
        border: none;
        border-radius: 4px;
        cursor: pointer;
      }

      button:hover {
        background-color: #0056b3;
      }
      .modal .close {
        position: absolute;
        top: 10px;
        right: 10px;
        font-size: 1.5rem;
        color: black;
        background: none;
        border: none;
        cursor: pointer;
      }

      .modal .close:hover {
        opacity: 0.7;
      }
      #downloadResourceButton {
        background-color: #173368;
        border-color: #173368;
        color: white;
      }

      #downloadResourceButton:hover {
        background-color: #0056b3;
        border-color: #0056b3;
      }
      .modal-content {
        max-height: 80vh;
        overflow-y: auto;
      }

      #datasetDetailModal .modal-content {
        max-height: 70vh;
        overflow-y: auto;
      }

      #resourceDetailModal .modal-content {
        max-height: 80vh; /* Larger height */
        overflow-y: auto; /* Enable scrolling */
      }

    </style>
  </head>
  <body>
    <nav class="navbar navbar-expand-lg">
      <div class="container-fluid">
        <a class="navbar-brand" href="/beranda">
          <img src="{{ asset('assets/img/logo-web.png') }}" class="logo-web" alt="" />
        </a>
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
          <div class="navbar-nav">
            <a class="nav-link" href="/">Kunjungi Open Data</a>
            <a class="nav-link" href="/dashboard">Dashboard</a>
            <a class="nav-link active" href="/validate">Validasi</a>
            <a class="nav-link">
              <form action="/logout" method="post">
                @csrf
                <!-- Tambahkan properti background-color ke dalam class tombol -->
                <button type="submit" class="dropdown-item" href="#" style="color: white; background-color: #173368;">
                  <i class="bi bi-box-arrow-right bi-warning"></i>
                  <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="white" class="bi bi-box-arrow-right bi-warning" viewBox="0 0 16 16">
                    <path fill-rule="evenodd" d="M10 12.5a.5.5 0 0 1-.5.5h-8a.5.5 0 0 1-.5-.5v-9a.5.5 0 0 1 .5-.5h8a.5.5 0 0 1 .5.5v2a.5.5 0 0 0 1 0v-2A1.5 1.5 0 0 0 9.5 2h-8A1.5 1.5 0 0 0 0 3.5v9A1.5 1.5 0 0 0 1.5 14h8a1.5 1.5 0 0 0 1.5-1.5v-2a.5.5 0 0 0-1 0v2z"/>
                    <path fill-rule="evenodd" d="M15.854 8.354a.5.5 0 0 0 0-.708l-3-3a.5.5 0 0 0-.708.708L14.293 7.5H5.5a.5.5 0 0 0 0 1h8.793l-2.147 2.146a.5.5 0 0 0 .708.708l3-3z"/>
                  </svg> Logout
                </button>
              </form>
            </a>
          </div>
        </div>
      </div>
    </nav>

    <!-- content -->
    <section id="content">
      <div class="container">
        <form method="GET" action="{{ url('validate/search') }}">
          <div class="filter-container">
            <div class="filter-item">
              <label for="organization">Filter Organisasi:</label>
              <select id="organization" name="organization">
                <option value="">Semua Organisasi</option>
                @foreach($organizations as $organization)
                  <option value="{{ $organization['name'] }}" {{ request('organization') == $organization['name'] ? 'selected' : '' }}>
                    {{ $organization['title'] }}
                  </option>
                @endforeach
              </select>
            </div>
            <div class="filter-item">
              <label for="category">Filter Kategori:</label>
              <select id="category" name="category">
                <option value="">Semua Kategori</option>
                @foreach($categories as $category)
                  <option value="{{ $category['name'] }}" {{ request('category') == $category['name'] ? 'selected' : '' }}>
                    {{ $category['title'] }}
                  </option>
                @endforeach
              </select>
            </div>
          </div>
          <div class="filter-item">
            <label for="q">Cari Judul:</label>
            <input type="text" id="q" name="q" value="{{ $searchQuery }}">
          </div>
          <div class="button-container-cari">
            <button class="button-cari" type="submit">Cari Dataset</button>
          </div>
        </form>      
      </div>
    </section>
    
    <section id="content">
      <div class="container">
                     <!-- Results Table -->
                     <table>
                      <thead>
                        <tr>
                          <th>ID Dataset</th>
                          <th>Judul Dataset</th>
                          <th>Organisasi</th>
                          <th>Kategori</th>
                        </tr>
                      </thead>
                      <tbody>
                        @foreach($packageDetails as $package)
                          <tr class="dataset-row" data-id="{{ $package['id'] }}">
                            <td>{{ $package['id'] }}</td>
                            <td>{{ $package['title'] }}</td>
                            <td>{{ $package['nama organisasi'] }}</td>
                            <td>{{ $package['nama kategori'] }}</td>
                          </tr>
                        @endforeach
                      </tbody>                      
                    </table>
        
        <!-- Pagination -->
        <div class="row">
          @if($isSearching)
            @if(count($packageDetails) == 0)
              <p class="text-center" style="padding-top: 10px;">Tidak ada dataset yang ditemukan untuk pencarian yang ada masukkan</p>
            @else
              <section class="justify-content-center col-12 d-flex mt-5">
                <ul class="pagination pagination-lg">
                  {{-- Loop through the pages --}}
                  @foreach($pagination as $page)
                    @if($page == 1 || $page == $pagination[count($pagination) - 1] || ($page >= $currentPage - 2 && $page <= $currentPage + 2))
                      <li class="page-item {{ $currentPage == $page ? 'active' : '' }}">
                        <a class="page-link" href="http://opendata.test/validate/search?q={{ $searchQuery }}&category={{ request('category') }}&organization={{ request('organization') }}&page={{ $page }}">{{ $page }}</a>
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
                      <a class="page-link" href="/validate?page={{ $page }}">{{ $page }}</a>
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
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="{{asset('bootstrap/bootstrap.bundle.min.js')}}"></script>
    
<!-- Dataset Detail Modal -->
<div class="modal fade" id="datasetDetailModal" tabindex="-1" role="dialog" aria-labelledby="datasetDetailLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="datasetDetailLabel">Detail Dataset</h5>
        <button type="button" class="close" aria-label="Close" data-bs-dismiss="modal">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <p><strong>Judul:</strong> <span id="datasetTitle"></span></p>
        <p><strong>Kategori:</strong> <span id="datasetCategory"></span></p>
        <p><strong>Organisasi:</strong> <span id="datasetOrganization"></span></p>
        <p><strong>Tanggal Publish:</strong> <span id="datasetPublishDate"></span></p>
        <p><strong>Tanggal Update:</strong> <span id="datasetUpdateDate"></span></p>
        <h5 class="meta-data-heading text-dark mb-2 mt-4">Data and Resource</h5>
        <div id="datasetResources"></div>
      </div>
      <div class="modal-footer">
      </div>
    </div>
  </div>
</div>

<!-- Resource Detail Modal -->
<div class="modal fade" id="resourceDetailModal" tabindex="-1" role="dialog" aria-labelledby="resourceDetailLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="resourceDetailLabel">Detail Resource</h5>
        <button type="button" class="close" aria-label="Close" data-bs-dismiss="modal">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <h5 class="meta-data-heading text-dark mb-2">Data Explorer</h5>
        <div class="table-responsive">
          <table class="table" id="resourceTable">
            <thead>
              <!-- Tempat untuk header tabel -->
            </thead>
            <tbody>
              <!-- Tempat untuk baris-baris tabel -->
            </tbody>
          </table>
        </div>
        <h5 class="meta-data-heading text-dark mb-2 mt-4">Informasi Dataset</h5>
        <p><strong>Nama:</strong> <span id="resourceName"></span></p>
        <p><strong>Ukuran:</strong> <span id="resourceSize"></span></p>
        <p><strong>Format:</strong> <span id="resourceFormat"></span></p>
        <p><strong>Dibuat:</strong> <span id="resourceCreated"></span></p>
        <p><strong>Terakhir Diubah:</strong> <span id="resourceLastModified"></span></p>
        <p><strong>Deskripsi:</strong> <span id="resourceDescription"></span></p>
        <p><strong>Organisasi:</strong> <span id="resourceOrganization"></span></p>
        <p><strong>Satuan:</strong> <span id="resourceSatuan"></span></p>
      </div>
      <div class="modal-footer">
        <a id="downloadResourceButton" class="btn btn-primary" href="#" target="_blank">Download</a>
      </div>
    </div>
  </div>
</div>




    <!-- end content -->

    <footer class="bg-blue text-white">
      <div class="container py-5">
        <div class="row">
          <div class="col-12 col-md-4">
            <img src="{{ asset('assets/img/logo-web.png') }}" alt="" />
            <p class="pt-4">Open Data Pemerintah Kota Surabaya</p>
            <ul style="list-style: none; padding: 0; line-height: 40px">
              <li>
                <img src="{{ asset('assets/icon/phone.png') }}" alt="" />
                <p class="d-inline">08123456789</p>
              </li>
              <li>
                <img src="{{ asset('assets/icon/email.png') }}" alt="" />
                <p class="d-inline">opendata@surabaya.go.id</p>
              </li>
            </ul>
          </div>
          <div class="col-12 col-md-4">
            <h3 class="pb-4">Link Website</h3>
            <ul style="list-style: none; padding: 0; line-height: 40px">
              <li>
                <a href="/beranda" style="text-decoration: none; color: white">Beranda</a>
              </li>
              <li>
                <a href="/kategoril" style="text-decoration: none; color: white">Kategori Data</a>
              </li>
              <li>
                <a href="/organisasi" style="text-decoration: none; color: white">Organisasi</a>
              </li>
              <li>
                <a href="/tentang" style="text-decoration: none; color: white">Tentang</a>
              </li>
            </ul>
          </div>
          <div class="col-12 col-md-4">
            <h3 class="pb-4">Hubungi Kami</h3>
            <ul style="list-style: none; padding: 0; line-height: 40px">
              <li>
                <a href="https://www.facebook.com/sapawargakotasurabaya" style="text-decoration: none; color: white">
                  <span><i class="fab fa-facebook"></i></span>&nbsp;&nbsp;Sapawarga Kota Surabaya
                </a>
              </li>
              <li>
                <a href="https://www.youtube.com/user/MediaCenterPemkotSby" style="text-decoration: none; color: white">
                  <span><i class="fab fa-youtube"></i></span>&nbsp;&nbsp;Sapawarga Kota Surabaya
                </a>
              </li>
              <li>
                <a href="https://twitter.com/SapawargaSby" style="text-decoration: none; color: white">
                  <span><i class="fab fa-twitter"></i></span>&nbsp;&nbsp;Sapawargasby
                </a>
              </li>
              <li>
                <a href="https://www.instagram.com/sapawargasby/" style="text-decoration: none; color: white">
                  <span><i class="fab fa-instagram"></i></span>&nbsp;&nbsp;Sapawargasby
                </a>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </footer>
    <div class="row bg-dark text-white m-0 px-5">
      <div class="col-12 col-md-6 pt-4 pb-3">
        <p>© 2024 Open Data Surabaya – All rights reserved</p>
      </div>
      <div class="col-12 col-md-6 pt-4">
        <ul class="d-flex justify-content-around" style="list-style: none">
          <li>
            <a href="#" style="text-decoration: none; color: white">Terms and Conditions</a>
          </li>
          <li>
            <a href="#" style="text-decoration: none; color: white">Privacy Policy</a>
          </li>
          <li>
            <a href="#" style="text-decoration: none; color: white">Disclaimer</a>
          </li>
        </ul>
      </div>
    </div>
    
<!-- Include jQuery and Bootstrap JS at the end of the body for better performance -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="{{asset('bootstrap/bootstrap.bundle.min.js')}}"></script>
<script src="{{asset('plugins/owl-carousel/owl.carousel.min.js')}}"></script>
<script src="{{asset('plugins/jquery/jquery.min.js')}}"></script>
<script src="{{asset("bootstrap/bootstrap.bundle.min.js")}}"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
  $(document).ready(function() {
      // Handle dataset row click
      $('.dataset-row').on('click', function() {
          var id = $(this).data('id');
          $.ajax({
              url: '/validate/dataset/' + id,
              method: 'GET',
              success: function(data) {
                  $('#datasetTitle').text(data.title);
                  $('#datasetCategory').text(data.kategori);
                  $('#datasetOrganization').text(data.organisasi);
                  $('#datasetPublishDate').text(data.dateCreated);
                  $('#datasetUpdateDate').text(data.dateModified);
                  var resourcesHtml = '';
                  $.each(data.resources, function(index, resource) {
                      resourcesHtml += '<div class="row">';
                      resourcesHtml += '<div class="col-3 col-md-1 align-self-center"><img src="{{ asset('assets/img/csv.png')}}" class="w-100" alt="" /></div>';
                      resourcesHtml += '<div class="col-9 col-md-9"><h6 class="mt-3">' + resource.name + '</h6>';
                      resourcesHtml += '<p class="text-secondary">' + (resource.description !== 'No Description' ? resource.description : resource.name) + '</p></div>';
                      resourcesHtml += '<div class="col-12 col-md-2 align-self-center"><a href="#" class="btn btn-success w-100 explore-resource" data-id-package="' + data.id + '" data-id-resource="' + resource.id + '">Explore</a></div>';
                      resourcesHtml += '</div><hr />';
                  });
                  $('#datasetResources').html(resourcesHtml);
                  $('#datasetDetailModal').modal('show');
              }
          });
      });

      // Handle resource exploration
      $(document).on('click', '.explore-resource', function() {
          var idPackage = $(this).data('id-package');
          var idResource = $(this).data('id-resource');
          $.ajax({
              url: '/validate/resource/' + idPackage + '/' + idResource,
              method: 'GET',
              success: function(data) {
                  $('#resourceName').text(data.name);
                  $('#resourceSize').text(data.size);
                  $('#resourceFormat').text(data.format);
                  $('#resourceCreated').text(data.created);
                  $('#resourceLastModified').text(data.last_modified);
                  $('#resourceDescription').text(data.description);
                  $('#resourceOrganization').text(data.organization);
                  $('#resourceSatuan').text(data.satuan);
                  $('#downloadResourceButton').attr('href', data.url);
                  var tableHeaders = '';
                  $.each(data.columnNames, function(index, columnName) {
                      tableHeaders += '<th>' + columnName + '</th>';
                  });
                  $('#resourceTable thead').html('<tr>' + tableHeaders + '</tr>');
                  var tableRows = '';
                  $.each(data.firstTenRows, function(index, row) {
                      var tableRow = '<tr>';
                      $.each(row, function(index, cell) {
                          tableRow += '<td>' + cell + '</td>';
                      });
                      tableRow += '</tr>';
                      tableRows += tableRow;
                  });
                  $('#resourceTable tbody').html(tableRows);
                  $('#resourceDetailModal').modal('show');
              }
          });
      });
  });
</script>

    <script>
      $(".owl-carousel").owlCarousel({
        loop: true,
        margin: 10,
        nav: false,
        autoplay: true,
        smartSpeed: 2000,
        autoplayTimeout: 2000,
        autoplayHoverPause: true,
        responsive: {
          0: {
            items: 1,
          },
          600: {
            items: 3,
          },
          1000: {
            items: 4,
          },
        },
      });
    </script>
    <script>
      document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('searchInput');
        const searchButton = document.getElementById('searchButton');
    
        // Mendapatkan kata kunci pencarian dari URL jika ada
        const urlParams = new URLSearchParams(window.location.search);
        const query = urlParams.get('q');
        if (query) {
          searchInput.value = query;
        }
    
        function doSearch() {
          const query = searchInput.value;
          window.location.href = `/validate/search?q=${encodeURIComponent(query)}`;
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
