@forelse($users as $user)
<tr>
    {{-- 🔢 No: nomor absolut per halaman --}}
    <td class="text-center">
        {{ ($users->currentPage() - 1) * $users->perPage() + $loop->iteration }}
    </td>

    <td class="text-center">{{ $user->nis }}</td>
    <td class="fw-semibold text-dark">{{ $user->nama }}</td>

    {{-- 🎓 Kolom Kelas --}}
    <td class="text-center">
        @if($user->kelas)
            <span class="badge d-inline-flex align-items-center px-3 py-2 rounded-3 shadow-sm"
                  style="background: linear-gradient(135deg, #4A90E2, #6AA7E6); color: #fff;">
                <i class="bi bi-mortarboard-fill me-1"></i>
                {{ $user->kelas->nama_kelas }}
            </span>
        @else
            <span class="badge d-inline-flex align-items-center px-3 py-2 rounded-3 shadow-sm"
                  style="background: linear-gradient(135deg, #A0A0A0, #C0C0C0); color: #fff;">
                <i class="bi bi-exclamation-circle-fill me-1"></i>
                Belum ada kelas
            </span>
        @endif
    </td>

    {{-- 🧩 Kolom Role --}}
    <td class="text-center">
        @if($user->role === 'admin')
            <span class="badge d-inline-flex align-items-center px-3 py-2 rounded-3 shadow-sm"
                  style="background: linear-gradient(135deg, #EA5455, #F47C7C); color: #fff;">
                <i class="bi bi-shield-lock-fill me-1"></i> Admin
            </span>
        @else
            <span class="badge d-inline-flex align-items-center px-3 py-2 rounded-3 shadow-sm"
                  style="background: linear-gradient(135deg, #28C76F, #5DD29D); color: #fff;">
                <i class="bi bi-person-fill me-1"></i> Siswa
            </span>
        @endif
    </td>

    {{-- ⚙️ Tombol Aksi --}}
    <td class="text-center">
        <div class="d-flex flex-column flex-md-row justify-content-center gap-2">
            <a href="{{ route('admin.user.edit', $user->id) }}" class="btn btn-sm btn-warning d-flex align-items-center gap-1">
                <i class="bi bi-pencil-square"></i> Edit
            </a>
            <button type="button" class="btn btn-sm btn-danger d-flex align-items-center gap-1"
                data-bs-toggle="modal" data-bs-target="#modalHapusUser"
                data-user-id="{{ $user->id }}" data-user-nama="{{ $user->nama }}">
                <i class="bi bi-trash-fill"></i> Hapus
            </button>
        </div>
    </td>
</tr>
@empty
<tr>
    <td colspan="6" class="text-center text-muted py-3">
        <i class="bi bi-info-circle"></i> Belum ada user ditemukan.
    </td>
</tr>
@endforelse