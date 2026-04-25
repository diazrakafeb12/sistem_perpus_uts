@extends('layouts.app')

@section('content')

<h3>Edit Buku</h3>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('books.update', $book->id) }}" method="POST" enctype="multipart/form-data">
@csrf @method('PUT')

<div class="mb-3">
    <label>Judul</label>
    <input type="text" name="title" class="form-control"
           value="{{ old('title', $book->title) }}">
</div>

<div class="mb-3">
    <label>Penulis</label>
    <input type="text" name="author" class="form-control"
           value="{{ old('author', $book->author) }}">
</div>

<div class="mb-3">
    <label>Penerbit</label>
    <input type="text" name="publisher" class="form-control"
           value="{{ old('publisher', $book->publisher) }}">
</div>

<div class="mb-3">
    <label>Tahun</label>
    <input type="number" name="year" class="form-control"
           value="{{ old('year', $book->year) }}">
</div>

<div class="mb-3">
    <label>Kategori</label>
    <select name="category_id" class="form-control">
        <option value="">-- Pilih Kategori --</option>
        @foreach($categories as $c)
        <option value="{{ $c->id }}"
            {{ old('category_id', $book->category_id) == $c->id ? 'selected' : '' }}>
            {{ $c->name }}
        </option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label>Rak</label>
    <select name="rack_id" class="form-control">
        <option value="">-- Pilih Rak --</option>
        @foreach($racks as $r)
        <option value="{{ $r->id }}"
            {{ old('rack_id', $book->rack_id) == $r->id ? 'selected' : '' }}>
            {{ $r->name }}
        </option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label>Cover Buku <small class="text-muted">(JPG only, 50KB - 200KB)</small></label>
    @if($book->photo)
        <div class="mb-2">
            <img src="{{ asset('storage/books/' . $book->photo) }}"
                 width="80" height="80" style="object-fit: cover;">
            <small class="text-muted d-block">Cover saat ini</small>
        </div>
    @endif
    <input type="file" name="photo" class="form-control">
    <small class="text-muted">Kosongkan jika tidak ingin mengubah cover</small>
</div>

<a href="{{ route('books.index') }}" class="btn btn-secondary">Batal</a>
<button type="submit" class="btn btn-warning">Update</button>

</form>

@endsection