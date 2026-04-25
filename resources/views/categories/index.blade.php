@extends('layouts.app')

@section('content')

<h3>Data Kategori</h3>

@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

@if(isRole('admin'))
    <a href="{{ route('categories.create') }}" class="btn btn-primary mb-3">+ Tambah Kategori</a>
@endif

<table class="table table-bordered table-striped">
<thead class="table-dark">
<tr>
    <th>No</th>
    <th>Nama Kategori</th>
    @if(isRole('admin'))
    <th>Aksi</th>
    @endif
</tr>
</thead>
<tbody>
@foreach($categories as $i => $c)
<tr>
    <td>{{ $i + 1 }}</td>
    <td>{{ $c->name }}</td>
    @if(isRole('admin'))
    <td>
        <a href="{{ route('categories.edit', $c->id) }}" class="btn btn-warning btn-sm">Edit</a>
        <form action="{{ route('categories.destroy', $c->id) }}" method="POST" style="display:inline;">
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