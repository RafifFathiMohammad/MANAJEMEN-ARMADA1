{{-- resources/views/personel/create.blade.php --}}
@extends('layouts.insert')

@section('title','Tambah Lokasi')

@section('content')
  <form class="insert-form" action="{{ route('Lokasi.store') }}" method="POST">
    @csrf
    <h2>Tambah Data Lokasi</h2>

    <div class="form-group">
      <label for="id_k">Pilih Armada</label>
      <select name="id_k"  value="{{ old('id_k') }}" required>
        <option value="">//Pilih Armada\\</option>
        @foreach ($kendaraan as $kendara)
        <option value="{{ $kendara->id }}">{{ $kendara->plat_nomor }} - {{ $kendara->nama }}</option>
        @endforeach
      </select>
    </div>

    <div class="form-group">
      <label for="lokasi_terakhir">Lokasi Terakhir</label>
      <input type="text" id="lokasi_terakhir" name="lokasi_terakhir" value="{{ old('lokasi_terakhir') }}" required>
      @error('lokasi_terakhir') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
      <label for="lokasi_saat_ini">Lokasi Saat Ini</label>
      <input type="text" id="lokasi_saat_ini" name="lokasi_saat_ini" value="{{ old('lokasi_saat_ini') }}" required>
      @error('lokasi_saat_ini') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
      <label for="tanggal">Tanggal</label>
      <input type="date" id="tanggal" name="tanggal" value="{{ old('tanggal') }}" required>
      @error('tanggal') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
      <label for="alamat">Alamat</label>
      <input type="alamat" id="alamat" name="alamat" value="{{ old('alamat') }}" required>
      @error('alamat') <div class="error">{{ $message }}</div> @enderror
    </div>

    <button type="submit">Simpan</button>
    <a href="{{ route('Lokasi.index') }}">Batal</a>
  </form>
@endsection
