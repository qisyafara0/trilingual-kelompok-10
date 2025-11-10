@csrf

{{-- 📘 Judul Materi --}}
<div class="mb-3">
    <label for="judul" class="form-label fw-semibold text-primary">
        <i ></i>Judul Materi
    </label>
    <div class="input-group">
        <span class="input-group-text bg-light text-primary border-0">
            <i class="bi bi-fonts"></i>
        </span>
        <input type="text" 
               class="form-control shadow-sm border-0 bg-light @error('judul') is-invalid @enderror" 
               id="judul" 
               name="judul" 
               value="{{ old('judul', $materi->judul ?? '') }}" 
               required>
    </div>
    @error('judul')
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror
</div>

{{-- 📝 Deskripsi --}}
<div class="mb-3">
    <label for="deskripsi" class="form-label fw-semibold text-primary">
        <i ></i>Deskripsi
    </label>
    <div class="input-group">
        <span class="input-group-text bg-light text-primary border-0">
            <i class="bi bi-textarea-t"></i>
        </span>
        <textarea class="form-control shadow-sm border-0 bg-light @error('deskripsi') is-invalid @enderror" 
                  id="deskripsi" 
                  name="deskripsi" 
                  rows="4" 
                  required>{{ old('deskripsi', $materi->deskripsi ?? '') }}</textarea>
    </div>
    @error('deskripsi')
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror
</div>

{{-- 🧩 Kategori Bahasa & 🎓 Kelas --}}
<div class="row">
    <div class="col-md-6 mb-3">
        <label for="kategori_bahasa" class="form-label fw-semibold text-primary">
            <i ></i>Kategori Bahasa
        </label>
        <div class="input-group">
            <span class="input-group-text bg-light text-primary border-0">
                <i class="bi bi-flag"></i>
            </span>
            <select class="form-select shadow-sm border-0 bg-light @error('kategori_bahasa') is-invalid @enderror" 
                    id="kategori_bahasa" 
                    name="kategori_bahasa" 
                    required>
                <option value="" disabled {{ old('kategori_bahasa', $materi->kategori_bahasa ?? '') == '' ? 'selected' : '' }}>-- Pilih Bahasa --</option>
                <option value="Bahasa Indonesia" {{ old('kategori_bahasa', $materi->kategori_bahasa ?? '') == 'Bahasa Indonesia' ? 'selected' : '' }}>Bahasa Indonesia</option>
                <option value="Bahasa Inggris" {{ old('kategori_bahasa', $materi->kategori_bahasa ?? '') == 'Bahasa Inggris' ? 'selected' : '' }}>Bahasa Inggris</option>
                <option value="Bahasa Jawa" {{ old('kategori_bahasa', $materi->kategori_bahasa ?? '') == 'Bahasa Jawa' ? 'selected' : '' }}>Bahasa Jawa</option>
            </select>
        </div>
        @error('kategori_bahasa')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>
    
    <div class="col-md-6 mb-3">
        <label for="kelas" class="form-label fw-semibold text-primary">
            <i ></i>Kelas
        </label>
        <div class="input-group">
            <span class="input-group-text bg-light text-primary border-0">
                <i class="bi bi-people-fill"></i>
            </span>
            <select class="form-select shadow-sm border-0 bg-light @error('kelas') is-invalid @enderror" 
                    id="kelas" 
                    name="kelas" 
                    required>
                <option value="" disabled {{ old('kelas', $materi->kelas ?? '') == '' ? 'selected' : '' }}>-- Pilih Kelas --</option>
                <option value="X" {{ old('kelas', $materi->kelas ?? '') == 'X' ? 'selected' : '' }}>X</option>
                <option value="XI" {{ old('kelas', $materi->kelas ?? '') == 'XI' ? 'selected' : '' }}>XI</option>
                <option value="XII" {{ old('kelas', $materi->kelas ?? '') == 'XII' ? 'selected' : '' }}>XII</option>
            </select>
        </div>
        @error('kelas')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>
</div>

{{-- 🔗 Preview URL --}}
<div class="mb-3">
    <label for="preview" class="form-label fw-semibold text-primary">
        <i ></i>Preview URL
    </label>
    <div class="input-group">
        <span class="input-group-text bg-light text-primary border-0">
            <i class="bi bi-file-earmark-pdf-fill"></i>
        </span>
        <input type="text" 
               class="form-control shadow-sm border-0 bg-light @error('preview') is-invalid @enderror" 
               id="preview" 
               name="preview" 
               value="{{ old('preview', $materi->preview ?? '') }}">
    </div>
    @error('preview')
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror
</div>

{{-- 🔘 Tombol --}}
<div class="text-end mt-4">
    <a href="{{ route('admin.materi.index') }}" class="btn btn-secondary fw-semibold shadow-sm px-4 me-2 rounded-pill hover-glow">
        <i class="bi bi-arrow-left-circle me-1"></i> Batal
    </a>
    <button type="submit" class="btn btn-warning text-dark fw-semibold shadow-sm px-4 rounded-pill hover-glow" id="btnSubmitMateri">
        <i class="bi bi-save-fill me-1"></i> {{ isset($materi) ? 'Update' : 'Simpan' }}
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
    .fade-in {
        animation: fadeInUp 0.5s ease;
    }
    @keyframes fadeInUp {
        from {opacity: 0; transform: translateY(10px);}
        to {opacity: 1; transform: translateY(0);}
    }
    .input-group-text {
        border-radius: 0.5rem 0 0 0.5rem;
    }
</style>

{{-- ⚠️ Validasi URL Preview --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.querySelector('form');
    const btnSubmit = document.getElementById('btnSubmitMateri');
    const previewInput = document.getElementById('preview');
    let isSubmitting = false;

    form.addEventListener('submit', function (e) {
        if (isSubmitting) return;
        const pdfUrl = previewInput.value.trim();
        if (!pdfUrl) return;
        if (!isValidUrl(pdfUrl)) {
            e.preventDefault();
            showInvalidUrlWarning();
            return;
        }

        e.preventDefault();
        fetch(pdfUrl, { method: 'HEAD' })
            .then(function(response) {
                if (response.ok) {
                    isSubmitting = true;
                    form.submit();
                } else showPdfWarning();
            })
            .catch(showPdfWarning);
    });

    function isValidUrl(url) {
        try {
            let u = new URL(url);
            return u.protocol === "http:" || u.protocol === "https:";
        } catch (_) {
            return false;
        }
    }
    function showPdfWarning() {
        new bootstrap.Modal(document.getElementById('modalPdfWarning')).show();
    }
    function showInvalidUrlWarning() {
        new bootstrap.Modal(document.getElementById('modalInvalidUrl')).show();
    }
});
</script>

<!-- 🟡 Modal Warning PDF -->
<div class="modal fade" id="modalPdfWarning" tabindex="-1" aria-labelledby="modalPdfWarningLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-warning">
        <h5 class="modal-title" id="modalPdfWarningLabel"><i class="bi bi-exclamation-triangle-fill me-2"></i>PDF Tidak Bisa Diakses</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        File PDF pada field Preview tidak dapat diakses. Pastikan link sudah benar dan file tersedia.
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>

<!-- 🔴 Modal Warning Invalid URL -->
<div class="modal fade" id="modalInvalidUrl" tabindex="-1" aria-labelledby="modalInvalidUrlLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title" id="modalInvalidUrlLabel"><i class="bi bi-x-circle-fill me-2"></i>URL Tidak Valid</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        Mohon masukkan link URL yang valid pada field Preview (harus diawali dengan <b>http://</b> atau <b>https://</b>).
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>
