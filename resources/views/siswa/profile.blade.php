@extends('layouts.app-siswa')
@section('title', 'Profil')

@section('content')
<div class="container-md py-4">

    {{-- ✅ Notifikasi sukses --}}
    @if(session('success'))
        <div class="container">
            <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
    @endif

    <div class="container">
        {{-- 👤 Profil Siswa --}}
        <div class="card mb-4 shadow-sm border-0 fade-in mx-3">
            <div class="card-body d-flex flex-wrap justify-content-between align-items-center">
                <div class="mb-2">
                    <h5 class="card-title mb-1 text-primary fw-bold text-uppercase">
                        {{ $user->nama ?? $user->name }}
                    </h5>
                    <p class="card-text text-secondary mb-0">
                        Kelas {{ $user->kelas->nama_kelas ?? '-' }}
                    </p>
                </div>

                <div class="text-end">
                    <a href="{{ route('siswa.password.change-password', ['id' => auth()->user()->id]) }}" 
                       class="btn btn-primary btn-sm fw-semibold d-flex align-items-center btn-style5">
                        <i class="bi bi-key-fill me-1"></i> Ubah Password
                    </a>
                </div>
            </div>
        </div>

        {{-- 🔖 Bookmarks Section --}}
        <div class="card border-0 shadow-sm fade-in">
            <div class="card-header bg-primary text-light text-center fw-bold text-uppercase">
                <i class="bi bi-bookmark-star-fill me-2 text-warning"></i>Bookmarks Kamu
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 text-nowrap">
                        <thead class="text-center" style="background: #e3f2fd;">
                            <tr>
                                <th>No</th>
                                <th>Judul Materi</th>
                                <th>Bahasa</th>
                                <th>Kelas</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse(Auth::user()->bookmarks as $i => $bookmark)
                            <tr>
                                <td class="text-center fw-semibold">{{ $i + 1 }}</td>
                                <td>
                                    <a href="{{ route('siswa.materi.detail', $bookmark->materi_id) }}" 
                                       class="fw-semibold text-decoration-none text-primary">
                                        <i class="bi bi-journal-text me-1 text-warning"></i>
                                        {{ $bookmark->materi->judul ?? '-' }}
                                    </a>
                                </td>
                                <td class="text-center">
                                    <span class="badge rounded-pill px-3 py-2 fw-semibold" 
                                          style="background: #bbdefb; color:#0d47a1;">
                                          {{ $bookmark->materi->kategori_bahasa ?? '-' }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    @php
                                        $kelas = $bookmark->materi->kelas ?? '-';
                                        $kelasStyle = match($kelas) {
                                            'X' => 'background-color:#e8f5e9; color:#2e7d32;',
                                            'XI' => 'background-color:#fff3cd; color:#856404;',
                                            'XII' => 'background-color:#ffebee; color:#c62828;',
                                            default => 'background-color:#eceff1; color:#37474f;'
                                        };
                                    @endphp
                                    <div class="d-inline-flex align-items-center justify-content-center rounded-pill px-3 py-1 fw-semibold"
                                        style="{{ $kelasStyle }} font-size: 0.9rem; min-width: 100px;">
                                        <i class="bi bi-mortarboard-fill me-2"></i> {{ $kelas }}
                                    </div>
                                </td>
                                <td class="text-center">
                                    <button 
                                        type="button" 
                                        class="btn btn-sm btn-outline-danger rounded-circle shadow-sm"
                                        title="Hapus Bookmark"
                                        data-bs-toggle="modal" 
                                        data-bs-target="#modalHapusBookmark"
                                        data-materi-id="{{ $bookmark->materi_id }}"
                                        data-materi-judul="{{ $bookmark->materi->judul ?? '-' }}">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    <i class="bi bi-emoji-neutral me-1"></i> Belum ada bookmark yang disimpan.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- 🌈 Efek animasi & responsif --}}
<style>
    .fade-in {
        animation: fadeInUp 0.5s ease;
    }
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    table tbody tr:hover {
        background-color: #f1f8ff;
        transition: background-color 0.2s ease;
    }

    .btn-outline-danger:hover {
        background-color: #dc3545;
        color: white;
        transform: scale(1.1);
        transition: all 0.2s ease;
    }

    /* ✨ Tombol kuning responsif */
    .responsive-btn {
        transition: all 0.25s ease;
    }

    .responsive-btn:hover {
        background-color: #f1c40f !important;
        color: #fff !important;
        transform: translateY(-1px);
    }

    @media (max-width: 576px) {
        .responsive-btn {
            font-size: 0.875rem;
            padding: 0.45rem 0.9rem;
            width: 100%;
            text-align: center;
        }
    }
</style>

{{-- 🗑️ Modal Konfirmasi Hapus --}}
<div class="modal fade" id="modalHapusBookmark" tabindex="-1" aria-labelledby="modalHapusLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" id="formHapusBookmark">
            @csrf
            @method('DELETE')
            <input type="hidden" name="materi_judul" id="materiJudulHapus">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalHapusLabel">Konfirmasi Hapus</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    Yakin menghapus bookmark <span class="fw-bold" id="judulConfirmText"></span>?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Ya, Hapus</button>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Script Bootstrap Modal --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    var modalHapus = document.getElementById('modalHapusBookmark');
    modalHapus.addEventListener('show.bs.modal', function (event) {
        var button = event.relatedTarget;
        var materiId = button.getAttribute('data-materi-id');
        var materiJudul = button.getAttribute('data-materi-judul');
        var form = document.getElementById('formHapusBookmark');

        form.action = "{{ route('siswa.bookmark.destroy', ':id') }}".replace(':id', materiId);
        document.getElementById('materiJudulHapus').value = materiJudul;
        document.getElementById('judulConfirmText').textContent = '"' + materiJudul + '"';
    });
});
</script>
@endsection
