@extends('layouts.app')

@section('content')

<h3>Tambah Anggota</h3>

<div class="card">
<div class="card-body">

<form action="{{ route('anggota.store') }}" method="POST">
@csrf

<div class="mb-3">
    <label class="form-label">Nama</label>
    <input type="text" name="nama" class="form-control" placeholder="Masukkan nama">
</div>

<div class="mb-3">
    <label class="form-label">Alamat</label>
    <input type="text" name="alamat" class="form-control" placeholder="Masukkan alamat">
</div>

<div class="mb-3">
    <label class="form-label">No HP</label>
    <input type="text" name="no_hp" class="form-control" placeholder="Masukkan nomor HP">
</div>

<button class="btn btn-success">Simpan</button>
<a href="{{ route('anggota.index') }}" class="btn btn-secondary">Kembali</a>

</form>

</div>
</div>

@endsection