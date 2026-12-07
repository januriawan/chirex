<?php
$code = $exception->getStatusCode();
$messages = [
    400 => ['Permintaan tidak valid', 'Periksa alamat atau data yang Anda kirim, lalu coba lagi.', 'circle-exclamation'],
    401 => ['Masuk untuk melanjutkan', 'Gunakan akun Chirex untuk membuka halaman ini.', 'lock'],
    402 => ['Halaman tidak tersedia', 'Kembali ke beranda atau hubungi admin melalui halaman bantuan.', 'circle-exclamation'],
    403 => ['Akses dibatasi', 'Akun Anda tidak memiliki izin untuk membuka halaman ini.', 'lock'],
    404 => ['Halaman tidak ditemukan', 'Periksa kembali alamatnya atau kembali ke beranda untuk melanjutkan.', 'magnifying-glass'],
    405 => ['Tindakan tidak tersedia', 'Buka halaman yang sesuai melalui menu Chirex, lalu coba lagi.', 'circle-exclamation'],
    419 => ['Sesi telah berakhir', 'Buka kembali halamannya sebelum mengirim ulang formulir.', 'clock'],
    429 => ['Terlalu banyak percobaan', 'Tunggu sebentar sebelum mencoba kembali.', 'clock'],
    500 => ['Chirex mengalami gangguan', 'Permintaan Anda belum dapat diproses. Silakan coba lagi nanti.', 'triangle-exclamation'],
    503 => ['Chirex sementara tidak tersedia', 'Layanan sedang tidak dapat diakses. Silakan coba lagi nanti.', 'screwdriver-wrench'],
];
[$pageTitle, $description, $icon] = $messages[$code] ?? ($code >= 500 ? $messages[500] : $messages[400]);
$standalone = true;
?>
<!doctype html>
<html lang="id">
<head>
    <?php require dirname(__DIR__).'/theme-head.php'; ?>
</head>
<body class="td-page td-admin chirex-admin standalone-page error-page">
<main class="error-layout">
    <header class="error-header">
        <a class="kit-brand" href="<?= e(url('/')) ?>"><img src="<?= e(asset('favicon.png')) ?>?v=3" width="38" height="38" alt="">Chirex<span class="kit-brand-dot">.</span></a>
        <a class="text-link" href="<?= e(url('/bantuan')) ?>">Bantuan</a>
    </header>
    <div class="error-main">
        <div class="error-art error-art--<?= e($code) ?>" aria-hidden="true">
            <span class="error-art-orbit"></span>
            <span class="error-code"><?= e($code) ?></span>
            <span class="error-bubble"><i class="fa-solid fa-<?= e($icon) ?>"></i></span>
        </div>
        <section class="error-copy" aria-labelledby="error-title">
            <h1 id="error-title"><?= e($pageTitle) ?></h1>
            <p><?= e($description) ?></p>
            <div class="form-actions">
                <a class="btn td-button td-button--primary" href="<?= e(url('/')) ?>"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Kembali ke beranda</a>
                <?php if (in_array($code, [401, 419], true)): ?>
                    <a class="btn td-button td-button--secondary" href="<?= e(url('/formlogin')) ?>">Masuk pakar</a>
                <?php endif; ?>
            </div>
        </section>
    </div>
</main>
</body>
</html>
