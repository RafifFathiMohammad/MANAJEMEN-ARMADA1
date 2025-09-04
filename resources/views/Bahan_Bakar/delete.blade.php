<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Hapus</title>
    <link rel="stylesheet" href="{{ asset('css/insert.css') }}">
</head>
<body>

<form class="insert-form" action="{{ route('Bahan_Bakar.destroy', $Bahan_Bakar->id) }}" method="POST">
  @csrf
  @method('DELETE')

  <h2>Yakin ingin menghapus data ini?</h2>

    <p><strong>Nama Armada:</strong>            {{ $Bahan_Bakar->Kendaraan->plat_nomor}}-{{ $Bahan_Bakar->Kendaraan->nama}}</p>
    <p><strong>Bahan Bakar Sebelum:</strong>    {{ $Bahan_Bakar->bbsebelum  }}</p>
    <p><strong>Pengisian:</strong>              {{ $Bahan_Bakar->pengisian }}</p>
    <p><strong>Bahan Bakar Sesudah:</strong>    {{ $Bahan_Bakar->bbsesudah }}</p>
    <p><strong>Tipe Bahan Bakar:</strong>       {{ $Bahan_Bakar->tbb->tbb ?? '–' }}</p>
    <p><strong>Tanggal:</strong>                {{ $Bahan_Bakar->tanggal }}</p>    

  <button type="submit" class="btn-delete">Hapus</button>
  <a href="{{ route('Bahan_Bakar.index') }}" class="btn-cancel">Batal</a>
</form>

</body>
</html>
