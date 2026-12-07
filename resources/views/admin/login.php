<div class="signin-shell">
    <header class="signin-header">
        <a class="kit-brand" href="./"><img src="favicon.png?v=3" width="38" height="38" alt="">Chirex<span class="kit-brand-dot">.</span></a>
        <a class="signin-link" href="bantuan"><i class="fa-solid fa-circle-question" aria-hidden="true"></i> Bantuan</a>
    </header>

    <div class="panel signin-panel">
        <section class="signin-content" aria-labelledby="signin-title">
            <header class="signin-title">
                <h1 id="signin-title">Masuk pakar</h1>
                <p>Kelola gejala, penyakit, dan aturan diagnosis di panel Chirex.</p>
            </header>
            <?php if ($errors->any()): ?>
                <div class="alert alert-danger signin-error" role="alert">
                    <i class="fa-solid fa-circle-exclamation" aria-hidden="true"></i>
                    <span><?= e($errors->first()) ?></span>
                </div>
            <?php endif; ?>
            <form action="login.php" method="post" data-pending="Sedang masuk…">
                <?= $csrfField ?>
                <div class="field">
                    <label for="username">Nama pengguna</label>
                    <div class="signin-input">
                        <i class="fa-solid fa-user signin-input-icon" aria-hidden="true"></i>
                        <input class="form-control" id="username" name="username" autocomplete="username" autocapitalize="none" maxlength="20" value="<?= e(old('username', '')) ?>" required>
                    </div>
                </div>
                <div class="field">
                    <label for="password">Kata sandi</label>
                    <div class="signin-input signin-password">
                        <i class="fa-solid fa-lock signin-input-icon" aria-hidden="true"></i>
                        <input class="form-control" type="password" id="password" name="password" autocomplete="current-password" required>
                        <button type="button" class="signin-password-toggle" data-password-toggle aria-controls="password" aria-label="Tampilkan kata sandi" hidden>
                            <i class="fa-solid fa-eye" aria-hidden="true"></i>
                        </button>
                    </div>
                </div>
                <button class="btn td-button td-button--primary signin-submit" type="submit">
                    <i class="fa-solid fa-right-to-bracket" aria-hidden="true"></i><span data-submit-label>Masuk</span>
                </button>
            </form>
            <div class="signin-support">
                <span>Butuh akun pakar?</span>
                <button type="button" class="btn signin-link" data-bs-toggle="modal" data-bs-target="#modalForm">Hubungi admin</button>
            </div>
        </section>

        <figure class="signin-photo">
            <div class="signin-photo-frame">
                <img src="aset/banner/ayam-beranda.webp" width="770" height="500" fetchpriority="high" alt="Ayam berbulu putih dengan jengger merah">
            </div>
            <figcaption>Sistem pakar diagnosis penyakit ayam</figcaption>
        </figure>
    </div>

    <footer class="signin-footer">
        <a class="signin-link" href="./"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Kembali ke beranda</a>
    </footer>
</div>
