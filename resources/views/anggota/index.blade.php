@extends('layouts.app')

@section('content')

<div class="container-fluid px-4 py-4">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1" style="color: #0d1b2a;">
                <i class="bi bi-people-fill me-2" style="color: #1a3a5c;"></i>Data Anggota
            </h3>
            <p class="text-muted mb-0" style="font-size: 0.875rem;">Kelola seluruh data anggota perpustakaan</p>
        </div>
        @if(isRole('admin'))
            <a href="{{ route('anggota.create') }}"
               class="btn btn-sm px-4 py-2 fw-semibold text-white shadow-sm"
               style="background-color: #1a3a5c; border: none; border-radius: 8px;">
                <i class="bi bi-plus-circle me-1"></i> Tambah Anggota
            </a>
        @endif
    </div>

    {{-- Alert --}}
    @if(session('error'))
        <div class="alert border-0 shadow-sm mb-4"
             style="background-color: #fff0f0; color: #c0392b;
                    border-left: 4px solid #c0392b !important; border-radius: 8px;">
            <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
        </div>
    @endif

    {{-- Table Card --}}
    <div class="card border-0 shadow-sm" style="border-radius: 12px; overflow: hidden;">

        {{-- Card Header --}}
        <div class="card-header border-0 py-3 px-4"
             style="background: linear-gradient(135deg, #0d1b2a 0%, #1a3a5c 100%);">
            <div class="d-flex align-items-center">
                <i class="bi bi-table text-white me-2"></i>
                <span class="text-white fw-semibold">Daftar Anggota</span>
            </div>
        </div>

        {{-- Table --}}
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0" style="font-size: 0.9rem;">
                    <thead style="background-color: #1e4976;">
                        <tr>
                            <th class="text-white fw-semibold py-3 px-4" style="width: 60px;">No</th>
                            <th class="text-white fw-semibold py-3 px-4">Nama</th>
                            <th class="text-white fw-semibold py-3 px-4">Alamat</th>
                            <th class="text-white fw-semibold py-3 px-4">No HP</th>
                            @if(isRole('admin'))
                                <th class="text-white fw-semibold py-3 px-4 text-center" style="width: 160px;">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($data as $i => $d)
                        <tr style="border-bottom: 1px solid #e8eef5;"
                            onmouseover="this.style.backgroundColor='#f0f6ff'"
                            onmouseout="this.style.backgroundColor=''">

                            {{-- No --}}
                            <td class="py-3 px-4">
                                <span class="badge"
                                      style="background-color: #0d1b2a; color: #fff;
                                             font-size: 0.8rem; padding: 5px 10px; border-radius: 6px;">
                                    {{ $i + 1 }}
                                </span>
                            </td>

                            {{-- Nama --}}
                            <td class="py-3 px-4" style="color: #0d1b2a;">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="d-flex align-items-center justify-content-center"
                                         style="width: 36px; height: 36px; border-radius: 50%;
                                                background-color: #1a3a5c; color: #fff;
                                                font-weight: 700; font-size: 0.85rem; flex-shrink: 0;">
                                        {{ strtoupper(substr($d->nama, 0, 1)) }}
                                    </div>
                                    <span class="fw-semibold">{{ $d->nama }}</span>
                                </div>
                            </td>

                            {{-- Alamat --}}
                            <td class="py-3 px-4 text-muted">
                                <i class="bi bi-geo-alt me-1" style="color: #1a6faa;"></i>{{ $d->alamat }}
                            </td>

                            {{-- No HP --}}
                            <td class="py-3 px-4 text-muted">
                                <i class="bi bi-telephone me-1" style="color: #1a6faa;"></i>{{ $d->no_hp }}
                            </td>

                            {{-- Aksi --}}
                            @if(isRole('admin'))
                            <td class="py-3 px-4 text-center">
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="{{ route('anggota.edit', $d->id) }}"
                                       class="btn btn-sm fw-semibold text-white"
                                       style="background-color: #1a6faa; border: none;
                                              border-radius: 6px; padding: 4px 14px;">
                                        <i class="bi bi-pencil-fill me-1"></i>Edit
                                    </a>
                                    <form action="{{ route('anggota.destroy', $d->id) }}"
                                          method="POST" style="display:inline;">
                                        @csrf @method('DELETE')
                                        <button type="submit"
                                                class="btn btn-sm fw-semibold text-white"
                                                style="background-color: #c0392b; border: none;
                                                       border-radius: 6px; padding: 4px 14px;"
                                                onclick="return confirm('Yakin ingin menghapus anggota ini?')">
                                            <i class="bi bi-trash-fill me-1"></i>Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                            @endif

                        </tr>
                        @empty
                        <tr>
                            <td colspan="{{ isRole('admin') ? 5 : 4 }}" class="text-center py-5">
                                <div class="d-flex flex-column align-items-center gap-2"
                                     style="color: #aac4e0;">
                                    <i class="bi bi-people" style="font-size: 2.5rem;"></i>
                                    <span style="font-size: 0.9rem;">Belum ada data anggota.</span>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Card Footer --}}
        <div class="card-footer border-0 py-3 px-4" style="background-color: #f5f8fc;">
            <small class="text-muted">
                <i class="bi bi-info-circle me-1"></i>
                Total: <strong>{{ $data->count() }}</strong> anggota ditemukan
            </small>
        </div>

    </div>

</div>

@endsection