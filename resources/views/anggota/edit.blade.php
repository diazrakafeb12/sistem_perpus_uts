@extends('layouts.app')

@section('content')

<h3>Edit Anggota</h3>

<form action="{{ route('anggota.update',$data->id) }}" method="POST">
@csrf
@method('PUT')

<div class="mb-3">
    <label>Nama</label>
    <input type="text" name="nama" value="{{ $data->nama }}" class="form-control">
</div>

<div class="mb-3">
    <label>Alamat</label>
    <input type="text" name="alamat" value="{{ $data->alamat }}" class="form-control">
</div>

<div class="mb-3">
    <label>No HP</label>
    <input type="text" name="no_hp" value="{{ $data->no_hp }}" class="form-control">
</div>

<button class="btn btn-primary">Update</button>

</form>

@endsection