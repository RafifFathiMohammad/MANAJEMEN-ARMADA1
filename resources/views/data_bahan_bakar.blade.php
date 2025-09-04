
        <!-- resources/views/welcome.blade.php -->
@extends('layouts.sidebar')

@section('title', 'Data Bahan Bakar')

@section('content')
<header class="page-header">
    <h1>Data Bahan Bakar</h1>
    <a href="{{ route('Bahan_Bakar.create') }}">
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
        <th>Bahan Bakar <br> Sebelum</th>
        <th>Pengisian</th>
        <th>Bahan Bakar <br> Sesudah</th>
        <th>Tipe Bahan Bakar</th>
        <th>Tanggal</th>
        <th>Aksi</th>
      </tr>
    </thead>
  <tbody>
  @forelse($Bahan_Bakar as $item)
  <tr>
    <td>{{ $loop->iteration }}</td>
    <td>{{ $item->Kendaraan->plat_nomor }} - {{ $item->kendaraan->nama }}</td>
    <td>{{ $item->bbsebelum }}</td>
    <td>{{ $item->pengisian }}</td>
    <td>{{ $item->bbsesudah }}</td>
    <td>{{ $item->tbb->tbb ?? '–' }}</td>
    <td>{{ $item->tanggal }}</td>
    <td>
      <a href="{{ route('Bahan_Bakar.edit', $item->item_id ?? $item->id) }}"><button class="btn-edit">Edit</button></a>
      <a href="{{ route('Bahan_Bakar.delete.view', $item->item_id ?? $item->id) }}"><button class="btn-delete">delete</button></a>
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
