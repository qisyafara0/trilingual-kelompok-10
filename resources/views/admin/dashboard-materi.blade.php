@extends('layouts.app-admin')
@section('title', 'Data Materi')

@section('content')
<div class="container py-4">
{{-- ✅ Notifikasi sukses --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mt-2" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <h3 class="mb-4 text-center fw-bold" style="color: var(--primary-color);">
        <i class="bi bi-journal-text me-2"></i> Data Materi
    </h3>

    {{-- 🔍 FORM FILTER --}}
    <div class="card border-0 shadow-sm p-3 mb-4" style="background-color: var(--background-color);">
        <form id="filterForm">
            <div class="row g-3 align-items-end">
                {{-- 🔎 Pencarian Judul --}}
                <div class="col-md-4">
                    <label for="search" class="form-label fw-semibold text-dark">Cari Judul</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                        <input type="text" id="search" name="search" class="form-control"
                               placeholder="Ketik judul materi...">
                    </div>
                </div>

                {{-- 🎓 Kelas --}}
                <div class="col-md-3">
                    <label for="kelas" class="form-label fw-semibold text-dark">Kelas</label>
                    <select id="kelas" name="kelas" class="form-select border-secondary">
                        <option value="">Semua Kelas</option>
                        <option value="X">X</option>
                        <option value="XI">XI</option>
                        <option value="XII">XII</option>
                    </select>
                </div>

                {{-- 🗣️ Bahasa --}}
                <div class="col-md-3">
                    <label for="kategori_bahasa" class="form-label fw-semibold text-dark">Kategori Bahasa</label>
                    <select id="kategori_bahasa" name="kategori_bahasa" class="form-select border-secondary">
                        <option value="">Semua Bahasa</option>
                        <option value="Bahasa Indonesia">Bahasa Indonesia</option>
                        <option value="Bahasa Inggris">Bahasa Inggris</option>
                        <option value="Bahasa Jawa">Bahasa Jawa</option>
                    </select>
                </div>

                {{-- 🔁 Tombol Reset --}}
                <div class="col-md-2 d-flex">
                    <button type="button" id="resetBtn"
                        class="btn w-100 text-light fw-semibold"
                        style="background-color: var(--primary-color);">
                        <i class="bi bi-arrow-clockwise me-1"></i> Reset
                    </button>
                </div>
            </div>
        </form>
    </div>
    {{-- 📋 Wrapper tabel materi --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center"
             style="background: var(--primary-color); color: white;">
            <h5 class="mb-0"><i class="bi bi-table me-2"></i> Tabel Materi</h5>
            <a href="{{ route('admin.materi.create') }}" class="btn btn-light text-dark fw-semibold d-flex align-items-center gap-2">
                <i class="bi bi-plus-circle-fill"></i> Tambah Materi
            </a>
        </div>
        <div class="card-body p-0" id="materiTableWrapper">
            @include('admin.materi.table')
        </div>
    </div>

    {{-- ... modal warning di sini boleh dihapus karena sudah ada di table partial, tapi jika Anda ingin tetap, pastikan tidak duplikat ID ... --}}

</div>

{{-- ✅ AJAX Script --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('search');
    const kelasSelect = document.getElementById('kelas');
    const bahasaSelect = document.getElementById('kategori_bahasa');
    const resetBtn = document.getElementById('resetBtn');
    const tableWrapper = document.getElementById('materiTableWrapper');

    // load URL via AJAX and replace wrapper content
    function loadUrl(url) {
        fetch(url, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(res => {
            if (!res.ok) throw new Error('Network response was not ok');
            return res.text();
        })
        .then(html => {
            tableWrapper.innerHTML = html;
            // Setelah dimasukkan, bind ulang tombol preview & modal
            if (typeof bindPreviewButtons === 'function') bindPreviewButtons();
            if (typeof bindModalHapus === 'function') bindModalHapus();
            // scroll ke tabel (opsional)
            tableWrapper.scrollIntoView({ behavior: 'smooth' });
        })
        .catch(err => console.error(err));
    }

    // Fetch berdasarkan form filter; reset ke page 1 saat filter berubah
    function fetchMateri() {
        const search = encodeURIComponent(searchInput.value || '');
        const kelas = encodeURIComponent(kelasSelect.value || '');
        const kategori_bahasa = encodeURIComponent(bahasaSelect.value || '');
        const params = `search=${search}&kelas=${kelas}&kategori_bahasa=${kategori_bahasa}&page=1`;
        const url = `{{ route('admin.materi.index') }}?${params}`;
        loadUrl(url);
    }

    // Debounce util
    function debounce(fn, delay = 250) {
        let t;
        return function(...args) {
            clearTimeout(t);
            t = setTimeout(() => fn.apply(this, args), delay);
        }
    }

    // Event listener pencarian & filter
    searchInput.addEventListener('input', debounce(fetchMateri, 250));
    kelasSelect.addEventListener('change', fetchMateri);
    bahasaSelect.addEventListener('change', fetchMateri);

    // Reset tombol
    resetBtn.addEventListener('click', function() {
        searchInput.value = '';
        kelasSelect.value = '';
        bahasaSelect.value = '';
        fetchMateri();
    });

    // Event delegation untuk menangani klik pagination links di dalam wrapper
    document.addEventListener('click', function(e) {
        const a = e.target.closest('#materiTableWrapper .pagination a');
        if (!a) return;
        e.preventDefault();
        loadUrl(a.href);
    });
});
</script>

{{-- Modal hapus binding masih di-bind dalam partial/table setelah replacement --}}
@endsection