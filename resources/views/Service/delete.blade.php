<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Hapus</title>
    <link rel="stylesheet" href="{{ asset('css/insert.css') }}">
</head>
<body>

<form class="insert-form" action="{{ route('Service.destroy', $Service->id) }}" method="POST">
  @csrf
  @method('DELETE')

  <h2>Yakin ingin menghapus data ini?</h2>

    <p><strong>Nama Armada:</strong>            {{ $Service->Kendaraan->plat_nomor}}-{{ $Service->Kendaraan->nama}}</p>
    <p><strong>Sebelum Perbaikan:</strong>      {{ $Service->Sebelum_Perbaikan  }}</p>
    <p><strong>Kerusakan:</strong>              {{ $Service->Kerusakan }}</p>
    <p><strong>Sesudah Perbaikan:</strong>      {{ $Service->Sesudah_Perbaikan }}</p>
    <p><strong>Alamat:</strong>                 {{ $Service->tbb->tbb ?? '–' }}</p>
    <p><strong>Tanggal:</strong>                {{ $Service->tanggal }}</p>    

  <button type="submit" class="btn-delete">Hapus</button>
  <a href="{{ route('Service.index') }}" class="btn-cancel">Batal</a>
</form>

</body>
</html>

