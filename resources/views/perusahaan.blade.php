
@extends('layouts.sidebar')

@section('title', 'Data Perusahaan')

@section('content')
<header class="page-header">
    <h1>Data Perusahaan</h1>
    <a href="{{ route('Perusahaan.create') }}">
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
            <th>Nama Perusahaan</th>
            <th>Alamat</th>
            <th>No HP</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>

      @forelse($Perusahaan as $perusahaan)
        <tr>
          <td>{{ $loop->iteration }}</td>
          <td>{{ $perusahaan->perusahaan }}</td>
          <td>{{ $perusahaan->alamat }}</td>
          <td>{{ $perusahaan->no_hp }}</td>
          <td>
          <a href="{{ route('Perusahaan.edit', $perusahaan->perusahaan_id ?? $perusahaan->id) }}"><button class="btn-edit">Edit</button></a>
          <a href="{{ route('Perusahaan.delete.view', $perusahaan->perusahaan_id ?? $perusahaan->id) }}"><button class="btn-delete">delete</button></a>
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="5" class="text-center">No data found.</td>
        </tr>
      @endforelse

    </tbody>
</table>
@endsection
