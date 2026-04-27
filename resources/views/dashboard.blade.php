@extends('layouts.app')

@section('content')

<div class="container-fluid px-4 py-4">

    {{-- Alert --}}
    @if(session('error'))
        <div class="alert border-0 shadow-sm mb-4"
             style="background-color: #fff0f0; color: #c0392b;
                    border-left: 4px solid #c0392b !important; border-radius: 8px;">
            <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
        </div>
    @endif

    {{-- Welcome Banner --}}
    <div class="card border-0 shadow-sm mb-4"
         style="border-radius: 12px; overflow: hidden;
                background: linear-gradient(135deg, #0d1b2a 0%, #1a3a5c 100%);">
        <div class="card-body p-4 d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h2 class="fw-bold text-white mb-1">
                    <i class="bi bi-speedometer2 me-2"></i>Dashboard
                </h2>
                <p class="mb-2 text-white" style="opacity: 0.85;">
                    Selamat datang, <strong>{{ auth()->user()->nama ?? auth()->user()->name }}</strong> 👋
                </p>
                <span class="badge px-3 py-2"
                      style="background-color: rgba(255,255,255,0.15);
                             color: #fff; font-size: 0.8rem; border-radius: 6px;">
                    <i class="bi bi-shield-check me-1"></i>{{ ucfirst(auth()->user()->role) }}
                </span>
            </div>
            <div style="opacity: 0.12; font-size: 6rem; line-height: 1; user-select: none;">
                📚
            </div>
        </div>
    </div>

    {{-- Stat Cards --}}
    <div class="row g-3 mb-4">

        {{-- Total Buku --}}
        <div class="col-md-4">
            <div class="card border-0 shadow-sm"
                 style="border-radius: 12px; overflow: hidden;">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1" style="font-size: 0.82rem; font-weight: 600;
                                                               text-transform: uppercase; letter-spacing: 0.8px;">
                                Total Buku
                            </p>
                            <h2 class="fw-bold mb-0" style="color: #0d1b2a;">
                                {{ \App\Models\Book::count() }}
                            </h2>
                        </div>
                        <div class="d-flex align-items-center justify-content-center"
                             style="width: 52px; height: 52px; border-radius: 12px;
                                    background: linear-gradient(135deg, #0d1b2a, #1a3a5c);">
                            <i class="bi bi-book-fill text-white" style="font-size: 1.4rem;"></i>
                        </div>
                    </div>
                    <div class="mt-3 pt-3" style="border-top: 1px solid #e8eef5;">
                        <a href="{{ route('books.index') }}"
                           style="font-size: 0.8rem; color: #1a6faa; text-decoration: none; font-weight: 600;">
                            Lihat semua buku <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Total Anggota --}}
        <div class="col-md-4">
            <div class="card border-0 shadow-sm"
                 style="border-radius: 12px; overflow: hidden;">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1" style="font-size: 0.82rem; font-weight: 600;
                                                               text-transform: uppercase; letter-spacing: 0.8px;">
                                Total Anggota
                            </p>
                            <h2 class="fw-bold mb-0" style="color: #0d1b2a;">
                                {{ \App\Models\Anggota::count() }}
                            </h2>
                        </div>
                        <div class="d-flex align-items-center justify-content-center"
                             style="width: 52px; height: 52px; border-radius: 12px;
                                    background: linear-gradient(135deg, #1a5c3a, #1e7d4f);">
                            <i class="bi bi-people-fill text-white" style="font-size: 1.4rem;"></i>
                        </div>
                    </div>
                    <div class="mt-3 pt-3" style="border-top: 1px solid #e8eef5;">
                        <a href="{{ route('anggota.index') }}"
                           style="font-size: 0.8rem; color: #1a7d4f; text-decoration: none; font-weight: 600;">
                            Lihat semua anggota <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Total Petugas --}}
        <div class="col-md-4">
            <div class="card border-0 shadow-sm"
                 style="border-radius: 12px; overflow: hidden;">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1" style="font-size: 0.82rem; font-weight: 600;
                                                               text-transform: uppercase; letter-spacing: 0.8px;">
                                Total Petugas
                            </p>
                            <h2 class="fw-bold mb-0" style="color: #0d1b2a;">
                                {{ \App\Models\Petugas::count() }}
                            </h2>
                        </div>
                        <div class="d-flex align-items-center justify-content-center"
                             style="width: 52px; height: 52px; border-radius: 12px;
                                    background: linear-gradient(135deg, #7d4e1a, #aa6c2a);">
                            <i class="bi bi-person-badge-fill text-white" style="font-size: 1.4rem;"></i>
                        </div>
                    </div>
                    <div class="mt-3 pt-3" style="border-top: 1px solid #e8eef5;">
                        @if(isRole('admin'))
                            <a href="{{ route('petugas.index') }}"
                               style="font-size: 0.8rem; color: #aa6c2a; text-decoration: none; font-weight: 600;">
                                Lihat semua petugas <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        @else
                            <span style="font-size: 0.8rem; color: #aab4be;">Hanya dapat dilihat admin</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- Quick Actions --}}
    @if(isRole('admin') || isRole('pimpinan'))
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 12px;">
        <div class="card-header border-0 py-3 px-4"
             style="background: linear-gradient(135deg, #0d1b2a 0%, #1a3a5c 100%); border-radius: 12px 12px 0 0;">
            <div class="d-flex align-items-center">
                <i class="bi bi-lightning-fill text-white me-2"></i>
                <span class="text-white fw-semibold">Aksi Cepat</span>
            </div>
        </div>
        <div class="card-body p-4">
            <div class="d-flex gap-2 flex-wrap">
                <a href="{{ route('books.index') }}"
                   class="btn btn-sm fw-semibold text-white px-4 py-2"
                   style="background-color: #1a3a5c; border: none; border-radius: 8px;">
                    <i class="bi bi-book me-1"></i> Lihat Buku
                </a>
                @if(isRole('admin'))
                <a href="{{ route('books.create') }}"
                   class="btn btn-sm fw-semibold text-white px-4 py-2"
                   style="background-color: #1a5c3a; border: none; border-radius: 8px;">
                    <i class="bi bi-plus-circle me-1"></i> Tambah Buku
                </a>
                <a href="{{ route('anggota.create') }}"
                   class="btn btn-sm fw-semibold text-white px-4 py-2"
                   style="background-color: #1a4a7c; border: none; border-radius: 8px;">
                    <i class="bi bi-person-plus me-1"></i> Tambah Anggota
                </a>
                @endif
            </div>
        </div>
    </div>
    @endif

    {{-- Info Anggota --}}
    @if(isRole('anggota'))
    <div class="card border-0 shadow-sm" style="border-radius: 12px; overflow: hidden;">
        <div class="card-body p-4 d-flex align-items-center gap-3"
             style="background: linear-gradient(135deg, #ddeeff, #eef5ff);">
            <div class="d-flex align-items-center justify-content-center flex-shrink-0"
                 style="width: 48px; height: 48px; border-radius: 12px;
                        background-color: #1a3a5c;">
                <i class="bi bi-info-circle-fill text-white" style="font-size: 1.3rem;"></i>
            </div>
            <div>
                <p class="fw-semibold mb-0" style="color: #0d1b2a;">Anda login sebagai Anggota</p>
                <p class="mb-0 text-muted" style="font-size: 0.85rem;">
                    Silakan pinjam buku melalui petugas perpustakaan.
                </p>
            </div>
        </div>
    </div>
    @endif

</div>

@endsection