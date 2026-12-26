
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cek Email - Alas Pitu</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/auth/check-email.css') }}">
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
