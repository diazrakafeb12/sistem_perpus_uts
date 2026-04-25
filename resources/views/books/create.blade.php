@extends('layouts.app')

@section('content')

<h3>Tambah Buku</h3>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('books.store') }}" method="POST" enctype="multipart/form-data" id="formBuku">
@csrf

<div class="mb-3">
    <label>Judul</label>
    <input type="text" name="title" id="title"
           class="form-control" value="{{ old('title') }}">
    <small id="error-title" class="text-danger"></small>
</div>

<div class="mb-3">
    <label>Penulis</label>
    <input type="text" name="author" id="author"
           class="form-control" value="{{ old('author') }}">
    <small id="error-author" class="text-danger"></small>
</div>

<div class="mb-3">
    <label>Penerbit</label>
    <input type="text" name="publisher" id="publisher"
           class="form-control" value="{{ old('publisher') }}">
    <small id="error-publisher" class="text-danger"></small>
</div>

<div class="mb-3">
    <label>Tahun</label>
    <input type="number" name="year" id="year"
           class="form-control" value="{{ old('year') }}">
    <small id="error-year" class="text-danger"></small>
</div>

<div class="mb-3">
    <label>Kategori</label>
    <select name="category_id" id="category_id" class="form-control">
        <option value="">-- Pilih Kategori --</option>
        @foreach($categories as $c)
        <option value="{{ $c->id }}" {{ old('category_id') == $c->id ? 'selected' : '' }}>
            {{ $c->name }}
        </option>
        @endforeach
    </select>
    <small id="error-category" class="text-danger"></small>
</div>

<div class="mb-3">
    <label>Rak</label>
    <select name="rack_id" id="rack_id" class="form-control">
        <option value="">-- Pilih Rak --</option>
        @foreach($racks as $r)
        <option value="{{ $r->id }}" {{ old('rack_id') == $r->id ? 'selected' : '' }}>
            {{ $r->name }}
        </option>
        @endforeach
    </select>
    <small id="error-rack" class="text-danger"></small>
</div>

<div class="mb-3">
    <label>Cover Buku <small class="text-muted">(JPG only, 50KB - 200KB)</small></label>
    <input type="file" name="photo" id="photo" class="form-control">
    <small id="error-photo" class="text-danger"></small>
</div>

<button type="submit" id="btnSimpan" class="btn btn-primary">Simpan</button>

</form>

<script>
// ==============================
// Fungsi cek semua input valid
// ==============================
function checkAllValid() {
    const errors = document.querySelectorAll('small.text-danger');
    const inputs = ['title', 'author', 'publisher', 'year', 'category_id', 'rack_id', 'photo'];
    
    // Cek ada error yang tampil
    let adaError = false;
    errors.forEach(el => {
        if (el.innerText !== '') adaError = true;
    });

    // Cek ada input yang kosong
    let adaKosong = false;
    inputs.forEach(id => {
        const el = document.getElementById(id);
        if (!el.value) adaKosong = true;
    });

    const btn = document.getElementById('btnSimpan');
    if (adaError || adaKosong) {
        // Disable tombol - warna merah
        btn.disabled = true;
        btn.classList.remove('btn-primary');
        btn.classList.add('btn-danger');
    } else {
        // Enable tombol - warna biru
        btn.disabled = false;
        btn.classList.remove('btn-danger');
        btn.classList.add('btn-primary');
    }
}

// ==============================
// Validasi Judul (5-100 huruf)
// ==============================
document.getElementById('title').addEventListener('input', function() {
    const val = this.value;
    const error = document.getElementById('error-title');
    if (val.length < 5 || val.length > 100) {
        error.innerText = 'Silahkan masukan 5 s.d 100 huruf untuk input Judul Buku';
    } else {
        error.innerText = '';
    }
    checkAllValid();
});

// ==============================
// Validasi Penulis (3-30 huruf)
// ==============================
document.getElementById('author').addEventListener('input', function() {
    const val = this.value;
    const error = document.getElementById('error-author');
    if (val.length < 3 || val.length > 30) {
        error.innerText = 'Silahkan masukan 3 s.d 30 huruf untuk input Penulis';
    } else {
        error.innerText = '';
    }
    checkAllValid();
});

// ==============================
// Validasi Penerbit (3-30 huruf)
// ==============================
document.getElementById('publisher').addEventListener('input', function() {
    const val = this.value;
    const error = document.getElementById('error-publisher');
    if (val.length < 3 || val.length > 30) {
        error.innerText = 'Silahkan masukan 3 s.d 30 huruf untuk input Penerbit';
    } else {
        error.innerText = '';
    }
    checkAllValid();
});

// ==============================
// Validasi Tahun (2020 - sekarang)
// ==============================
document.getElementById('year').addEventListener('input', function() {
    const val = parseInt(this.value);
    const now = new Date().getFullYear();
    const error = document.getElementById('error-year');
    if (!val || val < 2020 || val > now) {
        error.innerText = 'Silahkan masukan tahun antara 2020 s.d ' + now;
    } else {
        error.innerText = '';
    }
    checkAllValid();
});

// ==============================
// Validasi Kategori
// ==============================
document.getElementById('category_id').addEventListener('change', function() {
    const error = document.getElementById('error-category');
    if (!this.value) {
        error.innerText = 'Silahkan pilih Kategori';
    } else {
        error.innerText = '';
    }
    checkAllValid();
});

// ==============================
// Validasi Rak
// ==============================
document.getElementById('rack_id').addEventListener('change', function() {
    const error = document.getElementById('error-rack');
    if (!this.value) {
        error.innerText = 'Silahkan pilih Rak';
    } else {
        error.innerText = '';
    }
    checkAllValid();
});

// ==============================
// Validasi Cover (JPG, 50-200KB)
// ==============================
document.getElementById('photo').addEventListener('change', function() {
    const file = this.files[0];
    const error = document.getElementById('error-photo');
    if (!file) {
        error.innerText = 'Silahkan pilih file Cover Buku';
    } else if (!['image/jpeg', 'image/jpg'].includes(file.type)) {
        error.innerText = 'Cover Buku harus berformat JPG';
    } else if (file.size < 50 * 1024) {
        error.innerText = 'Ukuran Cover Buku minimal 50KB';
    } else if (file.size > 200 * 1024) {
        error.innerText = 'Ukuran Cover Buku maksimal 200KB';
    } else {
        error.innerText = '';
    }
    checkAllValid();
});
</script>

@endsection