@php
$configData = Helper::appClasses();
@endphp

@extends('layouts/layoutMaster')

@section('title', 'Home')

@section('content')

@if(isset($absen))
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
    <div class="card h-200">
      <h5 class="card-header text-center">QR Code</h5>
      <div class="card-body">
        <div class="img-fluid text-center">
          <a href="{{ asset($absen->qr_path) }}" target="_blank">
            <img src="{{ asset($absen->qr_path) }}" class="img-fluid" style="width: 100%; height: 100%; object-fit: cover;" alt="Foto Absen">
          </a>
        </div>
      </div>
    </div>
  </div>
</div>

@endif
<div class="col-md-12">
  <br><br>
  <div class="card">
    <h5 class="card-header text-center">Identitas Karyawan</h5>
    <div class="card-body">
      <div class="row mb-3">
        <label class="col-sm-3 col-form-label text-sm-end" for="alignment-username">Kopeg</label>
        <div class="col-sm-9">
          <input type="text" id="alignment-username" class="form-control" value="{{$user->kopeg}}" disabled />
        </div>
      </div>
      <div class="row mb-3">
        <label class="col-sm-3 col-form-label text-sm-end" for="alignment-username">Username</label>
        <div class="col-sm-9">
          <input type="text" id="alignment-username" class="form-control" value="{{$user->name}}" disabled />
        </div>
      </div>
      <div class="row mb-3">
        <label class="col-sm-3 col-form-label text-sm-end" for="alignment-username">Divisi</label>
        <div class="col-sm-9">
          <input type="text" id="alignment-username" class="form-control" value="{{$user->unit}}" disabled />
        </div>
      </div>
      <div class="row mb-3">
        <label class="col-sm-3 col-form-label text-sm-end" for="alignment-username">Sub Divisi</label>
        <div class="col-sm-9">
          <input type="text" id="alignment-username" class="form-control" value="{{$user->sub_unit}}" disabled />
        </div>
      </div>
      <div class="pt-6">
        <div class="row text-center">
          <div class="col-sm-12">
            @if(isset($absen))
            <button onclick="window.location.href='{{ route('kedua') }}'" class="btn btn-warning me-4">Absen Ulang Acara HUT RI Ke-80</button>
            @else
            <button onclick="window.location.href='{{ route('kedua') }}'" class="btn btn-primary me-4">Absen Acara HUT RI Ke-80</button>
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection