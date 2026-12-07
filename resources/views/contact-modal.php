<div class="modal fade" id="modalForm" tabindex="-1" aria-labelledby="contact-title">
    <div class="modal-dialog modal-dialog-centered">
        <form class="modal-content" action="kirim_form.php" method="post" id="contact-form">
            <?= $csrfField ?>
            <div class="modal-header">
                <h2 class="modal-title h5" id="contact-title">Kontak kami</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label" for="contact-name">Nama</label>
                    <input class="form-control" id="contact-name" name="nama" autocomplete="name" maxlength="100" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="contact-email">Email</label>
                    <input class="form-control" type="email" id="contact-email" name="email" autocomplete="email" maxlength="254" required>
                </div>
                <div>
                    <label class="form-label" for="contact-message">Pesan</label>
                    <textarea class="form-control" id="contact-message" name="pesan" rows="4" maxlength="5000" required></textarea>
                </div>
                <p id="contact-status" class="mb-0 mt-3" role="status" tabindex="-1"></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-primary" data-bs-dismiss="modal">Tutup</button>
                <button type="submit" class="btn btn-primary">Kirim pesan</button>
            </div>
        </form>
    </div>
</div>
