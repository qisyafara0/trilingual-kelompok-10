@forelse($contacts as $contact)
    @php
        $gradient = match($contact->subjek) {
            'Saran' => 'linear-gradient(135deg, #28C76F, #5DD29D)',
            'Kritik' => 'linear-gradient(135deg, #EA5455, #F47C7C)',
            'Pertanyaan' => 'linear-gradient(135deg, #4A90E2, #6AA7E6)',
            default => 'linear-gradient(135deg, #A0A0A0, #C0C0C0)',
        };
    @endphp
    <tr>
        {{-- 🔢 No: nomor absolut per halaman --}}
        <td class="text-center fw-semibold text-secondary">
            {{ ($contacts->currentPage() - 1) * $contacts->perPage() + $loop->iteration }}
        </td>

        {{-- 🧍‍♂️ NIS --}}
        <td class="text-center">{{ $contact->user->nis ?? '-' }}</td>

        {{-- 👤 Nama --}}
        <td class="fw-semibold text-dark">{{ $contact->user->nama ?? '-' }}</td>

        {{-- 📧 Email --}}
        <td class="text-dark">{{ $contact->email ?? '-' }}</td>

        {{-- 🏷️ Jenis Pesan --}}
        <td class="text-center">
            <span class="badge d-inline-flex align-items-center px-3 py-2 rounded-3 shadow-sm"
                  style="background: {{ $gradient }}; color: #fff;">
                <i class="bi bi-tag-fill me-1"></i> {{ $contact->subjek }}
            </span>
        </td>

        {{-- 💬 Isi Pesan --}}
        <td class="text-start">
            @php
                $pesanPanjang = strlen($contact->pesan) > 60;
                $pesanPendek = Str::limit($contact->pesan, 60);
            @endphp

            <span class="short-text">{{ $pesanPendek }}</span>

            @if($pesanPanjang)
                <span class="full-text d-none">{{ $contact->pesan }}</span>
                <button class="btn btn-link p-0 ms-1 text-decoration-none text-primary small toggle-text">
                    Baca selengkapnya
                </button>
            @endif
        </td>
    </tr>
@empty
    <tr>
        <td colspan="6" class="text-center text-muted py-4">
            <i class="bi bi-inbox fs-5"></i><br>
            Belum ada pesan ditemukan.
        </td>
    </tr>
@endforelse