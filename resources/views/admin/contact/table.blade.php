<div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead class="text-center text-light" style="background-color: var(--primary-color);">
            <tr>
                <th style="width:5%">No</th>
                <th style="width:10%">NIS</th>
                <th style="width:20%">Nama</th>
                <th style="width:20%">Email</th>
                <th style="width:15%">Jenis Pesan</th>
                <th style="width:30%">Isi Pesan</th>
            </tr>
        </thead>
        <tbody id="contactTable">
            @include('partials.admin_kontak_grid', ['contacts' => $contacts])
        </tbody>
    </table>
</div>

{{-- Pagination --}}
<div class="d-flex justify-content-end mt-3" id="contactPagination">
    {!! $contacts->links('pagination::bootstrap-5') !!}
</div>

<script>
// Bind toggle-text buttons (dipanggil setelah content ter-insert)
function bindToggleButtons() {
    document.querySelectorAll(".toggle-text").forEach(function(button) {
        // remove previous listeners by cloning (safe re-bind)
        const newButton = button.cloneNode(true);
        button.parentNode.replaceChild(newButton, button);

        newButton.addEventListener("click", function() {
            const td = this.closest("td");
            const shortText = td.querySelector(".short-text");
            const fullText = td.querySelector(".full-text");

            if (!shortText || !fullText) return;

            if (fullText.classList.contains("d-none")) {
                shortText.classList.add("d-none");
                fullText.classList.remove("d-none");
                this.textContent = "Sembunyikan";
            } else {
                shortText.classList.remove("d-none");
                fullText.classList.add("d-none");
                this.textContent = "Baca selengkapnya";
            }
        });
    });
}

// jalankan sekali saat view dimuat pertama kali
document.addEventListener("DOMContentLoaded", function() {
    bindToggleButtons();
});
</script>