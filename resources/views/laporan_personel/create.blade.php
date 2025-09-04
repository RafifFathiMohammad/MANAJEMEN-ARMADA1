{{-- resources/views/personel/create.blade.php --}}
@extends('layouts.insert')

@section('title','Tambah Laporan Personel')

@section('content')
  <form class="insert-form" action="{{ route('laporan_personel.store') }}" method="POST">
    @csrf
    <h2>Tambah Data Laporan Personel</h2>

    <div class="form-group">
      <label for="id_s">Pilih plat</label>
      <select name="id_s"  value="{{ old('id_s') }}" required>
        <option value="">//Pilih Armada\\</option>
        @foreach ($Antrian as $antrian)
        <option value="{{ $antrian->id }}">{{ $antrian->kendaraan->plat_nomor }}</option>
        @endforeach
      </select>
    </div>

    <div class="form-group">
      <label for="total_unit_diangkut">Total Unit Di Angkut</label>
      <input type="text" id="total_unit_diangkut" name="total_unit_diangkut" value="{{ old('total_unit_diangkut') }}" required>
      @error('total_unit_diangkut') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
      <label for="jumlah_defect">Jumlah Defect</label>
      <input type="text" id="jumlah_defect" name="jumlah_defect" value="{{ old('jumlah_defect') }}" required>
      @error('jumlah_defect') <div class="error">{{ $message }}</div> @enderror
    </div>

    <button type="submit">Simpan</button>
    <a href="{{ route('laporan_personel.index') }}">Batal</a>
  </form>
@endsection
