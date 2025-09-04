<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit</title>
    <link rel="stylesheet" href="{{ asset('css/insert.css') }}">
</head>
<body>

<form class="insert-form" action="{{ route('Bahan_Bakar.update', $Bahan_Bakar->id) }}" method="POST">
  @csrf
  @method('PUT')

  <h2>Edit Data</h2>

  <div class="form-group">
    <label for="id_k">Pilih Armada</label>
    <select name="id_k" required>
        <option value="">//Pilih Armada\\</option>
        @foreach ($kendaraan as $kendara)
            <option value="{{ $kendara->id }}" 
              {{ old('id_k', $Bahan_Bakar->id_k) == $kendara->id ? 'selected' : '' }}>
              {{ $kendara->plat_nomor }} - {{ $kendara->nama }}
            </option>
        @endforeach
    </select>
  </div>

  <div class="form-group">
    <label for="bbsebelum">Bahan Bakar Sebelum</label>
    <input type="text" id="bbsebelum" name="bbsebelum" value="{{ $Bahan_Bakar->bbsebelum }}" required>
  </div>

  <div class="form-group">
    <label for="pengisian">Pengisian</label>
    <input type="text" id="pengisian" name="pengisian" value="{{ $Bahan_Bakar->pengisian }}" required>
  </div>
  
  <div class="form-group">
    <label for="bbsesudah">Bahan Bakar Sesudah</label>
    <input type="text" id="bbsesudah" name="bbsesudah" value="{{ $Bahan_Bakar->bbsesudah }}" required>
  </div>

  <div class="form-group">
    <label for="id_tbb">Pilih Armada</label>
    <select name="id_tbb" required>
        <option value="">//Pilih Armada\\</option>
        @foreach ($TBB as $tbb)
            <option value="{{ $tbb->id }}" 
              {{ old('id_tbb', $Bahan_Bakar->id_tbb) == $tbb->id ? 'selected' : '' }}>
              {{ $tbb->tbb }}
            </option>
        @endforeach
    </select>
  </div>

  <div class="form-group">
    <label for="tanggal">Tanggal</label>
    <input type="date" id="tanggal" name="tanggal" value="{{ $Bahan_Bakar->tanggal }}" required>
  </div>

  <button type="submit">Update</button>
</form>

</body>
</html>
