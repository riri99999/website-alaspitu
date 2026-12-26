@extends('layouts.admin')

@section('judul', 'Profil Admin')
@section('subjudul', 'Kelola informasi akun dan keamanan')

@php
    // Error tiap form disimpan di "bag" sendiri supaya tidak tercampur.
    $errProfil = $errors->getBag('profil');
    $errSandi = $errors->getBag('sandi');
    $errFoto = $errors->getBag('foto');

    // Nilai form: input lama kalau validasi gagal, selain itu data admin.
    $nilai = fn (string $kolom) => $errProfil->any() ? old($kolom) : $admin->{$kolom};
@endphp

@section('konten')
    <div class="profil-grid">
        {{-- ================= Kartu kiri: ringkasan akun ================= --}}
        <section class="panel kartu-profil" aria-label="Ringkasan akun">
            <form class="kartu-profil__foto" method="POST" action="{{ route('admin.profil.foto.update') }}"
                  enctype="multipart/form-data">
                @csrf
                @if ($admin->foto)
                    <img class="avatar-besar" src="{{ route('admin.profil.foto') }}?v={{ $admin->updated_at?->timestamp }}" alt="Foto {{ $admin->nama }}">
                @else
                    <span class="avatar-besar avatar-besar--inisial" aria-hidden="true">{{ strtoupper(mb_substr($admin->nama, 0, 1)) }}</span>
                @endif

                <label class="tombol-kamera" title="Ganti foto profil">
                    <x-admin.icon name="kamera" :size="22" />
                    <span class="sr-only">Ganti foto profil</span>
                    <input type="file" name="foto" accept="image/jpeg,image/png,image/webp" data-kirim-otomatis hidden>
                </label>
            </form>
            @if ($errFoto->any())
                <p class="field__error kartu-profil__error">{{ $errFoto->first('foto') }}</p>
            @endif

            <h2 class="kartu-profil__nama">{{ $admin->nama }}</h2>
            <span class="kartu-profil__jabatan">{{ $admin->jabatan ?: 'Administrator' }}</span>
            <p class="kartu-profil__email">{{ $admin->email }}</p>

            <dl class="info-akun">
                <div class="info-akun__baris">
                    <dt>Status Akun</dt>
                    <dd class="info-akun__aktif">Aktif</dd>
                </div>
                <div class="info-akun__baris">
                    <dt>Login Terakhir</dt>
                    <dd>{{ $admin->login_terakhir?->locale('id')->translatedFormat('j F Y') ?? 'Belum tercatat' }}</dd>
                </div>
                <div class="info-akun__baris">
                    <dt>Pesanan Diverifikasi</dt>
                    <dd>{{ number_format($pesananDiverifikasi, 0, ',', '.') }}</dd>
                </div>
            </dl>

            <button type="button" class="tombol tombol--garis" data-buka="#modal-keluar">
                <x-admin.icon name="keluar" :size="20" />
                Keluar Akun
            </button>
        </section>

        <div class="profil-grid__kanan">
            {{-- ================= Informasi Pribadi ================= --}}
            <section class="panel panel--form" aria-labelledby="judul-info">
                <div class="panel-form__kepala">
                    <h2 class="panel-form__judul" id="judul-info">Informasi Pribadi</h2>
                    <p class="panel-form__sub">Perbarui data diri yang tampil di akun admin</p>
                </div>

                <form class="form-profil" method="POST" action="{{ route('admin.profil.update') }}" novalidate>
                    @csrf
                    @method('PUT')

                    <div class="form-profil__grid">
                        <div class="field field--kecil">
                            <label class="field__label" for="nama">Nama Lengkap</label>
                            <input id="nama" name="nama" type="text" maxlength="255" required
                                   class="field__input {{ $errProfil->has('nama') ? 'is-error' : '' }}"
                                   placeholder="Masukan Nama Lengkap" value="{{ $nilai('nama') }}">
                            @if ($errProfil->has('nama')) <p class="field__error">{{ $errProfil->first('nama') }}</p> @endif
                        </div>

                        <div class="field field--kecil">
                            <label class="field__label" for="jabatan">Jabatan</label>
                            <input id="jabatan" name="jabatan" type="text" maxlength="100"
                                   class="field__input {{ $errProfil->has('jabatan') ? 'is-error' : '' }}"
                                   placeholder="Administrator" value="{{ $nilai('jabatan') }}">
                            @if ($errProfil->has('jabatan')) <p class="field__error">{{ $errProfil->first('jabatan') }}</p> @endif
                        </div>

                        <div class="field field--kecil">
                            <label class="field__label" for="email">Email</label>
                            <input id="email" name="email" type="email" maxlength="255" required
                                   class="field__input {{ $errProfil->has('email') ? 'is-error' : '' }}"
                                   placeholder="admin@alaspitu.com" value="{{ $nilai('email') }}">
                            @if ($errProfil->has('email')) <p class="field__error">{{ $errProfil->first('email') }}</p> @endif
                        </div>

                        <div class="field field--kecil">
                            <label class="field__label" for="no_hp">No Handphone</label>
                            <input id="no_hp" name="no_hp" type="tel" inputmode="tel" maxlength="20"
                                   class="field__input {{ $errProfil->has('no_hp') ? 'is-error' : '' }}"
                                   placeholder="081234567890" value="{{ $nilai('no_hp') }}">
                            @if ($errProfil->has('no_hp')) <p class="field__error">{{ $errProfil->first('no_hp') }}</p> @endif
                        </div>
                    </div>

                    <div class="form-profil__aksi">
                        <a href="{{ route('admin.profil.edit') }}" class="tombol tombol--kecil tombol--kecil-garis">Batal</a>
                        <button type="submit" class="tombol tombol--kecil">Simpan Perubahan</button>
                    </div>
                </form>
            </section>

            {{-- ================= Ubah Kata Sandi ================= --}}
            <section class="panel panel--form" aria-labelledby="judul-sandi">
                <div class="panel-form__kepala">
                    <h2 class="panel-form__judul" id="judul-sandi">Ubah Kata Sandi</h2>
                    <p class="panel-form__sub">Gunakan kata sandi yang kuat dan belum pernah dipakai</p>
                </div>

                <form class="form-profil" method="POST" action="{{ route('admin.profil.sandi') }}" novalidate>
                    @csrf
                    @method('PUT')

                    <div class="field field--kecil field--setengah">
                        <label class="field__label" for="kata_sandi_lama">Kata Sandi Lama</label>
                        <div class="input-sandi">
                            <input id="kata_sandi_lama" name="kata_sandi_lama" type="password" autocomplete="current-password" required
                                   class="field__input {{ $errSandi->has('kata_sandi_lama') ? 'is-error' : '' }}"
                                   placeholder="Masukan Kata Sandi Lama">
                            <button type="button" class="input-sandi__mata" data-lihat-sandi aria-label="Tampilkan kata sandi">
                                <x-admin.icon name="mata" :size="20" />
                            </button>
                        </div>
                        @if ($errSandi->has('kata_sandi_lama')) <p class="field__error">{{ $errSandi->first('kata_sandi_lama') }}</p> @endif
                    </div>

                    <div class="form-profil__grid form-profil__grid--sandi">
                        <div class="field field--kecil">
                            <label class="field__label" for="kata_sandi">Kata Sandi Baru</label>
                            <div class="input-sandi">
                                <input id="kata_sandi" name="kata_sandi" type="password" autocomplete="new-password" required
                                       class="field__input {{ $errSandi->has('kata_sandi') ? 'is-error' : '' }}"
                                       placeholder="Masukan Kata Sandi Baru" data-cek-sandi="#syarat-sandi">
                                <button type="button" class="input-sandi__mata" data-lihat-sandi aria-label="Tampilkan kata sandi">
                                    <x-admin.icon name="mata" :size="20" />
                                </button>
                            </div>
                            @if ($errSandi->has('kata_sandi')) <p class="field__error">{{ $errSandi->first('kata_sandi') }}</p> @endif
                        </div>

                        <div class="field field--kecil">
                            <label class="field__label" for="kata_sandi_confirmation">Konfirmasi Kata Sandi Baru</label>
                            <div class="input-sandi">
                                <input id="kata_sandi_confirmation" name="kata_sandi_confirmation" type="password" autocomplete="new-password" required
                                       class="field__input" placeholder="Ulangi Kata Sandi Baru">
                                <button type="button" class="input-sandi__mata" data-lihat-sandi aria-label="Tampilkan kata sandi">
                                    <x-admin.icon name="mata" :size="20" />
                                </button>
                            </div>
                        </div>
                    </div>

                    <ul class="syarat-sandi" id="syarat-sandi">
                        <li data-syarat="panjang"><x-admin.icon name="cek-lingkaran" :size="18" /> Minimal 8 karakter</li>
                        <li data-syarat="huruf"><x-admin.icon name="cek-lingkaran" :size="18" /> Huruf besar dan kecil</li>
                        <li data-syarat="angka"><x-admin.icon name="cek-lingkaran" :size="18" /> Angka atau simbol</li>
                    </ul>

                    <div class="form-profil__aksi">
                        <button type="submit" class="tombol tombol--kecil">Perbarui Kata Sandi</button>
                    </div>
                </form>
            </section>
        </div>
    </div>
@endsection
