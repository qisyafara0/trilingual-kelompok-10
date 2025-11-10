@forelse ($materis as $materi)
    <div class="col">
        <a href="{{ route('siswa.materi.detail', $materi->id) }}" 
           class="text-decoration-none text-dark">
           
            <div class="card h-100 shadow-sm border-0 materi-card"
                 style="cursor:pointer;">
                <div class="card-body p-3">
                    
                    {{-- Judul Materi --}}
                    <h5 class="card-title fw-bold mb-2" style="color: var(--primary-color);">
                        <i class="bi bi-journal-bookmark me-1 text-primary"></i>
                        {{ $materi->judul }}
                    </h5>

                    {{-- Deskripsi singkat --}}
                    <p class="card-text text-truncate text-muted mb-3" style="font-size: 0.9rem;">
                        {{ $materi->deskripsi }}
                    </p>

                    {{-- Label kategori dan kelas --}}
                    <div class="d-flex flex-wrap gap-2">
                        @php
                            $warnaBahasa = match($materi->kategori_bahasa) {
                                'Bahasa Indonesia' => 'linear-gradient(135deg, #4A90E2, #6AA7E6)', // biru
                                'Bahasa Jawa' => 'linear-gradient(135deg, #FFC300, #FFE073)',       // kuning
                                'Bahasa Inggris' => 'linear-gradient(135deg, #28C76F, #5DD29D)',   // hijau
                                default => 'linear-gradient(135deg, #9E9E9E, #E0E0E0)',
                            };
                        @endphp

                        <span class="badge px-3 py-2 text-white fw-semibold" 
                              style="background: {{ $warnaBahasa }}; border-radius: 30px;">
                              <i class="bi bi-translate me-1"></i>{{ $materi->kategori_bahasa }}
                        </span>

                        <span class="badge px-3 py-2 fw-semibold text-dark" 
                              style="background: #E3F2FD; border: 1px solid var(--primary-color); border-radius: 30px;">
                              <i class="bi bi-mortarboard me-1 text-primary"></i>Kelas {{ $materi->kelas }}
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

{{-- 🎨 Style tambahan agar sesuai tema --}}
<style>
    .materi-card {
        transition: all 0.25s ease;
        border-top: 5px solid var(--accent-color);
    }

    .materi-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 6px 15px rgba(0, 76, 153, 0.15);
    }

    .materi-card h5 {
        transition: color 0.2s ease;
    }

    .materi-card:hover h5 {
        color: var(--accent-color);
    }
</style>
