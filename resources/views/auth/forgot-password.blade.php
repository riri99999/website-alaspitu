<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Kata Sandi - Alas Pitu</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        body {
            min-height: 100vh;
            background: #FDFBF1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
        }

        .container {
            width: 100%;
            max-width: 1232px;
            display: flex;
            align-items: center;
            gap: 130px;
        }

        .left {
            width: 585px;
            height: 864px;
            flex-shrink: 0;
        }

        .left img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 17px;
        }

        .right {
            flex: 1;
            max-width: 500px;
        }

        .back {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            color: #205C3B;
            font-size: 15px;
            text-decoration: none;
            margin-bottom: 45px;
        }

        .back:hover {
            color: #174A32;
        }

        h1 {
            font-size: 40px;
            font-weight: 600;
            color: #205C3B;
            margin-bottom: 7px;
        }

        h1 span {
            color: #F5BD16;
        }

        .description {
            color: #777777;
            font-size: 18px;
            line-height: 1.5;
            margin-bottom: 53px;
        }

        label {
            display: block;
            color: #777777;
            font-size: 16px;
            margin-bottom: 10px;
        }

        input {
            width: 100%;
            height: 64px;
            border: 1px solid #999999;
            border-radius: 14px;
            background: transparent;
            padding: 0 34px;
            font-size: 15px;
            outline: none;
            color: #333333;
        }

        input:focus {
            border-color: #205C3B;
        }

        input::placeholder {
            color: #AAAAAA;
        }

        .hint {
            color: #888888;
            font-size: 14px;
            margin-top: 20px;
            margin-bottom: 52px;
        }

        button {
            width: 100%;
            height: 62px;
            border: none;
            border-radius: 12px;
            background: #205C3B;
            color: white;
            font-size: 17px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.2s;
        }

        button:hover {
            background: #174A32;
        }

        .info {
            display: flex;
            align-items: center;
            gap: 20px;
            background: #DFEBDD;
            color: #555555;
            padding: 12px;
            border-radius: 9px;
            font-size: 11px;
            line-height: 1.5;
            margin-top: 20px;
        }

        .info-icon {
            width: 21px;
            height: 21px;
            border-radius: 50%;
            background: #205C3B;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-weight: 700;
        }

        .bottom {
            text-align: center;
            margin-top: 90px;
            font-size: 15px;
            color: #333044;
        }

        .bottom a {
            color: #205C3B;
            text-decoration: none;
            font-weight: 600;
        }

        .error {
            color: #C0392B;
            font-size: 12px;
            margin-top: 8px;
        }

        .alert {
            padding: 12px;
            border-radius: 8px;
            font-size: 12px;
            margin-bottom: 18px;
        }

        .alert-success {
            background: #DFEBDD;
            color: #205C3B;
        }

        .alert-error {
            background: #FCE4E4;
            color: #B42318;
        }

        @media (max-width: 1000px) {
            .container {
                gap: 45px;
            }

            .left {
                width: 45%;
                height: 650px;
            }

            .right {
                max-width: 500px;
            }

            h1 {
                font-size: 32px;
            }

            .description {
                font-size: 15px;
            }
        }

        @media (max-width: 768px) {
            body {
                padding: 20px;
            }

            .container {
                flex-direction: column;
                gap: 30px;
            }

            .left {
                width: 100%;
                height: 300px;
            }

            .right {
                width: 100%;
            }

            .back {
                margin-bottom: 25px;
            }

            h1 {
                font-size: 30px;
            }

            .description {
                font-size: 14px;
                margin-bottom: 30px;
            }

            .hint {
                margin-bottom: 30px;
            }

            .bottom {
                margin-top: 40px;
            }
        }
    </style>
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
