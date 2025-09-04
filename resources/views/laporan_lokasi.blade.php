
@extends('layouts.sidebar')

@section('title', 'Laporan Lokasi')

@section('content')
<header class="page-header">
    <h1>Laporan Lokasi</h1>
    <a href="{{ route('laporan_lokasi.create') }}">
        <button class="btn-create">Tambah</button>
    </a>
    <a href="#">
        <button class="btn-view">export</button>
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
        <th>Tanggal</th>
        <th>Nama Armada</th>
        <th>Kabupaten</th>
        <th>Kode Area</th>
        <th>Alamat</th>
        <th>Lokasi Terakhir</th>
        <th>Lokasi Saat Ini</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
        @forelse($laporan_lokasi as $lokasi)
        <tr>
          <td>{{ $loop->iteration }}</td>
          <td>{{ $lokasi->lokasi->tanggal ?? '–' }}</td>
          <td>{{ $lokasi->perusahaan->perusahaan ?? '–' }}</td>
          <td>{{ $lokasi->perusahaan->alamat ?? '–' }}</td>
          <td>{{ $lokasi->kode_area }}</td>
          <td>{{ $lokasi->lokasi->alamat ?? '–' }}</td>
          <td>{{ $lokasi->lokasi->lokasi_terakhir ?? '–' }}</td>
          <td>{{ $lokasi->lokasi->lokasi_saat_ini ?? '–' }}</td>
          <td>
                    <a href="{{ route('laporan_lokasi.delete.view', $lokasi->lokasi_id ?? $lokasi->id) }}"><button class="btn-delete">delete</button></a>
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