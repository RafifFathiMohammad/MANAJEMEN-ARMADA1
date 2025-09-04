
        <!-- resources/views/welcome.blade.php -->
@extends('layouts.sidebar')

@section('title', 'Data Dealer')

@section('content')
<header class="page-header">
    <h1>Data Dealer</h1>
    <a href="{{ route('Dealer.create') }}">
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
            <th>Dealer</th>
            <th>Area Dealer</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>

            @forelse($Dealer as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->nama }}</td>
                <td>{{ $item->area }}</td>
                <td>
                    <a href="{{ route('Dealer.edit', $item->item_id ?? $item->id) }}"><button class="btn-edit">Edit</button></a>
                    <a href="{{ route('Dealer.delete.view', $item->item_id ?? $item->id) }}"><button class="btn-delete">delete</button></a>
                </td>
            </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center">No data found.</td>
                </tr>
            @endforelse

        </tbody>
      </table>

@endsection