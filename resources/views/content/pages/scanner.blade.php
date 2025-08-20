@php
$configData = Helper::appClasses();
@endphp

@extends('layouts/layoutMaster')

@section('title', 'Scan QRCode')

@section('vendor-style')
@vite(['resources/assets/vendor/libs/sweetalert2/sweetalert2.scss'])
@endsection

@section('vendor-script')
@vite(['resources/assets/vendor/libs/sweetalert2/sweetalert2.js'])
<script src="https://unpkg.com/html5-qrcode"></script>
@endsection

@section('page-style')
<style>
  #reader {
    width: 400px;
    margin: 20px auto;
  }
</style>
@endsection

@section('content')
<div class="col-md-12">
  <div class="card">
    <h2 class="card-header text-center">📷 Scan QR Code</h2>
    <div class="card-body text-center">

      <div id="reader"></div>
      <p id="result" class="mt-3"></p>

    </div>
  </div>
</div>
@endsection

@section('page-script')
<script>
  document.addEventListener("DOMContentLoaded", function() {
    let html5QrCode;
    let isPaused = false;

    function startScanner() {
      html5QrCode = new Html5Qrcode("reader");

      html5QrCode.start({
          facingMode: "environment"
        }, // kamera belakang
        {
          fps: 10,
          qrbox: 250
        },
        qrCodeMessage => {
          if (!isPaused) {
            isPaused = true;
            html5QrCode.pause(); // stop sementara

            // Kirim ke server
            fetch("{{ route('hasilscan') }}", {
                method: "POST",
                headers: {
                  "Content-Type": "application/json",
                  "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                  qr_code: qrCodeMessage
                })
              })
              .then(res => res.json())
              .then(data => {
                Swal.fire({
                  icon: data.success ? 'success' : 'error',
                  text: data.message
                }).then(() => {
                  if (data.success) {
                    window.location.href = '/detail/' + qrCodeMessage;
                  }
                  // setelah user klik tombol alert
                  html5QrCode.resume();
                  isPaused = false;
                });
              })
              .catch(err => {
                Swal.fire('Error', 'Terjadi kesalahan!', 'error').then(() => {
                  html5QrCode.resume();
                  isPaused = false;
                });
              });
          }
        },
        errorMessage => {
          // ignore error scanning
        }
      );
    }

    startScanner();
  });
</script>
@endsection