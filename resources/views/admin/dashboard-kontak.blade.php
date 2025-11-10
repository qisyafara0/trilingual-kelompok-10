@extends('layouts.app-admin')
@section('title', 'Data Contact')

@section('content')
<div class="container py-4">

    {{-- ✅ Notifikasi sukses --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mt-2" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- 📨 Judul Halaman --}}
    <h3 class="mb-4 text-center fw-bold" style="color: var(--primary-color);">
        <i class="bi bi-envelope-paper-fill me-2"></i> Data Kontak
    </h3>

    {{-- 🔍 FORM FILTER --}}
    <div class="card border-0 shadow-sm p-3 mb-4" style="background-color: var(--background-color);">
        <form id="filterForm">
            <div class="row g-3 align-items-end">
                {{-- 🔎 Pencarian --}}
                <div class="col-md-5">
                    <label class="form-label fw-semibold text-dark">Cari Nama / NIS</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                        <input type="text" id="search" name="search" class="form-control" placeholder="Ketik nama atau NIS...">
                    </div>
                </div>

                {{-- 🏷️ Subjek --}}
                <div class="col-md-4">
                    <label class="form-label fw-semibold text-dark">Subjek Pesan</label>
                    <select id="subjek" name="subjek" class="form-select border-secondary">
                        <option value="">Semua</option>
                        <option value="Saran">Saran</option>
                        <option value="Kritik">Kritik</option>
                        <option value="Pertanyaan">Pertanyaan</option>
                    </select>
                </div>

                {{-- 🔁 Reset --}}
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

    {{-- 📋 Wrapper tabel kontak --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center"
             style="background: var(--primary-color); color: white;">
            <h5 class="mb-0"><i class="bi bi-table me-2"></i> Tabel Pesan Kontak</h5>
        </div>
        <div class="card-body p-0" id="contactTableWrapper">
            @include('admin.contact.table')
        </div>
    </div>
</div>

{{-- ... bagian atas file tidak berubah ... --}}

{{-- ⚙️ AJAX Filter + Pagination --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('filterForm');
    const resetBtn = document.getElementById('resetBtn');
    const tableWrapper = document.getElementById('contactTableWrapper');

    // Fetch dengan query params dari form; page di-reset ke 1 saat filter berubah
    function fetchData() {
        const formData = new FormData(form);
        const params = new URLSearchParams(formData).toString();
        const url = "{{ route('admin.kontak.index') }}" + (params ? ('?' + params + '&page=1') : '?page=1');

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
            // Setelah content baru dimasukkan, bind tombol baca selengkapnya
            if (typeof bindToggleButtons === 'function') {
                bindToggleButtons();
            }
            // Scroll ke atas tabel (opsional)
            tableWrapper.scrollIntoView({ behavior: 'smooth' });
        })
        .catch(err => {
            console.error(err);
        });
    }

    // Debounce untuk input teks
    function debounce(fn, delay) {
        let t;
        return function(...args) {
            clearTimeout(t);
            t = setTimeout(() => fn.apply(this, args), delay);
        };
    }

    // Ketik otomatis pencarian & ganti filter
    form.querySelectorAll('input, select').forEach(el => {
        if (el.type === 'text') {
            el.addEventListener('input', debounce(fetchData, 200));
        } else {
            el.addEventListener('change', fetchData);
        }
    });

    // Tombol reset
    resetBtn.addEventListener('click', () => {
        form.reset();
        fetchData();
    });

    // Event delegation untuk menangani klik pagination links di dalam wrapper
    document.addEventListener('click', function(e) {
        const a = e.target.closest('#contactTableWrapper .pagination a');
        if (!a) return;
        e.preventDefault();
        const url = a.href;
        loadUrl(url);
    });
});
</script>
@endsection
