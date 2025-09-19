<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'QR Code')</title>
    <link rel="stylesheet" href="{{ asset('css/code.css') }}">
</head>

<body>
<div class="overlay">

    <main class="main-content">
        @yield('content')
    </main>

</div>
</body>

