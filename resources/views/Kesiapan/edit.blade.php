<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Kesiapan</title>
    <link rel="stylesheet" href="{{ asset('css/insert.css') }}">
</head>
<body>

<form class="insert-form" action="{{ route('Kesiapan.update', $Kesiapan->id) }}" method="POST">
  @csrf
  @method('PUT')

  <h2>Edit Kesiapan</h2>

    <div class="form-group">
    <label for="id_k">Pilih Plat</label>
    <select name="id_k" required>
        <option value="">//Pilih Plat\\</option>
        @foreach ($kendaraan as $kendara)
            <option value="{{ $kendara->id }}" 
              {{ old('id_k', $Kesiapan->id_k) == $kendara->id ? 'selected' : '' }}>
              {{ $kendara->plat_nomor }}
            </option>
        @endforeach
    </select>
  </div>

    <div class="form-group">
    <label for="id_jk">Pilih Jenis Kendaraan</label>
    <select name="id_jk" required>
        <option value="">//Pilih Jenis Kendaraan\\</option>
        @foreach ($Jenis as $nis)
            <option value="{{ $nis->id }}" 
              {{ old('id_jk', $Kesiapan->id_jk) == $nis->id ? 'selected' : '' }}>
              {{ $nis->jenis_kendaraan }}
            </option>
        @endforeach
    </select>
  </div>

  <button type="submit">Update</button>
</form>

</body>
</html>
