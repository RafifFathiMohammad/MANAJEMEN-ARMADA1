<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Lokasi</title>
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
          <li><a href="dk">Data Kendaraan</a></li>
          <li class="active"><a href="dl">Data Lokasi</a></li>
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
        <h1>Data Lokasi</h1>
        <a href="{{ route('Lokasi.create') }}"><button class="btn-create">tambah</button></a>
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
      <td>{{ $lok->kendaraan->perusahaan->perusahaan ?? '-' }}</td>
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
    </main>

</div>

</body>
</html>