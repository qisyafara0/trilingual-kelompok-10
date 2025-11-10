@extends('layouts.app-admin')
@section('title', 'Data Kelas')

@section('content')
<div class="container py-4">

    {{-- ✅ Notifikasi sukses --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mt-2" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- 🏫 Judul Halaman --}}
    <h3 class="mb-4 text-center fw-bold" style="color: var(--primary-color);">
        <i class="bi bi-door-open me-2"></i> Data Kelas
    </h3>

    {{-- 🔍 FORM FILTER --}}
    <div class="card border-0 shadow-sm p-3 mb-4" style="background-color: var(--background-color);">
        <form id="filterForm">
            <div class="row g-3 align-items-end">

                {{-- 🔎 Pencarian Nama Kelas --}}
                <div class="col-md-5">
                    <label for="search" class="form-label fw-semibold text-dark">Cari Nama Kelas</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                        <input type="text" id="search" name="search" class="form-control"
                               placeholder="Contoh: XI PPLG 2...">
                    </div>
                </div>

                {{-- 🏷️ Filter Jurusan --}}
                <div class="col-md-4">
                    <label for="jurusan" class="form-label fw-semibold text-dark">Jurusan</label>
                    <select id="jurusan" name="jurusan" class="form-select border-secondary">
                        <option value="">Semua Jurusan</option>
                        <option value="PPLG">PPLG</option>
                        <option value="Kuliner">Kuliner</option>
                        <option value="TO">TO</option>
                        <option value="TPFL">TPFL</option>
                        <option value="Busana">Busana</option>
                    </select>
                </div>

                {{-- 🔁 Tombol Reset --}}
                <div class="col-md-3 d-flex">
                    <button type="button" id="resetBtn"
                        class="btn w-100 text-light fw-semibold"
                        style="background-color: var(--primary-color);">
                        <i class="bi bi-arrow-clockwise me-1"></i> Reset
                    </button>
                </div>
            </div>
        </form>
    </div>

    {{-- 📋 Wrapper tabel kelas --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center"
             style="background: var(--primary-color); color: white;">
            <h5 class="mb-0"><i class="bi bi-table me-2"></i> Tabel Kelas</h5>
            <a href="{{ route('admin.kelas.create') }}"
               class="btn btn-light text-dark fw-semibold d-flex align-items-center gap-2">
                <i class="bi bi-plus-circle-fill"></i> Tambah Kelas
            </a>
        </div>
        <div class="card-body p-0" id="kelasTableWrapper">
            @include('admin.kelas.table')
        </div>
    </div>
</div>

{{-- ... bagian atas file tidak berubah ... --}}

{{-- 🔁 AJAX Filter + Pagination --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('filterForm');
    const resetBtn = document.getElementById('resetBtn');
    const tableWrapper = document.getElementById('kelasTableWrapper');

    // Fetch dengan query params dari form; page di-reset ke 1 saat filter berubah
    function fetchData() {
        const formData = new FormData(form);
        const params = new URLSearchParams(formData).toString();
        const url = "{{ route('admin.kelas.index') }}" + (params ? ('?' + params + '&page=1') : '?page=1');

        loadUrl(url);
    }

    // Load URL via AJAX dan replace isi tableWrapper
    function loadUrl(url) {
        fetch(url, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(res => {
            if (!res.ok) throw new Error('Network response was not ok');
            return res.text();
        })
        .then(html => {
            tableWrapper.innerHTML = html;
            // Karena konten baru dimasukkan, fokus pada scroll ke atas tabel (opsional)
            tableWrapper.scrollIntoView({ behavior: 'smooth' });
        })
        .catch(err => {
            console.error(err);
        });
    }

    // Ketik otomatis pencarian & ganti filter
    form.querySelectorAll('input, select').forEach(el => {
        // untuk input teks, debounce agar tidak terlalu banyak request (200ms)
        if (el.type === 'text') {
            let timeout;
            el.addEventListener('input', () => {
                clearTimeout(timeout);
                timeout = setTimeout(fetchData, 200);
            });
        } else {
            el.addEventListener('change', fetchData);
        }
    });

    // Tombol reset
    resetBtn.addEventListener('click', () => {
        form.reset();
        fetchData();
    });

    // Event delegation untuk menangani klik pagination links
    document.addEventListener('click', function(e) {
        const a = e.target.closest('#kelasTableWrapper .pagination a');
        if (!a) return;
        e.preventDefault();

        // Jika link pagination mengandung query params, kita pakai langsung
        const url = a.href;
        loadUrl(url);
    });
});
</script>

@endsection
