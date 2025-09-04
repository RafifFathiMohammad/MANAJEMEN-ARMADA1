<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Transport</title>
    <link rel="stylesheet" href="{{ asset('css/index.css') }}">
    <link rel="stylesheet" href="{{ asset('css/side.css') }}">  
    <link rel="stylesheet" href="{{ asset('css/main.css') }}">
    <link rel="stylesheet" href="{{ asset('css/d.css') }}">   
    <link rel="stylesheet" href="{{ asset('css/d2.css') }}"> 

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
      <li class="active">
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
          <li><a href="#">scan</a></li>
          <li><a href="#">Manajemen User</a></li>
          <li><a href="main">Log User</a></li>
        </ul>
      </li>
    </ul>
  </nav>
</aside>

<div class="container">    
  <main class="main-content">
      <header class="page-header">
        <h1>Antrian Driver & Kendaraan</h1>
        <a href="{{ route('Antrian.create')}}"><button class="btn-create">tambah</button></a>
        <div class="search-wrap">
          <input type="text" placeholder="Pencarian…">
          <button><i class="icon-search"></i></button>
        </div>
      </header>

      <table class="data-table">
        <thead>
          <tr>
            <th>No</th>
            <th>ID Antrian</th>
            <th>Plat</th>
            <th>Jenis Kendaraan</th>
            <th>Nama Ekspedisi</th>
            <th>Jam Masuk Antrian</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($antrian as $antri)
          <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $antri->id }}</td>
            <td>{{ $antri->kendaraan->plat_nomor ?? '–' }}</td>
            <td>{{ $antri->jenis->jenis_kendaraan ?? '–' }}</td>
            <td>{{ $antri->kendaraan->perusahaan->perusahaan ?? '–' }}</td>
            <td>{{ $antri->jma }}</td>
            <td>
              <a href="{{ route('Antrian.edit', $antri->antri_id ?? $antri->id) }}"><button class="btn-edit">Edit</button></a>
              <a href="{{ route('Antrian.delete.view', $antri->antri_id ?? $antri->id) }}"><button class="btn-delete">delete</button></a>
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

    <main class="main-content">
      <header class="page-header">
        <h1>Kesiapan Kendaraan</h1>
        <a href="{{ route('Kesiapan.create') }}"><button class="btn-create">tambah</button></a>
        <div class="search-wrap">
          <input type="text" placeholder="Pencarian…">
          <button><i class="icon-search"></i></button>
        </div>
      </header>

      <table class="data-table">
        <thead>
          <tr>
            <th>No</th>
            <th>ID Kesiapan</th>
            <th>Plat</th>
            <th>Jenis Kendaraan</th>
            <th>Kapasitas</th>
            <th>Nama Ekspedisi</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
            @forelse ($kesiapan as $siap)
            <tr>
              <td>{{ $loop->iteration }}</td>
              <td>{{ $siap->id}}</td>
              <td>{{ $siap->kendaraan->plat_nomor ?? '–' }}</td>
              <td>{{ $siap->jenis->jenis_kendaraan ?? '–' }}</td>
              <td>{{ $siap->kendaraan->kapasitas ?? '–' }}</td>
              <td>{{ $siap->kendaraan->perusahaan->perusahaan ?? '–' }}</td>
              <td>
                <a href="{{ route('Kesiapan.edit', $siap->siap_id ?? $siap->id) }}"><button class="btn-edit">Edit</button></a>
                <a href="{{ route('Kesiapan.delete.view', $siap->siap_id ?? $siap->id) }}"><button class="btn-delete">delete</button></a>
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

    
</div>

</body>
</html>