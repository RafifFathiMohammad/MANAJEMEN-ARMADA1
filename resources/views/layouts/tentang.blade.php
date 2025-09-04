<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang</title>
    <link rel="stylesheet" href="{{ asset('css/index.css') }}">
    <link rel="stylesheet" href="{{ asset('css/tentang.css') }}">
</head>
<body>
    
  <nav class="navbar">
    <div class="navbar-left">
      <img src="Logo\truck.png" alt="Logo" class="logo" />
      <span class="brand">MANAJEMEN ARMADA</span>
    </div>
    <div class="navbar-right">
      <a href="index">Beranda</a>
      <a href="berita">Berita</a>
      <a href="tentang">Tentang Kami</a>
      <button class="btn" onclick="location.href='login'">Login</button>
    </div>
  </nav>

  <div class="image-stack">
    <img src="Picture\wallpaper1.jpg" alt="Background wallpaper" class="bg">
    <img src="Picture\wallpaper1.jpg" alt="Foreground image" class="fg">
  </div>

<section class="hero">
  <div class="hero-content2">
    <h1><strong>Tentang Kami</strong></h1>
    <h2>Pengalaman dan Keahlian dalam Manajemen Ekspedisi</h2>
    <p>
      Dengan pengalaman bertahun-tahun di industri logistik, 
      tim Armada memiliki keahlian yang mendalam dalam mengelola 
      rantai pasokan yang kompleks. Kami telah membantu ratusan 
      bisnis dari berbagai sektor untuk mengoptimalkan operasi 
      pengiriman mereka. Sejak didirikan pada 2020, kami terus 
      berinovasi dan mengembangkan solusi yang disesuaikan dengan 
      kebutuhan pelanggan kami.
    </p>
  </div>
</section>

<footer class="footer">
  <div class="footer-container">
    <div class="footer-brand">
      <img src="logo/truck2.png" alt="Logo" class="footer-logo">
      <h3>MANAJEMEN ARMADA</h3>
      <p>Copyright © 2025 Manajemen Armada. <br>All rights reserved</p>
      <div class="socials">
        <a href="#"><img src="logo/instagram.png" alt="IG"></a>
        <a href="#"><img src="logo/globe.png" alt="Web"></a>
        <a href="#"><img src="logo/youtube.png" alt="YT"></a>
      </div>
    </div>

    <div class="footer-links">
      <h4>Company</h4>
      <ul>
        <li><a href="#">Tentang Kami</a></li>
        <li><a href="#">Blog</a></li>
        <li><a href="#">Kontak</a></li>
      </ul>
    </div>

    <div class="footer-subscribe">
      <h4>Stay up to date</h4>
      <div class="subscribe-form">
        <input type="email" placeholder="Your email address">
        <button><img src="logo/send.png" alt="Send"></button>
      </div>
    </div>
  </div>
</footer>

 
</body>
</html>