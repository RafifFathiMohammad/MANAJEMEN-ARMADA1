<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Hapus</title>
    <link rel="stylesheet" href="{{ asset('css/insert.css') }}">
</head>
<body>

<form class="insert-form" action="{{ route('laporan_kendaraan.destroy', $laporan_kendaraan->id) }}" method="POST">
  @csrf
  @method('DELETE')

  <h2>Yakin ingin menghapus data ini?</h2>

    <p><strong>nopol:</strong>                          {{ $laporan_kendaraan->kendaraan->plat_nomor ?? '–' }}</p>
    <p><strong>Jenis Kendaraan:</strong>                {{ $laporan_kendaraan->jenis->tipe_kendaraan ?? '–' }}</p>
    <p><strong>Perusahaan:</strong>                     {{ $laporan_kendaraan->perusahaan->perusahaan ?? '–' }}</p>
    <p><strong>Nama Dealer:</strong>                    {{ $laporan_kendaraan->dealer->nama ?? '–' }}</p>  
    <p><strong>Kabupaten:</strong>                      {{ $laporan_kendaraan->perusahaan->alamat ?? '–'  }}</p>  
    <p><strong>Area:</strong>                           {{ $laporan_kendaraan->perusahaan->alamat ?? '–'  }}</p>
    <p><strong>Kode Motor:</strong>                     {{ $laporan_kendaraan->jenis->kode_motor ?? '–'   }}</p>
    <p><strong>Kode Warna:</strong>                     {{ $laporan_kendaraan->jenis->kode_warna ?? '–' }}</p>
    <p><strong>Kode mesin:</strong>                     {{ $laporan_kendaraan->jenis->kode_mesin ?? '–' }}</p>
    <p><strong>Keluar Gudang:</strong>                  {{ $laporan_kendaraan->keluar_gudang }}</p>
    <p><strong>Sampai Dealer:</strong>                  {{ $laporan_kendaraan->sampai_dealer }}</p>
    <p><strong>Ke Dealer:</strong>                      {{ $laporan_kendaraan->dealer->nama ?? '–' }}</p>
    <p><strong>Total Leadtime Per Hari:</strong>        {{ $laporan_kendaraan->total_leadtime_per_hari_menit ? $laporan_kendaraan->total_leadtime_per_hari_menit . ' menit' : '–' }}</p>
    <p><strong>Total Leadtime Per Jam:</strong>         {{ $laporan_kendaraan->total_leadtime_per_jam_menit ? $laporan_kendaraan->total_leadtime_per_jam_menit . ' menit' : '–' }}</p>
    <p><strong>Hari (maksimal):</strong>                {{ $laporan_kendaraan->hari }}</p>
    <p><strong>jam (maksimal):</strong>                 {{ $laporan_kendaraan->jam_menit ? $laporan_kendaraan->jam_menit . ' menit' : '–' }}</p>
    <p><strong>Defect:</strong>                         {{ $laporan_kendaraan->defect }}</p>
    <p><strong>Status Leadtime:</strong>                {{ $laporan_kendaraan->status_leadtime }}</p>
    <p><strong>Status Defect:</strong>                  {{ $laporan_kendaraan->status_defect }}</p>
    <p><strong>Area Bagian Defect:</strong>             {{ $laporan_kendaraan->area_bagian_defect }}</p>
    <p><strong>Penilaian:</strong>                      {{ $laporan_kendaraan->penilaian }}</p>

  <button type="submit" class="btn-delete">Hapus</button>
  <a href="{{ route('laporan_kendaraan.index') }}" class="btn-cancel">Batal</a>
</form>

</body>
</html>

