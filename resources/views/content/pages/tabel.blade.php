@php
$configData = Helper::appClasses();
@endphp

@extends('layouts/layoutMaster')

@section('title', 'Home')

@section('vendor-style')
@vite(['resources/assets/vendor/libs/datatables-bs5/datatables.bootstrap5.scss','resources/assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.scss'])
@endsection

@section('vendor-script')
@vite(['resources/assets/vendor/libs/datatables-bs5/datatables-bootstrap5.js'])
@endsection


@section('page-script')
@vite(['resources/assets/js/tables-datatables-advanced.js'])
@endsection

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <!-- Ajax Sourced Server-side -->
  <div class="card">
    <h5 class="card-header pb-0 text-md-start text-center">List Daftar Hadir</h5>
    <div class="card-datatable text-nowrap">
      <table class="datatables-ajax table table-bordered">
        <thead>
          <tr>
            <th>Nomor</th>
            <th>Kopeg</th>
            <th>Nama</th>
            <th>Divisi</th>
            <th>Absen</th>
            <th>Hadiah</th>
          </tr>
        </thead>
      </table>
    </div>
  </div>
  <!--/ Ajax Sourced Server-side -->
</div>

@endsection