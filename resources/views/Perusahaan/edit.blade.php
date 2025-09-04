<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit</title>
    <link rel="stylesheet" href="{{ asset('css/insert.css') }}">
</head>
<body>

<form class="insert-form" action="{{ route('Perusahaan.update', $Perusahaan->id) }}" method="POST">
  @csrf
  @method('PUT')

  <h2>Edit Data</h2>

  <div class="form-group">
    <label for="perusahaan">Perusahaan</label>
    <input type="text" id="perusahaan" name="perusahaan" value="{{ $Perusahaan->perusahaan }}" required>
  </div>

  <div class="form-group">
    <label for="alamat">Alamat</label>
    <input type="text" id="alamat" name="alamat" value="{{ $Perusahaan->alamat }}" required>
  </div>
  
  <div class="form-group">
    <label for="no_hp">No HP</label>
    <input type="text" id="no_hp" name="no_hp" value="{{ $Perusahaan->no_hp }}" required>
  </div>

  <button type="submit">Update</button>
</form>

</body>
</html>
