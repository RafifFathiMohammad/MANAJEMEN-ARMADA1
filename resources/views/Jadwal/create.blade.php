@extends('layouts.insert')

@section('title','Dealer Tujuan')

@section('content')
  <form class="insert-form" action="{{ route('Jadwal.store') }}" method="POST">
    @csrf
    <h2>Data Dealer Akhir</h2>

    <div class="form-group">
      <label for="id_j">Pilih Dealer</label>
      <select name="id_j"  value="{{ old('id_j') }}" required>
        <option value="">//Pilih Dealer\\</option>
        @foreach ($Dealer as $dealer)
        <option value="{{ $dealer->id }}">{{ $dealer->nama }}</option>
        @endforeach
      </select>
    </div>

    <div class="form-group">
      <label for="tanggal">Tanggal</label>
      <input type="date" id="tanggal" name="tanggal" value="{{ old('tanggal') }}" required>
      @error('tanggal') <div class="error">{{ $message }}</div> @enderror
    </div>

    <button type="submit">Simpan</button>
    <a href="{{ route('Jadwal.index') }}">Batal</a>
  </form>
@endsection