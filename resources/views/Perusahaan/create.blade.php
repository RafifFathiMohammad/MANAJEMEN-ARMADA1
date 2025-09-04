@extends('layouts.insert')

@section('title','Tambah Perusahaan')

@section('content')
  <form class="insert-form" action="{{ route('Perusahaan.store') }}" method="POST">
    @csrf
    <h2>Data Perusahaan</h2>

    <div class="form-group">
      <label for="perusahaan">Perusahaan</label>
      <input type="text" id="perusahaan" name="perusahaan" value="{{ old('perusahaan') }}" required>
      @error('perusahaan') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
      <label for="alamat">Alamat</label>
      <input type="text" id="alamat" name="alamat" value="{{ old('alamat') }}" required>
      @error('alamat') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
      <label for="no_hp">No HP</label>
      <input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp') }}" required>
      @error('no_hp') <div class="error">{{ $message }}</div> @enderror
    </div>

    <button type="submit">Simpan</button>
    <a href="{{ route('Perusahaan.index') }}">Batal</a>
  </form>
@endsection
