@php
$configData = Helper::appClasses();
@endphp

@extends('layouts/layoutMaster')

@section('title', 'Home')
@section('vendor-style')
@vite(['resources/assets/vendor/libs/@form-validation/form-validation.scss','resources/assets/vendor/libs/sweetalert2/sweetalert2.scss'])
@endsection

@section('page-style')
<style>
  video,
  canvas,
  img {
    display: block;
    margin: 10px auto;
    border: 1px solid #ccc;
    max-width: 100%;
  }
</style>
@endsection
@section('vendor-script')
@vite(['resources/assets/vendor/libs/sweetalert2/sweetalert2.js'])
@endsection

@section('page-script')
<meta name="csrf-token" content="{{ csrf_token() }}">
@vite(['resources/assets/js/gambar.js'])
@endsection

@section('content')

<div class="col-md-12">
  <div class="card">
    <h2 class="card-header text-center">📸 Ambil Foto Selfie</h2>
    <div class="card-body text-center">
      <div class="container text-center">
        <h4>Pilih Kamera</h4>
        <select id="cameraSelect" class="form-select mb-2"></select>

        <video id="video" autoplay playsinline width="320" height="240"></video>

        <button onclick="window.location.href='{{ route('kelima') }}'" class="btn btn-secondary mt-2 me-5">Kembali</button>
        <button id="captureBtn" class="btn btn-primary mt-2">Ambil Foto</button>
        <canvas id="canvas" width="320" height="240" style="display:none;"></canvas>
        <img id="preview" src="" alt="Preview" style="display:none;" />

        <form id="uploadForm" method="POST" action="{{ route('upload.photo') }}">
          @csrf
          <input type="hidden" name="image" id="imageData">
          <button id="tombol" type="submit" class="btn btn-success mt-2 text-center" style="display:none;">Upload</button>
        </form>

      </div>

    </div>
  </div>
</div>

@endsection