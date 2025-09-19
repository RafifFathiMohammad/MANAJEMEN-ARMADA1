{{-- resources/views/personel/create.blade.php --}}
@extends('layouts.insert')

@section('title','Tambah Laporan Personel')

@section('content')
  <form class="insert-form" action="{{ route('laporan_personel.store') }}" method="POST">
    @csrf
    <h2>Tambah Data Laporan Personel</h2>

    <div class="form-group">
      <label for="id_p">Pilih Nama</label>
      <select name="id_p"  value="{{ old('id_p') }}" required>
        <option value="">//Pilih Nama\\</option>
        @foreach ($Personel as $personel)
        <option value="{{ $personel->id }}">{{ $personel->nama }}</option>
        @endforeach
      </select>
    </div>

    <div class="form-group">
      <label for="id_k">Pilih Plat Nomor</label>
      <select name="id_k"  value="{{ old('id_k') }}" required>
        <option value="">//Pilih Plat Nomor\\</option>
        @foreach ($Kendaraan as $kendaraan)
        <option value="{{ $kendaraan->id }}">{{ $kendaraan->plat_nomor }}</option>
        @endforeach
      </select>
    </div>

    <div class="form-group">
      <label for="id_j">Pilih Jenis Kendaraan</label>
      <select name="id_j"  value="{{ old('id_j') }}" required>
        <option value="">//Pilih Jenis Kendaraan\\</option>
        @foreach ($Jenis as $jenis)
        <option value="{{ $jenis->id }}">{{ $jenis->jenis_kendaraan }}</option>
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
