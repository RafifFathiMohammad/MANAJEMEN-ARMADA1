@extends('layouts.insert')

@section('title','Tambah Kesiapan')

@section('content')
  <form class="insert-form" action="{{ route('Kesiapan.store') }}" method="POST">
    @csrf
    <h2>Data Kesiapan</h2>

    <div class="form-group">
      <label for="id_k">Pilih plat</label>
      <select name="id_k"  value="{{ old('id_k') }}" required>
        <option value="">//Pilih plat\\</option>
        @foreach ($kendaraan as $kendara)
        <option value="{{ $kendara->id }}">{{ $kendara->plat_nomor }}</option>
        @endforeach
      </select>
    </div>

    <div class="form-group">
      <label for="id_jk">Pilih Jenis Kendaraan</label>
      <select name="id_jk"  value="{{ old('id_jk') }}" required>
        <option value="">//Pilih Jenis Kendaraan\\</option>
        @foreach ($Jenis as $nis)
        <option value="{{ $nis->id }}">{{ $nis->jenis_kendaraan }}</option>
        @endforeach
      </select>
    </div>

    <button type="submit">Simpan</button>
    <a href="{{ route('Kesiapan.index') }}">Batal</a>
  </form>
@endsection
