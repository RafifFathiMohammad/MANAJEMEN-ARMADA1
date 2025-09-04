<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit</title>
    <link rel="stylesheet" href="{{ asset('css/insert.css') }}">
</head>
<body>

<form class="insert-form" action="{{ route('Lokasi.update', $Lokasi->id) }}" method="POST">
  @csrf
  @method('PUT')

  <h2>Edit Data</h2>

  <div class="form-group">
    <label for="id_k">Pilih Perusahaan</label>
    <select name="id_k" required>
        <option value="">//Pilih Perusahaan\\</option>
        @foreach ($kendaraan as $kendara)
            <option value="{{ $kendara->id }}" 
              {{ old('id_k', $Lokasi->id_k) == $kendara->id ? 'selected' : '' }}>
              {{ $kendara->plat_nomor }} - {{ $kendara->nama }}
            </option>
        @endforeach
    </select>
  </div>

  <div class="form-group">
    <label for="lokasi_terakhir">Lokasi Terakhir</label>
    <input type="text" id="lokasi_terakhir" name="lokasi_terakhir" value="{{ $Lokasi->lokasi_terakhir }}" required>
  </div>

  <div class="form-group">
    <label for="lokasi_saat_ini">Lokasi Saat Ini</label>
    <input type="text" id="lokasi_saat_ini" name="lokasi_saat_ini" value="{{ $Lokasi->lokasi_saat_ini }}" required>
  </div>

  <div class="form-group">
    <label for="tanggal">Tanggal</label>
    <input type="date" id="tanggal" name="tanggal" value="{{ $Lokasi->tanggal }}" required>
  </div>

  <div class="form-group">
    <label for="alamat">Alamat</label>
    <input type="text" id="alamat" name="alamat" value="{{ $Lokasi->alamat }}" required>
  </div>

  <button type="submit">Update</button>
</form>

</body>
</html>
