{{-- resources/views/personel/create.blade.php --}}
@extends('layouts.insert')

@section('title','Tambah Laporan kendaraan')

@section('content')
  <form class="insert-form" action="{{ route('laporan_kendaraan.store') }}" method="POST">
    @csrf
    <h2>Tambah Data Laporan Kendaraan</h2>

    <div class="form-group">
      <label for="id_kendaraan">Pilih Plat</label>
      <select name="id_kendaraan"  value="{{ old('id_kendaraan') }}" required>
        <option value="">//Pilih Plat\\</option>
        @foreach ($Kendaraan as $kendaraan)
        <option value="{{ $kendaraan->id }}">{{ $kendaraan->plat_nomor }}</option>
        @endforeach
      </select>
    </div>

    <div class="form-group">
      <label for="id_perusahaan">Pilih Perusahaan</label>
      <select name="id_perusahaan"  value="{{ old('id_perusahaan') }}" required>
        <option value="">//Pilih Perusahaan\\</option>
        @foreach ($Kendaraan as $perusahaan)
        <option value="{{ $perusahaan->id }}">{{ $perusahaan->perusahaan }}</option>
        @endforeach
      </select>
    </div>

      <div class="form-group">
      <label for="id_dealer">Pilih Nama Dealer</label>
      <select name="id_dealer"  value="{{ old('id_dealer') }}" required>
        <option value="">//Pilih Nama Dealer\\</option>
        @foreach ($Kendaraan as $dealer)
        <option value="{{ $dealer->id }}">{{ $dealer->nama }}</option>
        @endforeach
      </select>
    </div>

    <div class="form-group">
      <label for="id_jk">Pilih Kendaraan</label>
      <select name="id_jk"  value="{{ old('id_jk') }}" required>
        <option value="">//Pilih Kendaraan\\</option>
        @foreach ($Kendaraan as $jenis)
        <option value="{{ $jenis->id }}">{{ $jenis->jenis_kendaraan }}</option>
        @endforeach
      </select>
    </div>

    <div class="form-group">
      <label for="keluar_gudang">Keluar Gudang</label>
      <input type="date" id="keluar_gudang" name="keluar_gudang" value="{{ old('keluar_gudang') }}" required>
      @error('keluar_gudang') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
      <label for="sampai_dealer">Sampai Dealer</label>
      <input type="date" id="sampai_dealer" name="sampai_dealer" value="{{ old('sampai_dealer') }}" required>
      @error('sampai_dealer') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
      <label for="total_leadtime_per_hari	">Total Leadtime Per Hari</label>
      <input type="time" id="total_leadtime_per_hari	" name="total_leadtime_per_hari	" value="{{ old('total_leadtime_per_hari	') }}" required>
      @error('total_leadtime_per_hari	') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
      <label for="total_leadtime_per_jam">Total Leadtime Per Jam</label>
      <input type="time" id="total_leadtime_per_jam" name="total_leadtime_per_jam" value="{{ old('total_leadtime_per_jam') }}" required>
      @error('total_leadtime_per_jam') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
      <label for="hari">Hari (maksimal)</label>
      <input type="text" id="hari" name="hari" value="{{ old('hari') }}" required>
      @error('hari') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
      <label for="jam">jam (maksimal)</label>
      <input type="time" id="jam" name="jam" value="{{ old('jam') }}" required>
      @error('jam') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
      <label for="defect">Defect</label>
      <input type="integer" id="defect" name="defect" value="{{ old('defect') }}" required>
      @error('defect') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
      <label for="status_leadtime">Status Leadtime</label>
      <input type="text" id="status_leadtime" name="status_leadtime" value="{{ old('status_leadtime') }}" required>
      @error('status_leadtime') <div class="error">{{ $message }}</div> @enderror
    </div>
    
    <div class="form-group">
      <label for="status_defect">Status Defect</label>
      <input type="text" id="status_defect" name="status_defect" value="{{ old('status_defect') }}" required>
      @error('status_defect') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
      <label for="area_bagian_defect">Area Bagian Defect</label>
      <input type="text" id="area_bagian_defect" name="area_bagian_defect" value="{{ old('area_bagian_defect') }}" required>
      @error('area_bagian_defect') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
      <label for="penilaian">Penilaian</label>
      <input type="text" id="penilaian" name="penilaian" value="{{ old('penilaian') }}" required>
      @error('penilaian') <div class="error">{{ $message }}</div> @enderror
    </div>

    <button type="submit">Simpan</button>
    <a href="{{ route('laporan_kendaraan.index') }}">Batal</a>
  </form>
@endsection
