{{-- resources/views/personel/create.blade.php --}}
@extends('layouts.insert')

@section('title','Tambah Laporan lokasi')

@section('content')
  <form class="insert-form" action="{{ route('laporan_bahan_bakar.store') }}" method="POST">
    @csrf
    <h2>Tambah Data Laporan Personel</h2>

    <div class="form-group">
      <label for="id_bahan_bakar">Pilih Bahan Bakar</label>
      <select name="id_bahan_bakar"  value="{{ old('id_bahan_bakar') }}" required>
        <option value="">//Pilih Bahan Bakar\\</option>
        @foreach ($Bahan_Bakar as $bahan_bakar)
        <option value="{{ $bahan_bakar->id }}">{{ $bahan_bakar->tanggal }}-{{ $bahan_bakar->kendaraan->perusahaan->perusahaan }}-{{ $bahan_bakar->bbsebelum }}-{{ $bahan_bakar->pengisian }}-{{ $bahan_bakar->bbsesudah }}-{{ $bahan_bakar->tbb->tbb }}</option>
        @endforeach
      </select>
    </div>


    <button type="submit">Simpan</button>
    <a href="{{ route('laporan_bahan_bakar.index') }}">Batal</a>
  </form>
@endsection
