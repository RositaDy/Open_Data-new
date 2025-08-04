<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Detail Resource | Open Data</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link
      rel="shortcut icon"
      sizes="16x16 32x32 48x48"
      href="{{ asset('assets/img/logo-web.png')}}"
    />
    <link rel="stylesheet" href="{{asset('plugins/fontawesome-free/css/all.min.css')}}">
    <link rel="stylesheet" href="{{asset('bootstrap/bootstrap.min.css')}}">
    <link rel="stylesheet" href="{{asset('plugins/font-awesome/all.min.css')}}">
    
 <link rel="stylesheet" href="{{asset('css/style.css')}}">
    <link rel="stylesheet" href="{{asset('plugins/datatables-bootstrap/dataTables.bootstrap5.min.css')}}">
    <style>
      #headerOrganisasi {
        height: 70vh;
      }
      .meta-data-heading {
        background-color: #eaeaea !important;
        color: #fff;
        padding: 10px;
        font-size: 24px !important;
        font-weight: bold !important;
      }

      .dropdown-menu.show
      {
        transform: translate(0px, 40px);
      }
    </style>
  </head>
  <body>
    <nav class="navbar navbar-expand-lg">
      <div class="container-fluid">
        <a class="navbar-brand" href="{{ url('beranda') }}"
          ><img src="{{ asset('assets/img/logo-web.png')}}" class="logo-web" alt=""
        /></a>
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
        <div
          class="collapse navbar-collapse justify-content-end"
          id="navbarNavAltMarkup"
        >
          <div class="navbar-nav">
            <a class="nav-link" href="{{ url('beranda') }}">Beranda</a>
            <a class="nav-link active" href="{{ url('kumpulan_dataset') }}">Kumpulan Data</a>
            <a class="nav-link" href="{{ url('organisasi') }}">Organisasi</a>
            <a class="nav-link" href="{{ url('kategori') }}">Kategori</a>
            <a class="nav-link" href="{{ url('tentang') }}">Tentang</a>
          </div>
        </div>
      </div>
    </nav>

    <!-- start header -->
    <section
      id="headerOrganisasi"
      style="
        background-image: url({{ asset('assets/img/background-header-white.png')}});
        background-size: cover;
        background-position: center center;
      "
    >
      <div class="container pt-4 mt-md-0">
        <div class="row justify-content-around">
          <div class="col-12 col-md-9 align-self-center text-white">
            <h1 class="fw-bold text-center c-purple">Detail Resource</h1>
            <h3 class="text-center c-purple my-3">
              {{ $resourceDetails['name'] }}
            </h2>
            <p class="text-dark text-center">
            @if(empty($resourceDetails['description']) || $resourceDetails['description'] === 'No Description')
                {{ $resourceDetails['name'] }}
            @else
                {{ $resourceDetails['description'] }}
            @endif
            </p>
            <div class="row justify-content-center">
              <div class="col-lg-5 col-10">
                <a href="#" id="btnBack" class="btn btn-secondary col-lg-5 col-5 mt-3">
                  <i class="far fa-arrow-alt-circle-left"></i>&nbsp;Kembali
                </a>
                <a
                  href="#"
                  class="btn btn-success col-lg-5 offset-1 col-5 mt-3"
                  data-bs-toggle="modal"
                  data-bs-target="#downloadModal"
                >
                  <i class="fas fa-download"></i>&nbsp;Download
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- end header -->
    
    <div class="container mt-5">
      <h1 class="mb-3">Detail Resource</h1>
  
      <div class="mb-4">
          <h6 class="mt-3">
              {{ $resourceDetails['name'] }}
          </h6>
          <p class="text-secondary">
              @if(empty($resourceDetails['description']) || $resourceDetails['description'] === 'No Description')
                  {{ $resourceDetails['name'] }}
              @else
                  {{ $resourceDetails['description'] }}
              @endif
          </p>
      </div>
  
      <div>
        <div class="meta-data-heading text-dark mb-3 mt-4">Data Explorer</div>
        <p>Tabel berikut menampilkan 5 baris pertama dataset</p>
        <div class="table-responsive">
            <table class="table" id="myTable">
                <thead>
                    <tr>
                        @foreach ($columnNames as $columnName)
                        <th>{{ $columnName }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach (array_slice($firstTenRows, 0, 5) as $row)
                    <tr>
                        @foreach ($row as $cell)
                        <td>{{ $cell }}</td>
                        @endforeach
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>        
      
        {{-- <div class="meta-data-heading text-dark mb-3 mt-4">Data Dictionary</div>
        <table class="table">
          <thead>
            <tr>
              <th>Field Name</th>
              <th>Description</th>
              <th>Type</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>No.</td>
              <td>Serial number representing the entry order</td>
              <td>Integer</td>
            </tr>
            <tr>
              <td>Kecamatan</td>
              <td>Name of the district where the healthcare facility is located</td>
              <td>String</td>
            </tr>
            <tr>
              <td>Jenis Faskes</td>
              <td>Type of healthcare facility (e.g., Puskesmas Induk, Puskesmas Pembantu)</td>
              <td>String</td>
            </tr>
            <tr>
              <td>Penyelenggara Faskes</td>
              <td>The governing body or organization managing the healthcare facility</td>
              <td>String</td>
            </tr>
            <tr>
              <td>Nama Faskes</td>
              <td>The name of the healthcare facility</td>
              <td>String</td>
            </tr>
          </tbody>
        </table> --}}
      </div>

      <!-- Additional Information Section -->
      <table class="table mt-4">
        <tbody>
          <tr class="mb-3">
            <th scope="row" colspan="2" class="meta-data-heading">
              Informasi Dataset
            </th>
          </tr>
          <tr>
            <th scope="row">Ukuran Dataset</th>
            <td>{{ round($resourceDetails['size']/1000) }} kb</td>
          </tr>
          <tr>
            <th scope="row">Dataset Dibuat</th>
            <td>{{ $resourceDetails['created'] }}</td>
          </tr>
          <tr>
            <th scope="row">Tanggal Diperbarui</th>
            <td>{{ $resourceDetails['last_modified'] }}</td>
          </tr>
          <tr>
            <th scope="row">Organisasi</th>
            <td>{{ $resourceDetails['organization'] }}</td>
          </tr>
          <tr>
            <th scope="row">Format Dataset</th>
            <td>{{ $resourceDetails['format'] }}</td>
          </tr>
          <tr>
            <th scope="row">Satuan</th>
            <td>{{ $resourceDetails['satuan'] }}</td>
          </tr>
        </tbody>
      </table>

    <!-- content datatable -->
    </div>
  </div>

    <footer class="bg-blue text-white">
      <div class="container py-5">
        <div class="row">
          <div class="col-12 col-md-4">
            <img src="{{ asset('assets/img/logo-web.png')}}" alt="" />
            <p class="pt-4">Open Data Pemerintah Kota Surabaya</p>
            <ul style="list-style: none; padding: 0; line-height: 40px">
              <li>
                <img src="{{ asset('assets/icon/phone.png')}}" alt="" />
                <p class="d-inline">(031) 5312144
                </p>
              </li>
              <li>
                <img src="{{ asset('assets/icon/email.png')}}" alt="" />
                <p class="d-inline">opendata@surabaya.go.id</p>
              </li>
            </ul>
          </div>
          <div class="col-12 col-md-4">
            <h3 class="pb-4">Link Website</h3>
            <ul style="list-style: none; padding: 0; line-height: 40px">
              <li>
                <a href="/index" style="text-decoration: none; color: white"
                  >Beranda</a
                >
              </li>
              <li>
                <a
                  href="/kategori"
                  style="text-decoration: none; color: white"
                  >Kategori Data</a
                >
              </li>

              <li>
                <a
                  href="/organisasi"
                  style="text-decoration: none; color: white"
                  >Organisasi</a
                >
              </li>
              <li>
                <a
                  href="/tentang"
                  style="text-decoration: none; color: white"
                  >Tentang</a
                >
              </li>
            </ul>
          </div>
          <div class="col-12 col-md-4">
            <h3 class="pb-4">Hubungi Kami</h3>
            <ul style="list-style: none; padding: 0; line-height: 40px">
              <li>
                <a
                  href="https://www.facebook.com/sapawargakotasurabaya"
                  style="text-decoration: none; color: white"
                  ><span><i class="fab fa-facebook"></i></span
                  >&nbsp;&nbsp;Sapawarga Kota Surabaya</a
                >
              </li>
              <li>
                <a
                  href="https://www.youtube.com/user/MediaCenterPemkotSby"
                  style="text-decoration: none; color: white"
                  ><span><i class="fab fa-youtube"></i></span
                  >&nbsp;&nbsp;Sapawarga Kota Surabaya</a
                >
              </li>

              <li>
                <a
                  href="https://twitter.com/SapawargaSby"
                  style="text-decoration: none; color: white"
                  ><span><i class="fab fa-twitter"></i></span
                  >&nbsp;&nbsp;Sapawargasby</a
                >
              </li>
              <li>
                <a
                  href="https://www.instagram.com/sapawargasby/"
                  style="text-decoration: none; color: white"
                  ><span><i class="fab fa-instagram"></i></span
                  >&nbsp;&nbsp;Sapawargasby</a
                >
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
            <a href="#" style="text-decoration: none; color: white"
              >Terms and Conditions</a
            >
          </li>
          <li>
            <a href="#" style="text-decoration: none; color: white"
              >Privacy Policy</a
            >
          </li>
          <li>
            <a href="#" style="text-decoration: none; color: white"
              >Disclaimer</a
            >
          </li>
        </ul>
      </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="downloadModal" tabindex="-1" aria-labelledby="downloadModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="downloadModalLabel">
              Informasi Pengunduhan
            </h5>
            <button
              type="button"
              class="btn-close"
              data-bs-dismiss="modal"
              aria-label="Close"
            ></button>
          </div>
          <div class="modal-body">
            <form id="downloadForm" action="{{ route('download.store') }}" method="POST">
              @csrf
              <input type="hidden" id="resource_id" name="resource_id" value="{{ $resourceDetails['id'] }}">
              <input type="hidden" id="resourceUrl" name="resourceUrl" value="{{ str_replace('https://opendata.surabaya.go.id/', 'https://ckan.surabaya.go.id/', $resourceDetails['url']) }}">
              <input type="hidden" id="package_id" name="package_id" value="{{ $resourceDetails['package_id'] }}">
              <input type="hidden" id="package_name" name="package_name" value="{{ $resourceDetails['package_name'] }}">
              <input type="hidden" id="package_title" name="package_title" value="{{ $resourceDetails['package_title'] }}">
              <input type="hidden" id="group_id" name="group_id" value="{{ $resourceDetails['group_id'] }}">
              <input type="hidden" id="group_name" name="group_name" value="{{ $resourceDetails['group_name'] }}">
              <input type="hidden" id="group_title" name="group_title" value="{{ $resourceDetails['group_title'] }}">
              <input type="hidden" id="organization_id" name="organization_id" value="{{ $resourceDetails['organization_id'] }}">
              <input type="hidden" id="organization_name" name="organization_name" value="{{ $resourceDetails['organization_name'] }}">
              <input type="hidden" id="organization_title" name="organization_title" value="{{ $resourceDetails['organization_title'] }}">
              
              <strong class="text-danger"
                >Isi form di bawah ini untuk mengunduh data</strong
              >
              <div class="mb-3 pt-2">
                <label for="nama" class="form-label"
                  >Nama<span class="text-danger">*</span></label
                >
                <input type="text" class="form-control" id= "nama" name="nama" placeholder="Isi Nama Anda" required />
              </div>
              <div class="mb-3 pt-2">
                <label for="asal_provinsi" class="form-label">Asal Provinsi<span class="text-danger">*</span></label>
                <select class="form-select" id="asal_provinsi" name="asal_provinsi" required>
                  <option value="" selected disabled>Pilih Provinsi</option>
                  @foreach($provinsis as $provinsi)
                      <option value="{{ $provinsi->nama_provinsi }}">{{ $provinsi->nama_provinsi }}</option>
                  @endforeach
              </select>
              
            </div>
            <div class="mb-3 pt-2">
                <label for="asal_kota" class="form-label">Asal Kota<span class="text-danger">*</span></label>
                <select class="form-select" id="asal_kota" name="asal_kota" required>
                    <option value="" selected disabled>Pilih Kota</option>
                </select>
            </div>
              <div class="mb-3">
                <label for="jenis_kelamin" class="form-label"
                  >Jenis Kelamin<span class="text-danger">*</span></label
                >
                <select class="form-select" id= "jenis_kelamin" name="jenis_kelamin" required>
                  <option value="">Pilih jenis kelamin</option>
                  <option value="Laki-laki">Laki-laki</option>
                  <option value="Perempuan">Perempuan</option>
                </select>
              </div>
              <div class="mb-3">
                <label for="pekerjaan" class="form-label"
                  >Pekerjaan<span class="text-danger">*</span></label
                >
                <input
                  type="text"
                  class="form-control"
                  id="pekerjaan"
                  name="pekerjaan"
                  placeholder="Isi Status Pekerjaan Anda"
                  required
                />
              </div>
              <div class="mb-3">
                <label for="email" class="form-label"
                  >Email<span class="text-danger">*</span></label
                >
                <input
                  type="email" 
                  class="form-control" 
                  id="email"
                  name="email"
                  placeholder="Isi Email Anda"
                  required 
                />
              </div>
              <div class="mb-3">
                <label for="keperluan" class="form-label">Keperluan<span class="text-danger">*</span></label>
                <select class="form-select" id="keperluan" name="keperluan" required onchange="toggleOther()">
                    <option value="">Pilih Keperluan</option>
                    <option value="Riset dan Penelitian">Riset dan Penelitian</option>
                    <option value="Pengetahuan">Pengetahuan</option>
                    <option value="Pengolahan Data">Pengolahan Data</option>
                    <option value="Pengembangan Aplikasi">Pengembangan Aplikasi</option>
                    <option value="Evaluasi Kinerja">Evaluasi Kinerja</option>
                    <option value="Pengambilan Keputusan">Pengambilan Keputusan</option>
                    <option value="Lainnya">Lainnya</option>
                </select>
            </div>
            <div class="mb-3" id="lainnyaInput" style="display: none;">
                <label for="lainnya" class="form-label">Lainnya<span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="lainnya" name="lainnya" placeholder="Isi Keperluan Lainnya">
            </div>
            
            <input type="hidden" id="keperluanHidden" name="keperluanHidden">
            
            <!-- <button type="submit" class="btn btn-success w-100 my-3">
                <i class="fas fa-download"></i>&nbsp;Download
            </button> -->
            
              <div class="mb-3">
                <label for="kepuasan" class="form-label">
                  Apakah Anda puas dengan data yang Anda cari?
                  <span class="text-danger">*</span></label
                >
                <select class="form-select" id="kepuasan" name="kepuasan" required onchange="toggleKepuasan()">
                  <option value="Ya">Ya</option>
                  <option value="Tidak">Tidak</option>
                </select>
              </div>

              <div class="mb-3" id="alasanKepuasanInput" style="display: none;">
                <label for="alasan_kepuasan" class="form-label">
                  Berikan alasan Anda jika Anda tidak puas
                </label>
                <input
                  type="text"
                  class="form-control"
                  id="alasan_kepuasan"
                  name="alasan_kepuasan"
                  placeholder="Tuliskan alasan Anda"
                />
              </div>

            <div class="row">
              <div class="col-lg-2 col-4">
                <input type="hidden" name="download_type" id="download_type">
              </div>
              <div class="btn-group col-lg-8 col-4 mt-3">
              <!-- <button class="btn btn-success" type="button" data-bs-toggle="modal" data-bs-target="#downloadModal" id="download-btn"> -->

              <!-- <button class="btn btn-success" type="button" id="direct-download-btn" > -->
              <button class="btn btn-success" type="submit" id="direct-download-btn" onclick="set_download_type('direct')">
                Download
              </button>

            @if(strtolower($resourceDetails['format']) === 'csv' or strtolower($resourceDetails['format']) === 'xlsx')

              <button type="button" class="btn btn-success dropdown-toggle dropdown-toggle-split" data-bs-toggle="dropdown" aria-expanded="false">
                <span class="visually-hidden">Toggle Dropdown</span>
              </button>
              <ul class="dropdown-menu">
                <li>
                  <button class="dropdown-item" type="submit" onclick="set_download_type('csv')">
                    CSV
                  </button>
                </li>
                <li>
                  <button class="dropdown-item" type="submit" onclick="set_download_type('tsv')">
                    TSV
                  </button>
                </li>
                <li>
                  <button class="dropdown-item" type="submit" onclick="set_download_type('json')">
                    JSON
                  </button>
                </li>
                <li>
                  <button class="dropdown-item" type="submit" onclick="set_download_type('xml')">
                    XML
                  </button>
                </li>
              </ul>

              <button id="data-api-modal-btn" class="btn btn-primary" type="submit" style="margin-left: 10px; border-radius: 5px;" onclick="show_api_modal()">
                <i class="fa fa-arrow-down"></i> Data API
              </button>
            @endif
            <div class="col-lg-2 col-4"></div>
            </div>
            
            
        </form>
        
        <script>
          function set_download_type(param) {
            $('#download_type').val(param);
            // $('#downloadForm').submit();
          }
        </script>
        
        <script>
        function show_api_modal() {
          
        }

        function toggleOther() {
            var selectBox = document.getElementById("keperluan");
            var otherInput = document.getElementById("lainnyaInput");
            var selectedValue = selectBox.options[selectBox.selectedIndex].value;
            if (selectedValue === "Lainnya") {
                otherInput.style.display = "block";
                otherInput.querySelector("input").setAttribute("required", "required");
            } else {
                otherInput.style.display = "none";
                otherInput.querySelector("input").removeAttribute("required");
            }
        }
        
        function toggleKepuasan() {
            var selectBox = document.getElementById("kepuasan");
            var otherInput = document.getElementById("alasanKepuasanInput");
            var selectedValue = selectBox.options[selectBox.selectedIndex].value;
            if (selectedValue === "Tidak") {
                otherInput.style.display = "block";
                otherInput.querySelector("input").setAttribute("required", "required");
            } else {
                otherInput.style.display = "none";
                otherInput.querySelector("input").removeAttribute("required");
            }
        }
        
        document.getElementById("downloadForm").addEventListener("submit", function(event) {
            var selectBox = document.getElementById("keperluan");
            var otherInput = document.getElementById("lainnyaInput");
            var hiddenInput = document.getElementById("keperluanHidden");
            var selectedValue = selectBox.options[selectBox.selectedIndex].value;
            if (selectedValue === "Lainnya") {
                var lainnyaValue = otherInput.querySelector("input").value;
                if (!lainnyaValue) {
                    event.preventDefault();
                    alert("Harap isi keperluan lainnya.");
                    return;
                }
                hiddenInput.value = lainnyaValue;
            } else {
                hiddenInput.value = selectedValue;
            }
        });
        </script>
          </div>
        </div>
      </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="dataApiModal" tabindex="-1" aria-labelledby="dataApiModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg">
        <div class="modal-content">
          <div class="modal-header" style="background-color: #0d6efd; color: white;">
            <h5 class="modal-title" id="dataApiModalLabel">
              Data API
            </h5>
            <button
              type="button"
              class="btn-close"
              data-bs-dismiss="modal"
              aria-label="Close"
            ></button>
          </div>
          <div class="modal-body">
            <div class="accordion accordion-flush" id="accordionFlushExample">
              <div class="accordion-item">
                <h2 class="accordion-header">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseOne" aria-expanded="false" aria-controls="flush-collapseOne">
                    Querying
                  </button>
                </h2>
                <div id="flush-collapseOne" class="accordion-collapse collapse show" data-bs-parent="#accordionFlushExample">
                  <div class="accordion-body">
                    <h5><strong>Contoh Query (5 baris pertama)</strong></h5>
                    <a href="#">
                    https://ckan.surabaya.go.id/api/3/action/datastore_search?resource_id={{ $resourceDetails['id'] }}&limit=5
                    </a>
                    <br>
                    <h5><strong>Contoh Query (dengan keyword 'pendidikan')</strong></h5>
                    <a href="#">
                    https://ckan.surabaya.go.id/api/3/action/datastore_search?resource_id={{ $resourceDetails['id'] }}&q=pendidikan
                    </a>
                  </div>
                </div>
              </div>
              <div class="accordion-item">
                <h2 class="accordion-header">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseTwo" aria-expanded="false" aria-controls="flush-collapseTwo">
                    Javascript
                  </button>
                </h2>
                <div id="flush-collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                  <div class="accordion-body">
                    <h5><strong>Contoh request API melalui simple ajx (JSONP) menggunakan JQuery:</strong></h5>
                    <div class="highlight">
                      <pre>
                        <code>
    var data = {
      resource_id: '{{ $resourceDetails['id'] }}', // the resource id
      limit: 5, // get 5 results
      q: 'pendidikan' // dengan menggunakan query 'pendidikan'
    };
    $.ajax({
      url: 'https://ckan.surabaya.go.id/api/3/action/datastore_search',
      data: data,
      dataType: 'jsonp',
      success: function(data) {
        alert('Total results found: ' + data.result.total)
      }
    });
                        </code>
                      </pre>
                    </div>
                  </div>
                </div>
              </div>
              <div class="accordion-item">
                <h2 class="accordion-header">
                  <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseThree" aria-expanded="false" aria-controls="flush-collapseThree">
                    Python
                  </button>
                </h2>
                <div id="flush-collapseThree" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                  <div class="accordion-body">
                    <h5><strong>Contoh request API menggunakan code python:</strong></h5>
                    <div class="highlight">
                      <pre>
                        <code>
    import urllib
    url = 'https://ckan.surabaya.go.id/api/3/action/datastore_search?resource_id={{ $resourceDetails['id'] }}&limit=5&q=title:pendidikan'  
    fileobj = urllib.urlopen(url)
    print fileobj.read()
                        </code>
                      </pre>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <script src="{{asset('plugins/jquery/jquery.min.js')}}"></script>
    <script
    src="{{asset('bootstrap/bootstrap.bundle.min.js')}}"></script>
    <script src="{{asset('plugins/datatables-bootstrap/jquery.dataTables.min.js')}}"></script>
    <script src="{{asset('plugins/datatables-bootstrap/dataTables.bootstrap5.min.js')}}"></script>
    <script src="{{asset('plugins/datatables-bootstrap/dataTables.bootstrap5.min.js')}}"></script>
    <script>
      $('#download-btn').on('click', function(ev) {
        $('#downloadModal').modal('show');
      });

      $('#data-api-modal-btn').on('click', function(ev) {
        var nama = $('#nama').val();
        var asal_provinsi = $('#asal_provinsi').val();
        var asal_kota = $('#asal_kota').val();
        var jenis_kelamin = $('#jenis_kelamin').val();
        var pekerjaan = $('#pekerjaan').val();
        var email = $('#email').val();
        var keperluan = $('#keperluan').val();
        var kepuasan = $('#kepuasan').val();

        if (nama != '') {
          if (asal_provinsi != '') {
            if (asal_kota != '') {
              if (jenis_kelamin != '') {
                if (pekerjaan != '') {
                  if (email != '') {
                    if (keperluan != '') {
                      if (kepuasan != '') {
                        $('#dataApiModal').modal('show');
                      }
                    }
                  }
                }
              }
            }
          }
        }
      });
    </script>
    <script>
      var btnBack = document.getElementById('btnBack');
      btnBack.addEventListener('click', function(event) {
        event.preventDefault();
        window.history.back();
      });
    </script>
    <script>
      document.getElementById('downloadForm').addEventListener('submit', function(event) {
        event.preventDefault(); // Menghentikan submit form
    
        // Lakukan submit form secara asynchronous
        fetch(this.action, {
          method: this.method,
          body: new FormData(this)
        })
        .then(response => {
          console.log(response);
          if (response.ok) {
            let this_download_type = $('#download_type').val();
            // Jika respons sukses, arahkan ke URL resource setelah 2 detik

            switch (this_download_type) {
              case 'direct':
                setTimeout(() => {
                  window.location.href = document.getElementById('resourceUrl').value;
                }, 2000);
                break;
                
              case 'csv':
                setTimeout(() => {
                  window.location.href = "https://ckan.surabaya.go.id/datastore/dump/{{ $resourceDetails['id'] }}?bom=true";
                }, 2000);
                break;
                
              case 'tsv':
                setTimeout(() => {
                  window.location.href = "https://ckan.surabaya.go.id/datastore/dump/{{ $resourceDetails['id'] }}?format=tsv&bom=true";
                }, 2000);
                break;
                
              case 'json':
                setTimeout(() => {
                  window.location.href = "https://ckan.surabaya.go.id/datastore/dump/{{ $resourceDetails['id'] }}?format=json&bom=true";
                }, 2000);
                break;
                
              case 'xml':
                setTimeout(() => {
                  window.location.href = "https://ckan.surabaya.go.id/datastore/dump/{{ $resourceDetails['id'] }}?format=xml&bom=true";
                }, 2000);
                break;
            
              default:
                break;
            }

            // setTimeout(() => {
            //   window.location.href = document.getElementById('resourceUrl').value;
            // }, 2000);
          }
        })
        .catch(error => console.error('Error:', error));
      });
    </script>
    <script>
    document.addEventListener("DOMContentLoaded", function () {
        var asalProvinsi = document.getElementById('asal_provinsi');
        var asalKota = document.getElementById('asal_kota');

        asalProvinsi.addEventListener('change', function () {
            var selectedProvinsi = asalProvinsi.value;
            asalKota.innerHTML = ''; // Kosongkan opsi kota

            // Kirim AJAX request untuk mendapatkan data kota berdasarkan nama provinsi yang dipilih
            fetch(`{{ url('get-kota-by-nama-provinsi') }}/${selectedProvinsi}`)
                .then(response => response.json())
                .then(data => {
                    data.forEach(kota => {
                        var option = document.createElement('option');
                        option.value = kota.nama_kabupaten;
                        option.text = kota.nama_kabupaten;
                        asalKota.add(option);
                    });
                });
        });
    });
    </script>
  </body>
</html>
