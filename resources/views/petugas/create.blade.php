@extends('layouts.app')

@section('content')

<h3>Tambah Petugas</h3>

<form action="{{ route('petugas.store') }}" method="POST">
@csrf

<div class="mb-3">
    <label>Nama</label>
    <input type="text" name="nama" class="form-control">
</div>

<div class="mb-3">
    <label>Email</label>
    <input type="text" name="email" class="form-control">
</div>

<div class="mb-3">
    <label>Password</label>
    <input type="password" name="password" placeholder="Password">
<input type="password" name="password_confirmation" placeholder="Konfirmasi Password">
</div>

<button class="btn btn-success">Simpan</button>

</form>

@endsection