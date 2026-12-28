@extends('layouts.error')

@section('kode', $exception->getStatusCode())
@section('judul', 'Ada gangguan di sistem kami')
@section('pesan', 'Ini bukan salahmu. Silakan coba lagi beberapa saat lagi.')
