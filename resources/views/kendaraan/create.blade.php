@extends('layouts.insert')

@section('title', 'Tambah Kendaraan')

@section('content')
<form class="insert-form" action="{{ route('kendaraan.store') }}" method="POST">
    @csrf
    <h2>Tambah Data Kendaraan</h2>

    <div class="form-group">
      <label for="id_p">Pilih Perusahaan</label>
      <select name="id_p"  value="{{ old('id_p') }}" required>
        <option value="">//Pilih Perusahaan\\</option>
        @foreach ($perusahaans as $perusahaan)
        <option value="{{ $perusahaan->id }}">{{ $perusahaan->perusahaan }}</option>
        @endforeach
      </select>
    </div>

    <div class="form-group">
        <label for="plat_nomor">Plat Nomor</label>
        <input type="text" id="plat_nomor" name="plat_nomor" value="{{ old('plat_nomor') }}" required>
        @error('plat_nomor') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
        <label for="nama">Nama/Merek/Armada</label>
        <input type="text" id="nama" name="nama" value="{{ old('nama') }}" required>
        @error('nama') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
        <label for="jenis">Jenis</label>
        <input type="text" id="jenis" name="jenis" value="{{ old('jenis') }}" required>
        @error('jenis') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
        <label for="ramp">RAMP</label>
        <input type="text" id="ramp" name="ramp" value="{{ old('ramp') }}" required>
        @error('ramp') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
        <label for="kapasitas">Kapasitas (UNIT)</label>
        <input type="number" id="kapasitas" name="kapasitas" value="{{ old('kapasitas') }}" required>
        @error('kapasitas') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
        <label for="dimensi_truck">Dimensi Truck</label>
        <input type="text" id="dimensi_truck" name="dimensi_truck" value="{{ old('dimensi_truck') }}" required>
        @error('dimensi_truck') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
        <label for="status_ODOL">Status ODOL</label>
        <input type="text" id="status_ODOL" name="status_ODOL" value="{{ old('status_ODOL') }}" required>
        @error('status_ODOL') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
        <label for="tahun_produksi">Tahun Produksi</label>
        <input type="number" id="tahun_produksi" name="tahun_produksi" value="{{ old('tahun_produksi') }}" required>
        @error('tahun_produksi') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
        <label for="keterangan">Keterangan</label>
        <input type="text" id="keterangan" name="keterangan" value="{{ old('keterangan') }}" required>
        @error('keterangan') <div class="error">{{ $message }}</div> @enderror
    </div>

    <button type="submit">Simpan</button>
    <a href="{{ route('kendaraan.index') }}">Batal</a>
</form>
@endsection
