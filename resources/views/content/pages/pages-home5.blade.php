@php
$configData = Helper::appClasses();
@endphp

@extends('layouts/layoutMaster')

@section('title', 'Home')

@section('vendor-style')
@vite(['resources/assets/vendor/libs/@form-validation/form-validation.scss','resources/assets/vendor/libs/sweetalert2/sweetalert2.scss'])
@endsection

@section('vendor-script')
@vite(['resources/assets/vendor/libs/sweetalert2/sweetalert2.js'])
@endsection

@section('page-script')
@vite(['resources/assets/js/lokasi.js'])
@endsection


@section('content')
<div class="col-md-12">
  <div class="card">
    <h2 class="card-header text-center">Perhatian</h2>
    <div class="card-body text-center">
      <div class="container mt-5 text-center">
        <h3>Validasi Lokasi Anda 📍</h3>
        <button id="btnLokasi" class="btn btn-primary mb-3">Cek Lokasi</button>

        <div id="lokasi" class="alert alert-info d-none">
          <strong class="d-none">Latitude:</strong> <span id="lat" class="d-none"></span>
          <strong class="d-none">Longitude:</strong> <span id="lon" class="d-none"></span>
          <strong>Jarak dari Graha Tirta:</strong> <span id="jarak"></span> meter
        </div>

        <div id="errorLokasi" class="alert alert-danger d-none"></div>
      </div>
      <button onclick="window.location.href='{{ route('ketiga') }}'" class="btn btn-secondary">Kembali</button>
      <button onclick="window.location.href='{{ route('keempat') }}'" class="btn btn-success text-center" style="display:none;" id="tombol">Selanjutnya</button>

    </div>
  </div>
</div>
@endsection