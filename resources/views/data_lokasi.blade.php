
        <!-- resources/views/welcome.blade.php -->
@extends('layouts.sidebar')

@section('title', 'Data Lokasi')

@section('content')
<header class="page-header">
    <h1>Data Lokasi</h1>
    <a href="{{ route('Lokasi.create') }}">
        <button class="btn-create">Tambah</button>
    </a>
    <div class="search-wrap">
        <input type="text" placeholder="Pencarian…">
        <button><i class="icon-search"></i></button>
    </div>
</header>

<table class="data-table">
    <thead>
      <tr>
        <th>No</th>
        <th>Nama Armada</th>
        <th>Lokasi Terakhir</th>
        <th>Lokasi Saat Ini</th>
        <th>Tanggal</th>
        <th>Alamat</th>
        <th>Aksi</th>
      </tr>
    </thead>
  <tbody>
  @forelse($Lokasi as $lok)
  <tr>
    <td>{{ $loop->iteration }}</td>
    <td>{{ $lok->kendaraan->plat_nomor }} - {{ $lok->kendaraan->nama }}</td>
    <td>{{ $lok->lokasi_terakhir }}</td>
    <td>{{ $lok->lokasi_saat_ini }}</td>
    <td>{{ $lok->tanggal }}</td>
    <td>{{ $lok->alamat }}</td>
    <td>
      <a href="{{ route('Lokasi.edit', $lok->lok_id ?? $lok->id) }}"><button class="btn-edit">Edit</button></a>
      <a href="{{ route('Lokasi.delete.view', $lok->lok_id ?? $lok->id) }}"><button class="btn-delete">delete</button></a>
    </td>
  </tr>
  @empty
  <tr>
    <td colspan="7" class="text-center">No data found.</td>
  </tr>
  @endforelse
  </tbody>
</table>

@endsection
