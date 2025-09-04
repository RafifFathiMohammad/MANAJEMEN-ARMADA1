<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kendaraan</title>
    <link rel="stylesheet" href="{{ asset('css/index.css') }}">
    <link rel="stylesheet" href="{{ asset('css/side.css') }}">  
    <link rel="stylesheet" href="{{ asset('css/main.css') }}">
    <link rel="stylesheet" href="{{ asset('css/d.css') }}">   

</head>
<body>

<div class="layout">

<aside class="sidebar">
  <div class="sidebar-logo">
    <img src="logo.png" alt="Logo">
    <span>MANAJEMEN ARMADA</span>
  </div>
  <nav class="sidebar-nav">
    <ul>
      <li>
        <a href="main">
          <span class="icon"></span>
          <span class="text">Dashboard</span>
        </a>
      </li>
      <li>
        <a href="#">
          <span class="icon"></span>
          <span class="text">Master Data</span>
        </a>
        <ul class="submenu">
          <li><a href="dp">Data Personel</a></li>
          <li class="active"><a href="dk">Data Kendaraan</a></li>
          <li><a href="dl">Data Lokasi</a></li>
          <li><a href="dbb">Data Bahan Bakar</a></li>
          <li><a href="ds">Data Service</a></li>
        </ul>
      </li>
      <li>
        <a href="scan">
          <span class="icon"></span>
          <span class="text">Scan</span>
        </a>
      </li>
      <li>
        <a href="st">
          <span class="icon"></span>
          <span class="text">Status Transport</span>
        </a>
      </li>
      <li>
        <a href="jadwal">
          <span class="icon"></span>
          <span class="text">Penjadwalan</span>
        </a>
      </li>
      <li>
        <a href="#">
          <span class="icon"></span>
          <span class="text">Laporan</span>
        </a>
        <ul class="submenu">
          <li><a href="pl">Laporan Personel</a></li>
          <li><a href="kl">Laporan Kendaraan</a></li>
          <li><a href="ll">Laporan Lokasi</a></li>
          <li><a href="bl">Laporan Bahan Bakar</a></li>
          <li><a href="sl">Laporan Service</a></li>
        </ul>
      </li>
      <li>
        <a href="#">
          <span class="icon"></span>
          <span class="text">pengaturan</span>
        </a>
        <ul class="submenu">
          <li><a href="level">Level</a></li>
          <li><a href="admin">Admin</a></li>
          <li><a href="#">Tentang Kami</a></li>
          <li><a href="#">Berita</a></li>
          <li><a href="#">Manajemen User</a></li>
          <li><a href="main">Log User</a></li>
        </ul>
      </li>
    </ul>
  </nav>
</aside>

    <main class="main-content">
      <header class="page-header">
        <h1>Data Kendaraan</h1>
        <a href="{{ route('kendaraan.create') }}"><button class="btn-create">tambah</button></a>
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
  @forelse($kendaraan as $ken)
    <tr>
      <td>{{ $loop->iteration }}</td>
      <td>{{ $ken->perusahaan->perusahaan ?? '–' }}</td>
      <td>{{ $ken->plat_nomor }}</td>
      <td>{{ $ken->nama }}</td>
      <td>{{ $ken->jenis }}</td>
      <td></td>
      <td>{{ $ken->ramp }}</td>
      <td>{{ $ken->kapasitas }}</td>
      <td>{{ $ken->dimensi_truck }}</td>
      <td>{{ $ken->status_ODOL }}</td>
      <td>{{ $ken->tahun_produksi }}</td>
      <td>{{ $ken->keterangan }}</td>
      <td>
          <a href="{{ route('kendaraan.edit', $ken->ken_id ?? $ken->id_k) }}"><button class="btn-edit">Edit</button></a>
          <a href="{{ route('kendaraan.delete.view', $ken->ken_id ?? $ken->id_k) }}"><button class="btn-delete">delete</button></a>
      </td>
    </tr>
  @empty
    <tr>
      <td colspan="13" class="text-center">No data found.</td>
    </tr>
  @endforelse
        </tbody>
      </table>
    </main>

</div>

</body>
</html>