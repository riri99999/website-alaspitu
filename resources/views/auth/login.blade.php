
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Alas Pitu</title>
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
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 5px 25px rgba(0,0,0,0.1);
        }

        .left {
            width: 50%;
            padding: 25px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .left img {
            width: 100%;
            height: auto;
            object-fit: cover;
            border-radius: 15px;
        }

        .logo {
            font-size: 25px;
            font-weight: bold;
            color: #205C3B;
            margin-top: 15px;
        }

        .right {
            width: 50%;
            padding: 65px 55px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        h1 {
            color: #205C3B;
            font-size: 30px;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #777;
            margin-bottom: 35px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 9px;
            font-weight: 500;
            color: #4D4D4D;
        }

        input[type="email"],
        input[type="password"],
        input[type="text"] {
            width: 100%;
            padding: 14px;
            border: 1px solid #ddd;
            border-radius: 8px;
            outline: none;
        }

        input:focus {
            border-color: #205C3B;
        }

        .options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 13px;
            margin-bottom: 25px;
        }

        a {
            color: #205C3B;
            text-decoration: none;
        }

        .login-btn {
            width: 100%;
            padding: 14px;
            background: #205C3B;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
        }

        .login-btn {
    transition: all 0.3s ease;
}

.login-btn:hover {
    background-color: #174A32;
    transform: translateY(-2px);
    box-shadow: 0 5px 12px rgba(32, 93, 64, 0.25);
}

        .register {
            text-align: center;
            margin-top: 25px;
            color: #777;
            font-size: 14px;
        }

        .error {
            color: red;
            font-size: 13px;
            margin-top: 6px;
        }

        .google-btn {
    width: 100%;
    padding: 14px;
    margin-top: 18px;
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
    transition: 0.3s;
}

.google-btn:hover {
    background: #f5f5f5;
}

.google-btn img {
    width: 22px;
    height: 22px;
}
.google-btn {
    transition: all 0.3s ease;
    text-decoration: none;
    box-sizing: border-box;
}

.google-btn:hover {
    background-color: #F5F5F0;
    border-color: #315B37;
    transform: translateY(-2px);
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
}

.highlight {
    color: #FBBC05;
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

            .success {
                color: #205C3B;
                background: #e8f3eb;
                padding: 12px;
                border-radius: 8px;
                font-size: 13px;
                margin-bottom: 15px;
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
