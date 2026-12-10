
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Alas Pitu</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/auth/register.css') }}">
</head>


<body>

<div class="container">

    <div class="left">
        <img src="{{ asset('images/banner-login.png') }}" alt="Alas Pitu">
    </div>

    <div class="right">

        <h1>Jelajahi <span class="highlight">Alas Pitu!</span></h1>

        <p class="subtitle">
            Bergabunglah dan temukan pengalaman seru di Alas Pitu.
        </p>

        @if ($errors->any())
            <div class="error">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('register.process') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama"
                    placeholder="Masukkan nama lengkap"
                    value="{{ old('nama') }}" required>
                @error('nama')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email"
                    placeholder="Masukkan email"
                    value="{{ old('email') }}" required>
                @error('email')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Nomor HP</label>
                <input type="text" name="no_hp"
                    placeholder="Masukkan nomor HP"
                    value="{{ old('no_hp') }}" required>
                @error('no_hp')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Kata Sandi</label>
                <input type="password" name="password"
                    placeholder="Masukkan kata sandi"
                    required>
                @error('password')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Konfirmasi Kata Sandi</label>
                <input type="password" name="password_confirmation"
                    placeholder="Masukkan ulang kata sandi"
                    required>
            </div>

            <button type="submit" class="register-btn">
                Register
            </button>

            <a href="{{ route('google.redirect') }}" class="google-btn">
                <img src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/auth/google.svg" alt="Google">
                Register Dengan Google
            </a>
        </form>

        <p class="login">
            Sudah punya akun?
            <a href="{{ route('login') }}">Masuk sekarang!</a>
        </p>

    </div>
</div>

</body>
</html>
