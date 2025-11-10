<div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead class="text-center text-light" style="background-color: var(--primary-color);">
            <tr>
                <th style="width:5%">No</th>
                <th style="width:25%">Judul</th>
                <th style="width:15%">Bahasa</th>
                <th style="width:20%">Deskripsi</th>
                <th style="width:10%">Kelas</th>
                <th style="width:10%">User</th>
                <th style="width:10%">Preview</th>
                <th style="width:15%">Aksi</th>
            </tr>
        </thead>
        <tbody id="materiGrid">
            @include('partials.admin_materi_grid', ['materis' => $materis])
        </tbody>
    </table>
</div>

{{-- Pagination --}}
<div class="d-flex justify-content-end mt-3" id="materiPagination">
    {!! $materis->links('pagination::bootstrap-5') !!}
</div>

{{-- 🧩 Modal Warning Link Preview --}}
<div class="modal fade" id="modalLinkError" tabindex="-1" aria-labelledby="modalLinkErrorLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-danger">
            <div class="modal-header bg-danger text-light">
                <h5 class="modal-title" id="modalLinkErrorLabel">Link Tidak Dapat Diakses</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body text-center">
                <i class="bi bi-exclamation-triangle-fill text-danger fs-2 mb-3"></i>
                <p>Maaf, link preview Google Drive ini tidak dapat diakses atau sudah dihapus.</p>
            </div>
            <div class="modal-footer justify-content-center">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi Hapus Materi -->
<div class="modal fade" id="modalHapusMateri" tabindex="-1" aria-labelledby="modalHapusLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" id="formHapusMateri">
            @csrf
            @method('DELETE')
            <input type="hidden" name="materi_judul" id="materiJudulHapus">
            <div class="modal-content">
                <div class="modal-header bg-danger text-light">
                    <h5 class="modal-title" id="modalHapusLabel">Konfirmasi Hapus</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    Yakin hapus materi <span class="fw-bold" id="judulConfirmText"></span>?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Ya, Hapus</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
// Fungsi untuk bind tombol preview (dipanggil setelah konten dimasukkan ke DOM)
function bindPreviewButtons() {
    // pakai event delegation lebih aman, tetapi karena konten bisa di-replace,
    // kita pilih binding ulang pada elemen yang ada
    document.querySelectorAll('.preview-btn').forEach(btn => {
        // hapus listener lama dengan clone trick lalu tambahkan lagi
        const newBtn = btn.cloneNode(true);
        btn.parentNode.replaceChild(newBtn, btn);

        newBtn.addEventListener('click', function() {
            const link = this.dataset.link;
            if (!link) return;

            // Coba fetch HEAD untuk cek validitas
            fetch(link, { method: 'HEAD' })
                .then(res => {
                    if (res.ok) {
                        window.open(link, '_blank');
                    } else {
                        const modal = new bootstrap.Modal(document.getElementById('modalLinkError'));
                        modal.show();
                    }
                })
                .catch(() => {
                    const modal = new bootstrap.Modal(document.getElementById('modalLinkError'));
                    modal.show();
                });
        });
    });
}

// Fungsi untuk bind modal hapus (dipanggil setelah konten dimasukkan ke DOM)
function bindModalHapus() {
    const modalEl = document.getElementById('modalHapusMateri');
    if (!modalEl) return;

    // lepaskan listener sebelumnya dengan clone trick
    const newModalEl = modalEl.cloneNode(true);
    modalEl.parentNode.replaceChild(newModalEl, modalEl);

    newModalEl.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        const materiId = button.getAttribute('data-materi-id');
        const materiJudul = button.getAttribute('data-materi-judul');
        const form = document.getElementById('formHapusMateri');
        // set action (pastikan route name sama)
        form.action = "{{ url('admin/materi') }}/" + materiId;
        document.getElementById('materiJudulHapus').value = materiJudul;
        document.getElementById('judulConfirmText').textContent = '"' + materiJudul + '"';
    });
}

// Panggil saat DOM pertama kali dimuat
document.addEventListener('DOMContentLoaded', function () {
    bindPreviewButtons();
    bindModalHapus();
});
</script>