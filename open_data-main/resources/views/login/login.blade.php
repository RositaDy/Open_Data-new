<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Login | Open Data</title>
  <link
    rel="shortcut icon"
    sizes="16x16 32x32 48x48"
    href="{{asset('assets/img/logo-web.png')}}"
  />
    <link rel="stylesheet" href="{{asset('bootstrap/bootstrap.min.css')}}">
        <link rel="stylesheet" href="{{asset('plugins/owl-carousel/owl.carousel.min.css')}}">
    <link rel="stylesheet" href="{{asset('plugins/font-awesome/all.min.css')}}">
 <link rel="stylesheet" href="{{asset('css/style.css')}}">
 <link rel="stylesheet" href="{{asset('plugins/fontawesome-free/css/all.min.css')}}">
    

  </head>
  <body>
    <nav class="navbar navbar-expand-lg">
      <div class="container-fluid">
        <a class="navbar-brand" href="/beranda"
        ><img src="{{asset('assets/img/logo-web.png')}}" class="logo-web" alt=""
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
            <a class="nav-link" aria-current="page" href="{{ url('beranda') }}">Beranda</a>
            <a class="nav-link" href="{{ url('kumpulan_dataset') }}">Kumpulan Data</a>
            <a class="nav-link" href="{{ url('organisasi') }}">Organisasi</a>
            <a class="nav-link" href="{{ url('kategori') }}">Kategori</a>
            <a class="nav-link" href="{{ url('tentang') }}">Tentang</a>
            <a class="nav-link login active" href="{{ url('login') }}">Log in</a>
          </div>
        </div>
      </div>
    </nav>

    <style>
      .containerlog {
      display: flex;
      width: 100%;
      }
      body {
      background-color: #E6F9FF;
      }

      body {
      font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
  }
  
  .chat-container {
    height: 300px;
    overflow-y: scroll;
    padding: 10px;
    border: 1px solid #ccc;
  }
  
  .input-container {
    padding: 10px;
    border-top: 1px solid #ccc;
    display: flex;
  }
  
  .input-container input,
  .input-container textarea {
    flex: 1;
    margin-right: 10px;
  }
  
  .input-container button {
    padding: 8px 16px;
    background-color: #007bff;
    color: #fff;
    border: none;
    cursor: pointer;
  }
  
  .button:hover {
    background-color: #0056b3;
}

      .sidebarlog {
      width: 40%;
      height: 90vh;
      background-color: white;
      padding: 20px;
      padding-top: 12vh;
      box-shadow: 10px 0px 10px rgba(0, 0, 0, 0.1);
      }

      .main-contentlog {
      width: 60%;
      }
  </style>

  <div class="containerlog">
      

      <div class="main-contentlog w-100">
          
          <style>
              .login-container {
                  background-color: white;
                  padding: 7vh;
                  margin: 4vh;
                  margin-top: 15vh;
                  border-radius: 10px;
                  box-shadow: 0 0 1.5vh rgba(0, 0, 0, 0.3) inset;
              }
              .login-container h2 {
                  margin-bottom: 3%;
                  margin-top: -3%;
                  font-weight: bold;
                  font-size: 4vh;
                  color: #18A0BD;
              }
              .login-form input {
                  width: 100%;
                  padding: 10px;
                  margin-bottom: 2.5vh;
                  border: 0.3vh solid #18A0BD;
                  border-radius: 2vh;
              }

              .login-form button {
                  width: 20%;
                  padding: 1%;
                  margin-bottom: -3%;
                  background-color: #18A0BD;
                  color: #fff;
                  border: none;
                  border-radius: 5px;
                  cursor: pointer;
              }
              .password-container{
                position: relative

              }

              .password-container .toggle-password {
                  position: absolute;
                  right: 17px;
                  bottom:27px;
                  border: none;
                  background: transparent;
                  cursor: pointer;
              }
              .sectionLogin{
                min-height: 80vh;
              }

              .password-container button:focus {
                  outline: none;
              }

              .password-container button i {
                  color: #777;
              }

              .password-container button:hover i {
                  color: #333;
              }
          </style>
<div class="row sectionLogin">
  <div class="col-12 col-md-6 bg-white">
      <div class="">
      <center><img src="{{asset('assets/img/logo-dinas 1.png')}}" alt="logo dinas" style="width: auto; height: 60vh; padding-top: 10vh "></center>
      </div>
  </div>
  <div class="col-12 col-md-6">
    <div class="login-container">
      <h2>Login</h2>
      <form class="login-form" action="{{ url('proseslogin') }}" method="POST">
        @csrf
        <input type="username" class="form-control" id="username" name="username" placeholder="Username" required />
        <div class="password-container">
          <input type="password" name="password" id="password" placeholder="Password" required>
          <div class="toggle-password">
            <i class="fas fa-eye-slash"></i>
          </div>
        </div>
        <a href="{{ route('password.request') }}" style="float:right;" class="text-main">Lupa Kata Sandi</a>
        <br>
        <br>
        <center><button class="button" type="submit" style="font-weight: bold; font-size: 2.3vh;">Login</button></center>
      </form>
    </div>
  </div>
</div>




    <footer class="bg-blue text-white m-0">
      <div class="container py-5">
        <div class="row">
 <div class="col-12 col-md-4">
            <img src="{{asset('assets/img/logo-web.png')}}" alt="" />
            <p class="pt-4">Open Data Pemerintah Kota Surabaya</p>
            <ul style="list-style: none; padding: 0; line-height: 40px">
              <li>
                <img src="{{asset('assets/icon/phone.png')}}" alt="" />
                <p class="d-inline">(031) 5312144</p>
              </li>
              <li>
                <img src="{{asset('assets/icon/email.png')}}" alt="" />
                <p class="d-inline">opendata@surabaya.go.id</p>
              </li>
            </ul>
          </div>
          <div class="col-12 col-md-4">
            <h3 class="pb-4">Link Website</h3>
            <ul style="list-style: none; padding: 0; line-height: 40px">
              <li>
                <a href="/beranda" style="text-decoration: none; color: white"
                  >Beranda</a
                >
              </li>
              <li>
                <a
                  href="kategori.html"
                  style="text-decoration: none; color: white"
                  >Kategori Data</a
                >
              </li>

              <li>
                <a
                  href="organisasi.html"
                  style="text-decoration: none; color: white"
                  >Organisasi</a
                >
              </li>
              <li>
                <a
                  href="tentang.html"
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


    <!-- Bootstrap JS CDN (optional, if you need JS functionalities) -->
    <script
    src="{{asset("bootstrap/bootstrap.bundle.min.js")}}"></script>
    {{-- <script>
      function togglePassword() {
  var passwordField = document.getElementById("password");
  var toggleIcon = document.querySelector(".toggle-password i");
  
  if (passwordField.type === "password") {
    passwordField.type = "text";
    toggleIcon.classList.remove("fa-eye-slash");
    toggleIcon.classList.add("fa-eye");
  } else {
    passwordField.type = "password";
    toggleIcon.classList.remove("fa-eye");
    toggleIcon.classList.add("fa-eye-slash");
  }
}

    </script> --}}

    <script>
      // Menambahkan event listener pada button
      document.querySelector(".toggle-password").addEventListener("click", function() {
        togglePassword();
      });
    
      function togglePassword() {
        var passwordField = document.getElementById("password");
        var toggleIcon = document.querySelector(".toggle-password i");
    
        // Memeriksa apakah password field sedang ditampilkan atau tidak
        if (passwordField.type === "password") {
          passwordField.type = "text";
          toggleIcon.classList.remove("fa-eye-slash");
          toggleIcon.classList.add("fa-eye");
        } else {
          passwordField.type = "password";
          toggleIcon.classList.remove("fa-eye");
          toggleIcon.classList.add("fa-eye-slash");
        }
      }
    </script>
    
    
</body>
</html>