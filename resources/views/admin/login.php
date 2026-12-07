<div class="auth-layout">
    <section class="auth-main">
        <header class="auth-header">
            <a class="kit-brand" href="./"><img src="favicon.png?v=3" width="38" height="38" alt="">Chirex<span class="kit-brand-dot">.</span></a>
            <a class="text-link" href="bantuan">Bantuan</a>
        </header>
        <div class="auth-content">
            <header class="auth-title">
                <h1>Masuk pakar</h1>
                <p>Masuk untuk mengelola gejala, penyakit, dan aturan diagnosis.</p>
            </header>
            <?php if ($errors->any()): ?>
                <div class="alert alert-danger" role="alert"><?= e($errors->first()) ?></div>
            <?php endif; ?>
            <form action="login.php" method="post" data-pending="Sedang masuk…">
                <?= $csrfField ?>
                <div class="field">
                    <label for="username">Nama pengguna</label>
                    <input class="form-control" id="username" name="username" autocomplete="username" maxlength="20" value="<?= e(old('username', '')) ?>" required>
                </div>
                <div class="field">
                    <label for="password">Kata sandi</label>
                    <input class="form-control" type="password" id="password" name="password" autocomplete="current-password" required>
                </div>
                <button class="btn td-button td-button--primary" type="submit">Masuk</button>
            </form>
            <p class="auth-footer-link">
                <button type="button" class="btn td-button td-button--secondary" data-bs-toggle="modal" data-bs-target="#modalForm">Hubungi admin untuk akun pakar</button>
            </p>
        </div>
        <footer class="auth-main-footer"><a href="./">Kembali ke beranda Chirex</a></footer>
    </section>
    <aside class="auth-story">
        <div class="auth-story-copy">
            <img src="aset/banner/ayam-beranda.webp" width="770" height="500" fetchpriority="high" alt="Ayam berbulu putih dengan jengger merah">
            <h2>Kesehatan unggas</h2>
        </div>
    </aside>
</div>
