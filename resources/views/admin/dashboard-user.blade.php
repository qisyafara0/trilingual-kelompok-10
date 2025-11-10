@extends('layouts.app-admin')
@section('title', 'Data User')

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
        <i class="bi bi-people-fill me-2"></i> Data User
    </h3>

    {{-- 🔍 FORM FILTER --}}
    <div class="card border-0 shadow-sm p-3 mb-4" style="background-color: var(--background-color);">
        <form id="filterForm">
            <div class="row g-3 align-items-end">
                {{-- 🔎 Pencarian --}}
                <div class="col-md-4">
                    <label for="search" class="form-label fw-semibold text-dark">Cari Nama atau NIS</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light"><i class="bi bi-search"></i></span>
                        <input type="text" id="search" name="search" class="form-control"
                               placeholder="Ketik nama atau NIS...">
                    </div>
                </div>

                {{-- 🎭 Role --}}
                <div class="col-md-3">
                    <label for="role" class="form-label fw-semibold text-dark">Role</label>
                    <select name="role" id="role" class="form-select border-secondary">
                        <option value="">Semua Role</option>
                        <option value="admin">Admin</option>
                        <option value="siswa">Siswa</option>
                    </select>
                </div>

                {{-- 🎓 Kelas --}}
                <div class="col-md-3">
                    <label for="kelas" class="form-label fw-semibold text-dark">Kelas</label>
                    <select name="kelas" id="kelas" class="form-select border-secondary">
                        <option value="">Semua Kelas</option>
                        @foreach($kelas as $k)
                            <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
                        @endforeach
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

    {{-- 📋 Wrapper tabel user --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center"
             style="background: var(--primary-color); color: white;">
            <h5 class="mb-0"><i class="bi bi-table me-2"></i> Tabel User</h5>
            <a href="{{ route('admin.user.create') }}" class="btn btn-light text-dark fw-semibold d-flex align-items-center gap-2">
                <i class="bi bi-person-plus-fill"></i> Tambah User
            </a>
        </div>
        <div class="card-body p-0" id="userTableWrapper">
            @include('admin.user.table')
        </div>
    </div>
</div>

{{-- ================== SCRIPT AJAX ================== --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const filterForm = document.getElementById('filterForm');
    const searchInput = document.getElementById('search');
    const roleSelect = document.getElementById('role');
    const kelasSelect = document.getElementById('kelas');
    const resetBtn = document.getElementById('resetBtn');
    const tableWrapper = document.getElementById('userTableWrapper');
    const baseUrl = "{{ route('admin.user.index') }}";

    let typingTimer;
    const delay = 300;
    let abortController = null;

    filterForm.addEventListener('submit', e => e.preventDefault());
    searchInput.addEventListener('keydown', e => { if (e.key === 'Enter') e.preventDefault(); });

    // Generic loader for a URL (dipakai untuk pagination links & fetch filter)
    function loadUrl(url) {
        if (abortController) abortController.abort();
        abortController = new AbortController();

        fetch(url, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            signal: abortController.signal
        })
        .then(res => {
            if (!res.ok) throw new Error('Network response was not ok');
            return res.text();
        })
        .then(html => {
            // ganti seluruh wrapper (termasuk pagination & modal partial)
            tableWrapper.innerHTML = html;
            // bind ulang modal hapus yang ada di partial table
            if (typeof bindModalHapus === 'function') bindModalHapus();
        })
        .catch(err => {
            if (err.name === 'AbortError') {
                // request dibatalkan, diamkan
                return;
            }
            console.error('[AJAX] Fetch error:', err);
        });
    }

    // Fetch berdasarkan form filter; reset ke page 1 saat filter berubah
    function fetchUsers() {
        const search = searchInput.value.trim();
        const role = roleSelect.value;
        const kelas = kelasSelect.value;

        const params = new URLSearchParams();
        if (search) params.set('search', search);
        if (role) params.set('role', role);
        if (kelas) params.set('kelas', kelas);
        // reset page ke 1 saat filter berubah
        params.set('page', '1');

        const url = baseUrl + (params.toString() ? ('?' + params.toString()) : '');
        loadUrl(url);
    }

    // Debounce util
    function debounce(fn, t = delay) {
        let timer;
        return function(...args) {
            clearTimeout(timer);
            timer = setTimeout(() => fn.apply(this, args), t);
        };
    }

    // Event listener pencarian & filter (dengan debounce)
    searchInput.addEventListener('input', debounce(fetchUsers, 300));
    roleSelect.addEventListener('change', fetchUsers);
    kelasSelect.addEventListener('change', fetchUsers);

    // Reset tombol
    resetBtn.addEventListener('click', () => {
        searchInput.value = '';
        roleSelect.value = '';
        kelasSelect.value = '';
        fetchUsers();
        searchInput.focus();
    });

    // Event delegation untuk menangani klik pagination links di dalam wrapper
    document.addEventListener('click', function(e) {
        const a = e.target.closest('#userTableWrapper .pagination a');
        if (!a) return;
        e.preventDefault();
        const url = a.href;
        loadUrl(url);
    });
});
</script>
@endsection