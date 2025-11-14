@extends('layouts.app-siswa')

@section('content')
<div class="container py-4">
    {{-- 🟦 Judul Materi --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap mb-3">
        <h3 class="fw-bold text-primary mb-2">
            <i class="bi bi-journal-bookmark-fill me-2 text-primary"></i>{{ $materi->judul }}
        </h3>
    </div>

    {{-- 🔖 Tag Bahasa dan Kelas --}}
    <div class="mb-3 d-flex align-items-center gap-2 flex-wrap">
        @php
            $warnaBahasa = match($materi->kategori_bahasa) {
                'Bahasa Indonesia' => 'linear-gradient(135deg, #4A90E2, #6AA7E6)', // biru
                'Bahasa Jawa' => 'linear-gradient(135deg, #FFC300, #FFD95C)',      // kuning
                'Bahasa Inggris' => 'linear-gradient(135deg, #28C76F, #5DD29D)',  // hijau
                default => 'linear-gradient(135deg, #9E9E9E, #E0E0E0)',
            };
        @endphp

        <span class="badge px-3 py-2 text-white fw-semibold" 
              style="background: {{ $warnaBahasa }}; border-radius: 30px;">
            <i class="bi bi-translate me-1"></i>{{ $materi->kategori_bahasa }}
        </span>

        @php
            $warnaKelas = match($materi->kelas) {
                'X' => 'linear-gradient(135deg, #4A90E2, #6AA7E6)', // biru
                'XI' => 'linear-gradient(135deg, #FFC300, #FFD95C)',      // kuning
                'XII' => 'linear-gradient(135deg, #28C76F, #5DD29D)',  // hijau
                default => 'linear-gradient(135deg, #9E9E9E, #E0E0E0)',
            };
        @endphp

        <span class="text-dark badge px-3 py-2 text-white fw-semibold"
              style="background: {{ $warnaKelas }}; border-radius: 30px;">
            <i class="bi bi-mortarboard me-1"></i>Kelas {{ $materi->kelas }}
        </span>

        {{-- ⭐ Bookmark Action --}}
        @auth
            @php
                $isBookmarked = Auth::user()->bookmarks->contains('materi_id', $materi->id);
            @endphp

            @if($isBookmarked)
                <form action="{{ route('siswa.bookmark.destroy', $materi->id) }}" method="POST" class="m-0">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            class="btn btn-warning btn-sm rounded-pill px-3 fw-semibold d-flex align-items-center shadow-sm"
                            title="Hapus Bookmark">
                        <i class="bi bi-star-fill me-1"></i> Tersimpan
                    </button>
                </form>
            @else
                <form action="{{ route('siswa.bookmark.store', $materi->id) }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" 
                            class="btn btn-outline-warning btn-sm rounded-pill text-dark px-3 fw-semibold d-flex align-items-center btn-style5"
                            title="Tambah Bookmark">
                        <i class="bi bi-star me-1"></i> Simpan
                    </button>
                </form>
            @endif
        @endauth
    </div>

    {{-- 📘 Deskripsi --}}
    <p class="text-muted mb-4" style="font-size: 0.95rem;">
        {{ $materi->deskripsi }}
    </p>

    {{-- 📎 Preview File --}}
    @php
        $embedUrl = null;
        if ($materi->preview) {
            if (Str::contains($materi->preview, 'drive.google.com')) {
                preg_match('/(?:\/d\/|id=)([A-Za-z0-9_-]{10,})/', $materi->preview, $matches);
                if (!empty($matches[1])) {
                    $embedUrl = "https://drive.google.com/file/d/{$matches[1]}/preview";
                }
            } elseif (filter_var($materi->preview, FILTER_VALIDATE_URL)) {
                $embedUrl = $materi->preview;
            } else {
                $embedUrl = asset('storage/' . ltrim($materi->preview, '/'));
            }
        }
    @endphp

    @if ($embedUrl)
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
            <div class="ratio ratio-16x9">
                <iframe src="{{ $embedUrl }}" allow="autoplay" class="border-0"></iframe>
            </div>
        </div>
    @else
        <div class="alert alert-warning border-0 shadow-sm text-center">
            <i class="bi bi-exclamation-circle me-2"></i>Preview tidak tersedia untuk materi ini.
        </div>
    @endif

    {{-- 🔙 Tombol Kembali --}}
    <a href="{{ url()->previous() != url()->current() ? url()->previous() : route('siswa.materi.index') }}" 
       class="btn btn-outline-primary rounded-pill px-4">
       <i class="bi bi-arrow-left me-2"></i>Kembali
    </a>
</div>

{{-- 🎨 Style tambahan --}}
<style>
    iframe {
        background-color: #f8f9fa;
    }

    .btn-outline-warning:hover {
        background-color: #ffda6a;
        color: #000;
    }

    .btn-outline-primary:hover {
        background-color: #1565C0;
        color: #fff;
    }

    .btn-warning {
        color: #000;
        font-weight: 600;
    }

    .card {
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }

    .card:hover {
        transform: translateY(-4px);
        box-shadow: 0 6px 15px rgba(0, 76, 153, 0.15);
    }
</style>
@endsection
