<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit</title>
    <link rel="stylesheet" href="{{ asset('css/insert.css') }}">
</head>
<body>

<form class="insert-form" action="{{ route('personel.update', $personel->id) }}" method="POST">
  @csrf
  @method('PUT')

  <h2>Edit Data</h2>

  <div class="form-group">
    <label for="id">ID Personel</label>
    <input type="number" id="id" name="id" value="{{ $personel->id }}" required>
  </div>
  
  <div class="form-group">
    <label for="nama">Nama</label>
    <input type="text" id="nama" name="nama" value="{{ $personel->nama }}" required>
  </div>

  <div class="form-group">
    <label for="id_p">Pilih Perusahaan</label>
    <select name="id_p" required>
        <option value="">//Pilih Perusahaan\\</option>
        @foreach ($perusahaans as $perusahaan)
            <option value="{{ $perusahaan->id }}" 
              {{ old('id_p', $personel->id_p) == $perusahaan->id ? 'selected' : '' }}>
              {{ $perusahaan->perusahaan }}
            </option>
        @endforeach
    </select>
  </div>

  <div class="form-group">
    <label for="id_p">ID Perusahaan</label>
    <input type="number" id="id_p" name="id_p" value="{{ $personel->id_p }}" required>
  </div>

  <div class="form-group">
    <label for="posisi">Posisi</label>
    <input type="text" id="posisi" name="posisi" value="{{ $personel->posisi }}" required>
  </div>

  <div class="form-group">
    <label for="dealer">Dealer</label>
    <input type="text" id="dealer" name="dealer" value="{{ $personel->dealer }}" required>
  </div>

  <div class="form-group">
    <label for="email">Email</label>
    <input type="email" id="email" name="email" value="{{ $personel->email }}" required>
  </div>

  <button type="submit">Update</button>
</form>

</body>
</html>
