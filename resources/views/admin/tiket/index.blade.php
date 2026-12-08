@extends('layouts.admin')

@section('judul', 'Kelola Tiket')
@section('subjudul', 'Selamat Datang di Dashboard admin Alas Pitu')

@php
    $modeEdit = isset($tiketEdit) && $tiketEdit;

    // Nilai awal form: input lama (kalau validasi gagal) → data tiket yang diedit → kosong.
    $nilai = fn (string $kolom) => old($kolom, $modeEdit ? $tiketEdit->{$kolom} : null);
    $statusAktif = $errors->any()
        ? (bool) old('status')
        : ($modeEdit ? $tiketEdit->isAktif() : false);
@endphp

@section('konten')
    {{-- ================= Kartu statistik ================= --}}
    <section class="statistik" aria-label="Ringkasan tiket">
        <x-admin.stat-card label="Total Jenis Tiket" :angka="$statistik['total_tiket']" />
        <x-admin.stat-card label="Tiket Aktif" :angka="$statistik['tiket_aktif']" />
        <x-admin.stat-card label="Total Kuota" :angka="$statistik['total_kuota']" />
    </section>

    <div class="tiket-grid">
        {{-- ================= Panel kiri: form tambah / edit ================= --}}
        <section class="panel" aria-labelledby="judul-form">
            <div class="panel__kepala" id="judul-form">
                <x-admin.icon name="tambah-lingkaran" :size="32" />
                <span>{{ $modeEdit ? 'Edit Tiket' : 'Tambah Tiket Baru' }}</span>
            </div>

            <form class="form-tiket"
                  method="POST"
                  action="{{ $modeEdit ? route('admin.tiket.update', $tiketEdit) : route('admin.tiket.store') }}"
                  novalidate>
                @csrf
                @if ($modeEdit)
                    @method('PUT')
                @endif

                <div class="form-tiket__field-list">
                    <div class="field">
                        <label class="field__label" for="nama_tiket">Nama Tiket <span class="field__wajib">*</span></label>
                        <input id="nama_tiket" name="nama_tiket" type="text" maxlength="255"
                               class="field__input @error('nama_tiket') is-error @enderror"
                               placeholder="Masukan Nama Tiket" value="{{ $nilai('nama_tiket') }}" required>
                        @error('nama_tiket') <p class="field__error">{{ $message }}</p> @enderror
                    </div>

                    <div class="field">
                        <label class="field__label" for="kategori">Kategori <span class="field__wajib">*</span></label>
                        <select id="kategori" name="kategori"
                                class="field__input @error('kategori') is-error @enderror" required>
                            <option value="" disabled @selected(! $nilai('kategori'))>Pilih Kategori</option>
                            @foreach ($kategoriList as $kategori)
                                <option value="{{ $kategori }}" @selected($nilai('kategori') === $kategori)>{{ $kategori }}</option>
                            @endforeach
                        </select>
                        @error('kategori') <p class="field__error">{{ $message }}</p> @enderror
                    </div>

                    <div class="field">
                        <label class="field__label" for="event_id">Event (khusus tiket show)</label>
                        <select id="event_id" name="event_id"
                                class="field__input @error('event_id') is-error @enderror">
                            <option value="">Bukan tiket show</option>
                            @foreach ($events as $id => $namaEvent)
                                <option value="{{ $id }}" @selected((string) $nilai('event_id') === (string) $id)>{{ $namaEvent }}</option>
                            @endforeach
                        </select>
                        @error('event_id') <p class="field__error">{{ $message }}</p> @enderror
                    </div>

                    <div class="field">
                        <label class="field__label" for="harga">Harga Tiket <span class="field__wajib">*</span></label>
                        <input id="harga" name="harga" type="text" inputmode="numeric" data-format-rupiah
                               class="field__input @error('harga') is-error @enderror"
                               placeholder="Masukan Harga" value="{{ $nilai('harga') }}" required>
                        @error('harga') <p class="field__error">{{ $message }}</p> @enderror
                    </div>

                    <div class="field">
                        <label class="field__label" for="kuota">Kuota <span class="field__wajib">*</span></label>
                        <input id="kuota" name="kuota" type="number" min="0" inputmode="numeric"
                               class="field__input @error('kuota') is-error @enderror"
                               placeholder="Masukan Kuota" value="{{ $nilai('kuota') }}" required>
                        @error('kuota') <p class="field__error">{{ $message }}</p> @enderror
                    </div>

                    <div class="field">
                        <label class="field__label" for="deskripsi">Deskripsi (Opsional)</label>
                        <textarea id="deskripsi" name="deskripsi" rows="1"
                                  class="field__input @error('deskripsi') is-error @enderror"
                                  placeholder="Masukan Deskripsi">{{ $nilai('deskripsi') }}</textarea>
                        @error('deskripsi') <p class="field__error">{{ $message }}</p> @enderror
                    </div>

                    <div class="field">
                        <span class="field__label" id="label-status">Status</span>
                        <label class="toggle">
                            <input type="checkbox" name="status" value="1" aria-labelledby="label-status"
                                   data-toggle-status="#teks-status" @checked($statusAktif)>
                            <span class="toggle__jalur"></span>
                            <span class="toggle__teks" id="teks-status">{{ $statusAktif ? 'Aktif' : 'Nonaktif' }}</span>
                        </label>
                    </div>
                </div>

                <button type="submit" class="tombol tombol--utama">
                    @if ($modeEdit)
                        Simpan Perubahan
                    @else
                        <x-admin.icon name="tambah" :size="16" />
                        Tambah Tiket
                    @endif
                </button>

                @if ($modeEdit)
                    <a href="{{ route('admin.tiket.index') }}" class="tombol tombol--batal">Batal</a>
                @endif
            </form>
        </section>

        {{-- ================= Panel kanan: daftar tiket ================= --}}
        <section class="panel daftar-tiket" aria-labelledby="judul-daftar">
            <h2 class="panel__judul" id="judul-daftar">Daftar Tiket</h2>

            <table class="tabel">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Tiket</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Kuota</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($tikets as $tiket)
                        <tr>
                            <td class="tabel__no">{{ $tikets->firstItem() + $loop->index }}.</td>
                            <td>
                                <div class="tiket-nama">
                                    <span class="tiket-nama__foto tiket-nama__kosong">
                                        <x-admin.icon name="tiket" :size="20" />
                                    </span>
                                    <span class="tiket-nama__teks">{{ $tiket->nama_tiket }}</span>
                                </div>
                            </td>
                            <td>{{ $tiket->kategori }}</td>
                            <td>{{ $tiket->harga_rupiah }}</td>
                            <td>{{ $tiket->kuota }}</td>
                            <td>
                                @if ($tiket->isAktif())
                                    <span class="lencana">Aktif</span>
                                @else
                                    <span class="lencana lencana--mati">Nonaktif</span>
                                @endif
                            </td>
                            <td>
                                <div class="aksi">
                                    <a class="aksi__tombol" href="{{ route('admin.tiket.edit', $tiket) }}"
                                       title="Edit {{ $tiket->nama_tiket }}" aria-label="Edit {{ $tiket->nama_tiket }}">
                                        <x-admin.icon name="edit" :size="12" />
                                    </a>
                                    <button type="button" class="aksi__tombol aksi__tombol--hapus"
                                            data-buka="#modal-hapus"
                                            data-hapus-url="{{ route('admin.tiket.destroy', $tiket) }}"
                                            data-hapus-nama="{{ $tiket->nama_tiket }}"
                                            title="Hapus {{ $tiket->nama_tiket }}" aria-label="Hapus {{ $tiket->nama_tiket }}">
                                        <x-admin.icon name="hapus" :size="12" />
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="tabel-kosong">Belum ada tiket. Tambahkan lewat form di sebelah kiri.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="tabel-kaki">
                <span>
                    Menampilkan {{ $tikets->firstItem() ?? 0 }}–{{ $tikets->lastItem() ?? 0 }} dari {{ $tikets->total() }} data
                </span>
                {{ $tikets->links('admin.partials.paginasi') }}
            </div>
        </section>
    </div>
@endsection

@push('modal')
    {{-- Modal konfirmasi hapus (gaya sama dengan modal Keluar) --}}
    <div class="lapisan" id="modal-hapus" role="dialog" aria-modal="true" aria-labelledby="judul-hapus">
        <div class="modal">
            <h2 class="modal__judul" id="judul-hapus">Hapus <span data-nama-hapus>tiket ini</span>?</h2>
            <p class="modal__teks">
                Tiket yang dihapus tidak bisa dikembalikan. Kalau tiket hanya ingin disembunyikan dari pengunjung,
                ubah statusnya menjadi Nonaktif.
            </p>
            <div class="modal__tombol">
                <form method="POST" action="#">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="tombol tombol--ya">Ya, Hapus</button>
                </form>
                <button type="button" class="tombol tombol--tidak" data-tutup>Batal</button>
            </div>
        </div>
    </div>
@endpush
