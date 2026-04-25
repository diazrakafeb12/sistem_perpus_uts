@extends('layouts.app')

@section('content')

<h3>Data Rak</h3>

@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

@if(isRole('admin'))
    <a href="{{ route('racks.create') }}" class="btn btn-primary mb-3">+ Tambah Rak</a>
@endif

<table class="table table-bordered table-striped">
<thead class="table-dark">
<tr>
    <th>No</th>
    <th>Nama Rak</th>
    @if(isRole('admin'))
    <th>Aksi</th>
    @endif
</tr>
</thead>
<tbody>
@foreach($racks as $i => $r)
<tr>
    <td>{{ $i + 1 }}</td>
    <td>{{ $r->name }}</td>
    @if(isRole('admin'))
    <td>
        <a href="{{ route('racks.edit', $r->id) }}" class="btn btn-warning btn-sm">Edit</a>
        <form action="{{ route('racks.destroy', $r->id) }}" method="POST" style="display:inline;">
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