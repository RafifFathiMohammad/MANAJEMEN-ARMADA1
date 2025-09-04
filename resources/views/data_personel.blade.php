
        <!-- resources/views/welcome.blade.php -->
@extends('layouts.sidebar')

@section('title', 'Data Personel')

@section('content')
<header class="page-header">
    <h1>Data Personel</h1>
    <a href="{{ route('personel.create') }}">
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
        <th>Nama</th>
        <th>Perusahaan</th>
        <th>Posisi</th>
        <th>Dealer</th>
        <th>Email</th>
        <th>Aksi</th>
      </tr>
    </thead>
  <tbody>
  @forelse($Personel as $person)
  <tr>
    <td>{{ $loop->iteration }}</td>
    <td>{{ $person->nama }}</td>
    <td>{{ $person->perusahaan->perusahaan ?? '–' }}</td>
    <td>{{ $person->posisi }}</td>
    <td>{{ $person->dealer }}</td>
    <td>{{ $person->email }}</td>
    <td>
      <a href="{{ route('personel.edit', $person->person_id ?? $person->id) }}"><button class="btn-edit">Edit</button></a>
      <a href="{{ route('personel.delete.view', $person->person_id ?? $person->id) }}"><button class="btn-delete">delete</button></a>
    </td>
  </tr>
  @empty
  <tr>
    <td colspan="8" class="text-center">No data found.</td>
  </tr>
  @endforelse
  </tbody>
</table>

@endsection
