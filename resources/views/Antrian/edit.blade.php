<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Antrian</title>
    <link rel="stylesheet" href="{{ asset('css/insert.css') }}">
</head>
<body>

<form class="insert-form" action="{{ route('Antrian.update', $Antrian->id) }}" method="POST">
  @csrf
  @method('PUT')

  <h2>Edit Antrian</h2>

    <div class="form-group">
    <label for="id_k">Pilih Plat</label>
    <select name="id_k" required>
        <option value="">//Pilih Plat\\</option>
        @foreach ($kendaraan as $kendara)
            <option value="{{ $kendara->id }}" 
              {{ old('id_k', $Antrian->id_k) == $kendara->id ? 'selected' : '' }}>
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
              {{ old('id_jk', $Antrian->id_jk) == $nis->id ? 'selected' : '' }}>
              {{ $nis->jenis_kendaraan }}
            </option>
        @endforeach
    </select>
  </div>

  <div class="form-group">
    <label for="id_jk">ID Jenis Kendaraan</label>
    <input type="number" id="id_jk" name="id_jk" value="{{ $Antrian->id_jk }}" required>
  </div>

  <div class="form-group">
    <label for="jma">Jam Antrian</label>
    <input type="datetime-local" id="jma" name="jma" value="{{ \Carbon\Carbon::parse($Antrian->jma)->format('Y-m-d\TH:i') }}" required>
  </div>

  <button type="submit">Update</button>
</form>

</body>
</html>
