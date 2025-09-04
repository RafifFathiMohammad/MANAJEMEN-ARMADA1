<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
    <link rel="stylesheet" href="{{ asset('css/index.css') }}">
    <link rel="stylesheet" href="{{ asset('css/side.css') }}">  
    <link rel="stylesheet" href="{{ asset('css/main.css') }}">
    <link rel="stylesheet" href="{{ asset('css/d.css') }}">
    <link rel="icon" type="image/x-icon" href="{{ asset('icon/Frame2.png') }}">
</head>
<body>


<div class="layout">

<aside class="sidebar">
  <div class="sidebar-logo">
    <img src="{{ asset('icon/delivery-truck1.png') }}"  alt="Logo" >
    <span>MANAJEMEN ARMADA</span>
  </div>
  <nav class="sidebar-nav">
    <ul>
      <li>
        <a href="{{ url('main') }}" class="{{ Request::is('main') ? 'active' : '' }}">
          <span class="icon">
                <img src="{{ asset('icon/Vector2x.png') }}"  alt="Logo" >
          </span>
          <span class="text">Dashboard</span>
        </a>
      </li>
      <li class="has-submenu {{ Request::is('perusahaan','dealer','data_personel','data_kendaraan','data_lokasi','data_bahan_bakar','data_service') ? 'open' : '' }}">
        <a href="#">
          <span class="icon">
                <img src="{{ asset('icon/Vector1_2x.png') }}"  alt="Logo" >
          </span>
          <span class="text">Master Data</span>
          <span class="chevron" aria-hidden="true"></span>
        </a>
        <ul class="submenu">
          <li><a href="{{ url('perusahaan') }}" class="{{ Request::is('perusahaan') ? 'active' : '' }}">Data Perusahaan</a></li>
          <li><a href="{{ url('dealer') }}" class="{{ Request::is('dealer') ? 'active' : '' }}">Data Dealer</a></li>
          <li><a href="{{ url('data_personel') }}" class="{{ Request::is('data_personel') ? 'active' : '' }}">Data Personel</a></li>
          <li><a href="{{ url('data_kendaraan') }}" class="{{ Request::is('data_kendaraan') ? 'active' : '' }}">Data Kendaraan</a></li>
          <li><a href="{{ url('data_lokasi') }}" class="{{ Request::is('data_lokasi') ? 'active' : '' }}">Data Lokasi</a></li>
          <li><a href="{{ url('data_bahan_bakar') }}" class="{{ Request::is('data_bahan_bakar') ? 'active' : '' }}">Data Bahan Bakar</a></li>
          <li><a href="{{ url('data_service') }}" class="{{ Request::is('data_service') ? 'active' : '' }}">Data Service</a></li>
        </ul>
      </li>
      <li>
        <a href="{{ url('scan') }}" class="{{ Request::is('scan') ? 'active' : '' }}">
          <span class="icon">
            <img src="{{ asset('icon/tabler-icon-scan2x.png') }}"  alt="Logo" >
          </span>
          <span class="text">Scan</span>
        </a>
      </li>
      <li>
        <a href="{{ url('status_transport') }}" class="{{ Request::is('status_transport') ? 'active' : '' }}">
          <span class="icon">
            <img src="{{ asset('icon/tabler-icon-report-search.png') }}"  alt="Logo" >
          </span>
          <span class="text">Status Transport</span>
        </a>
      </li>
      <li>
        <a href="{{ url('jadwal') }}" class="{{ Request::is('jadwal') ? 'active' : '' }}">
          <span class="icon">
            <img src="{{ asset('icon/tabler-icon-calendar-clock.png') }}"  alt="Logo" >
          </span>
          <span class="text">Penjadwalan</span>
        </a>
      </li>
      <li class="has-submenu {{ Request::is('laporan_personel','laporan_kendaraan','laporan_lokasi','laporan_bahan_bakar','laporan_service') ? 'open' : '' }}">
        <a href="#" > 
          <span class="icon">
            <img src="{{ asset('icon/tabler-icon-file-chart.png') }}"  alt="Logo" >
          </span>
          <span class="text">Laporan</span>
          <span class="chevron" aria-hidden="true"></span>
        </a>
        <ul class="submenu">
          <li><a href="{{ url('laporan_personel') }}" class="{{ Request::is('laporan_personel') ? 'active' : '' }}">Laporan Personel</a></li>
          <li><a href="{{ url('laporan_kendaraan') }}" class="{{ Request::is('laporan_kendaraan') ? 'active' : '' }}">Laporan Kendaraan</a></li>
          <li><a href="{{ url('laporan_lokasi') }}" class="{{ Request::is('laporan_lokasi') ? 'active' : '' }}">Laporan Lokasi</a></li>
          <li><a href="{{ url('laporan_bahan_bakar') }}" class="{{ Request::is('laporan_bahan_bakar') ? 'active' : '' }}">Laporan Bahan Bakar</a></li>
          <li><a href="{{ url('laporan_service') }}" class="{{ Request::is('laporan_service') ? 'active' : '' }}">Laporan Service</a></li>
        </ul>
      </li>
      <li class="has-submenu {{ Request::is('level','admin',) ? 'open' : '' }}">
        <a href="#">
          <span class="icon">
            <img src="{{ asset('icon/tabler-icon-settings.png') }}"  alt="Logo" >
          </span>
          <span class="text">pengaturan</span>
          <span class="chevron" aria-hidden="true"></span>
        </a>
        <ul class="submenu">
          <li><a href="{{ url('level') }}">Level</a></li>
          <li><a href="{{ url('admin') }}">Admin</a></li>
          <li><a href="#">Tentang Kami</a></li>
          <li><a href="#">Berita</a></li>
          <li><a href="#">Manajemen User</a></li>
          <li><a href="#">Log User</a></li>
        </ul>
      </li>
    </ul>
  </nav>
</aside>

    <main class="main-content">
        @yield('content')
    </main>

</div>

<script src="{{ asset('js/dropdown.js') }}"></script>

</body>
</html>