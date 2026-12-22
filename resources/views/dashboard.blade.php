<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Customer - Alas Pitu</title>
</head>
<body>
    <h1>Selamat Datang, {{ auth()->user()->nama }}</h1>
    <p>Selamat datang di website alas pitu.</p>

    <a href="{{ url('/') }}">Kembali ke Beranda</a>

      <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit">Logout</button>
    </form>

</body>
</html>
