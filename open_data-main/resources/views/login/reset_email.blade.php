<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atur Ulang Kata Sandi</title>
</head>
<body>
    <p>Anda telah mengirimkan permintaan untuk melakukan mengatur ulang kata sandi pada situs Open Data Surabaya.</p>
    <p>Ketuk tautan di bawah ini udah mengatur ulang kata sandi!</p>
    <a href="{{ url('password/reset', $token) }}">Ketuk Tautan Ini Untuk Atur Ulang Kata Sandi</a>
</body>
</html>
