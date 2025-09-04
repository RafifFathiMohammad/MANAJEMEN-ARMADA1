
@extends('layouts.sidebar')

@section('title', 'Laporan Personel')

@section('content')
<header class="page-header">
    <h1>Laporan Personel</h1>
    <a href="{{ route('laporan_personel.create') }}">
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
        <th>Nama Driver</th>
        <th>Plat</th>
        <th>Jenis Kendaraan</th>
        <th>Nama Ekspedisi</th>
        <th>Total Unit Di Angkut</th>
        <th>Jumlah Defect</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
        @forelse($laporan_personel as $personel)
        <tr>
          <td>{{ $loop->iteration }}</td>
          <td>{{ $personel->antrian->personel->nama ?? '–' }}</td>
          <td>{{ $personel->antrian->kendaraan->plat_nomor ?? '–' }}</td>
          <td>{{ $personel->antrian->jenis->jenis_kendaraan ?? '–' }}</td>
          <td>{{ $personel->antrian->kendaraan->perusahaan->perusahaan ?? '–' }}</td>
          <td>{{ $personel->total_unit_diangkut }}</td>
          <td>{{ $personel->jumlah_defect }}</td>
          <td>
                    <a href="{{ route('laporan_personel.delete.view', $personel->personel_id ?? $personel->id) }}"><button class="btn-delete">delete</button></a>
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