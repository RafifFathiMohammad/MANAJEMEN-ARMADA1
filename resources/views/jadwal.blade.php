<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Data Penjadwalan</title>
</head>
<body>
  
</body>
</html>
        <!-- resources/views/welcome.blade.php -->
@extends('layouts.sidebar')

@section('title', 'Data Penjadwalan')

@section('content')
<header class="page-header">
    <h1>Data Penjadwalan</h1>
    <a href="{{ route('Jadwal.create') }}">
        <button class="btn-create">Tambah</button>
    </a>
    <div class="search-wrap">
        <input type="text" placeholder="Pencarian…">
        <button><i class="icon-search"></i></button>
    </div>
</header>

 <table class="data-table">
        <thead>
          <tr>
            <th>No</th>
            <th>No. Reference</th>
            <th>Dealer Tujuan</th>
            <th>Area Dealer</th>
            <th>Tanggal Penjadwalan</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>

              @forelse($penjadwal as $jadwal)
              <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $jadwal->id}}</td>
                <td>{{ $jadwal->Dealer->nama ?? '–' }}</td>
                <td>{{ $jadwal->Dealer->area ?? '–'  }}</td>
                <td>{{ $jadwal->tanggal }}</td>
                <td>
                  <a href="{{ route('Jadwal.edit', $jadwal->jadwal_id ?? $jadwal->id) }}"><button class="btn-edit">Edit</button></a>
                  <a href="{{ route('Jadwal.delete.view', $jadwal->jadwal_id ?? $jadwal->id) }}"><button class="btn-delete">delete</button></a>
                </td>
              </tr>
              @empty
              <tr>
                <td colspan="6" class="text-center">No data found.</td>
              </tr>
              @endforelse
          
        </tbody>
      </table>

@endsection