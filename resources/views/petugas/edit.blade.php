@extends('layouts.app')

@section('content')

<h3>Edit Petugas</h3>

<form action="{{ route('petugas.update', $petugas->id) }}" method="POST">
    @csrf
    @method('PUT')

    <input type="text" 
           name="nama" 
           value="{{ old('nama', $petugas->nama) }}">

    <input type="email" 
           name="email" 
           value="{{ old('email', $petugas->email) }}">  {{-- ini yang kosong --}}

    <input type="password" 
           name="password" 
           placeholder="Kosongkan jika tidak diubah">

    <input type="password" 
           name="password_confirmation" 
           placeholder="Konfirmasi password baru">

    <button type="submit">Update</button>
</form>

@endsection