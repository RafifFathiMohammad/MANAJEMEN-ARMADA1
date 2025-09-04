<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Hapus Lokasi</title>
    <link rel="stylesheet" href="{{ asset('css/insert.css') }}">
</head>
<body>

<form class="insert-form" action="{{ route('Lokasi.destroy', $Lokasi->id) }}" method="POST">
  @csrf
  @method('DELETE')

  <h2>Yakin ingin menghapus data ini?</h2>

    <p><strong>Nama Armada:</strong> {{ $Lokasi->kendaraan->perusahaan->perusahaan ?? '–' }}</p>
    <p><strong>Lokasi Terakhir:</strong> {{ $Lokasi->lokasi_terakhir  }}</p>
    <p><strong>Lokasi Saat Ini:</strong> {{ $Lokasi->lokasi_saat_ini }}</p>
    <p><strong>Tanggal:</strong> {{ $Lokasi->tanggal }}</p>
    <p><strong>Alamat:</strong> {{ $Lokasi->alamat }}</p>

  <button type="submit" class="btn-delete">Hapus</button>
  <a href="{{ route('Lokasi.index') }}" class="btn-cancel">Batal</a>
</form>

</body>
</html>
