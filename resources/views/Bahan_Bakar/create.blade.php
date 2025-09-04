{{-- resources/views/personel/create.blade.php --}}
@extends('layouts.insert')

@section('title','Tambah Bahan_Bakar')

@section('content')
  <form class="insert-form" action="{{ route('Bahan_Bakar.store') }}" method="POST">
    @csrf
    <h2>Data Bahan Bakar</h2>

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
      <label for="bbsebelum">Bahan Bakar Sebelum</label>
      <input type="text" id="bbsebelum" name="bbsebelum" value="{{ old('bbsebelum') }}" required>
      @error('bbsebelum') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
      <label for="pengisian">Pengisian</label>
      <input type="text" id="pengisian" name="pengisian" value="{{ old('pengisian') }}" required>
      @error('pengisian') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
      <label for="bbsesudah">Bahan Bakar Sesudah</label>
      <input type="text" id="bbsesudah" name="bbsesudah" value="{{ old('bbsesudah') }}" required>
      @error('bbsesudah') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
      <label for="id_tbb">Pilih Tipe Bahan Baka</label>
      <select name="id_tbb"  value="{{ old('id_tbb') }}" required>
        <option value="">//Pilih Tipe Bahan Baka\\</option>
        @foreach ($TBB as $tbb)
        <option value="{{ $tbb->id }}">{{ $tbb->tbb }} </option>
        @endforeach
      </select>
    </div>

    <div class="form-group">
      <label for="tanggal">Tanggal</label>
      <input type="date" id="tanggal" name="tanggal" value="{{ old('tanggal') }}" required>
      @error('tanggal') <div class="error">{{ $message }}</div> @enderror
    </div>

    <button type="submit">Simpan</button>
    <a href="{{ route('Service.index') }}">Batal</a>
  </form>
@endsection
