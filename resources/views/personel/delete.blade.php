<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Hapus Personel</title>
    <link rel="stylesheet" href="{{ asset('css/insert.css') }}">
</head>
<body>

<form class="insert-form" action="{{ route('personel.destroy', $personel->id) }}" method="POST">
  @csrf
  @method('DELETE')

  <h2>Yakin ingin menghapus data ini?</h2>

    <p><strong>Nama:</strong> {{ $personel->nama }}</p>
    <p><strong>Perusahaan:</strong> {{ $personel->perusahaan->perusahaan ?? '–'  }}</p>
    <p><strong>Posisi:</strong> {{ $personel->posisi }}</p>
    <p><strong>Dealer:</strong> {{ $personel->dealer }}</p>
    <p><strong>Email:</strong> {{ $personel->email }}</p>

  <button type="submit" class="btn-delete">Hapus</button>
  <a href="{{ route('personel.index') }}" class="btn-cancel">Batal</a>
</form>

</body>
</html>
