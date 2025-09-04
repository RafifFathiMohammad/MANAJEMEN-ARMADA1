<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Personel</title>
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
          <li class="active"><a href="pl">Laporan Personel</a></li>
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

    <main class="main-content">
      <header class="page-header">
        <h1>Laporan Personel</h1>
        <button class="btn">Export</button>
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
          </tr>
        </thead>
        <tbody>

        </tbody>
      </table>
    </main>
    
</div>

</body>
</html>