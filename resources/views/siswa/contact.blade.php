@extends('layouts.app-siswa')
@section('title', 'Kontak Kami')

@section('content')
<div class="container py-4 fade-in">
    {{-- 📨 Judul Halaman --}}
    <div class="text-center mb-4">
        <h3 class="fw-bold text-primary">
            <i class="bi bi-envelope-paper-heart me-2 text-primary"></i>Kontak Kami
        </h3>
        <p class="text-muted">Kami senang mendengar masukan, pertanyaan, atau saran darimu!</p>
    </div>

    {{-- ✅ Notifikasi sukses --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- ⚠️ Notifikasi error --}}
    @if ($errors->any())
        <div class="alert alert-danger shadow-sm">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            Terdapat kesalahan pada form:
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- 🧭 Form Kontak --}}
    <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
        <h4 class="text-primary fw-bold mb-3">
            <i class="bi bi-chat-left-text me-2 text-primary"></i>Tulis Pesanmu
        </h4>

        {{-- Form --}}
        @include('siswa.contact.form')
    </div>

    {{-- 📜 Riwayat Pesan --}}
    <div class="card border-0 shadow-sm rounded-4 p-4 mt-4">
        <h5 class="fw-bold text-primary mb-3">
            <i class="bi bi-clock-history me-2 text-primary"></i>Riwayat Pesan Kamu
        </h5>

        @if($contacts->isEmpty())
            <p class="text-muted text-center mb-0">Belum ada pesan yang kamu kirim.</p>
        @else
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Subjek</th>
                            <th>Pesan</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($contacts as $index => $contact)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td><span class="badge bg-primary">{{ $contact->subjek }}</span></td>
                                <td>
                                    @php
                                        $pesanPanjang = strlen($contact->pesan) > 80; // tampilkan 80 karakter dulu
                                        $pesanPendek = Str::limit($contact->pesan, 80);
                                    @endphp

                                    <span class="short-text">{{ $pesanPendek }}</span>

                                    @if($pesanPanjang)
                                        <span class="full-text d-none">{{ $contact->pesan }}</span>
                                        <button class="btn btn-link p-0 ms-1 text-decoration-none text-primary small toggle-text">
                                            Baca selengkapnya
                                        </button>
                                    @endif
                                </td>
                                <td>{{ $contact->created_at->format('d M Y, H:i') }}</td>
                            </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>
        @endif
    </div>

    {{-- 📞 Informasi Kontak Tambahan --}}
    <div class="row g-3 text-center mt-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 hover-lift" style="background:#E3F2FD;">
                <div class="card-body py-4">
                    <i class="bi bi-geo-alt-fill fs-2 text-primary mb-2"></i>
                    <h6 class="fw-bold text-primary mb-1">Alamat</h6>
                    <p class="text-muted mb-0">Jl. Raya Sayung No.12, Demak, Jawa Tengah</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 hover-lift" style="background:#FFF8E1;">
                <div class="card-body py-4">
                    <i class="bi bi-envelope-open-heart fs-2 text-warning mb-2"></i>
                    <h6 class="fw-bold text-warning mb-1">Email</h6>
                    <p class="text-muted mb-0">trilinguallearning@gmail.com</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 h-100 hover-lift" style="background:#E8F5E9;">
                <div class="card-body py-4">
                    <i class="bi bi-telephone-fill fs-2 text-success mb-2"></i>
                    <h6 class="fw-bold text-success mb-1">Telepon</h6>
                    <p class="text-muted mb-0">(+62) 812-3456-7890</p>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
document.addEventListener("DOMContentLoaded", function() {
    document.querySelectorAll(".toggle-text").forEach(function(button) {
        button.addEventListener("click", function() {
            const td = this.closest("td");
            const shortText = td.querySelector(".short-text");
            const fullText = td.querySelector(".full-text");
            
            // toggle antara singkat dan penuh
            if (fullText.classList.contains("d-none")) {
                shortText.classList.add("d-none");
                fullText.classList.remove("d-none");
                this.textContent = "Sembunyikan";
            } else {
                shortText.classList.remove("d-none");
                fullText.classList.add("d-none");
                this.textContent = "Baca selengkapnya";
            }
        });
    });
});
</script>

{{-- ✨ Animasi & Efek --}}
<style>
    .hover-lift {
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }
    .hover-lift:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 18px rgba(0, 76, 153, 0.15);
    }
    .fade-in {
        animation: fadeInUp 0.6s ease;
    }
    @keyframes fadeInUp {
        from {opacity: 0; transform: translateY(20px);}
        to {opacity: 1; transform: translateY(0);}
    }
</style>
@endsection
