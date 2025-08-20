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
      <h3>Peserta diharapkan melakukan foto <b>selfie</b> dengan background venue Graha Tirta<br>(sebagai syarat untuk undian <b>doorprize</b>).<br> Panitia berhak membatalkan pemenang doorprize jika foto selfie tidak jelas.</h3>
      <button onclick="window.location.href='{{ route('pages-home') }}'" class="btn btn-secondary me-4">Kembali</button>
      <button onclick="window.location.href='{{ route('ketiga') }}'" class="btn btn-primary me-4">Selanjutnya</button>
    </div>
  </div>
</div>
@endsection