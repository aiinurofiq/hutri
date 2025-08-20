@php
$configData = Helper::appClasses();
@endphp

@extends('layouts/layoutMaster')

@section('title', 'Home')

@section('vendor-style')
@vite(['resources/assets/vendor/libs/sweetalert2/sweetalert2.scss'])
@endsection

@section('vendor-script')
@vite(['resources/assets/vendor/libs/sweetalert2/sweetalert2.js'])
@endsection

@section('content')

<div class="row">
  <div class="col-md-6">
    <div class="card h-200 m-4">
      <h5 class="card-header text-center">Foto Selfie</h5>
      <div class="card-body">
        <div class="img-fluid text-center">
          <a href="{{ asset($absen->foto) }}" target="_blank">
            <img src="{{ asset($absen->foto) }}" class="img-fluid" style="width: 100%; max-height: 400px; object-fit: cover;" alt="Foto Absen">
          </a>
        </div>
        <div class="row mb-4 mt-4 g-3">
          <div class="col-12">
            <div class="d-flex justify-content-center align-items-center">
              <div>
                <h6 class="mb-0 text-nowrap">{{ $absen->waktu->format('H:i') }} WIB</h6>
                <small>Waktu Absen</small>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-md-6">
    <br><br>
    <div class="card">
      <h5 class="card-header text-center">Identitas Karyawan</h5>
      <div class="card-body">
        <div class="row mb-3">
          <label class="col-sm-3 col-form-label text-sm-end">Kopeg</label>
          <div class="col-sm-9">
            <input type="text" class="form-control" value="{{ $user->kopeg }}" disabled />
          </div>
        </div>
        <div class="row mb-3">
          <label class="col-sm-3 col-form-label text-sm-end">Username</label>
          <div class="col-sm-9">
            <input type="text" class="form-control" value="{{ $user->name }}" disabled />
          </div>
        </div>
        <div class="row mb-3">
          <label class="col-sm-3 col-form-label text-sm-end">Divisi</label>
          <div class="col-sm-9">
            <input type="text" class="form-control" value="{{ $user->unit }}" disabled />
          </div>
        </div>
        <div class="row mb-3">
          <label class="col-sm-3 col-form-label text-sm-end">Sub Divisi</label>
          <div class="col-sm-9">
            <input type="text" class="form-control" value="{{ $user->sub_unit }}" disabled />
          </div>
        </div>
        <div class="row mb-3">
          <label class="col-sm-3 col-form-label text-sm-end">Hadiah</label>
          <div class="col-sm-9">
            <input type="text" class="form-control" value="{{ $absen->doorprize }}" disabled />
          </div>
        </div>
        <div class="pt-6">
          <div class="row text-center">
            <div class="col-sm-12">
              <button onclick="window.location.href='{{ route('scanner') }}'" class="btn btn-secondary me-4">Kembali</button>
              <button id="ambilHadiahBtn" class="btn btn-primary me-4">Ambil Hadiah</button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

{{-- Script Swal untuk konfirmasi ambil hadiah --}}
<script>
  document.getElementById('ambilHadiahBtn').addEventListener('click', function() {
    Swal.fire({
      title: 'Ambil Hadiah?',
      text: "Apakah Anda yakin ingin mengambil hadiah ini?",
      icon: 'question',
      showCancelButton: true,
      confirmButtonText: 'Ya, Ambil!',
      cancelButtonText: 'Batal'
    }).then((result) => {
      if (result.isConfirmed) {
        window.location.href = "{{ route('diambil', ['uuid' => $absen->uuid]) }}";
      }
    });
  });
</script>
@endsection