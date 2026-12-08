
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cek Email - Alas Pitu</title>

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
            justify-content: center;
            align-items: center;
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

        .back span {
            font-size: 25px;
        }

        h1 {
            font-size: 40px;
            font-weight: 600;
            color: #205C3B;
            margin-bottom: 8px;
        }

        h1 span {
            color: #F4B400;
        }

        .description {
            font-size: 17px;
            color: #777;
            line-height: 1.6;
            margin-bottom: 62px;
        }

        .description strong {
            color: #555;
            font-weight: 700;
        }

        .info {
            background: #DFEBDD;
            border-radius: 9px;
            padding: 12px;
            display: flex;
            align-items: center;
            gap: 25px;
            margin-bottom: 32px;
        }

        .info-icon {
            width: 20px;
            height: 20px;
            flex-shrink: 0;
            background: #205C3B;
            color: white;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 12px;
            font-weight: 700;
        }

        .info p {
            font-size: 11px;
            color: #555;
            line-height: 1.5;
        }

        .button {
            width: 100%;
            height: 62px;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #205C3B;
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 17px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
        }

        .button:hover {
            background: #174A32;
        }

        .secondary {
            background: transparent;
            border: 1px solid #555;
            color: #555;
            margin-top: 16px;
        }

        .secondary:hover {
            background: #F1EFE5;
        }

        .bottom {
            text-align: center;
            margin-top: 180px;
            font-size: 14px;
            color: #333;
        }

        .resend-button {
            background: none;
            border: none;
            color: #205C3B;
            font-size: 14px;
            text-decoration: underline;
            cursor: pointer;
        }

        .resend-button:disabled {
            opacity: 1;
            cursor: not-allowed;
        }

        @media (max-width: 1100px) {
            .container {
                gap: 50px;
            }

            .left {
                width: 45%;
                height: 650px;
            }

            .bottom {
                margin-top: 100px;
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

            h1 {
                font-size: 30px;
            }

            .back {
                margin-bottom: 25px;
            }

            .description {
                margin-bottom: 35px;
            }

            .bottom {
                margin-top: 70px;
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

        <a href="{{ route('login') }}" class="back">
            <span>‹</span>
            Kembali ke Login
        </a>

        <h1>Cek <span>Email</span></h1>

        <p class="description">
            Kami sudah mengirim tautan reset kata sandi
            ke <strong>{{ session('reset_email', 'Email kamu') }}</strong>.
        </p>

        <div class="info">
            <div class="info-icon">!</div>

            <p>
                Tautan berlaku 30 menit. Jika tidak ada di kotak masuk,
                cek folder spam atau promosi.
            </p>
        </div>

        <form action="{{ route('password.email') }}" method="POST">
            @csrf

            <input
                type="hidden"
                name="email"
                value="{{ session('reset_email') }}"
            >

            <button type="submit" class="button">
                Kirim Tautan Reset
            </button>
        </form>

        <a href="{{ route('password.request') }}" class="button secondary">
            Ganti Email
        </a>

        <div class="bottom">
            Belum menerima email?

            <form action="{{ route('password.email') }}" method="POST" id="resendForm" style="display: inline;">
                @csrf

                <input
                    type="hidden"
                    name="email"
                    value="{{ session('reset_email') }}"
                >

                <button type="submit" class="resend-button" id="resendButton" disabled>
                    Kirim ulang (00:45)
                </button>
            </form>
        </div>

    </div>

</div>

<script>
    let remainingTime = 45;

    const resendButton = document.getElementById('resendButton');

    const countdown = setInterval(function () {
        remainingTime--;

        let seconds = String(remainingTime).padStart(2, '0');

        resendButton.textContent = 'Kirim ulang (00:' + seconds + ')';

        if (remainingTime <= 0) {
            clearInterval(countdown);

            resendButton.disabled = false;
            resendButton.textContent = 'Kirim ulang';
        }
    }, 1000);
</script>

</body>
</html>
