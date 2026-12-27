@extends('layouts.pengunjung')
@section('judul', 'Alas Pitu Baturraden')
@section('menu', 'beranda')

{{-- Isi dan urutan bagian diatur admin di Kelola Website → Beranda --}}
@section('konten')
  @foreach ($bagian as $item)
    @include($item->tampilan(), ['isi' => $item->isiTampil(), 'jenis' => $item->section_type])
  @endforeach
@endsection
