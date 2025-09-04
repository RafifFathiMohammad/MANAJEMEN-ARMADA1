<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Hapus</title>
    <link rel="stylesheet" href="{{ asset('css/insert.css') }}">
</head>
<body>

<form class="insert-form" action="{{ route('Jadwal.destroy', $Jadwal->id) }}" method="POST">
  @csrf
  @method('DELETE')

  <h2>Yakin ingin menghapus data ini?</h2>

    <p><strong>No. Reference:</strong>                 {{ $Jadwal->id ?? '–' }}</p>
    <p><strong>Dealer Tujuan:</strong>                 {{ $Jadwal->Dealer->nama ?? '–' }}</p>
    <p><strong>Area Dealer:</strong>                   {{ $Jadwal->Dealer->area ?? '–' }}</p>
    <p><strong>Tanggal Penjadwalan:</strong>           {{ $Jadwal->tanggal ?? '–' }}</p>  

  <button type="submit" class="btn-delete">Hapus</button>
  <a href="{{ route('Jadwal.index') }}" class="btn-cancel">Batal</a>
</form>

</body>
</html>

