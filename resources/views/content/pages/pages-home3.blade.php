@php
$configData = Helper::appClasses();
@endphp

@extends('layouts/layoutMaster')

@section('title', 'Home')

@section('content')
<div class="col-md-12">
  <div class="card">
    <h2 class="card-header text-center">Pengumuman</h2>
    <div class="card-body text-center">
      <h3>Diharapkan mengaktifkan fitur kamera dan lokasi untuk dapat absen pada kegiatan hari ini.</h3>
      <button onclick="window.location.href='{{ route('kedua') }}'" class="btn btn-secondary me-4">Kembali</button>
      <button onclick="window.location.href='{{ route('kelima') }}'" class="btn btn-primary me-4">Selanjutnya</button>
    </div>
  </div>
</div>
@endsection