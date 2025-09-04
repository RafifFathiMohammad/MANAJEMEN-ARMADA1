
        <!-- resources/views/welcome.blade.php -->
@extends('layouts.sidebar')

@section('title', 'Scan')

@section('content')


    <div class="news-cards">

    <div class="news-card">
      <div class="news-content">
        <img src="{{ asset('icon/User.png') }}" alt="User">
      </div>
      
      <div class="news-content">
        <p>Absen Datang</p>
      
      <a href="{{ route('laporan_kendaraan.create') }}">
        <button class="btn-create">Scan</button>
      </a>
      </div>
    </div>


    <div class="news-card">
      <div class="news-content">
        <img src="{{ asset('icon/box.png') }}" alt="box">
      </div>
      
      <div class="news-content">
        <p>Muatan</p>

      <a href="{{ route('laporan_kendaraan.create') }}">
        <button class="btn-create">Scan</button>
      </a>
      </div>
    </div>

    <div class="news-card">
      <div class="news-content">
        <img src="{{ asset('icon/truck.png') }}" alt="truck">
      </div>
      
      <div class="news-content">
        <p>Berangkat / Selesai Muatan</p>

      <a href="{{ route('laporan_kendaraan.create') }}">
        <button class="btn-create">Scan</button>
      </a>
      </div>
    </div>

    <div class="news-card">
      <div class="news-content">
        <img src="{{ asset('icon/gas.png') }}" alt="gas">
      </div>
      
      <div class="news-content">
        <p>Isi Bahan Bakar</p>

      <a href="{{ route('laporan_kendaraan.create') }}">
        <button class="btn-create">Scan</button>
      </a>
      </div>
    </div>


    <div class="news-card">
      <div class="news-content">
        <img src="{{ asset('icon/selesai.png') }}" alt="selesai">
      </div>
      
      <div class="news-content">
        <p>Selesai</p>

      <a href="{{ route('laporan_kendaraan.create') }}">
        <button class="btn-create">Scan</button>
      </a>
      </div>
    </div>

  </div>


@endsection
