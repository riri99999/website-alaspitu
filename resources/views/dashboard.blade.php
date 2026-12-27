
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Customer - Alas Pitu</title>
</head>
<body>
    <h1>Halo, {{ auth()->user()->nama }}</h1>

    <p>Selamat datang di website Alas Pitu.</p>

    @if (Route::has('pemesanan.create'))
        <a href="{{ route('pemesanan.create') }}">Pesan Tiket</a>
    @endif

    <a href="{{ route('profile.index') }}">Profil Saya</a>

    <a href="{{ url('/') }}">Kembali ke Beranda</a>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit">Keluar</button>
    </form>
</body>
</html>
