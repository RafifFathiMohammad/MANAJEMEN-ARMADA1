<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Beranda')</title>
    <link rel="stylesheet" href="{{ asset('css/index.css') }}">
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

  <section class="hero">
  <div class="hero-content">
    <h1><strong>Kelola Pengiriman<br>Anda dengan<br>Lebih Mudah dan Efisien</strong></h1>
    <p>
      Kami menyediakan platform yang mudah digunakan untuk mengelola semua aspek pengiriman, mulai dari pemesanan, pelacakan, hingga laporan. Dengan fitur-fitur canggih kami, Anda dapat menghemat waktu, mengurangi biaya, dan meningkatkan kepuasan pelanggan.
    </p>
  </div>
</section>

<section class="stats">
  <div class="stats-title">
    <h2>Pengiriman dan Terus Bertambah</h2>
    <p>We reached here with our hard work and dedication</p>
  </div>
  <div class="stats-grid">
    <div class="stat-box">
      <img src="logo/member.png" alt="Members">
      <h3>23,456</h3>
      <p>Members</p>
    </div>
    <div class="stat-box">
      <img src="logo/truck3.png" alt="Armada">
      <h3>3,000</h3>
      <p>Armada</p>
    </div>
    <div class="stat-box">
      <img src="logo/Cars.png" alt="Pengiriman">
      <h3>828,867</h3>
      <p>Pengiriman</p>
    </div>
    <div class="stat-box">
      <img src="logo/Card.png" alt="Transaksi">
      <h3>1,926,436</h3>
      <p>Transaksi</p>
    </div>
  </div>
</section>

<section class="news-section">
  <div class="news-header">
    <h2>Berita Hari Ini</h2>
    <p>
      Tetap terinformasi dengan berita dan tren terbaru dalam dunia logistik. Kami menyajikan artikel, laporan, dan analisis mendalam tentang perkembangan industri, inovasi teknologi, dan perubahan regulasi yang dapat memengaruhi bisnis Anda.
    </p>
  </div>

  <div class="news-cards">
    <div class="news-card">
      <img src="news/news1.jpg" alt="Berita 1">
      <div class="news-content">
        <p>Creating Streamlined Safeguarding Processes with OneRen</p> <br>
        <a href="#" class="read-more">Readmore →</a>
      </div>
    </div>
    <div class="news-card">
      <img src="news/news2.jpg" alt="Berita 2">
      <div class="news-content">
        <p>What are your safeguarding responsibilities and how can you manage them?</p>
        <a href="#" class="read-more">Readmore →</a>
      </div>
    </div>
    <div class="news-card">
      <img src="news/news3.jpg" alt="Berita 3">
      <div class="news-content">
        <p>Revamping the Membership Model with Triathlon Australia</p> <br>
        <a href="#" class="read-more">Readmore →</a>
      </div>
    </div>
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
