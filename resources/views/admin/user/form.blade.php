@csrf

    {{-- 🧾 NIS --}}
    <div class="mb-3">
        <label for="nis" class="form-label fw-semibold text-primary">
            <i ></i>NIS
        </label>
        <div class="input-group">
            <span class="input-group-text bg-light text-primary border-0">
                <i class="bi bi-person-badge-fill"></i>
            </span>
            <input type="text" 
                   class="form-control shadow-sm border-0 bg-light @error('nis') is-invalid @enderror" 
                   id="nis" 
                   name="nis" 
                   value="{{ old('nis', $user->nis ?? '') }}" 
                   required>
        </div>
        @error('nis')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>

    {{-- 👤 Nama --}}
    <div class="mb-3">
        <label for="nama" class="form-label fw-semibold text-primary">
            <i ></i>Nama
        </label>
        <div class="input-group">
            <span class="input-group-text bg-light text-primary border-0">
                <i class="bi bi-person-lines-fill"></i>
            </span>
            <input type="text" 
                   class="form-control shadow-sm border-0 bg-light @error('nama') is-invalid @enderror" 
                   id="nama" 
                   name="nama" 
                   value="{{ old('nama', $user->nama ?? '') }}" 
                   required>
        </div>
        @error('nama')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>

    {{-- 🔐 Password (hanya muncul saat tambah user baru) --}}
    <div class="mb-3" style="{{ isset($user) ? 'display: none;' : '' }}">                
        <label for="password" class="form-label fw-semibold text-primary">
            <i ></i>Password
        </label>
        <div class="input-group">
            <span class="input-group-text bg-light text-primary border-0">
                <i class="bi bi-key-fill"></i>
            </span>
            <input type="text" 
                   class="form-control shadow-sm border-0 bg-light @error('password') is-invalid @enderror" 
                   id="password" 
                   name="password" 
                   {{ isset($user) ? '' : 'required' }}>
        </div>
        @error('password')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>

    {{-- 🧩 Role --}}
    <div class="mb-3">
        <label for="role" class="form-label fw-semibold text-primary">
            <i></i>Role
        </label>
        <div class="input-group">
            <span class="input-group-text bg-light text-primary border-0">
                <i class="bi bi-person-badge"></i>
            </span>
            <select class="form-select shadow-sm border-0 bg-light @error('role') is-invalid @enderror" 
                    id="role" 
                    name="role" required>
                <option value="" disabled {{ old('role', $user->role ?? '') == '' ? 'selected' : '' }}>-- Pilih Role --</option>
                <option value="siswa" {{ old('role', $user->role ?? '') == 'siswa' ? 'selected' : '' }}>Siswa</option>
                <option value="admin" {{ old('role', $user->role ?? '') == 'admin' ? 'selected' : '' }}>Admin</option>
            </select>
        </div>
        @error('role')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror
    </div>

    {{-- 🎓 Kelas --}}
    <div class="mb-3" id="kelas-wrapper">
        <label for="kelas_id" class="form-label fw-semibold text-primary">
            <i ></i>Kelas
        </label>
        <div class="input-group">
            <span class="input-group-text bg-light text-primary border-0">
                <i class="bi bi-building"></i>
            </span>
            <select id="kelas_id" name="kelas_id" class="form-select shadow-sm border-0 bg-light">
                <option value="" disabled selected>-- Pilih Kelas --</option>
                @foreach($kelas as $k)
                    <option value="{{ $k->id }}" {{ old('kelas_id', $user->kelas_id ?? '') == $k->id ? 'selected' : '' }}>
                        {{ $k->nama_kelas }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    {{-- 🔘 Tombol --}}
    <div class="text-end mt-4">
        <a href="{{ route('admin.user.index') }}" class="btn btn-secondary fw-semibold shadow-sm px-4 me-2 rounded-pill hover-glow">
            <i class="bi bi-arrow-left-circle me-1"></i> Batal
        </a>
        <button type="submit" class="btn btn-warning text-dark fw-semibold shadow-sm px-4 rounded-pill hover-glow">
            <i class="bi bi-save-fill me-1"></i> {{ isset($user) ? 'Update' : 'Simpan' }}
        </button>
    </div>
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

<!-- JavaScript untuk show/hide Kelas -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const roleSelect = document.getElementById('role');
        const kelasWrapper = document.getElementById('kelas-wrapper');

        function toggleKelas() {
            if (roleSelect.value === 'siswa') {
                kelasWrapper.style.display = 'block';
            } else {
                kelasWrapper.style.display = 'none';
                document.getElementById('kelas_id').value = ''; 
            }
        }

        toggleKelas();
        roleSelect.addEventListener('change', toggleKelas);
    });
</script>
