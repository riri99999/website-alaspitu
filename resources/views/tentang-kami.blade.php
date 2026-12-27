@extends('layouts.pengunjung')
@section('judul', 'Tentang Kami - Alas Pitu Baturraden')
@section('menu', 'tentang')

{{-- Isi dan urutan bagian diatur admin di Kelola Website → Tentang Kami --}}
@section('konten')
  @foreach ($bagian as $item)
    @include($item->tampilan(), ['isi' => $item->isiTampil(), 'jenis' => $item->section_type, 'halamanTentang' => true])
  @endforeach
@endsection
