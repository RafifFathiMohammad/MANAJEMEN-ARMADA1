<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Hapus</title>
    <link rel="stylesheet" href="{{ asset('css/insert.css') }}">
</head>
<body>

<form class="insert-form" action="{{ route('Perusahaan.destroy', $Perusahaan->id) }}" method="POST">
  @csrf
  @method('DELETE')

  <h2>Yakin ingin menghapus data ini?</h2>

    <p><strong>Sebelum Perbaikan:</strong>      {{ $Perusahaan->perusahaan }}</p>
    <p><strong>Kerusakan:</strong>              {{ $Perusahaan->alamat }}</p>
    <p><strong>Sesudah Perbaikan:</strong>      {{ $Perusahaan->no_hp }}</p> 

  <button type="submit" class="btn-delete">Hapus</button>
  <a href="{{ route('Perusahaan.index') }}" class="btn-cancel">Batal</a>
</form>

</body>
</html>

