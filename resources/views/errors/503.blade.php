@extends('layouts.error')

@section('kode', '503')
@section('judul', 'Website sedang diperbarui')
@section('pesan', 'Kami segera kembali. Silakan buka lagi beberapa menit lagi.')
@section('tombol')
  <a class="btn" href="{{ url()->current() }}">Coba Lagi</a>
@endsection
