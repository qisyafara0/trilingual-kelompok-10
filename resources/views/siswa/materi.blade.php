@extends('layouts.app-siswa')
@section('title', 'Daftar Materi')

@section('content')
<div class="container-md py-4">

    {{-- 🌟 Judul Halaman --}}
    <div class="text-center mb-4 fade-in">
        <h3 class="fw-bold mb-1" style="color: var(--primary-color);">
            <i class="bi bi-journal-text me-2"></i>Daftar Materi
        </h3>
        <p class="text-muted mb-0">Jelajahi materi pembelajaran Bahasa Indonesia, Jawa, dan Inggris!</p>
    </div>

    {{-- 🔍 Form Filter Materi --}}
    <div class="card shadow-sm border-0 mb-4  fade-in" style="background: #f9fafb;">
        <div class="card-body">
            <form id="filterForm">
                <div class="row g-3 align-items-end">

                    {{-- 🔤 Pencarian Judul --}}
                    <div class="col-md-4">
                        <label for="search" class="form-label fw-semibold text-primary">
                            <i class="bi bi-search me-1"></i>Cari Judul Materi
                        </label>
                        <input type="text" id="search" name="search" class="form-control shadow-sm"
                            value="{{ request('search') }}"
                            placeholder="Contoh: Narrative, Teks Eksposisi, dll...">
                    </div>

                    {{-- 🗣️ Bahasa --}}
                    <div class="col-md-3">
                        <label for="kategori_bahasa" class="form-label fw-semibold text-primary">
                            <i class="bi bi-translate me-1"></i>Bahasa
                        </label>
                        <select id="kategori_bahasa" name="kategori_bahasa" class="form-select shadow-sm">
                            <option value="">Semua Bahasa</option>
                            <option value="Bahasa Indonesia" {{ request('kategori_bahasa') == 'Bahasa Indonesia' ? 'selected' : '' }}>Bahasa Indonesia</option>
                            <option value="Bahasa Inggris" {{ request('kategori_bahasa') == 'Bahasa Inggris' ? 'selected' : '' }}>Bahasa Inggris</option>
                            <option value="Bahasa Jawa" {{ request('kategori_bahasa') == 'Bahasa Jawa' ? 'selected' : '' }}>Bahasa Jawa</option>
                        </select>
                    </div>

                    {{-- 🏫 Kelas --}}
                    <div class="col-md-3">
                        <label for="kelas" class="form-label fw-semibold text-primary">
                            <i class="bi bi-mortarboard me-1"></i>Kelas
                        </label>
                        <select id="kelas" name="kelas" class="form-select shadow-sm">
                            <option value="">Semua Kelas</option>
                            <option value="X" {{ request('kelas') == 'X' ? 'selected' : '' }}>Kelas X</option>
                            <option value="XI" {{ request('kelas') == 'XI' ? 'selected' : '' }}>Kelas XI</option>
                            <option value="XII" {{ request('kelas') == 'XII' ? 'selected' : '' }}>Kelas XII</option>
                        </select>
                    </div>

                    {{-- 🔄 Tombol Reset --}}
                    <div class="col-md-2 d-flex gap-2">
                        <label class="form-label fw-semibold text-white">_</label>
                        <button type="button" id="resetBtn" 
                                class="btn w-100 fw-semibold shadow-sm"
                                style="background-color: var(--accent-color); color: #fff;">
                            <i class="bi bi-arrow-counterclockwise me-1"></i>Reset
                        </button>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- 📚 Daftar Materi --}}
    <div id="materiList" class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4  fade-in">
        @include('partials.materi_grid', ['materis' => $materis])
    </div>

    {{-- 🔢 Pagination --}}
    <div class="d-flex justify-content-center mt-4  fade-in" id="pagination">
        {{ $materis->withQueryString()->links('pagination::bootstrap-5') }}
    </div>

</div>



{{-- JavaScript AJAX --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('search');
    const kategoriSelect = document.getElementById('kategori_bahasa');
    const kelasSelect = document.getElementById('kelas');
    const resetBtn = document.getElementById('resetBtn');
    const materiList = document.getElementById('materiList');
    const pagination = document.getElementById('pagination');

    // Fungsi ambil data
    function fetchMateri() {
        let params = new URLSearchParams({
            search: searchInput.value,
            kategori_bahasa: kategoriSelect.value,
            kelas: kelasSelect.value
        });

        fetch(`{{ route('siswa.materi.index') }}?${params.toString()}`, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(res => res.text())
        .then(html => {
            materiList.innerHTML = html;
            pagination.innerHTML = ''; // hilangkan pagination biar gak duplikat
        })
        .catch(err => console.error('Gagal ambil data:', err));
    }

    // 🔍 Live search (tanpa enter)
    let typingTimer;
    const delay = 400; // delay 0.4 detik biar gak spam request

    searchInput.addEventListener('keyup', () => {
        clearTimeout(typingTimer);
        typingTimer = setTimeout(fetchMateri, delay);
    });

    // Filter otomatis saat dropdown berubah
    kategoriSelect.addEventListener('change', fetchMateri);
    kelasSelect.addEventListener('change', fetchMateri);

    // Tombol reset
    resetBtn.addEventListener('click', function() {
        window.location.href = '{{ route('siswa.materi.index') }}';
    });
});
</script>
@endsection
