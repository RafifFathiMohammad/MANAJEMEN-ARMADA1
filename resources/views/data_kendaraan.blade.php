
        <!-- resources/views/welcome.blade.php -->
@extends('layouts.sidebar')

@section('title', 'Data Kendaraan')

@section('content')
<header class="page-header">
    <h1>Data Kendaraan</h1>
    <a href="{{ route('kendaraan.create') }}">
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
        <th>Perusahaan</th>
        <th>Plat Nomor</th>
        <th>Nama/Merek/Armada</th>
        <th>Jenis</th>
        <th>Foto</th>
        <th>RAMP</th>
        <th>Kapasitas (UNIT)</th>
        <th>Dimensi Truck</th> 
        <th>Status ODOL</th>
        <th>Tahun Produksi</th>
        <th>Keterangan</th>
        <th>Aksi</th>
      </tr>
    </thead>
  <tbody>
  @forelse($kendaraan as $kendara)
  <tr>
    <td>{{ $loop->iteration }}</td>
    <td>{{ $kendara->perusahaan->perusahaan ?? '–' }}</td>
    <td>{{ $kendara->plat_nomor }}</td>
    <td>{{ $kendara->nama }}</td>
    <td>{{ $kendara->jenis }}</td>
    <td></td>
    <td>{{ $kendara->ramp }}</td>
    <td>{{ $kendara->kapasitas }}</td>
    <td>{{ $kendara->dimensi_truck }}</td>
    <td>{{ $kendara->status_ODOL }}</td>
    <td>{{ $kendara->tahun_produksi }}</td>
    <td>{{ $kendara->keterangan }}</td>
    <td>
        <a href="{{ route('kendaraan.edit', $kendara->kendara_id ?? $kendara->id) }}"><button class="btn-edit">Edit</button></a>
        <a href="{{ route('kendaraan.delete.view', $kendara->kendara_id ?? $kendara->id) }}"><button class="btn-delete">delete</button></a>
    </td>
  </tr>
  @empty
  <tr>
    <td colspan="12" class="text-center">No data found.</td>
  </tr>
  @endforelse
  </tbody>
</table>

@endsection
