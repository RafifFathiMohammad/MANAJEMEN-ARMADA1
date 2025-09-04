@extends('layouts.insert')

@section('title','Tambah Dealer')

@section('content')
  <form class="insert-form" action="{{ route('Dealer.store') }}" method="POST">
    @csrf
    <h2>Data Dealer</h2>

    <div class="form-group">
      <label for="nama">Dealer</label>
      <input type="text" id="nama" name="nama" value="{{ old('nama') }}" required>
      @error('nama') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
      <label for="area">Area Dealer</label>
      <input type="text" id="area" name="area" value="{{ old('area') }}" required>
      @error('area') <div class="error">{{ $message }}</div> @enderror
    </div>

    <button type="submit">Simpan</button>
    <a href="{{ route('Dealer.index') }}">Batal</a>
  </form>
@endsection