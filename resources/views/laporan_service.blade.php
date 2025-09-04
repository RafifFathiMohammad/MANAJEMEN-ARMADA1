
@extends('layouts.sidebar')

@section('title', 'Laporan Service')

@section('content')
<header class="page-header">
    <h1>Laporan Service</h1>
    <a href="{{ route('laporan_service.create') }}">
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
        <th>Nama/Merek/Armada</th>
        <th>Plat Nomor</th>
        <th>Sebelum<br> Perbaikan</th>
        <th>Kerusakan</th>
        <th>Sesudah<br> Perbaikan</th>
        <th>Tipe Bahan Bakar</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
        @forelse($Laporan_Service as $service)
        <tr>
          <td>{{ $loop->iteration }}</td>
          <td>{{ $service->Service->tanggal ?? '–' }}</td>
          <td>{{ $service->Service->kendaraan->nama ?? '–' }}</td>
          <td>{{ $service->Service->kendaraan->plat_nomor ?? '–' }}</td>
          <td>{{ $service->Service->Sebelum_Perbaikan ?? '–' }}</td>
          <td>{{ $service->Service->Kerusakan ?? '–' }}</td>
          <td>{{ $service->Service->Sesudah_Perbaikan ?? '–' }}</td>
          <td>{{ $service->Service->tbb->tbb ?? '–' }}</td>
          <td>
                    <a href="{{ route('laporan_service.delete.view', $service->service_id ?? $service->id) }}"><button class="btn-delete">delete</button></a>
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