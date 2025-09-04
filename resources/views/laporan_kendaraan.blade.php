
@extends('layouts.sidebar')

@section('title', 'Laporan Kendaraan')

@section('content')
<header class="page-header">
  <h1>Laporan Kendaraan</h1>
    <a href="{{ route('laporan_kendaraan.create') }}">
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
      <th>nopol</th>
      <th>Jenis Kendaraan</th>
      <th>Perusahaan</th>
      <th>Nama Dealer</th>
      <th>Kabupaten</th>
      <th>Area</th>
      <th>Kode Motor</th>
      <th>Kode Warna</th>
      <th>Kode mesin</th>
      <th>Keluar Gudang</th>
      <th>Sampai Dealer</th>
      <th>Ke Dealer</th>
      <th>Total Leadtime Per Hari</th>
      <th>Total Leadtime Per Jam</th>
      <th>Hari (maksimal)</th>
      <th>jam (maksimal)</th>
      <th>Defect</th>
      <th>Status Leadtime</th>
      <th>Status Defect</th>
      <th>Area Bagian Defect</th>
      <th>Penilaian</th>
      <th>Aksi</th>
    </tr>
  </thead>
  <tbody>
    @forelse($laporan_kendaraan as $item)
    <tr>
      <td>{{ $loop->iteration }}</td>
      <td>{{ $item->kendaraan->plat_nomor ?? '–' }}</td>
      <td>{{ $item->jenis->tipe_kendaraan ?? '–' }}</td>
      <td>{{ $item->perusahaan->perusahaan ?? '–' }}</td>
      <td>{{ $item->dealer->nama ?? '–' }}</td>
      <td>{{ $item->perusahaan->alamat ?? '–' }}</td>
      <td>{{ $item->perusahaan->alamat ?? '–' }}</td>
      <td>{{ $item->jenis->kode_motor ?? '–'  }}</td>
      <td>{{ $item->jenis->kode_warna ?? '–'  }}</td>
      <td>{{ $item->jenis->kode_mesin ?? '–'  }}</td>
      <td>{{ $item->keluar_gudang }}</td>
      <td>{{ $item->sampai_dealer }}</td>
      <td>{{ $item->dealer->nama ?? '–' }}</td>
      <td>{{ $item->total_leadtime_per_hari_menit ? $item->total_leadtime_per_hari_menit . ' menit' : '–' }}</td>
      <td>{{ $item->total_leadtime_per_jam_menit ? $item->total_leadtime_per_jam_menit . ' menit' : '–' }}</td>
      <td>{{ $item->hari }}</td>
      <td>{{ $item->jam_menit ? $item->jam_menit . ' menit' : '–'  }}</td>
      <td>{{ $item->defect }}</td>
      <td>{{ $item->status_leadtime }}</td>
      <td>{{ $item->status_defect }}</td>
      <td>{{ $item->area_bagian_defect }}</td>
      <td>{{ $item->penilaian }}</td>
      <td>
        <a href="{{ route('laporan_kendaraan.delete.view', $item->item_id ?? $item->id) }}"><button class="btn-delete">delete</button></a>
      </td>
    </tr>
  </tbody>
    @empty
    <tr>
      <td colspan="9" class="text-center">No data found.</td>
    </tr>
    @endforelse
</table>
@endsection
