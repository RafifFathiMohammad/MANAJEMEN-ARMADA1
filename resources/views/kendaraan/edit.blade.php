{{-- resources/views/kendaraan/edit.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Kendaraan</title>
    <link rel="stylesheet" href="{{ asset('css/insert.css') }}">
</head>
<body>

<form class="insert-form" action="{{ route('kendaraan.update', $kendaraan->id) }}" method="POST">
  @csrf
  @method('PUT')

  <h2>Edit Data Kendaraan</h2>

  <div class="form-group">
    <label for="id_p">Pilih Perusahaan</label>
    <select name="id_p" required>
        <option value="">//Pilih Perusahaan\\</option>
        @foreach ($perusahaans as $perusahaan)
            <option value="{{ $perusahaan->id }}" 
              {{ old('id_p', $kendaraan->id_p) == $perusahaan->id ? 'selected' : '' }}>
              {{ $perusahaan->perusahaan }}
            </option>
        @endforeach
    </select>
  </div>

  <div class="form-group">
    <label for="plat_nomor">Plat Nomor</label>
    <input type="text" id="plat_nomor" name="plat_nomor" value="{{ $kendaraan->plat_nomor }}" required>
  </div>

  <div class="form-group">
    <label for="nama">Nama/Merek/Armada</label>
    <input type="text" id="nama" name="nama" value="{{ $kendaraan->nama }}" required>
  </div>

  <div class="form-group">
    <label for="jenis">Jenis</label>
    <input type="text" id="jenis" name="jenis" value="{{ $kendaraan->jenis }}" required>
  </div>

  <div class="form-group">
    <label for="ramp">RAMP</label>
    <input type="text" id="ramp" name="ramp" value="{{ $kendaraan->ramp }}" required>
  </div>

  <div class="form-group">
    <label for="kapasitas">Kapasitas (UNIT)</label>
    <input type="number" id="kapasitas" name="kapasitas" value="{{ $kendaraan->kapasitas }}" required>
  </div>

  <div class="form-group">
    <label for="dimensi_truck">Dimensi Truck</label>
    <input type="text" id="dimensi_truck" name="dimensi_truck" value="{{ $kendaraan->dimensi_truck }}" required>
  </div>

  <div class="form-group">
    <label for="status_ODOL">Status ODOL</label>
    <input type="text" id="status_ODOL" name="status_ODOL" value="{{ $kendaraan->status_ODOL }}" required>
  </div>

  <div class="form-group">
    <label for="tahun_produksi">Tahun Produksi</label>
    <input type="number" id="tahun_produksi" name="tahun_produksi" value="{{ $kendaraan->tahun_produksi }}" required>
  </div>

  <div class="form-group">
    <label for="keterangan">Keterangan</label>
    <input type="text" id="keterangan" name="keterangan" value="{{ $kendaraan->keterangan }}" required>
  </div>

  <button type="submit">Update</button>
</form>

</body>
</html>
