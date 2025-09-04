
        <!-- resources/views/welcome.blade.php -->
@extends('layouts.sidebar')

@section('title', 'Data Service')

@section('content')
<header class="page-header">
    <h1>Data Service</h1>
    <a href="{{ route('Service.create') }}">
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
        <th>Sebelum<br> Perbaikan</th>
        <th>Kerusakan</th>
        <th>Sesudah<br> Perbaikan</th>
        <th>Tipe Bahan Bakar</th>
        <th>Tanggal</th>
        <th>Aksi</th>
      </tr>
    </thead>
  <tbody>
  @forelse($Service as $item)
  <tr>
    <td>{{ $loop->iteration }}</td>
    <td>{{ $item->Kendaraan->plat_nomor }} - {{ $item->kendaraan->nama }}</td>
    <td>{{ $item->Sebelum_Perbaikan }}</td>
    <td>{{ $item->Kerusakan }}</td>
    <td>{{ $item->Sesudah_Perbaikan }}</td>
    <td>{{ $item->tbb->tbb ?? '–' }}</td>
    <td>{{ $item->tanggal }}</td>
    <td>
      <a href="{{ route('Service.edit', $item->item_id ?? $item->id) }}"><button class="btn-edit">Edit</button></a>
      <a href="{{ route('Service.delete.view', $item->item_id ?? $item->id) }}"><button class="btn-delete">delete</button></a>
    </td>
  </tr>
  @empty
  <tr>
    <td colspan="9" class="text-center">No data found.</td>
  </tr>
  @endforelse
  </tbody>
</table>

@endsection
