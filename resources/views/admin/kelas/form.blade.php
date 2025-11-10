@csrf

{{-- 🏫 Nama Kelas --}}
<div class="mb-3">
    <label for="nama_kelas" class="form-label fw-semibold text-primary">
        <i></i>Nama Kelas
    </label>
    <div class="input-group">
        <span class="input-group-text bg-light text-primary border-0">
            <i class="bi bi-mortarboard-fill"></i>
        </span>
        <input type="text"
               class="form-control shadow-sm border-0 bg-light @error('nama_kelas') is-invalid @enderror"
               id="nama_kelas"
               name="nama_kelas"
               value="{{ old('nama_kelas', $kelas->nama_kelas ?? '') }}"
               required>
    </div>
    @error('nama_kelas')
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror
</div>

{{-- 🔘 Tombol Aksi --}}
<div class="text-end mt-4">
    <a href="{{ route('admin.kelas.index') }}" class="btn btn-secondary fw-semibold shadow-sm px-4 me-2 rounded-pill hover-glow">
        <i class="bi bi-arrow-left-circle me-1"></i> Batal
    </a>
    <button type="submit" class="btn btn-warning text-dark fw-semibold shadow-sm px-4 rounded-pill hover-glow">
        <i class="bi bi-save-fill me-1"></i> {{ isset($kelas) ? 'Update' : 'Simpan' }}
    </button>
</div>

{{-- ✨ Styling tambahan --}}
<style>
    .form-control:focus, .form-select:focus {
        box-shadow: 0 0 0 0.2rem rgba(25, 118, 210, 0.25);
        border-color: #1976d2;
    }
    .hover-glow {
        transition: all 0.25s ease;
    }
    .hover-glow:hover {
        box-shadow: 0 0 10px rgba(255, 193, 7, 0.5);
        transform: translateY(-2px);
    }
    .input-group-text {
        border-radius: 0.5rem 0 0 0.5rem;
    }
</style>
