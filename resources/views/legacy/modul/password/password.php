<title>Ubah Password - Chirexs 1.0</title>
<form method="post" action="password">
    <?= $csrfField ?>
    <table class="table table-bordered">
        <tr><td><label for="current_password">Masukkan password lama</label></td><td><input class="form-control" autocomplete="current-password" type="password" id="current_password" name="current_password" required></td></tr>
        <tr><td><label for="password">Masukkan password baru</label></td><td><input class="form-control" autocomplete="new-password" type="password" id="password" name="password" required></td></tr>
        <tr><td><label for="password_confirmation">Masukkan kembali password baru</label></td><td><input class="form-control" autocomplete="new-password" type="password" id="password_confirmation" name="password_confirmation" required></td></tr>
        <tr><td></td><td><button class="btn btn-success" type="submit">Simpan</button></td></tr>
    </table>
</form>
