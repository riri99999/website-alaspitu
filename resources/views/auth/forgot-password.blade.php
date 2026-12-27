<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Kata Sandi - Alas Pitu</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/auth/forgot-password.css') }}">
</head>

<body>

<div class="container">

    <!-- Gambar Alas Pitu -->
    <div class="left">
        <img src="{{ asset('images/banner-login.png') }}" alt="Alas Pitu">
    </div>

    <!-- Form Lupa Kata Sandi -->
    <div class="right">

        <a href="{{ route('login') }}" class="back">
            <span style="font-size: 25px;">‹</span>
            Kembali ke Login
        </a>

        <h1>Lupa <span>Kata Sandi?</span></h1>

        <p class="description">
            Masukkan email yang terdaftar. Kami akan mengirimkan
            tautan untuk mengatur ulang kata sandimu.
        </p>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-error">
                {{ session('error') }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf

            <label for="email">Email</label>

            <input
                type="email"
                id="email"
                name="email"
                placeholder="Masukan Email"
                value="{{ old('email') }}"
                required
            >

            @error('email')
                <div class="error">{{ $message }}</div>
            @enderror

            <p class="hint">
                Pastikan email sama dengan yang kamu pakai saat mendaftar.
            </p>

            <button type="submit">
                Kirim Tautan Reset
            </button>
        </form>

        <div class="info">
            <div class="info-icon">!</div>
            <div>
                Tautan berlaku 30 menit. Jika email tidak masuk,
                cek folder spam atau kirim ulang.
            </div>
        </div>

        <div class="bottom">
            Sudah Ingat Kata Sandi?
            <a href="{{ route('login') }}">Login sekarang!</a>
        </div>

    </div>

</div>

</body>
</html>
