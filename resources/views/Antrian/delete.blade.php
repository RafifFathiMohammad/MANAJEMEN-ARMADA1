<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Hapus</title>
    <link rel="stylesheet" href="{{ asset('css/insert.css') }}">
</head>
<body>

<form class="insert-form" action="{{ route('Antrian.destroy', $Antrian->id) }}" method="POST">
  @csrf
  @method('DELETE')

  <h2>Yakin ingin menghapus data ini?</h2>

    <p><strong>Plat:</strong>            {{ $Antrian->kendaraan->plat_nomor ?? '–' }}</p>
    <p><strong>Jenis Kendaraan:</strong>    {{ $Antrian->jenis->jenis_kendaraan ?? '–' }}</p>
    <p><strong>Nama Ekspedisi:</strong>              {{ $Antrian->kendaraan->perusahaan->perusahaan ?? '–' }}</p>
    <p><strong>Jam Masuk Antrian:</strong>    {{ $Antrian->jma ?? '–' }}</p>  

  <button type="submit" class="btn-delete">Hapus</button>
  <a href="{{ route('status_transport.index') }}" class="btn-cancel">Batal</a>
</form>

</body>
</html>

