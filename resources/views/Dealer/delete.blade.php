<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Hapus</title>
    <link rel="stylesheet" href="{{ asset('css/insert.css') }}">
</head>
<body>

<form class="insert-form" action="{{ route('Dealer.destroy', $Dealer->id) }}" method="POST">
  @csrf
  @method('DELETE')

  <h2>Yakin ingin menghapus data ini?</h2>

    <p><strong>Dealer:</strong>              {{ $Dealer->nama }}</p>
    <p><strong>Area Dealer:</strong>      {{ $Dealer->area }}</p> 

  <button type="submit" class="btn-delete">Hapus</button>
  <a href="{{ route('Dealer.index') }}" class="btn-cancel">Batal</a>
</form>

</body>
</html>

