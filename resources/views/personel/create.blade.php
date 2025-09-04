{{-- resources/views/personel/create.blade.php --}}
@extends('layouts.insert')

@section('title','Tambah Personel')

@section('content')
  <form class="insert-form" action="{{ route('personel.store') }}" method="POST">
    @csrf
    <h2>Tambah Data Personel</h2>

    <div class="form-group">
      <label for="nama">Nama</label>
      <input type="text" id="nama" name="nama" value="{{ old('nama') }}" required>
      @error('nama') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
      <label for="id_p">Pilih Perusahaan</label>
      <select name="id_p"  value="{{ old('id_p') }}" required>
        <option value="">//Pilih Perusahaan\\</option>
        @foreach ($perusahaans as $perusahaan)
        <option value="{{ $perusahaan->id }}">{{ $perusahaan->perusahaan }}</option>
        @endforeach
      </select>
    </div>

    <div class="form-group">
      <label for="posisi">Posisi</label>
      <input type="text" id="posisi" name="posisi" value="{{ old('posisi') }}">
      @error('posisi') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
      <label for="dealer">Dealer</label>
      <input type="text" id="dealer" name="dealer" value="{{ old('dealer') }}">
      @error('dealer') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
      <label for="email">Email</label>
      <input type="email" id="email" name="email" value="{{ old('email') }}" required>
      @error('email') <div class="error">{{ $message }}</div> @enderror
    </div>

    <button type="submit">Simpan</button>
    <a href="{{ route('personel.index') }}">Batal</a>
  </form>
@endsection
