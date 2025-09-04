<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Hapus</title>
    <link rel="stylesheet" href="{{ asset('css/insert.css') }}">
</head>
<body>

<form class="insert-form" action="{{ route('laporan_bahan_bakar.destroy', $laporan_bahan_bakar->id) }}" method="POST">
  @csrf
  @method('DELETE')

  <h2>Yakin ingin menghapus data ini?</h2>

    <p><strong>Tanggal:</strong>                          {{ $laporan_bahan_bakar->Bahan_Bakar->tanggal ?? '–' }}</p>
    <p><strong>Nama Armada:</strong>                      {{ $laporan_bahan_bakar->Bahan_Bakar->kendaraan->perusahaan->perusahaan ?? '–' }}</p>
    <p><strong>Bahan Bakar Sebelum:</strong>              {{ $laporan_bahan_bakar->Bahan_Bakar->bbsebelum ?? '–' }}</p>
    <p><strong>Pengisian:</strong>                        {{ $laporan_bahan_bakar->Bahan_Bakar->pengisian ?? '–' }}</p>  
    <p><strong>Bahan Bakar Sesudah:</strong>              {{ $laporan_bahan_bakar->Bahan_Bakar->bbsesudah ?? '–' }}</p>  
    <p><strong>Tipe Bahan Bakar:</strong>                 {{ $laporan_bahan_bakar->Bahan_Bakar->tbb->tbb ?? '–' }}</p>  

  <button type="submit" class="btn-delete">Hapus</button>
  <a href="{{ route('laporan_bahan_bakar.index') }}" class="btn-cancel">Batal</a>
</form>

</body>
</html>

