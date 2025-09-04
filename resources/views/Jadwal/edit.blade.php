<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Jadwal</title>
    <link rel="stylesheet" href="{{ asset('css/insert.css') }}">
</head>
<body>

<form class="insert-form" action="{{ route('Jadwal.update', $Jadwal->id) }}" method="POST">
  @csrf
  @method('PUT')

  <h2>Edit Antrian</h2>

    <div class="form-group">
    <label for="id_j">Pilih Dealer</label>
    <select name="id_j" required>
        <option value="">//Pilih Dealer\\</option>
        @foreach ($Dealer as $dealer)
            <option value="{{ $dealer->id }}" 
              {{ old('id_j', $Jadwal->id_j) == $dealer->id ? 'selected' : '' }}>
              {{ $dealer->nama }}
            </option>
        @endforeach
    </select>
  </div>

  <div class="form-group">
    <label for="tanggal">Tanggal</label>
    <input type="date" id="tanggal" name="tanggal" value="{{ $Jadwal->tanggal }}" required>
  </div>

  <button type="submit">Update</button>
</form>

</body>
</html>
