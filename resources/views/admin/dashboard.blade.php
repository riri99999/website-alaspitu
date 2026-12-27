@extends('layouts.admin')

@section('judul', 'Dashboard')
@section('subjudul', 'Selamat datang, ' . auth('admin')->user()->nama)

{{-- Isi lengkap dashboard (kartu statistik, grafik, pesanan terbaru) ada di branch feature/kelola-tentang-kami. --}}
@section('konten')
    <p>Pilih menu di sebelah kiri untuk mulai mengelola website.</p>
@endsection
