@extends('layouts.app')

@section('content')

<div class="container-fluid px-4 py-4">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1" style="color: #0d1b2a;">
                <i class="bi bi-book-fill me-2" style="color: #1a3a5c;"></i>Data Buku
            </h3>
            <p class="text-muted mb-0" style="font-size: 0.875rem;">Daftar seluruh koleksi buku perpustakaan</p>
        </div>
        @if(isRole('admin'))
            <a href="{{ route('books.create') }}"
               class="btn btn-sm px-4 py-2 fw-semibold text-white shadow-sm"
               style="background-color: #1a3a5c; border: none; border-radius: 8px;">
                <i class="bi bi-plus-circle me-1"></i> Tambah Buku
            </a>
        @endif
    </div>

    {{-- Alert --}}
    @if(session('error'))
        <div class="alert border-0 shadow-sm mb-4"
             style="background-color: #fff0f0; color: #c0392b; border-left: 4px solid #c0392b !important; border-radius: 8px;">
            <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
        </div>
    @endif

    {{-- Table Card --}}
    <div class="card border-0 shadow-sm" style="border-radius: 12px; overflow: hidden;">
        <div class="card-header border-0 py-3 px-4"
             style="background: linear-gradient(135deg, #0d1b2a 0%, #1a3a5c 100%);">
            <div class="d-flex align-items-center">
                <i class="bi bi-table text-white me-2"></i>
                <span class="text-white fw-semibold">Koleksi Buku</span>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0" style="font-size: 0.9rem;">
                    <thead style="background-color: #1e4976;">
                        <tr>
                            <th class="text-white fw-semibold py-3 px-3" style="width: 90px;">Foto</th>
                            <th class="text-white fw-semibold py-3 px-3">Judul</th>
                            <th class="text-white fw-semibold py-3 px-3">Penulis</th>
                            <th class="text-white fw-semibold py-3 px-3">Penerbit</th>
                            <th class="text-white fw-semibold py-3 px-3">Tahun</th>
                            <th class="text-white fw-semibold py-3 px-3">Kategori</th>
                            <th class="text-white fw-semibold py-3 px-3">Rak</th>
                            @if(isRole('admin'))
                                <th class="text-white fw-semibold py-3 px-3 text-center">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($books as $b)
                        <tr style="border-bottom: 1px solid #e8eef5; transition: background 0.2s;"
                            onmouseover="this.style.backgroundColor='#f0f6ff'"
                            onmouseout="this.style.backgroundColor=''">

                            {{-- Foto --}}
                            <td class="py-3 px-3">
                                @if($b->photo)
                                    <img src="{{ asset('storage/books/' . $b->photo) }}"
                                         width="70" height="70"
                                         style="object-fit: cover; border-radius: 8px;
                                                border: 2px solid #1a3a5c; box-shadow: 0 2px 6px rgba(0,0,0,0.15);">
                                @else
                                    <div class="d-flex align-items-center justify-content-center"
                                         style="width: 70px; height: 70px; background-color: #e8eef5;
                                                border-radius: 8px; border: 2px dashed #aac4e0;">
                                        <i class="bi bi-image" style="color: #7fa8cc; font-size: 1.4rem;"></i>
                                    </div>
                                @endif
                            </td>

                            {{-- Data --}}
                            <td class="py-3 px-3 fw-semibold" style="color: #0d1b2a;">{{ $b->title }}</td>
                            <td class="py-3 px-3 text-muted">{{ $b->author ?? '-' }}</td>
                            <td class="py-3 px-3 text-muted">{{ $b->publisher ?? '-' }}</td>
                            <td class="py-3 px-3">
                                <span class="badge"
                                      style="background-color: #e8eef5; color: #1a3a5c;
                                             font-weight: 600; font-size: 0.8rem; padding: 5px 10px; border-radius: 6px;">
                                    {{ $b->year ?? '-' }}
                                </span>
                            </td>
                            <td class="py-3 px-3">
                                <span class="badge"
                                      style="background-color: #ddeeff; color: #1a3a5c;
                                             font-size: 0.8rem; padding: 5px 10px; border-radius: 6px;">
                                    {{ $b->category->name }}
                                </span>
                            </td>
                            <td class="py-3 px-3">
                                <span class="badge"
                                      style="background-color: #0d1b2a; color: #ffffff;
                                             font-size: 0.8rem; padding: 5px 10px; border-radius: 6px;">
                                    {{ $b->rack->name }}
                                </span>
                            </td>

                            {{-- Aksi --}}
                            @if(isRole('admin'))
                            <td class="py-3 px-3 text-center">
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="{{ route('books.edit', $b->id) }}"
                                       class="btn btn-sm fw-semibold text-white"
                                       style="background-color: #1a6faa; border: none;
                                              border-radius: 6px; padding: 4px 14px;">
                                        <i class="bi bi-pencil-fill me-1"></i>Edit
                                    </a>
                                    <form action="{{ route('books.destroy', $b->id) }}" method="POST"
                                          style="display:inline;">
                                        @csrf @method('DELETE')
                                        <button type="submit"
                                                class="btn btn-sm fw-semibold text-white"
                                                style="background-color: #c0392b; border: none;
                                                       border-radius: 6px; padding: 4px 14px;"
                                                onclick="return confirm('Yakin ingin menghapus buku ini?')">
                                            <i class="bi bi-trash-fill me-1"></i>Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                            @endif
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Footer Card --}}
        <div class="card-footer border-0 py-3 px-4"
             style="background-color: #f5f8fc;">
            <small class="text-muted">
                <i class="bi bi-info-circle me-1"></i>
                Total: <strong>{{ $books->count() }}</strong> buku ditemukan
            </small>
        </div>
    </div>

</div>

@endsection