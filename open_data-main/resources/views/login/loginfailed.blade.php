<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Gagal</title>
    <link rel="stylesheet" href="{{asset('bootstrap/bootstrap.min.css')}}">
</head>
<body>
  <center>
    <br>
  <div > <button type="button" class="btn btn-danger"> <h6> Login Gagal! Silakan login ulang! <h6> </button> </div>
      <div class="col-8 mt-7">
          <div class="card text-black bg-info mt-5" style="max-width: 30rem;">
              <div class="card-body">
                <h5 class="card-title text-center">Login Page</h5>
                <form action="/proseslogin" method = "POST" class="card-text" style="text-align: left">
                  @csrf
                  <div class="mb-1">
                    <label for="exampleInputusername1" class="form-label">username</label>
                    <input type="username" class="form-control" name="username">
                    <div id="usernameHelp" class="form-text">Pastikan username yang Anda masukkan benar.</div>
                  </div>
                  <div class="mb-1">
                    <label for="exampleInputPassword1" class="form-label">Password</label>
                    <input type="password" name="password" class="form-control">
                    <div id="usernameHelp" class="form-text">Pastikan password yang Anda masukkan benar.</div>
                  <center class = "mt-3">
                  <button style="text-align:center" type="submit" class="btn btn-dark bg-dark ">Login</button>
                  <p class = "mt-3">Belum Memiliki Akun?</p>
                  <a href="/registration" style="text-align:center" class="btn btn-dark bg-dark" >Registrasi</a>
                  </center>
                </form>
              </center>
</body>
</html>

   
   