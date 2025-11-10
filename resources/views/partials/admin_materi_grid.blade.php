@forelse($materis as $materi)
<tr>
    {{-- 🔢 No: nomor absolut per halaman --}}
    <td class="text-center">
        {{ ($materis->currentPage() - 1) * $materis->perPage() + $loop->iteration }}
    </td>

    {{-- 📘 Judul --}}
    <td class="fw-semibold text-dark">{{ $materi->judul }}</td>

    {{-- 🗣️ Bahasa --}}
    <td class="text-center">
        @if($materi->kategori_bahasa === 'Bahasa Indonesia')
            <span class="badge d-inline-flex align-items-center px-3 py-2 rounded-3 shadow-sm"
                  style="background: linear-gradient(135deg, #4A90E2, #6AA7E6); color: #fff;">
                <i class="bi bi-book-fill me-1"></i> {{ $materi->kategori_bahasa }}
            </span>
        @elseif($materi->kategori_bahasa === 'Bahasa Inggris')
            <span class="badge d-inline-flex align-items-center px-3 py-2 rounded-3 shadow-sm"
                  style="background: linear-gradient(135deg, #28C76F, #5DD29D); color: #fff;">
                <i class="bi bi-translate me-1"></i> {{ $materi->kategori_bahasa }}
            </span>
        @elseif($materi->kategori_bahasa === 'Bahasa Jawa')
            <span class="badge d-inline-flex align-items-center px-3 py-2 rounded-3 shadow-sm"
                  style="background: linear-gradient(135deg, #F2994A, #F5A623); color: #fff;">
                <i class="bi bi-chat-dots-fill me-1"></i> {{ $materi->kategori_bahasa }}
            </span>
        @else
            <span class="badge bg-secondary">{{ $materi->kategori_bahasa ?? '-' }}</span>
        @endif
    </td>

    {{-- 📝 Deskripsi --}}
    <td>{{ Str::limit($materi->deskripsi, 50) }}</td>

    {{-- 🎓 Kelas --}}
    <td class="text-center">
        @if($materi->kelas)
            <span class="badge d-inline-flex align-items-center px-3 py-2 rounded-3 shadow-sm"
                  style="background: linear-gradient(135deg, #6A11CB, #2575FC); color: #fff;">
                <i class="bi bi-mortarboard-fill me-1"></i> {{ $materi->kelas }}
            </span>
        @else
            <span class="badge bg-secondary">Tidak Ada</span>
        @endif
    </td>

    {{-- 👤 User --}}
    <td class="text-center">
        <span class="fw-semibold text-dark">
            {{ $materi->user->nama ?? '-' }}
        </span>
    </td>

    {{-- 🔍 Preview --}}
    <td class="text-center">
        @if($materi->preview)
            <button class="btn btn-sm btn-outline-primary d-flex align-items-center justify-content-center gap-1 preview-btn"
                    data-link="{{ $materi->preview }}">
                <i class="bi bi-box-arrow-up-right"></i> Preview
            </button>
        @else
            <span class="text-muted">Tidak ada</span>
        @endif
    </td>

    {{-- ⚙️ Tombol Aksi --}}
    <td class="text-center">
        <div class="d-flex flex-column flex-md-row justify-content-center gap-2">
            <a href="{{ route('admin.materi.edit', $materi->id) }}"
               class="btn btn-sm btn-warning d-flex align-items-center gap-1">
                <i class="bi bi-pencil-square"></i> Edit
            </a>

            <button type="button"
                class="btn btn-sm btn-danger d-flex align-items-center gap-1"
                data-bs-toggle="modal"
                data-bs-target="#modalHapusMateri"
                data-materi-id="{{ $materi->id }}"
                data-materi-judul="{{ $materi->judul }}">
                <i class="bi bi-trash-fill"></i> Hapus
            </button>
        </div>
    </td>
</tr>
@empty
<tr>
    <td colspan="8" class="text-center text-muted py-3">
        <i class="bi bi-info-circle"></i> Belum ada materi ditemukan.
    </td>
</tr>
@endforelse