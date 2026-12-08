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
            padding: 40px;
        }

        /* CONTAINER UTAMA */
        .container {
            width: 100%;
            max-width: 1246px;
            display: grid;
            grid-template-columns: 585px 467px;
            justify-content: space-between;
            align-items: center;
            gap: 80px;
        }

        /* BAGIAN GAMBAR */
        .left {
            width: 100%;
            height: 864px;
        }

        .left img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 18px;
            display: block;
        }

        /* BAGIAN LOGIN */
        .right {
            width: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        h1 {
            color: #205C3B;
            font-size: 40px;
            font-weight: 700;
            line-height: 1.3;
            margin-bottom: 5px;
            white-space: nowrap;
        }

        .highlight {
            color: #F4BD20;
        }

        .subtitle {
            color: #777777;
            font-size: 19px;
            line-height: 1.35;
            font-weight: 400;
            margin-bottom: 48px;
        }

        /* ERROR */
        .error {
            color: #dc2626;
            font-size: 13px;
            margin-bottom: 15px;
        }

        /* FORM */
        .form-group {
            margin-bottom: 27px;
        }

        label {
            display: block;
            color: #666666;
            font-size: 17px;
            font-weight: 400;
            margin-bottom: 9px;
        }

        input[type="email"],
        input[type="password"],
        input[type="text"] {
            width: 100%;
            height: 64px;
            padding: 0 34px;
            border: 1px solid #999999;
            border-radius: 14px;
            outline: none;
            background: transparent;
            color: #333333;
            font-size: 16px;
            transition: 0.3s;
        }

        input::placeholder {
            color: #B0B0A9;
        }

        input:focus {
            border-color: #205C3B;
            box-shadow: 0 0 0 2px rgba(32, 92, 59, 0.08);
        }

        /* PASSWORD */
        .password-wrapper {
            position: relative;
        }

        .password-wrapper input {
            padding-right: 60px;
        }

        .toggle-password {
            position: absolute;
            right: 23px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            color: #888888;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .toggle-password svg {
            width: 22px;
            height: 22px;
        }

        /* OPTIONS */
        .options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 28px;
            margin-bottom: 67px;
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #777777;
            font-size: 14px;
            cursor: pointer;
        }

        .remember input {
            width: 22px;
            height: 22px;
            accent-color: #205C3B;
            cursor: pointer;
        }

        a {
            color: #205C3B;
            text-decoration: none;
        }

        .forgot-password {
            font-size: 14px;
            text-decoration: underline;
            font-weight: 500;
        }

        /* LOGIN BUTTON */
        .login-btn {
            width: 100%;
            height: 62px;
            background: #205C3B;
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .login-btn:hover {
            background: #174A32;
            transform: translateY(-2px);
            box-shadow: 0 5px 12px rgba(32, 93, 64, 0.25);
        }

        /* GOOGLE BUTTON */
        .google-btn {
            width: 100%;
            height: 62px;
            margin-top: 19px;
            background: transparent;
            border: 1px solid #AAAAAA;
            border-radius: 10px;
            color: #444444;
            font-size: 18px;
            font-weight: 600;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 17px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .google-btn img {
            width: 24px;
            height: 24px;
        }

        .google-btn:hover {
            background: #F5F5F0;
            border-color: #315B37;
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
        }

        /* REGISTER */
        .register {
            text-align: center;
            margin-top: 52px;
            color: #292633;
            font-size: 15px;
        }

        .register a {
            color: #205C3B;
            font-weight: 500;
        }

        .register a:hover,
        .forgot-password:hover {
            color: #F0B719;
        }

        /* RESPONSIVE */
        @media (max-width: 1200px) {
            .container {
                grid-template-columns: 1fr 0.9fr;
                gap: 55px;
            }

            .left {
                height: 750px;
            }

            h1 {
                font-size: 32px;
            }

            .subtitle {
                font-size: 16px;
            }
        }

        @media (max-width: 768px) {
            body {
                padding: 20px;
            }

            .container {
                display: flex;
                flex-direction: column;
                gap: 30px;
                max-width: 500px;
            }

            .left {
                height: 260px;
            }

            .left img {
                border-radius: 15px;
            }

            .right {
                padding: 10px 5px 25px;
            }

            h1 {
                font-size: 27px;
                white-space: normal;
            }

            .subtitle {
                font-size: 14px;
                margin-bottom: 30px;
            }

            .form-group {
                margin-bottom: 20px;
            }

            input[type="email"],
            input[type="password"],
            input[type="text"] {
                height: 55px;
                padding-left: 20px;
            }

            .options {
                margin-top: 20px;
                margin-bottom: 35px;
            }

            .login-btn,
            .google-btn {
                height: 55px;
                font-size: 16px;
            }

            .register {
                margin-top: 30px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <!-- BAGIAN GAMBAR -->
    <div class="left">
        <img src="{{ asset('images/banner-login.png') }}" alt="Alas Pitu">
    </div>

    <!-- BAGIAN FORM LOGIN -->
    <div class="right">

        <h1>
            Selamat Datang <span class="highlight">Kembali!</span>
        </h1>

        <p class="subtitle">
            Masuk ke akunmu dan bersiaplah menemukan
            pengalaman baru bersama Alas Pitu.
        </p>

        @if ($errors->any())
            <div class="error">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ url('/login') }}" method="POST">
            @csrf

            <!-- EMAIL -->
            <div class="form-group">
                <label>Email</label>

                <input
                    type="email"
                    name="email"
                    placeholder="Masukan Email"
                    value="{{ old('email') }}"
                    required
                >
            </div>

            <!-- PASSWORD -->
            <div class="form-group">
                <label>Kata Sandi</label>

                <div class="password-wrapper">
                    <input
                        type="password"
                        name="password"
                        id="password"
                        placeholder="Masukan Kata Sandi"
                        required
                    >

                    <button
                        type="button"
                        class="toggle-password"
                        onclick="togglePassword()"
                        aria-label="Tampilkan kata sandi"
                    >
                        <svg id="eyeIcon"
                             xmlns="http://www.w3.org/2000/svg"
                             fill="none"
                             viewBox="0 0 24 24"
                             stroke="currentColor"
                             stroke-width="1.6">
                            <path stroke-linecap="round"
                                  stroke-linejoin="round"
                                  d="M2.25 12s3.5-7 9.75-7 9.75 7 9.75 7-3.5 7-9.75 7-9.75-7-9.75-7z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- OPTIONS -->
            <div class="options">

                <label class="remember">
                    <input type="checkbox" name="remember">
                    Ingat Saya
                </label>

                <a href="#" class="forgot-password">
                    Lupa Kata Sandi?
                </a>

            </div>

            <!-- LOGIN BUTTON -->
            <button type="submit" class="login-btn">
                Login
            </button>

            <!-- GOOGLE LOGIN -->
            <a href="{{ route('google.redirect') }}" class="google-btn">

                <img
                    src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/auth/google.svg"
                    alt="Google"
                >

                Login Dengan Google

            </a>

        </form>

        <!-- REGISTER -->
        <p class="register">
            Belum punya akun?
            <a href="#">Daftar sekarang!</a>
        </p>

    </div>

</div>

<script>
    function togglePassword() {
        const password = document.getElementById('password');
        const eyeIcon = document.getElementById('eyeIcon');

        if (password.type === 'password') {
            password.type = 'text';

            eyeIcon.innerHTML = `
                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      d="M3 3l18 18M10.6 10.6a2 2 0 002.8 2.8M9.9 5.2A10.8 10.8 0 0112 5c6.25 0 9.75 7 9.75 7a16 16 0 01-3.1 3.8M6.2 6.2C3.7 8 2.25 12 2.25 12s3.5 7 9.75 7c1.2 0 2.3-.25 3.3-.65"/>
            `;
        } else {
            password.type = 'password';

            eyeIcon.innerHTML = `
                <path stroke-linecap="round"
                      stroke-linejoin="round"
                      d="M2.25 12s3.5-7 9.75-7 9.75 7 9.75 7-3.5 7-9.75 7-9.75-7-9.75-7z"/>
                <circle cx="12" cy="12" r="3"/>
            `;
        }
    }
</script>

</body>
</html>
