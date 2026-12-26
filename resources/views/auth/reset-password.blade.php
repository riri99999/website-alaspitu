
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atur Kata Sandi Baru - Alas Pitu</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/auth/reset-password.css') }}">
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
