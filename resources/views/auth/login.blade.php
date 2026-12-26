
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Alas Pitu</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/auth/login.css') }}">

</head>

<body>

<div class="container">

    <div class="left">
        <img src="{{ asset('images/banner-login.png') }}" alt="Alas Pitu">
    </div>

    <div class="right">

        <h1>Selamat Datang <span class="highlight">Kembali!</span></h1>
        <p class="subtitle">Masuk ke akunmu dan bersiaplah menemukan pengalaman baru bersama Alas Pitu.</p>

        @if ($errors->any())
            <div class="error">
                {{ $errors->first() }}
            </div>
        @endif

        @if (session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
        @endif

        <form action="{{ url('/login') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email"
                    placeholder="Masukkan email Anda"
                    value="{{ old('email') }}" required>
            </div>

            <div class="form-group">
                <label>Kata Sandi</label>
                <input type="password" name="password"
                    placeholder="Masukkan kata sandi"
                    required>
            </div>

            <div class="options">
                <label>
                    <input type="checkbox" name="remember">
                    Ingat Saya
                </label>

                <a href="{{ route('password.request') }}">Lupa Kata Sandi?</a>
            </div>

            <button type="submit" class="login-btn">
                Login
            </button>

           <a href="{{ route('google.redirect') }}" class="google-btn">
            <img src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/auth/google.svg" alt="Google">
            Login Dengan Google
        </a>
        </form>

        <p class="register">
            Belum punya akun?
            <a href="{{ route('register') }}">Daftar Sekarang!</a>
        </p>

    </div>
</div>

</body>
</html>
