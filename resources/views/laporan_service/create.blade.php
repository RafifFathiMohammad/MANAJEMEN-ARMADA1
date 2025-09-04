{{-- resources/views/personel/create.blade.php --}}
@extends('layouts.insert')

@section('title','Tambah Laporan lokasi')

@section('content')
  <form class="insert-form" action="{{ route('laporan_service.store') }}" method="POST">
    @csrf
    <h2>Tambah Data Laporan Personel</h2>

    <div class="form-group">
      <label for="id_service">Pilih Service</label>
      <select name="id_service"  value="{{ old('id_service') }}" required>
        <option value="">//Pilih Service\\</option>
        @foreach ($Service as $service)
        <option value="{{ $service->id }}">{{ $service->tanggal }}-{{ $service->kendaraan->nama }}-{{ $service->plat_nomor }}-{{ $service->Sebelum_Perbaikan }}-{{ $service->Kerusakan }}-{{ $service->Sesudah_Perbaikan }}-{{ $service->tbb->tbb }}</option>
        @endforeach
      </select>
    </div>


    <button type="submit">Simpan</button>
    <a href="{{ route('laporan_service.index') }}">Batal</a>
  </form>
@endsection
