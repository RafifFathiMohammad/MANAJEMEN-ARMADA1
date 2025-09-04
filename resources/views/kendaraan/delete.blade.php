<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Hapus Kendaraan</title>
    <link rel="stylesheet" href="{{ asset('css/insert.css') }}">
</head>
<body>

<form class="insert-form" action="{{ route('kendaraan.destroy', $kendaraan->id) }}" method="POST">
  @csrf
  @method('DELETE')

  <h2>Yakin ingin menghapus data ini?</h2>

    <p><strong>Perusahaan:</strong> {{ $kendaraan->perusahaan->perusahaan ?? '–'  }}</p>
    <p><strong>Plat Nomor:</strong> {{ $kendaraan->plat_nomor}}</p>
    <p><strong>Nama/Merek/Armada:</strong> {{ $kendaraan->nama}}</p>
    <p><strong>Jenis:</strong> {{ $kendaraan->jenis}}</p>
    <p><strong>RAMP:</strong> {{ $kendaraan->ramp}}</p>
    <p><strong>Kapasitas(UNIT):</strong> {{ $kendaraan->kapasitas}}</p>
    <p><strong>Dimensi Truck:</strong> {{ $kendaraan->dimensi_truck}}</p>
    <p><strong>Status ODOL:</strong> {{ $kendaraan->status_ODOL}}</p>
    <p><strong>Tahun Produksi:</strong> {{ $kendaraan->tahun_produksi}}</p>
    <p><strong>Keterangan:</strong> {{ $kendaraan->keterangan}}</p> 

  <button type="submit" class="btn-delete">Hapus</button>
  <a href="{{ route('kendaraan.index') }}" class="btn-cancel">Batal</a>
</form>

</body>
</html>
