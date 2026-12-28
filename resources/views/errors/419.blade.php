@extends('layouts.error')

@section('kode', '419')
@section('judul', 'Halaman sudah kedaluwarsa')
@section('pesan', 'Halaman ini terlalu lama dibiarkan terbuka. Muat ulang, lalu coba sekali lagi.')
@section('tombol')
  <a class="btn" href="{{ url()->previous(url('/')) }}">Muat Ulang Halaman</a>
@endsection
