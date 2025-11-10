@forelse($kelas as $k)
<tr>
    {{-- 🔢 No: hitung nomor absolut per halaman --}}
    <td class="text-center">
        {{ ($kelas->currentPage() - 1) * $kelas->perPage() + $loop->iteration }}
    </td>

    {{-- 🏫 Nama Kelas --}}
    <td class="fw-semibold text-dark">
        <i class="bi bi-mortarboard-fill me-1 text-primary"></i> {{ $k->nama_kelas }}
    </td>

    {{-- ⚙️ Tombol Aksi --}}
    <td class="text-center">
        <div class="d-flex flex-column flex-md-row justify-content-center gap-2">
            {{-- ✏️ Tombol Edit --}}
            <a href="{{ route('admin.kelas.edit', $k->id) }}"
               class="btn btn-sm btn-warning d-flex align-items-center gap-1">
                <i class="bi bi-pencil-square"></i> Edit
            </a>

            {{-- 🗑️ Tombol Hapus --}}
            <button type="button"
                class="btn btn-sm btn-danger d-flex align-items-center gap-1"
                data-bs-toggle="modal"
                data-bs-target="#modalHapusKelas"
                data-kelas-id="{{ $k->id }}"
                data-kelas-nama="{{ $k->nama_kelas }}">
                <i class="bi bi-trash-fill"></i> Hapus
            </button>
        </div>
    </td>
</tr>
@empty
<tr>
    <td colspan="3" class="text-center text-muted py-3">
        <i class="bi bi-info-circle"></i> Belum ada data kelas ditemukan.
    </td>
</tr>
@endforelse
