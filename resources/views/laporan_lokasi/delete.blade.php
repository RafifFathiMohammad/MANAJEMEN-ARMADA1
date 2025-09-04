<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Hapus</title>
    <link rel="stylesheet" href="{{ asset('css/insert.css') }}">
</head>
<body>

<form class="insert-form" action="{{ route('laporan_lokasi.destroy', $laporan_lokasi->id) }}" method="POST">
  @csrf
  @method('DELETE')

  <h2>Yakin ingin menghapus data ini?</h2>

    <p><strong>Tanggal:</strong>                          {{ $laporan_lokasi->lokasi->tanggal ?? '–' }}</p>
    <p><strong>Nama Armada:</strong>                      {{ $laporan_lokasi->perusahaan->perusahaan ?? '–' }}</p>
    <p><strong>Kabupaten:</strong>                        {{ $laporan_lokasi->perusahaan->alamat ?? '–' }}</p>
    <p><strong>Kode Area:</strong>                        {{ $laporan_lokasi->kode_area }}</p>  
    <p><strong>Alamat:</strong>                           {{ $laporan_lokasi->lokasi->alamat ?? '–' }}</p>  
    <p><strong>Lokasi Terakhir:</strong>                  {{ $laporan_lokasi->lokasi->lokasi_terakhir ?? '–' }}</p>  
    <p><strong>Lokasi Saat Ini:</strong>                  {{ $laporan_lokasi->lokasi->lokasi_saat_ini ?? '–' }}</p>  

  <button type="submit" class="btn-delete">Hapus</button>
  <a href="{{ route('laporan_lokasi.index') }}" class="btn-cancel">Batal</a>
</form>

</body>
</html>

