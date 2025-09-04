<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit</title>
    <link rel="stylesheet" href="{{ asset('css/insert.css') }}">
</head>
<body>

<form class="insert-form" action="{{ route('Dealer.update', $Dealer->id) }}" method="POST">
  @csrf
  @method('PUT')

  <h2>Edit Data</h2>

  <div class="form-group">
    <label for="nama">Dealer</label>
    <input type="text" id="nama" name="nama" value="{{ $Dealer->nama }}" required>
  </div>

  <div class="form-group">
    <label for="area">Area Dealer</label>
    <input type="text" id="area" name="area" value="{{ $Dealer->area }}" required>
  </div>

  <button type="submit">Update</button>
</form>

</body>
</html>
