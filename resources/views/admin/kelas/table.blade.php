<div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead class="text-center text-light" style="background-color: var(--primary-color);">
            <tr>
                <th style="width:5%">No</th>
                <th style="width:55%">Nama Kelas</th>
                <th style="width:20%">Aksi</th>
            </tr>
        </thead>
        <tbody id="kelasGrid">
            @include('partials.admin_kelas_grid', ['kelas' => $kelas])
        </tbody>
    </table>
</div>

{{-- Pagination --}}
<div class="d-flex justify-content-end mt-3" id="kelasPagination">
    {{-- Gunakan bootstrap-5 pagination view jika tersedia --}}
    {!! $kelas->links('pagination::bootstrap-5') !!}
</div>

<!-- Modal Konfirmasi Hapus Kelas -->
<div class="modal fade" id="modalHapusKelas" tabindex="-1" aria-labelledby="modalHapusLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" id="formHapusKelas">
            @csrf
            @method('DELETE')
            <input type="hidden" name="kelas_nama" id="kelasNamaHapus">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalHapusLabel">Konfirmasi Hapus</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    Yakin hapus kelas <span class="fw-bold" id="namaConfirmText"></span>?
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
document.addEventListener('DOMContentLoaded', function () {
    var modalHapus = document.getElementById('modalHapusKelas');
    modalHapus.addEventListener('show.bs.modal', function (event) {
        var button = event.relatedTarget;
        var kelasId = button.getAttribute('data-kelas-id');
        var kelasNama = button.getAttribute('data-kelas-nama');
        var form = document.getElementById('formHapusKelas');
        form.action = "{{ url('admin/kelas') }}/" + kelasId;
        document.getElementById('kelasNamaHapus').value = kelasNama;
        document.getElementById('namaConfirmText').textContent = '"' + kelasNama + '"';
    });
});
</script>