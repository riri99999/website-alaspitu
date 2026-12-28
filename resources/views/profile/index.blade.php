
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya | Alas Pitu</title>
    <link rel="stylesheet" href="{{ asset('css/profile/index.css') }}">

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

    {{-- Header --}}
    <header class="profile-hero">
        <div class="hero-overlay"></div>

        <div class="hero-inner">
            <a href="{{ url('/') }}" class="back-button">
                <span class="back-icon">&lsaquo;</span>
                Kembali
            </a>

            <div class="hero-content">
                <span class="breadcrumb">Akun/Profil Saya</span>
                <h1>Profil Saya</h1>
                <p>Kelola data diri dan keamanan akunmu.</p>
            </div>
        </div>
    </header>

    <main class="profile-container">

        <div class="profile-layout">

            {{-- Kartu Profil --}}
            <aside class="profile-card">
                <div class="profile-avatar">
                        @if ($user->foto_profil)
                            <img
                                id="profile-preview"
                                src="{{ route('profile.photo') }}?v={{ $user->updated_at?->timestamp }}"
                                alt="Foto Profil"
                            >
                        @else
                            <div class="avatar-placeholder" id="avatar-placeholder">
                                <svg viewBox="0 0 160 160" role="img" aria-label="Avatar">
                                    <circle cx="80" cy="80" r="80" fill="#dedede"/>
                                    <path d="M30 145c5-30 24-44 50-44s45 14 50 44" fill="#777"/>
                                    <path d="M43 67c0-35 18-53 38-53 26 0 40 22 40 52v25c0 23-18 42-41 42S39 114 39 91z" fill="#666"/>
                                    <path d="M48 72c0-24 14-43 33-43 21 0 34 18 34 43v16c0 23-15 40-35 40S48 111 48 88z" fill="#fff"/>
                                    <path d="M44 75c-8-33 8-61 35-65 30-4 49 18 42 57-7-5-11-16-13-25-9 15-31 23-53 23z" fill="#666"/>
                                    <path d="M40 84c-12 18-8 40 9 48l8-20zM120 83c12 18 8 40-9 48l-8-20z" fill="#666"/>
                                </svg>
                            </div>
                        @endif

                        <form action="{{ route('profile.photo.update') }}"
                            method="POST"
                            enctype="multipart/form-data"
                            id="photo-form">
                            @csrf

                            <label for="foto_profil" class="camera-button" title="Ubah foto profil">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.7" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M3 8h4l2-3h6l2 3h4v12H3z"/>
                                    <circle cx="12" cy="14" r="4"/>
                                </svg>
                            </label>

                            <input type="file"
                                id="foto_profil"
                                name="foto_profil"
                                accept="image/jpeg,image/png,image/webp"
                                hidden>
                        </form>
                    </div>

                @error('foto_profil')
                    <small class="error-text">{{ $message }}</small>
                @enderror

                <div class="profile-identity">
                    <h2>{{ $user->nama }}</h2>
                    <p>{{ $user->email }}</p>
                    <span>
                        Bergabung sejak {{ $user->created_at?->format('Y') ?? '-' }}
                    </span>
                </div>

                {{-- Aktif otomatis setelah halaman riwayat (route pemesanan.riwayat) dibuat --}}
                @if (Route::has('pemesanan.riwayat'))
                    <a href="{{ route('pemesanan.riwayat') }}" class="history-button">
                        <span>▤</span>
                        Riwayat Pemesanan
                    </a>
                @else
                    <span class="history-button is-disabled" title="Segera hadir">
                        <span>▤</span>
                        Riwayat Pemesanan
                    </span>
                @endif
            </aside>

            {{-- Kolom Kanan --}}
            <div class="profile-right">

                {{-- Informasi Pribadi --}}
                <section class="information-card">
                    <div class="section-heading">
                        <h2>Informasi Pribadi</h2>
                        <p>Data ini dipakai untuk pemesanan dan e-ticket.</p>
                    </div>

                    <form action="{{ route('profile.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="profile-form-grid">
                            <div class="form-group">
                                <label for="nama">Nama Lengkap</label>
                                <input type="text" id="nama" name="nama"
                                    value="{{ old('nama', $user->nama) }}"
                                    placeholder="Masukkan nama lengkap" required>
                                @error('nama')
                                    <small class="error-text">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="no_hp">No Handphone</label>
                                <input type="text" id="no_hp" name="no_hp"
                                    value="{{ old('no_hp', $user->no_hp) }}"
                                    placeholder="Masukkan nomor handphone">
                                @error('no_hp')
                                    <small class="error-text">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" id="email" name="email"
                                    value="{{ old('email', $user->email) }}"
                                    placeholder="Masukkan email" required>
                                @error('email')
                                    <small class="error-text">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="alamat">Alamat</label>
                                <input type="text" id="alamat" name="alamat"
                                    value="{{ old('alamat', $user->alamat) }}"
                                    placeholder="Contoh: Jl. Indah Banget">
                                @error('alamat')
                                    <small class="error-text">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        <div class="form-actions">
                            <button type="reset" class="cancel-button">Batal</button>
                            <button type="submit" class="save-button">
                                <svg viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2Z"/>
                                    <path d="M17 21v-8H7v8"/>
                                    <path d="M7 3v5h8"/>
                                </svg>
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </section>

                {{-- Pengaturan Akun --}}
                <div class="account-card">
                    <div class="account-description">
                        <h2>Pengaturan Akun</h2>
                        <p>Kelola akses akunmu dengan keluar atau menghapus akun secara permanen.</p>
                    </div>

                    <div class="account-actions">

                        {{-- Tombol Keluar --}}
                        <form action="{{ route('logout') }}" method="POST" id="logout-form">
                            @csrf

                            <button type="button" class="logout-button" id="logout-button">
                                <svg viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                                    <path d="M16 17l5-5-5-5"/>
                                    <path d="M21 12H9"/>
                                </svg>
                                Keluar
                            </button>
                        </form>

                        {{-- Tombol Hapus Akun --}}
                        <form action="{{ route('profile.destroy') }}" method="POST" id="delete-account-form">
                            @csrf
                            @method('DELETE')

                            <button type="button" class="delete-button" id="delete-account-button">
                                <svg viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M3 6h18"/>
                                    <path d="M8 6V4h8v2"/>
                                    <path d="M19 6l-1 14H6L5 6"/>
                                    <path d="M10 11v5M14 11v5"/>
                                </svg>
                                Hapus Akun
                            </button>
                        </form>

                    </div>
                </div>

            </div>
        </div>
    </main>


@if (session()->has('success'))
    <div id="success-message" data-message="{{ session('success') }}" hidden></div>
@endif

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const messageElement = document.getElementById('success-message');

        if (messageElement) {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: messageElement.dataset.message,
                confirmButtonText: 'Oke',
                confirmButtonColor: '#205c3e',
                background: '#fffdf2',
                color: '#24543b'
            });
        }

        const photoInput = document.getElementById('foto_profil');

        if (photoInput) {
            photoInput.addEventListener('change', function () {
                const file = this.files[0];

                if (!file) return;

                if (!file.type.startsWith('image/')) {
                    Swal.fire('Format tidak valid', 'Pilih file gambar.', 'error');
                    this.value = '';
                    return;
                }

                const reader = new FileReader();

                reader.onload = function (e) {
                    let preview = document.getElementById('profile-preview');
                    const placeholder = document.getElementById('avatar-placeholder');

                    if (!preview) {
                        preview = document.createElement('img');
                        preview.id = 'profile-preview';
                        preview.alt = 'Foto Profil';

                        if (placeholder) {
                            placeholder.replaceWith(preview);
                        }
                    }

                    preview.src = e.target.result;

                    // Simpan foto setelah preview ditampilkan
                    document.getElementById('photo-form').submit();
                };

                reader.readAsDataURL(file);
            });
        }

        const logoutButton = document.getElementById('logout-button');

        if (logoutButton) {
            logoutButton.addEventListener('click', function () {
                Swal.fire({
                    icon: 'warning',
                    title: 'Keluar dari Akun?',
                    text: 'Apakah kamu yakin ingin keluar dari akun ini?',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Keluar',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#205c3e',
                    cancelButtonColor: '#999',
                    background: '#fffdf2',
                    color: '#24543b'
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.getElementById('logout-form').submit();
                    }
                });
            });
        }

        const deleteButton = document.getElementById('delete-account-button');

        if (deleteButton) {
            deleteButton.addEventListener('click', function () {
                Swal.fire({
                    icon: 'warning',
                    title: 'Hapus Akun?',
                    text: 'Apakah kamu yakin? Akun akan dihapus secara permanen. Riwayat pemesanan tetap tersimpan.',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Hapus Akun',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#b83232',
                    cancelButtonColor: '#999',
                    background: '#fffdf2',
                    color: '#24543b'
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.getElementById('delete-account-form').submit();
                    }
                });
            });
        }
    });
</script>


@include('pengunjung.tombol-wa')
</body>
</html>
