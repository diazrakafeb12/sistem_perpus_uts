@extends('layouts.app')

@section('content')

<h3>Data Buku</h3>

@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

{{-- Tombol Tambah hanya untuk admin --}}
@if(isRole('admin'))
    <a href="{{ route('books.create') }}" class="btn btn-primary mb-3">+ Tambah Buku</a>
@endif

<table class="table table-bordered table-striped">
<thead class="table-dark">
<tr>
    <th>Foto</th>
    <th>Judul</th>
    <th>Penulis</th>
    <th>Penerbit</th>
    <th>Tahun</th>
    <th>Kategori</th>
    <th>Rak</th>
    @if(isRole('admin'))
    <th>Aksi</th>
    @endif
</tr>
</thead>
<tbody>
@foreach($books as $b)
<tr>
    <td>
        @if($b->photo)
            <img src="{{ asset('storage/books/' . $b->photo) }}"
                 width="80" height="80" style="object-fit: cover;">
        @else
            <span>No Photo</span>
        @endif
    </td>
    <td>{{ $b->title }}</td>
    <td>{{ $b->author ?? '-' }}</td>
    <td>{{ $b->publisher ?? '-' }}</td>
    <td>{{ $b->year ?? '-' }}</td>
    <td>{{ $b->category->name }}</td>
    <td>{{ $b->rack->name }}</td>
    @if(isRole('admin'))
    <td>
        <a href="{{ route('books.edit',$b->id) }}" class="btn btn-warning btn-sm">Edit</a>
        <form action="{{ route('books.destroy',$b->id) }}" method="POST" style="display:inline;">
            @csrf @method('DELETE')
            <button class="btn btn-danger btn-sm"
                    onclick="return confirm('Yakin hapus?')">Hapus</button>
        </form>
    </td>
    @endif
</tr>
@endforeach
</tbody>
</table>

@endsection