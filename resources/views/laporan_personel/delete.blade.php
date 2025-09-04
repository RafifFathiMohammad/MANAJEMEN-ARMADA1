<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Hapus</title>
    <link rel="stylesheet" href="{{ asset('css/insert.css') }}">
</head>
<body>

<form class="insert-form" action="{{ route('laporan_personel.destroy', $laporan_personel->id) }}" method="POST">
  @csrf
  @method('DELETE')

  <h2>Yakin ingin menghapus data ini?</h2>

    <p><strong>Nama Driver:</strong>                    {{ $laporan_personel->antrian->personel->nama ?? '–' }}</p>
    <p><strong>Plat:</strong>                           {{ $laporan_personel->antrian->kendaraan->plat_nomor ?? '–' }}</p>
    <p><strong>Jenis Kendaraan:</strong>                {{ $laporan_personel->antrian->jenis->jenis_kendaraan ?? '–' }}</p>
    <p><strong>Nama Ekspedisi:</strong>                 {{ $laporan_personel->antrian->kendaraan->perusahaan->perusahaan ?? '–' }}</p>  
    <p><strong>Total Unit Di Angkut:</strong>           {{ $laporan_personel->total_unit_diangkut }}</p>  
    <p><strong>Jumlah Defect:</strong>                  {{ $laporan_personel->jumlah_defect }}</p>  

  <button type="submit" class="btn-delete">Hapus</button>
  <a href="{{ route('laporan_personel.index') }}" class="btn-cancel">Batal</a>
</form>

</body>
</html>

