{{-- resources/views/personel/create.blade.php --}}
@extends('layouts.insert')

@section('title','Tambah Service')

@section('content')
  <form class="insert-form" action="{{ route('Service.store') }}" method="POST">
    @csrf
    <h2>Data Service</h2>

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
      <label for="Sebelum_Perbaikan">Sebelum Perbaikan</label>
      <input type="text" id="Sebelum_Perbaikan" name="Sebelum_Perbaikan" value="{{ old('Sebelum_Perbaikan') }}" required>
      @error('Sebelum_Perbaikan') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
      <label for="Kerusakan">Kerusakan</label>
      <input type="text" id="Kerusakan" name="Kerusakan" value="{{ old('Kerusakan') }}" required>
      @error('Kerusakan') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
      <label for="Sesudah_Perbaikan">Sesudah Perbaikan</label>
      <input type="text" id="Sesudah_Perbaikan" name="Sesudah_Perbaikan" value="{{ old('Sesudah_Perbaikan') }}" required>
      @error('Sesudah_Perbaikan') <div class="error">{{ $message }}</div> @enderror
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
