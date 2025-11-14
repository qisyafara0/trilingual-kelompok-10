@forelse ($materis as $materi)
    <div class="col">
        <a href="{{ route('siswa.materi.detail', $materi->id) }}" class="text-decoration-none text-dark">

            {{-- 🟦 Card dinamis berdasarkan kategori_bahasa --}}
            <div class="card h-100 shadow-sm border-0 materi-card 
                        {{ Str::slug($materi->kategori_bahasa, '-') }}" 
                 style="cursor:pointer;">
                 
                <div class="card-body p-3">
                    {{-- Judul Materi --}}
                    <h5 class="card-title fw-bold mb-2">
                        <i class="bi bi-journal-bookmark me-1"></i>
                        {{ $materi->judul }}
                    </h5>

                    {{-- Deskripsi singkat --}}
                    <p class="card-text text-truncate text-muted mb-3" style="font-size: 0.9rem;">
                        {{ $materi->deskripsi }}
                    </p>

                    {{-- Label kategori dan kelas --}}
                    <div class="d-flex flex-wrap gap-2">
                        <span class="badge px-3 py-2 fw-semibold bg-white text-dark border">
                            <i class="bi bi-translate me-1"></i>{{ $materi->kategori_bahasa }}
                        </span>
                        <span class="badge px-3 py-2 fw-semibold bg-light text-dark border">
                            <i class="bi bi-mortarboard me-1"></i>Kelas {{ $materi->kelas }}
                        </span>
                    </div>
                </div>
            </div>

        </a>
    </div>
@empty
    <div class="col-12">
        <div class="alert alert-info border-0 shadow-sm text-center">
            <i class="bi bi-info-circle me-2"></i>Belum ada materi ditemukan.
        </div>
    </div>
@endforelse
