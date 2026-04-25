@extends('layouts.app')

@section('content')

<h3>Data Petugas</h3>

@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

@if(isRole('admin'))
    <a href="{{ route('petugas.create') }}" class="btn btn-primary mb-3">+ Tambah Petugas</a>
@endif

<table class="table table-bordered table-striped">
<thead class="table-dark">
<tr>
    <th>No</th>
    <th>Nama</th>
    <th>Email</th>
    @if(isRole('admin'))
    <th>Aksi</th>
    @endif
</tr>
</thead>
<tbody>
@foreach($data as $i => $d)
<tr>
    <td>{{ $i + 1 }}</td>
    <td>{{ $d->nama }}</td>
    <td>{{ $d->email }}</td>
    @if(isRole('admin'))
    <td>
        <a href="{{ route('petugas.edit', $d->id) }}" class="btn btn-warning btn-sm">Edit</a>
        <form action="{{ route('petugas.destroy', $d->id) }}" method="POST" style="display:inline;">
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