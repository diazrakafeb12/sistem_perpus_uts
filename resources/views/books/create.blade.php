@extends('layouts.app')

@section('content')

<div class="container-fluid px-4 py-4">

    {{-- Header --}}
    <div class="mb-4">
        <h3 class="fw-bold mb-1" style="color: #0d1b2a;">
            <i class="bi bi-book-fill me-2" style="color: #1a3a5c;"></i>Tambah Buku
        </h3>
        <p class="text-muted mb-0" style="font-size: 0.875rem;">
            Tambahkan data buku baru ke koleksi perpustakaan
        </p>
    </div>

    {{-- Error Summary --}}
    @if ($errors->any())
        <div class="alert border-0 shadow-sm mb-4"
             style="background-color: #fff0f0; color: #c0392b;
                    border-left: 4px solid #c0392b !important; border-radius: 8px;">
            <div class="fw-semibold mb-1"><i class="bi bi-exclamation-circle me-2"></i>Terdapat kesalahan input:</div>
            <ul class="mb-0 ps-3" style="font-size: 0.875rem;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form Card --}}
    <div class="card border-0 shadow-sm" style="border-radius: 12px; overflow: hidden; max-width: 780px;">

        {{-- Card Header --}}
        <div class="card-header border-0 py-3 px-4"
             style="background: linear-gradient(135deg, #0d1b2a 0%, #1a3a5c 100%);">
            <div class="d-flex align-items-center">
                <i class="bi bi-pencil-square text-white me-2"></i>
                <span class="text-white fw-semibold">Form Data Buku</span>
            </div>
        </div>

        {{-- Form Body --}}
        <div class="card-body p-4">
            <form action="{{ route('books.store') }}" method="POST"
                  enctype="multipart/form-data" id="formBuku">
                @csrf

                <div class="row g-3">

                    {{-- Judul --}}
                    <div class="col-12">
                        <label class="form-label fw-semibold" style="color: #0d1b2a; font-size: 0.875rem;">
                            <i class="bi bi-journal-text me-1" style="color: #1a6faa;"></i>Judul Buku
                        </label>
                        <input type="text" name="title" id="title"
                               class="form-control"
                               placeholder="Masukkan judul buku"
                               value="{{ old('title') }}"
                               style="border-radius: 8px; border: 1.5px solid #d0dce8;
                                      font-size: 0.9rem; padding: 10px 14px;">
                        <small id="error-title" class="text-danger"></small>
                    </div>

                    {{-- Penulis --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold" style="color: #0d1b2a; font-size: 0.875rem;">
                            <i class="bi bi-person me-1" style="color: #1a6faa;"></i>Penulis
                        </label>
                        <input type="text" name="author" id="author"
                               class="form-control"
                               placeholder="Masukkan nama penulis"
                               value="{{ old('author') }}"
                               style="border-radius: 8px; border: 1.5px solid #d0dce8;
                                      font-size: 0.9rem; padding: 10px 14px;">
                        <small id="error-author" class="text-danger"></small>
                    </div>

                    {{-- Penerbit --}}
                    <div class="col-md-6">
                        <label class="form-label fw-semibold" style="color: #0d1b2a; font-size: 0.875rem;">
                            <i class="bi bi-building me-1" style="color: #1a6faa;"></i>Penerbit
                        </label>
                        <input type="text" name="publisher" id="publisher"
                               class="form-control"
                               placeholder="Masukkan nama penerbit"
                               value="{{ old('publisher') }}"
                               style="border-radius: 8px; border: 1.5px solid #d0dce8;
                                      font-size: 0.9rem; padding: 10px 14px;">
                        <small id="error-publisher" class="text-danger"></small>
                    </div>

                    {{-- Tahun --}}
                    <div class="col-md-4">
                        <label class="form-label fw-semibold" style="color: #0d1b2a; font-size: 0.875rem;">
                            <i class="bi bi-calendar3 me-1" style="color: #1a6faa;"></i>Tahun Terbit
                        </label>
                        <input type="number" name="year" id="year"
                               class="form-control"
                               placeholder="Contoh: 2023"
                               value="{{ old('year') }}"
                               style="border-radius: 8px; border: 1.5px solid #d0dce8;
                                      font-size: 0.9rem; padding: 10px 14px;">
                        <small id="error-year" class="text-danger"></small>
                    </div>

                    {{-- Kategori --}}
                    <div class="col-md-4">
                        <label class="form-label fw-semibold" style="color: #0d1b2a; font-size: 0.875rem;">
                            <i class="bi bi-tags me-1" style="color: #1a6faa;"></i>Kategori
                        </label>
                        <select name="category_id" id="category_id"
                                class="form-select"
                                style="border-radius: 8px; border: 1.5px solid #d0dce8;
                                       font-size: 0.9rem; padding: 10px 14px;">
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($categories as $c)
                                <option value="{{ $c->id }}"
                                    {{ old('category_id') == $c->id ? 'selected' : '' }}>
                                    {{ $c->name }}
                                </option>
                            @endforeach
                        </select>
                        <small id="error-category" class="text-danger"></small>
                    </div>

                    {{-- Rak --}}
                    <div class="col-md-4">
                        <label class="form-label fw-semibold" style="color: #0d1b2a; font-size: 0.875rem;">
                            <i class="bi bi-archive me-1" style="color: #1a6faa;"></i>Rak
                        </label>
                        <select name="rack_id" id="rack_id"
                                class="form-select"
                                style="border-radius: 8px; border: 1.5px solid #d0dce8;
                                       font-size: 0.9rem; padding: 10px 14px;">
                            <option value="">-- Pilih Rak --</option>
                            @foreach($racks as $r)
                                <option value="{{ $r->id }}"
                                    {{ old('rack_id') == $r->id ? 'selected' : '' }}>
                                    {{ $r->name }}
                                </option>
                            @endforeach
                        </select>
                        <small id="error-rack" class="text-danger"></small>
                    </div>

                    {{-- Cover Buku --}}
                    <div class="col-12">
                        <label class="form-label fw-semibold" style="color: #0d1b2a; font-size: 0.875rem;">
                            <i class="bi bi-image me-1" style="color: #1a6faa;"></i>Cover Buku
                            <span class="text-muted fw-normal ms-1" style="font-size: 0.78rem;">
                                (JPG only, 50KB – 200KB)
                            </span>
                        </label>

                        {{-- Upload Area --}}
                        <label for="photo"
                               id="uploadArea"
                               class="d-flex flex-column align-items-center justify-content-center w-100"
                               style="border: 2px dashed #aac4e0; border-radius: 10px;
                                      padding: 28px; cursor: pointer; background-color: #f5f8fc;
                                      transition: border-color 0.2s;">
                            <i class="bi bi-cloud-arrow-up" id="uploadIcon"
                               style="font-size: 2rem; color: #1a3a5c;"></i>
                            <span id="uploadLabel" class="mt-2 text-muted" style="font-size: 0.85rem;">
                                Klik untuk pilih file cover
                            </span>
                            <input type="file" name="photo" id="photo" class="d-none">
                        </label>

                        {{-- Preview --}}
                        <div id="previewBox" class="mt-2 d-none">
                            <img id="previewImg" src="#" alt="Preview"
                                 style="height: 120px; border-radius: 8px;
                                        border: 2px solid #1a3a5c; object-fit: cover;">
                        </div>

                        <small id="error-photo" class="text-danger"></small>
                    </div>

                </div>

                {{-- Divider --}}
                <hr class="my-4" style="border-color: #e8eef5;">

                {{-- Buttons --}}
                <div class="d-flex gap-2">
                    <button type="submit" id="btnSimpan"
                            class="btn fw-semibold text-white px-4 py-2"
                            style="background-color: #1a3a5c; border: none;
                                   border-radius: 8px; transition: background 0.2s;"
                            disabled>
                        <i class="bi bi-check-circle me-1"></i> Simpan
                    </button>
                    <a href="{{ route('books.index') }}"
                       class="btn fw-semibold px-4 py-2"
                       style="background-color: #f0f4f8; color: #0d1b2a;
                              border: 1.5px solid #d0dce8; border-radius: 8px;">
                        <i class="bi bi-arrow-left me-1"></i> Kembali
                    </a>
                </div>

            </form>
        </div>
    </div>

</div>

<script>
// ── Helpers ──────────────────────────────────────────────
function setError(id, msg) {
    document.getElementById(id).innerText = msg;
}

function checkAllValid() {
    const errorIds  = ['error-title','error-author','error-publisher',
                       'error-year','error-category','error-rack','error-photo'];
    const inputIds  = ['title','author','publisher','year','category_id','rack_id','photo'];

    const adaError  = errorIds.some(id => document.getElementById(id).innerText !== '');
    const adaKosong = inputIds.some(id => !document.getElementById(id).value);

    const btn = document.getElementById('btnSimpan');
    if (adaError || adaKosong) {
        btn.disabled = true;
        btn.style.backgroundColor = '#c0392b';
    } else {
        btn.disabled = false;
        btn.style.backgroundColor = '#1a3a5c';
    }
}

// ── Judul (5–100) ────────────────────────────────────────
document.getElementById('title').addEventListener('input', function () {
    setError('error-title',
        this.value.length < 5 || this.value.length > 100
            ? 'Judul harus antara 5 s.d 100 karakter' : '');
    checkAllValid();
});

// ── Penulis (3–30) ───────────────────────────────────────
document.getElementById('author').addEventListener('input', function () {
    setError('error-author',
        this.value.length < 3 || this.value.length > 30
            ? 'Penulis harus antara 3 s.d 30 karakter' : '');
    checkAllValid();
});

// ── Penerbit (3–30) ──────────────────────────────────────
document.getElementById('publisher').addEventListener('input', function () {
    setError('error-publisher',
        this.value.length < 3 || this.value.length > 30
            ? 'Penerbit harus antara 3 s.d 30 karakter' : '');
    checkAllValid();
});

// ── Tahun (2020–sekarang) ────────────────────────────────
document.getElementById('year').addEventListener('input', function () {
    const val = parseInt(this.value);
    const now = new Date().getFullYear();
    setError('error-year',
        !val || val < 2020 || val > now
            ? 'Tahun harus antara 2020 s.d ' + now : '');
    checkAllValid();
});

// ── Kategori ─────────────────────────────────────────────
document.getElementById('category_id').addEventListener('change', function () {
    setError('error-category', !this.value ? 'Silahkan pilih Kategori' : '');
    checkAllValid();
});

// ── Rak ──────────────────────────────────────────────────
document.getElementById('rack_id').addEventListener('change', function () {
    setError('error-rack', !this.value ? 'Silahkan pilih Rak' : '');
    checkAllValid();
});

// ── Cover (JPG, 50–200KB) + Preview ──────────────────────
document.getElementById('photo').addEventListener('change', function () {
    const file  = this.files[0];
    const error = document.getElementById('error-photo');
    const box   = document.getElementById('previewBox');
    const img   = document.getElementById('previewImg');
    const label = document.getElementById('uploadLabel');
    const icon  = document.getElementById('uploadIcon');

    box.classList.add('d-none');

    if (!file) {
        setError('error-photo', 'Silahkan pilih file Cover Buku');
    } else if (!['image/jpeg','image/jpg'].includes(file.type)) {
        setError('error-photo', 'Cover Buku harus berformat JPG');
    } else if (file.size < 50 * 1024) {
        setError('error-photo', 'Ukuran Cover Buku minimal 50KB');
    } else if (file.size > 200 * 1024) {
        setError('error-photo', 'Ukuran Cover Buku maksimal 200KB');
    } else {
        setError('error-photo', '');
        // Tampilkan preview
        const reader = new FileReader();
        reader.onload = e => {
            img.src = e.target.result;
            box.classList.remove('d-none');
        };
        reader.readAsDataURL(file);
        label.innerText = file.name;
        icon.className  = 'bi bi-check-circle-fill';
        icon.style.color = '#1a5c3a';
    }
    checkAllValid();
});

// ── Upload area hover ─────────────────────────────────────
const area = document.getElementById('uploadArea');
area.addEventListener('mouseover', () => area.style.borderColor = '#1a3a5c');
area.addEventListener('mouseout',  () => area.style.borderColor = '#aac4e0');
</script>

@endsection