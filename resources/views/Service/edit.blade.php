<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit</title>
    <link rel="stylesheet" href="{{ asset('css/insert.css') }}">
</head>
<body>

<form class="insert-form" action="{{ route('Service.update', $Service->id) }}" method="POST">
  @csrf
  @method('PUT')

  <h2>Edit Data</h2>

  <div class="form-group">
    <label for="id_k">Pilih Armada</label>
    <select name="id_k" required>
        <option value="">//Pilih Armada\\</option>
        @foreach ($kendaraan as $kendara)
            <option value="{{ $kendara->id }}" 
              {{ old('id_k', $Service->id_k) == $kendara->id ? 'selected' : '' }}>
              {{ $kendara->plat_nomor }} - {{ $kendara->nama }}
            </option>
        @endforeach
    </select>
  </div>

  <div class="form-group">
    <label for="Sebelum_Perbaikan">Sebelum Perbaikan</label>
    <input type="text" id="Sebelum_Perbaikan" name="Sebelum_Perbaikan" value="{{ $Service->Sebelum_Perbaikan }}" required>
  </div>

  <div class="form-group">
    <label for="Kerusakan">Kerusakan</label>
    <input type="text" id="Kerusakan" name="Kerusakan" value="{{ $Service->Kerusakan }}" required>
  </div>
  
  <div class="form-group">
    <label for="Sesudah_Perbaikan">Sesudah Perbaikan</label>
    <input type="text" id="Sesudah_Perbaikan" name="Sesudah_Perbaikan" value="{{ $Service->Sesudah_Perbaikan }}" required>
  </div>

  <div class="form-group">
    <label for="id_tbb">Pilih Armada</label>
    <select name="id_tbb" required>
        <option value="">//Pilih Armada\\</option>
        @foreach ($TBB as $tbb)
            <option value="{{ $tbb->id }}" 
              {{ old('id_tbb', $Service->id_tbb) == $tbb->id ? 'selected' : '' }}>
              {{ $tbb->tbb }}
            </option>
        @endforeach
    </select>
  </div>

  <div class="form-group">
    <label for="tanggal">Tanggal</label>
    <input type="date" id="tanggal" name="tanggal" value="{{ $Service->tanggal }}" required>
  </div>

  <button type="submit">Update</button>
</form>

</body>
</html>
