@extends('layouts.app')

@section('content')

@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<h3>Dashboard</h3>
<p>Selamat datang, <strong>{{ auth()->user()->name }}</strong>!</p>
<p>Role: <span class="badge bg-primary">{{ auth()->user()->role }}</span></p>

<hr>

@if(isRole('admin') || isRole('pimpinan'))
    <a href="{{ route('books.index') }}" class="btn btn-secondary">Lihat Buku</a>
@endif

@if(isRole('admin'))
    <a href="{{ route('books.create') }}" class="btn btn-success">+ Tambah Buku</a>
@endif

@if(isRole('anggota'))
    <div class="alert alert-info mt-3">
        Anda login sebagai Anggota. Silakan pinjam buku melalui petugas.
    </div>
@endif

@endsection