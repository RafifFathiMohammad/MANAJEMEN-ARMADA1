<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Hapus</title>
    <link rel="stylesheet" href="{{ asset('css/insert.css') }}">
</head>
<body>

<form class="insert-form" action="{{ route('laporan_service.destroy', $Laporan_Service->id) }}" method="POST">
  @csrf
  @method('DELETE')

  <h2>Yakin ingin menghapus data ini?</h2>

    <p><strong>Tanggal:</strong>                          {{ $Laporan_Service->Service->tanggal ?? '–' }}</p>
    <p><strong>Nama/Merek/Armada:</strong>                {{ $Laporan_Service->Service->kendaraan->nama ?? '–' }}</p>
    <p><strong>Plat Nomor:</strong>                       {{ $Laporan_Service->Service->kendaraan->plat_nomor  ?? '–' }}</p>
    <p><strong>Bahan Bakar Sebelum:</strong>              {{ $Laporan_Service->Service->Sebelum_Perbaikan ?? '–' }}</p>
    <p><strong>Pengisian:</strong>                        {{ $Laporan_Service->Service->Kerusakan ?? '–' }}</p>  
    <p><strong>Bahan Bakar Sesudah:</strong>              {{ $Laporan_Service->Service->Sesudah_Perbaikan ?? '–' }}</p>  
    <p><strong>Tipe Bahan Bakar:</strong>                 {{ $Laporan_Service->Service->tbb->tbb ?? '–' }}</p>  

  <button type="submit" class="btn-delete">Hapus</button>
  <a href="{{ route('laporan_service.index') }}" class="btn-cancel">Batal</a>
</form>

</body>
</html>

