@extends('layouts.insert')

@section('title','Tambah Antrian')

@section('content')
  <form class="insert-form" action="{{ route('Antrian.store') }}" method="POST">
    @csrf
    <h2>Data Antrian</h2>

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

    <div class="form-group">
      <label for="jma">Jadwal Masuk Antrian</label>
      <input type="datetime-local" id="jma" name="jma" value="{{ old('jma') }}" required>
      @error('jma') <div class="error">{{ $message }}</div> @enderror
    </div>

    <button type="submit">Simpan</button>
    <a href="{{ route('Antrian.index') }}">Batal</a>
  </form>
@endsection
