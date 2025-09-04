<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perusahaan</title>
    <link rel="stylesheet" href="{{ asset('css/index.css') }}">
    <link rel="stylesheet" href="{{ asset('css/side.css') }}">  
    <link rel="stylesheet" href="{{ asset('css/main.css') }}">
    <link rel="stylesheet" href="{{ asset('css/d.css') }}">

</head>
<body>

<div class="layout">

    <main class="main-content">
      <header class="page-header">
        <h1>Data Personel</h1>
        <a href="{{ route('personel.create') }}"><button class="btn-create">tambah</button></a>
        <div class="search-wrap">
          <input type="text" placeholder="Pencarian…">
          <button><i class="icon-search"></i></button>
        </div>
      </header>

      <table class="data-table">
        <thead>
          <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Perusahaan</th>
            <th>Posisi</th>
            <th>Dealer</th>
            <th>Email</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>

        </tbody>
      </table>
    </main>

</div>
    
</body>
</html>