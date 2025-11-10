<div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead class="text-center text-light" style="background-color: var(--primary-color);">
            <tr>
                <th style="width:5%">No</th>
                <th style="width:15%">NIS</th>
                <th style="width:25%">Nama</th>
                <th style="width:15%">Kelas</th>
                <th style="width:15%">Role</th>
                <th style="width:15%">Aksi</th>
            </tr>
        </thead>
        <tbody id="userGrid">
            @include('partials.user_grid', ['users' => $users])
        </tbody>
    </table>
</div>

{{-- Pagination --}}
<div class="d-flex justify-content-end mt-3" id="userPagination">
    {!! $users->links('pagination::bootstrap-5') !!}
</div>

<!-- Modal Konfirmasi Hapus User (di-include di sini supaya selalu tersedia setelah AJAX replace) -->
<div class="modal fade" id="modalHapusUser" tabindex="-1" aria-labelledby="modalHapusLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" id="formHapusUser">
            @csrf
            @method('DELETE')
            <input type="hidden" name="user_nama" id="userNamaHapus">
            <div class="modal-content">
                <div class="modal-header bg-danger text-light">
                    <h5 class="modal-title" id="modalHapusLabel">Konfirmasi Hapus</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    Yakin hapus user <span class="fw-bold" id="namaConfirmText"></span>?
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
// Re-bind modal hapus setelah konten diganti via AJAX
function bindModalHapus() {
    const modalEl = document.getElementById('modalHapusUser');
    if (!modalEl) return;

    // remove previous listeners by cloning (safe re-bind)
    const newModalEl = modalEl.cloneNode(true);
    modalEl.parentNode.replaceChild(newModalEl, modalEl);

    newModalEl.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        if (!button) return;
        const userId = button.getAttribute('data-user-id');
        const userNama = button.getAttribute('data-user-nama');
        const form = document.getElementById('formHapusUser');
        form.action = "{{ url('admin/user') }}/" + userId;
        document.getElementById('userNamaHapus').value = userNama;
        document.getElementById('namaConfirmText').textContent = '"' + userNama + '"';
    });
}

// jalankan binding saat pertama kali load
document.addEventListener('DOMContentLoaded', function () {
    bindModalHapus();
});
</script>