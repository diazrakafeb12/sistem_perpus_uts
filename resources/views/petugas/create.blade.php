@extends('layouts.app')

@section('content')

<div class="container-fluid px-4 py-4">

    {{-- Header --}}
    <div class="mb-4">
        <h3 class="fw-bold mb-1" style="color: #0d1b2a;">
            <i class="bi bi-person-badge-fill me-2" style="color: #1a3a5c;"></i>Tambah Petugas
        </h3>
        <p class="text-muted mb-0" style="font-size: 0.875rem;">
            Tambahkan akun petugas baru ke sistem perpustakaan
        </p>
    </div>

    {{-- Error Summary --}}
    @if ($errors->any())
        <div class="alert border-0 shadow-sm mb-4"
             style="background-color: #fff0f0; color: #c0392b;
                    border-left: 4px solid #c0392b !important; border-radius: 8px;">
            <div class="fw-semibold mb-1">
                <i class="bi bi-exclamation-circle me-2"></i>Terdapat kesalahan input:
            </div>
            <ul class="mb-0 ps-3" style="font-size: 0.875rem;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Form Card --}}
    <div class="card border-0 shadow-sm" style="border-radius: 12px; overflow: hidden; max-width: 620px;">

        {{-- Card Header --}}
        <div class="card-header border-0 py-3 px-4"
             style="background: linear-gradient(135deg, #0d1b2a 0%, #1a3a5c 100%);">
            <div class="d-flex align-items-center">
                <i class="bi bi-pencil-square text-white me-2"></i>
                <span class="text-white fw-semibold">Form Data Petugas</span>
            </div>
        </div>

        {{-- Form Body --}}
        <div class="card-body p-4">
            <form action="{{ route('petugas.store') }}" method="POST">
                @csrf

                {{-- Nama --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold" style="color: #0d1b2a; font-size: 0.875rem;">
                        <i class="bi bi-person me-1" style="color: #1a6faa;"></i>Nama
                    </label>
                    <input type="text"
                           name="nama"
                           id="nama"
                           class="form-control @error('nama') is-invalid @enderror"
                           placeholder="Masukkan nama petugas"
                           value="{{ old('nama') }}"
                           style="border-radius: 8px; border: 1.5px solid #d0dce8;
                                  font-size: 0.9rem; padding: 10px 14px;">
                    <small id="error-nama" class="text-danger"></small>
                    @error('nama')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Email --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold" style="color: #0d1b2a; font-size: 0.875rem;">
                        <i class="bi bi-envelope me-1" style="color: #1a6faa;"></i>Email
                    </label>
                    <input type="email"
                           name="email"
                           id="email"
                           class="form-control @error('email') is-invalid @enderror"
                           placeholder="Masukkan alamat email"
                           value="{{ old('email') }}"
                           style="border-radius: 8px; border: 1.5px solid #d0dce8;
                                  font-size: 0.9rem; padding: 10px 14px;">
                    <small id="error-email" class="text-danger"></small>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Password --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold" style="color: #0d1b2a; font-size: 0.875rem;">
                        <i class="bi bi-lock me-1" style="color: #1a6faa;"></i>Password
                    </label>
                    <div class="input-group">
                        <input type="password"
                               name="password"
                               id="password"
                               class="form-control @error('password') is-invalid @enderror"
                               placeholder="Masukkan password"
                               style="border-radius: 8px 0 0 8px; border: 1.5px solid #d0dce8;
                                      border-right: none; font-size: 0.9rem; padding: 10px 14px;">
                        <button type="button"
                                class="btn"
                                onclick="togglePassword('password', 'iconPassword')"
                                style="border: 1.5px solid #d0dce8; border-left: none;
                                       border-radius: 0 8px 8px 0; background: #f5f8fc;">
                            <i id="iconPassword" class="bi bi-eye" style="color: #1a3a5c;"></i>
                        </button>
                    </div>
                    <small id="error-password" class="text-danger"></small>
                    @error('password')
                        <div class="text-danger" style="font-size: 0.875rem;">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Konfirmasi Password --}}
                <div class="mb-4">
                    <label class="form-label fw-semibold" style="color: #0d1b2a; font-size: 0.875rem;">
                        <i class="bi bi-lock-fill me-1" style="color: #1a6faa;"></i>Konfirmasi Password
                    </label>
                    <div class="input-group">
                        <input type="password"
                               name="password_confirmation"
                               id="password_confirmation"
                               class="form-control"
                               placeholder="Ulangi password"
                               style="border-radius: 8px 0 0 8px; border: 1.5px solid #d0dce8;
                                      border-right: none; font-size: 0.9rem; padding: 10px 14px;">
                        <button type="button"
                                class="btn"
                                onclick="togglePassword('password_confirmation', 'iconConfirm')"
                                style="border: 1.5px solid #d0dce8; border-left: none;
                                       border-radius: 0 8px 8px 0; background: #f5f8fc;">
                            <i id="iconConfirm" class="bi bi-eye" style="color: #1a3a5c;"></i>
                        </button>
                    </div>
                    <small id="error-confirm" class="text-danger"></small>
                </div>

                {{-- Password Strength Bar --}}
                <div class="mb-4">
                    <div class="d-flex justify-content-between mb-1">
                        <small class="text-muted">Kekuatan Password</small>
                        <small id="strengthLabel" class="fw-semibold" style="color: #aab4be;">—</small>
                    </div>
                    <div style="height: 6px; background: #e8eef5; border-radius: 99px; overflow: hidden;">
                        <div id="strengthBar"
                             style="height: 100%; width: 0%; border-radius: 99px;
                                    transition: width 0.3s, background 0.3s;"></div>
                    </div>
                </div>

                {{-- Divider --}}
                <hr style="border-color: #e8eef5; margin-bottom: 1.2rem;">

                {{-- Buttons --}}
                <div class="d-flex gap-2">
                    <button type="submit"
                            id="btnSimpan"
                            class="btn fw-semibold text-white px-4 py-2"
                            style="background-color: #c0392b; border: none; border-radius: 8px;"
                            disabled>
                        <i class="bi bi-check-circle me-1"></i> Simpan
                    </button>
                    <a href="{{ route('petugas.index') }}"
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
// ── Toggle show/hide password ─────────────────────────────
function togglePassword(fieldId, iconId) {
    const field = document.getElementById(fieldId);
    const icon  = document.getElementById(iconId);
    if (field.type === 'password') {
        field.type = 'text';
        icon.className = 'bi bi-eye-slash';
    } else {
        field.type = 'password';
        icon.className = 'bi bi-eye';
    }
}

// ── Password strength ────────────────────────────────────
function checkStrength(val) {
    let score = 0;
    if (val.length >= 8)              score++;
    if (/[A-Z]/.test(val))            score++;
    if (/[0-9]/.test(val))            score++;
    if (/[^A-Za-z0-9]/.test(val))    score++;

    const bar    = document.getElementById('strengthBar');
    const label  = document.getElementById('strengthLabel');
    const levels = [
        { w: '0%',   color: '#e8eef5', text: '—'        },
        { w: '25%',  color: '#c0392b', text: 'Lemah'    },
        { w: '50%',  color: '#e67e22', text: 'Cukup'    },
        { w: '75%',  color: '#f1c40f', text: 'Baik'     },
        { w: '100%', color: '#1a5c3a', text: 'Kuat'     },
    ];
    const lvl = val.length === 0 ? levels[0] : levels[score];
    bar.style.width      = lvl.w;
    bar.style.background = lvl.color;
    label.innerText      = lvl.text;
    label.style.color    = lvl.color;
}

// ── Set error helper ─────────────────────────────────────
function setError(id, msg) {
    document.getElementById(id).innerText = msg;
}

// ── Check all valid ───────────────────────────────────────
function checkAllValid() {
    const errorIds  = ['error-nama','error-email','error-password','error-confirm'];
    const inputIds  = ['nama','email','password','password_confirmation'];

    const adaError  = errorIds.some(id  => document.getElementById(id).innerText  !== '');
    const adaKosong = inputIds.some(id  => !document.getElementById(id).value);

    const btn = document.getElementById('btnSimpan');
    if (adaError || adaKosong) {
        btn.disabled = true;
        btn.style.backgroundColor = '#c0392b';
    } else {
        btn.disabled = false;
        btn.style.backgroundColor = '#1a3a5c';
    }
}

// ── Validasi Nama ─────────────────────────────────────────
document.getElementById('nama').addEventListener('input', function () {
    setError('error-nama',
        this.value.length < 3 || this.value.length > 50
            ? 'Nama harus antara 3 s.d 50 karakter' : '');
    checkAllValid();
});

// ── Validasi Email ────────────────────────────────────────
document.getElementById('email').addEventListener('input', function () {
    const valid = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(this.value);
    setError('error-email', !valid ? 'Format email tidak valid' : '');
    checkAllValid();
});

// ── Validasi Password ─────────────────────────────────────
document.getElementById('password').addEventListener('input', function () {
    checkStrength(this.value);
    setError('error-password',
        this.value.length < 6 ? 'Password minimal 6 karakter' : '');

    // Re-check konfirmasi jika sudah diisi
    const conf = document.getElementById('password_confirmation').value;
    if (conf) {
        setError('error-confirm',
            conf !== this.value ? 'Password tidak cocok' : '');
    }
    checkAllValid();
});

// ── Validasi Konfirmasi ───────────────────────────────────
document.getElementById('password_confirmation').addEventListener('input', function () {
    const pass = document.getElementById('password').value;
    setError('error-confirm',
        this.value !== pass ? 'Password tidak cocok' : '');
    checkAllValid();
});
</script>

@endsection