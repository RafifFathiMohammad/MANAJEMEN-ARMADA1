<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="{{ asset('css/index.css') }}">
    <link rel="stylesheet" href="{{ asset('css/form.css') }}">  
</head>
<body>
    <div class="login-page">
    <div class="login-card">
      <!-- LEFT SIDE -->
      <div class="card-side side--branding">
        <img src="logo.png" alt="Manajemen Armada Logo" class="logo">
        <h2 class="brand-name">MANAJEMEN ARMADA</h2>
      </div>

<form method="POST" action="{{ route('login') }}"><
      <!-- RIGHT SIDE -->
      <div class="card-side side--form">
        <h1>Login</h1>
        <p class="subtitle">Masuk menggunakan akun terdaftar</p>
        <form>
          <div class="input-group">
            <span class="icon"></span>
            <input type="email" placeholder="Email">
          </div>
          <div class="input-group">
            <span class="icon"></span>
            <input type="password" placeholder="Password">
            <button type="button" class="toggle-pass"></button>
          </div>
          <a href="#" class="forgot">Forgot password?</a>
          <button type="submit" class="btn-login"><a href="main" class="btn-login">Login</a></button>
        </form>
        <button class="btn-register">Pendaftaran</button>
      </div>
    </div>
  </div>
</body>
</html>