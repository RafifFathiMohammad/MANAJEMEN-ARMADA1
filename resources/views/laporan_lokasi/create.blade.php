{{-- resources/views/personel/create.blade.php --}}
@extends('layouts.insert')

@section('title','Tambah Laporan lokasi')

@section('content')
  <form class="insert-form" action="{{ route('laporan_lokasi.store') }}" method="POST">
    @csrf
    <h2>Tambah Data Laporan Personel</h2>

    <div class="form-group">
      <label for="id_lokasi">Pilih Alamat</label>
      <select name="id_lokasi"  value="{{ old('id_lokasi') }}" required>
        <option value="">//Pilih Alamat\\</option>
        @foreach ($Lokasi as $lokasi)
        <option value="{{ $lokasi->id }}">{{ $lokasi->alamat }}</option>
        @endforeach
      </select>
    </div>

    <div class="form-group">
      <label for="id_personel">Pilih Perusahaan</label>
      <select name="id_personel"  value="{{ old('id_personel') }}" required>
        <option value="">//Pilih Perusahaan\\</option>
        @foreach ($Perusahaan as $perusahaan)
        <option value="{{ $perusahaan->id }}">{{ $perusahaan->perusahaan }}</option>
        @endforeach
      </select>
    </div>

    <div class="form-group">
      <label for="kode_area">Kode Area</label>
      <input type="text" id="kode_area" name="kode_area" value="{{ old('kode_area') }}" required>
      @error('kode_area') <div class="error">{{ $message }}</div> @enderror
    </div>

    <button type="submit">Simpan</button>
    <a href="{{ route('laporan_lokasi.index') }}">Batal</a>
  </form>
@endsection
