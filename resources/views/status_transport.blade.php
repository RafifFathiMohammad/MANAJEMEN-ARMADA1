<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Status Trasport</title>
</head>
<body>
  
</body>
</html>
        <!-- resources/views/welcome.blade.php -->
@extends('layouts.sidebar')

@section('title', 'Data Status Trasport')

@section('content')

<div class="container">    
  <main class="main-content">
      <header class="page-header">
        <h1>Antrian Driver & Kendaraan</h1>
        <a href="{{ route('Antrian.create')}}"><button class="btn-create">tambah</button></a>
        <div class="search-wrap">
          <input type="text" placeholder="Pencarian…">
          <button><i class="icon-search"></i></button>
        </div>
      </header>

      <table class="data-table">
        <thead>
          <tr>
            <th>No</th>
            <th>Nama Driver</th>
            <th>Plat</th>
            <th>Jenis Kendaraan</th>
            <th>Nama Ekspedisi</th>
            <th>Jam Masuk Antrian</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($antrian as $antri)
          <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{  $antri->personel->nama ?? '–'  }}</td>
            <td>{{ $antri->kendaraan->plat_nomor ?? '–' }}</td>
            <td>{{ $antri->jenis->jenis_kendaraan ?? '–' }}</td>
            <td>{{ $antri->kendaraan->perusahaan->perusahaan ?? '–' }}</td>
            <td>{{ $antri->jma }}</td>
            <td>
              <a href="{{ route('Antrian.edit', $antri->antri_id ?? $antri->id) }}"><button class="btn-edit">Edit</button></a>
              <a href="{{ route('Antrian.delete.view', $antri->antri_id ?? $antri->id) }}"><button class="btn-delete">delete</button></a>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="7" class="text-center">No data found.</td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </main>

    <main class="main-content">
      <header class="page-header">
        <h1>Kesiapan Kendaraan</h1>
        <a href="{{ route('Kesiapan.create') }}"><button class="btn-create">tambah</button></a>
        <div class="search-wrap">
          <input type="text" placeholder="Pencarian…">
          <button><i class="icon-search"></i></button>
        </div>
      </header>

      <table class="data-table">
        <thead>
          <tr>
            <th>No</th>
            <th>Plat</th>
            <th>Jenis Kendaraan</th>
            <th>Kapasitas</th>
            <th>Nama Ekspedisi</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
            @forelse ($kesiapan as $siap)
            <tr>
              <td>{{ $loop->iteration }}</td>
              <td>{{ $siap->kendaraan->plat_nomor ?? '–' }}</td>
              <td>{{ $siap->jenis->jenis_kendaraan ?? '–' }}</td>
              <td>{{ $siap->kendaraan->kapasitas ?? '–' }}</td>
              <td>{{ $siap->kendaraan->perusahaan->perusahaan ?? '–' }}</td>
              <td>
                <a href="{{ route('Kesiapan.edit', $siap->siap_id ?? $siap->id) }}"><button class="btn-edit">Edit</button></a>
                <a href="{{ route('Kesiapan.delete.view', $siap->siap_id ?? $siap->id) }}"><button class="btn-delete">delete</button></a>
              </td>
            </tr>
            @empty
            <tr>
              <td colspan="7" class="text-center">No data found.</td>
            </tr>
            @endforelse
        </tbody>
      </table>
    </main>
  </div>


@endsection
