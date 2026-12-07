<header class="page-heading">
    <h1>Ubah kata sandi</h1>
    <p>Masukkan kata sandi saat ini, lalu konfirmasi kata sandi yang baru.</p>
</header>
<form class="panel password-panel" method="post" action="password" data-pending="Menyimpan…">
    <?= $csrfField ?>
    <div class="mb-3">
        <label class="form-label" for="current_password">Kata sandi saat ini</label>
        <input class="form-control" autocomplete="current-password" type="password" id="current_password" name="current_password" required>
    </div>
    <div class="mb-3">
        <label class="form-label" for="password">Kata sandi baru</label>
        <input class="form-control" autocomplete="new-password" type="password" id="password" name="password" required>
    </div>
    <div class="mb-4">
        <label class="form-label" for="password_confirmation">Ulangi kata sandi baru</label>
        <input class="form-control" autocomplete="new-password" type="password" id="password_confirmation" name="password_confirmation" required>
    </div>
    <button class="btn td-button td-button--primary" type="submit">Simpan kata sandi</button>
</form>
