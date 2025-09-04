
@extends('layouts.sidebar')

@section('title', 'Laporan Bahan Bakar')

@section('content')
<header class="page-header">
    <h1>Laporan Bahan Bakar</h1>
    <a href="{{ route('laporan_bahan_bakar.create') }}">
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
        <th>Bahan Bakar Sebelum</th>
        <th>Pengisian</th>
        <th>Bahan Bakar Sesudah</th>
        <th>Tipe Bahan Bakar</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
        @forelse($laporan_bahan_bakar as $bahan_bakar)
        <tr>
          <td>{{ $loop->iteration }}</td>
          <td>{{ $bahan_bakar->Bahan_Bakar->tanggal ?? '–' }}</td>
          <td>{{ $bahan_bakar->Bahan_Bakar->kendaraan->perusahaan->perusahaan ?? '–' }}</td>
          <td>{{ $bahan_bakar->Bahan_Bakar->bbsebelum ?? '–' }}</td>
          <td>{{ $bahan_bakar->Bahan_Bakar->pengisian ?? '–' }}</td>
          <td>{{ $bahan_bakar->Bahan_Bakar->bbsesudah ?? '–' }}</td>
          <td>{{ $bahan_bakar->Bahan_Bakar->tbb->tbb ?? '–' }}</td>
          <td>
                    <a href="{{ route('laporan_bahan_bakar.delete.view', $bahan_bakar->bahan_bakar_id ?? $bahan_bakar->id) }}"><button class="btn-delete">delete</button></a>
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
