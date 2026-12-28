<p align="center">
  <img src="public/images/logo-alaspitu.png" width="160" alt="Logo Alas Pitu">
</p>

<h1 align="center">Website Alas Pitu</h1>

<p align="center">
  Website wisata Alas Pitu: informasi wahana dan show, pemesanan tiket online, sampai e-ticket.<br>
  Dibuat dengan Laravel 12 dan MySQL sebagai tugas besar kuliah.
</p>

## Fitur

**Pengunjung**

- Melihat beranda, tentang kami, wahana, jadwal show, dan harga tiket
- Daftar dan login dengan email atau akun Google
- Pesan tiket, lalu bayar lewat QRIS dan unggah bukti bayar
- Diskon rombongan: 7% untuk 20-29 orang dan 10% untuk 30 orang ke atas
- E-ticket dengan kode QR dan riwayat pemesanan
- Memberi rating dan ulasan
- Tombol WhatsApp untuk menghubungi admin

**Admin**

- Dashboard ringkasan penjualan
- Konfirmasi atau tolak pesanan
- Kelola tiket, wahana, show, dan ulasan
- Kelola isi halaman website tanpa mengubah kode
- Riwayat pesanan dan laporan penjualan

## Kebutuhan

- PHP 8.2 ke atas
- Composer
- MySQL atau MariaDB (XAMPP atau Laragon sudah cukup)
- Git

Ekstensi PHP yang dipakai: `mbstring`, `xml`, `curl`, `zip`, `fileinfo`, `openssl`, dan `pdo_mysql`.

## Cara Install

**1. Ambil kode**

```bash
git clone https://github.com/riri99999/website-alaspitu.git
cd website-alaspitu
```

**2. Import database**

Nyalakan MySQL, buat database kosong bernama `alaspitu` lewat phpMyAdmin atau HeidiSQL,
lalu import file [`database/alaspitu.sql`](database/alaspitu.sql) ke dalamnya.

**3. Siapkan dan jalankan website**

```bash
composer setup
php artisan serve
```

Buka <http://127.0.0.1:8000>.

`composer setup` memasang paket, membuat file `.env`, dan menyambungkan folder foto. Cukup dijalankan sekali.
Kalau nama database, username, atau password MySQL kamu berbeda, sesuaikan baris `DB_` di file `.env`.

<details>
<summary>Tanpa import file <code>.sql</code></summary>

Lewati langkah 2 (cukup buat database kosongnya), lalu setelah `composer setup` jalankan:

```bash
php artisan migrate --seed
```

Hasilnya sama dengan import.

</details>

## Akun Contoh

| Peran | Email | Password |
|---|---|---|
| Admin | `admin@alaspitu.com` | `password` |
| Pengunjung | `desi123@gmail.com` | `password` |

Akun ini hanya untuk mencoba di komputer sendiri. **Ganti semua password-nya sebelum website dipasang online.**

## Login Google (opsional)

Website tetap bisa dipakai tanpa bagian ini.

1. Buat OAuth Client ID di [Google Cloud Console](https://console.cloud.google.com/apis/credentials).
2. Daftarkan alamat ini di *Authorized redirect URIs*: `http://127.0.0.1:8000/auth/google/callback`
3. Isi `GOOGLE_CLIENT_ID` dan `GOOGLE_CLIENT_SECRET` di file `.env`.

## Memperbarui Kode

```bash
git pull
composer install
php artisan migrate
```

Jangan memakai `migrate:fresh` kalau datanya masih diperlukan, karena perintah itu menghapus semua isi database.

## Menjalankan Test

```bash
php artisan test
```

## Tim

| Nama | Bagian |
|---|---|
| Desi Maulani | Akun dan admin |
| Daniel Fransisco Hutapea | Halaman publik |
| Raesya Fadhil Bachtiar | Pemesanan tiket |
| Nisrina Zahiyah | Kelola tiket, konfirmasi pesanan, dan laporan |
