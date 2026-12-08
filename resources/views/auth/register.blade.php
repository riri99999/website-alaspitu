
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Alas Pitu</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Plus Jakarta Sans", sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #FDFBF1;
            padding: 30px;
        }

        .container {
            width: 100%;
            max-width: 1100px;
            min-height: 600px;
            display: flex;
            background: transparant;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 5px 25px rgba(0,0,0,0.1);
        }

        .left {
            width: 50%;
            padding: 25px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            order: 2;
        }

        .left img {
            width: 100%;
            height: 100%;
            max-height: 650px;
            object-fit: cover;
            border-radius: 15px;
        }

        .right {
            width: 50%;
            padding: 45px 55px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            order: 1;
        }

        h1 {
            color: #205C3B;
            font-size: 30px;
            margin-bottom: 10px;
        }

        .highlight {
            color: #FBBC05;
        }

        .subtitle {
            color: #777;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 16px;
        }

        label {
            display: block;
            margin-bottom: 9px;
            font-weight: 500;
            color: #4D4D4D;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"] {
            background: transparent;
            width: 100%;
            padding: 14px;
            border: 1px solid #ddd;
            border-radius: 8px;
            outline: none;
        }

        input:focus {
            border-color: #205C3B;
        }

        a {
            color: #205C3B;
            text-decoration: none;
        }

        .register-btn {
            width: 100%;
            padding: 14px;
            background: #205C3B;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .register-btn:hover {
            background-color: #174A32;
            transform: translateY(-2px);
            box-shadow: 0 5px 12px rgba(32, 93, 64, 0.25);
        }

        .google-btn {
            width: 100%;
            padding: 14px;
            margin-top: 15px;
            background: transparent;
            border: 1px solid #aaa;
            border-radius: 8px;
            color: #444;
            font-size: 16px;
            font-weight: 600;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 15px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .google-btn:hover {
            background-color: #F5F5F0;
            border-color: #315B37;
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
        }

        .google-btn img {
            width: 22px;
            height: 22px;
        }

        .login {
            text-align: center;
            margin-top: 22px;
            color: #777;
            font-size: 14px;
        }

        .error {
            color: red;
            font-size: 13px;
            margin-top: 6px;
        }

        .alert-success {
            color: #205C3B;
            background: #e8f3eb;
            padding: 10px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 15px;
        }

        @media(max-width: 768px) {
            .container {
                flex-direction: column;
            }

            .left, .right {
                width: 100%;
            }

            .left img {
                height: 250px;
            }

            .right {
                padding: 35px 25px;
            }
        }
    </style>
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
