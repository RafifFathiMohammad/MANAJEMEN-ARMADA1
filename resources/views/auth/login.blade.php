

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

<form method="POST" action="{{ route('login') }}">
    @csrf
    <!-- RIGHT SIDE -->
    <div class="card-side side--form">
        <h1>Login</h1>
        <p class="subtitle">Masuk menggunakan akun terdaftar</p>

        <div class="input-group">
            <span class="icon"></span>
            <input name="email" type="email" placeholder="Email" required autofocus>
        </div>

        <div class="input-group">
            <span class="icon"></span>
            <input name="password" type="password" placeholder="Password" required>
            <button type="button" class="toggle-pass"></button>
        </div>

        <a href="#" class="forgot">Forgot password?</a>

        <button type="submit" class="btn-login">Login</button>
        <button type="button" class="btn-register">Pendaftaran</button>
    </div>
</form>

    </div>
  </div>
</body>
</html>