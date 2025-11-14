{{-- 🌟 Form Kontak --}}
<form action="{{ route('siswa.contact.store') }}" method="POST" class="fade-in">
    @csrf

    {{-- Email --}}
    <div class="mb-3">
        <label for="email" class="form-label fw-semibold text-primary">
            <i></i>Email (opsional)
        </label>
        <div class="input-group">
            <span class="input-group-text bg-light text-primary border-0">
                <i class="bi bi-envelope-fill"></i>
            </span>
            <input type="email" name="email" id="email" class="form-control shadow-sm border-0 bg-light"
                value="{{ old('email') }}" placeholder="contoh: nama@gmail.com">
        </div>
    </div>

    {{-- Subjek --}}
    <div class="mb-3">
        <label for="subjek" class="form-label fw-semibold text-primary">
            <i ></i>Subjek
        </label>
        <div class="input-group">
            <span class="input-group-text bg-light text-primary border-0">
                <i class="bi bi-list-task"></i>
            </span>
            <select name="subjek" id="subjek" class="form-select shadow-sm border-0 bg-light" required>
                <option value="">-- Pilih Subjek --</option>
                <option value="Saran" {{ old('subjek')=='Saran' ? 'selected' : '' }}>Saran</option>
                <option value="Kritik" {{ old('subjek')=='Kritik' ? 'selected' : '' }}>Kritik</option>
                <option value="Pertanyaan" {{ old('subjek')=='Pertanyaan' ? 'selected' : '' }}>Pertanyaan</option>
            </select>
        </div>
    </div>

    {{-- Pesan --}}
    <div class="mb-3">
        <label for="pesan" class="form-label fw-semibold text-primary">
            <i ></i>Pesan
        </label>
        <div class="input-group">
            <span class="input-group-text bg-light text-primary border-0 align-start">
                <i class="bi bi-pencil-square mt-1"></i>
            </span>
            <textarea name="pesan" id="pesan" class="form-control shadow-sm border-0 bg-light" rows="5" required
                placeholder="Tulis pesanmu di sini...">{{ old('pesan') }}</textarea>
        </div>
    </div>

    {{-- Tombol Kirim --}}
    <div class="text-end">
        <button type="submit" class="btn btn-primary rounded-pill px-4 py-2 fw-semibold shadow-sm hover-glow btn-style5">
            <i class="bi bi-send-fill me-1 text-warning"></i>Kirim Pesan
        </button>
    </div>
</form>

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
</style>
