
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atur Kata Sandi Baru - Alas Pitu</title>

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
            max-width: 470px;
        }

        h1 {
            font-size: 40px;
            font-weight: 600;
            color: #205C3B;
            margin-bottom: 8px;
        }

        h1 span {
            color: #F5BD16;
        }

        .description {
            font-size: 17px;
            color: #777;
            line-height: 1.5;
            margin-bottom: 55px;
        }

        .form-group {
            margin-bottom: 35px;
        }

        label {
            display: block;
            font-size: 16px;
            color: #777;
            margin-bottom: 10px;
        }

        .password-wrapper {
            position: relative;
        }

        input {
            width: 100%;
            height: 66px;
            border: 1px solid #999;
            border-radius: 14px;
            background: transparent;
            padding: 0 55px 0 34px;
            font-size: 15px;
            outline: none;
            color: #333;
        }

        input:focus {
            border-color: #205C3B;
        }

        input::placeholder {
            color: #AAAAAA;
        }

        .toggle-password {
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: #888;
            cursor: pointer;
            font-size: 21px;
            padding: 5px;
        }

        .strength-bars {
            display: flex;
            gap: 12px;
            margin: 18px 5px;
        }

        .bar {
            flex: 1;
            height: 9px;
            border-radius: 10px;
            background: #E5E5E5;
        }

        .bar.active {
            background: #F5BD16;
        }

        .strength-text {
            font-size: 14px;
            color: #777;
            margin-bottom: 35px;
        }

        .strength-text strong {
            color: #666;
        }

        .requirements {
            list-style: none;
            margin-bottom: 50px;
        }

        .requirements li {
            display: flex;
            align-items: center;
            gap: 15px;
            font-size: 14px;
            color: #777;
            margin-bottom: 13px;
        }

        .check {
            width: 20px;
            height: 20px;
            border: 1px solid #999;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: transparent;
            font-size: 12px;
            flex-shrink: 0;
        }

        .check.valid {
            border-color: #299B65;
            color: #299B65;
        }

        .confirm-group {
            margin-bottom: 42px;
        }

        .error {
            color: #C0392B;
            font-size: 12px;
            margin-top: 8px;
        }

        .submit-btn {
            width: 100%;
            height: 61px;
            background: #205C3B;
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 17px;
            font-weight: 600;
            cursor: pointer;
        }

        .submit-btn:hover {
            background: #174A32;
        }

        @media (max-width: 1000px) {
            .container {
                gap: 45px;
            }

            .left {
                width: 45%;
                height: 650px;
            }

            h1 {
                font-size: 30px;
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

            .description {
                font-size: 14px;
                margin-bottom: 30px;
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

        <h1>Atur Kata Sandi <span>Baru</span></h1>

        <p class="description">
            Buat kata sandi baru untuk akunmu. Gunakan kombinasi
            yang belum pernah dipakai sebelumnya.
        </p>

        <form method="POST" action="{{ route('password.update') }}">
            @csrf

            <input type="hidden" name="token" value="{{ $token }}">
            <input type="hidden" name="email" value="{{ old('email', $email) }}">

            <!-- Kata Sandi -->
            <div class="form-group">

                <label for="password">Kata Sandi</label>

                <div class="password-wrapper">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Masukan Kata Sandi Baru"
                        required
                    >

                    <button type="button"
                        class="toggle-password"
                        onclick="togglePassword('password', this)">
                        ◉
                    </button>
                </div>

                @error('password')
                    <div class="error">{{ $message }}</div>
                @enderror

                <!-- Indikator Kekuatan -->
                <div class="strength-bars">
                    <div class="bar" id="bar1"></div>
                    <div class="bar" id="bar2"></div>
                    <div class="bar" id="bar3"></div>
                    <div class="bar" id="bar4"></div>
                </div>

                <p class="strength-text">
                    Kekuatan: <strong id="strength">Belum diisi</strong>
                </p>

                <!-- Persyaratan Password -->
                <ul class="requirements">

                    <li>
                        <span class="check" id="check-length">✓</span>
                        Minimal 8 karakter
                    </li>

                    <li>
                        <span class="check" id="check-case">✓</span>
                        Mengandung huruf besar dan kecil
                    </li>

                    <li>
                        <span class="check" id="check-number">✓</span>
                        Mengandung angka atau simbol
                    </li>

                </ul>

            </div>

            <!-- Konfirmasi Password -->
            <div class="confirm-group">

                <label for="password_confirmation">
                    Konfirmasi Kata Sandi
                </label>

                <div class="password-wrapper">
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Masukan Kata Sandi Baru"
                        required
                    >

                    <button type="button"
                        class="toggle-password"
                        onclick="togglePassword('password_confirmation', this)">
                        ◉
                    </button>
                </div>

                @error('password_confirmation')
                    <div class="error">{{ $message }}</div>
                @enderror

            </div>

            <button type="submit" class="submit-btn">
                Simpan Kata Sandi
            </button>

        </form>

    </div>

</div>

<script>
    // Menampilkan dan menyembunyikan password
    function togglePassword(id, button) {
        const input = document.getElementById(id);

        if (input.type === 'password') {
            input.type = 'text';
            button.textContent = '◎';
        } else {
            input.type = 'password';
            button.textContent = '◉';
        }
    }

    // Mengecek kekuatan password
    const passwordInput = document.getElementById('password');

    passwordInput.addEventListener('input', function () {
        const value = this.value;

        const length = value.length >= 8;
        const letterCase = /[a-z]/.test(value) && /[A-Z]/.test(value);
        const numberSymbol = /[0-9]|[^a-zA-Z0-9]/.test(value);

        document.getElementById('check-length')
            .classList.toggle('valid', length);

        document.getElementById('check-case')
            .classList.toggle('valid', letterCase);

        document.getElementById('check-number')
            .classList.toggle('valid', numberSymbol);

        let score = 0;

        if (length) score++;
        if (letterCase) score++;
        if (numberSymbol) score++;
        if (value.length >= 12 && length && letterCase && numberSymbol) score++;

        const labels = [
            'Belum diisi',
            'Lemah',
            'Sedang',
            'Cukup Kuat',
            'Kuat'
        ];

        document.getElementById('strength').textContent = labels[score];

        for (let i = 1; i <= 4; i++) {
            document.getElementById('bar' + i)
                .classList.toggle('active', i <= score);
        }
    });
</script>

</body>
</html>
