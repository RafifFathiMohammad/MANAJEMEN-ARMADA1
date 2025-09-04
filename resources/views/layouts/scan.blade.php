<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'QR Code')</title>
    <link rel="stylesheet" href="{{ asset('css/qr.css') }}">

    <style>
        .container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1rem;
            padding: 2rem;
        }
        .card {
            border: 1px solid #ccc;
            border-radius: 12px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            background: #fff;
            overflow: hidden;
        }
        .card-header {
            background: #f3f4f6;
            padding: 0.75rem;
            font-weight: bold;
            border-bottom: 1px solid #ddd;
        }
        .card-body {
            padding: 1rem;
            text-align: center;
        }
        .card-body h4 {
            margin-bottom: 1rem;
        }
        .card-body select {
            margin-bottom: 1rem;
            padding: 0.4rem;
            width: 100%;
        }
        .card-body img {
            margin: 1rem 0;
        }
        .card-body button {
            background: #2563eb;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            border: none;
            cursor: pointer;
        }
        .card-body button:hover {
            background: #1d4ed8;
        }
    </style>

</head>

<body>
    <div class="content">
        @yield('content')
    </div>

    <script>
        // Print khusus QR Code di card masing-masing
        function printQRCode(el) {
            let win = window.open('', 'Print', 'width=400,height=400');
            win.document.write('<img src="' + el.previousElementSibling.src + '" style="width:100%">');
            win.document.close();
            win.print();
        }
    </script>
</body>

</html>