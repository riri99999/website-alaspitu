@extends('layouts.error')

@section('kode', $exception->getStatusCode())
@section('judul', 'Permintaan tidak bisa diproses')
@section('pesan', 'Periksa lagi data atau alamat yang kamu kirim, lalu coba sekali lagi.')
