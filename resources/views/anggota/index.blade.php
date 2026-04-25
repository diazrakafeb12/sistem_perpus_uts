@extends('layouts.app')

@section('content')

<h3>Data Anggota</h3>

@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

@if(isRole('admin'))
    <a href="{{ route('anggota.create') }}" class="btn btn-primary mb-3">+ Tambah Anggota</a>
@endif

<table class="table table-bordered table-striped">
<thead class="table-dark">
<tr>
    <th>No</th>
    <th>Nama</th>
    <th>Alamat</th>
    <th>No HP</th>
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
    <td>{{ $d->alamat }}</td>
    <td>{{ $d->no_hp }}</td>
    @if(isRole('admin'))
    <td>
        <a href="{{ route('anggota.edit', $d->id) }}" class="btn btn-warning btn-sm">Edit</a>
        <form action="{{ route('anggota.destroy', $d->id) }}" method="POST" style="display:inline;">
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