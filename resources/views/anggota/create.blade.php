@extends('layouts.app')

@section('content')

<div class="container-fluid px-4 py-4">

    {{-- Header --}}
    <div class="mb-4">
        <h3 class="fw-bold mb-1" style="color: #0d1b2a;">
            <i class="bi bi-person-plus-fill me-2" style="color: #1a3a5c;"></i>Tambah Anggota
        </h3>
        <p class="text-muted mb-0" style="font-size: 0.875rem;">
            Tambahkan data anggota baru ke sistem perpustakaan
        </p>
    </div>

    {{-- Form Card --}}
    <div class="card border-0 shadow-sm" style="border-radius: 12px; overflow: hidden; max-width: 680px;">

        {{-- Card Header --}}
        <div class="card-header border-0 py-3 px-4"
             style="background: linear-gradient(135deg, #0d1b2a 0%, #1a3a5c 100%);">
            <div class="d-flex align-items-center">
                <i class="bi bi-pencil-square text-white me-2"></i>
                <span class="text-white fw-semibold">Form Data Anggota</span>
            </div>
        </div>

        {{-- Form Body --}}
        <div class="card-body p-4">
            <form action="{{ route('anggota.store') }}" method="POST">
                @csrf

                {{-- Nama --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold" style="color: #0d1b2a; font-size: 0.875rem;">
                        <i class="bi bi-person me-1" style="color: #1a6faa;"></i>Nama
                    </label>
                    <input type="text"
                           name="nama"
                           class="form-control @error('nama') is-invalid @enderror"
                           placeholder="Masukkan nama anggota"
                           value="{{ old('nama') }}"
                           style="border-radius: 8px; border: 1.5px solid #d0dce8;
                                  font-size: 0.9rem; padding: 10px 14px;">
                    @error('nama')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Alamat --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold" style="color: #0d1b2a; font-size: 0.875rem;">
                        <i class="bi bi-geo-alt me-1" style="color: #1a6faa;"></i>Alamat
                    </label>
                    <input type="text"
                           name="alamat"
                           class="form-control @error('alamat') is-invalid @enderror"
                           placeholder="Masukkan alamat lengkap"
                           value="{{ old('alamat') }}"
                           style="border-radius: 8px; border: 1.5px solid #d0dce8;
                                  font-size: 0.9rem; padding: 10px 14px;">
                    @error('alamat')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- No HP --}}
                <div class="mb-4">
                    <label class="form-label fw-semibold" style="color: #0d1b2a; font-size: 0.875rem;">
                        <i class="bi bi-telephone me-1" style="color: #1a6faa;"></i>No HP
                    </label>
                    <input type="text"
                           name="no_hp"
                           class="form-control @error('no_hp') is-invalid @enderror"
                           placeholder="Masukkan nomor HP"
                           value="{{ old('no_hp') }}"
                           style="border-radius: 8px; border: 1.5px solid #d0dce8;
                                  font-size: 0.9rem; padding: 10px 14px;">
                    @error('no_hp')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Divider --}}
                <hr style="border-color: #e8eef5; margin-bottom: 1.2rem;">

                {{-- Buttons --}}
                <div class="d-flex gap-2">
                    <button type="submit"
                            class="btn fw-semibold text-white px-4 py-2"
                            style="background-color: #1a3a5c; border: none; border-radius: 8px;">
                        <i class="bi bi-check-circle me-1"></i> Simpan
                    </button>
                    <a href="{{ route('anggota.index') }}"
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

@endsection