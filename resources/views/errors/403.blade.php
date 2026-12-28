@extends('layouts.error')

@section('kode', '403')
@section('judul', 'Halaman ini tidak bisa dibuka')
{{-- Alasan dari abort(403, '...') ikut ditampilkan. Pesan bawaan Laravel yang berbahasa Inggris diganti. --}}
@section('pesan', in_array($exception->getMessage(), ['', 'Forbidden', 'This action is unauthorized.'], true) ? 'Kamu tidak punya akses ke halaman ini.' : $exception->getMessage())
